<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDispensacionRequest;
use App\Models\Dispensacion;
use App\Models\DispensacionDetalle;
use App\Models\Establecimiento;
use App\Models\Inventario;
use App\Models\Medicamento;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DispensacionController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'establecimiento' => ['nullable', 'integer'],
            'desde'           => ['nullable', 'date'],
            'hasta'           => ['nullable', 'date', 'after_or_equal:desde'],
            'buscar'          => ['nullable', 'string', 'max:100'],
        ], [
            'hasta.after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
        ]);

        $dispensaciones = Dispensacion::query()
            ->visiblesPara($request->user())
            ->with(['establecimiento', 'usuario'])
            ->withCount('detalles')
            ->when(
                $request->user()->tieneRol('ADMIN_CENTRAL') && $request->filled('establecimiento'),
                fn ($q) => $q->where('establecimiento_id', $request->input('establecimiento'))
            )
            ->when(
                $request->filled('desde'),
                fn ($q) => $q->whereDate('created_at', '>=', $request->input('desde'))
            )
            ->when(
                $request->filled('hasta'),
                fn ($q) => $q->whereDate('created_at', '<=', $request->input('hasta'))
            )
            ->when($request->filled('buscar'), function ($q) use ($request) {
                $buscar = trim($request->input('buscar'));
                $q->where(function ($q) use ($buscar) {
                    $q->where('codigo', 'ilike', "$buscar%")
                      ->orWhere('paciente_dni', 'ilike', "$buscar%")
                      ->orWhere('paciente_nombre', 'ilike', "%$buscar%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('dispensaciones.index', [
            'dispensaciones'   => $dispensaciones,
            'establecimientos' => Establecimiento::orderBy('nombre')->get(),
        ]);
    }

    public function create(Request $request)
    {
        $usuario = $request->user();

        $establecimientos = $usuario->tieneRol('QF')
            ? Establecimiento::activos()->whereKey($usuario->establecimiento_id)->get()
            : Establecimiento::activos()->orderBy('nombre')->get();

        // Stock disponible agrupado por [establecimiento_id][medicamento_id]
        $stockDisponible = Inventario::query()
            ->visiblesPara($usuario)
            ->activos()
            ->whereDate('fecha_vencimiento', '>', today())
            ->where('stock', '>', 0)
            ->select('establecimiento_id', 'medicamento_id', DB::raw('SUM(stock) as total_stock'))
            ->groupBy('establecimiento_id', 'medicamento_id')
            ->get()
            ->groupBy('establecimiento_id')
            ->map(fn ($rows) => $rows->pluck('total_stock', 'medicamento_id')->map(fn ($v) => (int) $v));

        return view('dispensaciones.create', [
            'establecimientos' => $establecimientos,
            'medicamentos'     => Medicamento::orderBy('nombre_generico')->get(),
            'stockDisponible'  => $stockDisponible,
        ]);
    }

    public function store(StoreDispensacionRequest $request)
    {
        $datos = $request->validated();

        $dispensacion = DB::transaction(function () use ($request, $datos) {
            $establecimientoId = (int) $datos['establecimiento_id'];
            $medicamentos = Medicamento::whereIn(
                'id',
                collect($datos['items'])->pluck('medicamento_id')
            )->get()->keyBy('id');

            $dispensacion = Dispensacion::create([
                'codigo'             => Dispensacion::generarCodigo(),
                'establecimiento_id' => $establecimientoId,
                'user_id'            => $request->user()->id,
                'paciente_dni'       => $datos['paciente_dni'],
                'paciente_nombre'    => $datos['paciente_nombre'],
                'observaciones'      => $datos['observaciones'] ?? null,
                'total'              => 0,
            ]);

            $totalGeneral = 0;

            foreach ($datos['items'] as $idx => $item) {
                $medicamentoId = (int) $item['medicamento_id'];
                $cantidadSolicitada = (int) $item['cantidad'];

                // FEFO: lotes activos vigentes ordenados por fecha de vencimiento más próxima
                $lotes = Inventario::query()
                    ->where('establecimiento_id', $establecimientoId)
                    ->where('medicamento_id', $medicamentoId)
                    ->activos()
                    ->whereDate('fecha_vencimiento', '>', today())
                    ->where('stock', '>', 0)
                    ->orderBy('fecha_vencimiento')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $disponible = (int) $lotes->sum('stock');

                if ($disponible < $cantidadSolicitada) {
                    $nombreMed = $medicamentos[$medicamentoId]->nombre_generico ?? 'medicamento';
                    throw ValidationException::withMessages([
                        "items.{$idx}.cantidad" => "Stock insuficiente para {$nombreMed} (disponible: {$disponible} u.).",
                    ]);
                }

                $pendiente = $cantidadSolicitada;

                foreach ($lotes as $lote) {
                    if ($pendiente <= 0) {
                        break;
                    }

                    $stockAnterior = (int) $lote->stock;
                    $tomar = min($pendiente, $stockAnterior);
                    $stockNuevo = $stockAnterior - $tomar;
                    $subtotal = round($tomar * (float) $lote->precio_unitario, 2);

                    DispensacionDetalle::create([
                        'dispensacion_id' => $dispensacion->id,
                        'inventario_id'   => $lote->id,
                        'medicamento_id'  => $medicamentoId,
                        'cantidad'        => $tomar,
                        'precio_unitario' => $lote->precio_unitario,
                        'subtotal'        => $subtotal,
                    ]);

                    $actualizacionLote = ['stock' => $stockNuevo];
                    if ($stockNuevo === 0) {
                        $actualizacionLote['estado'] = 'agotado';
                    }
                    $lote->update($actualizacionLote);

                    MovimientoInventario::registrar(
                        inventario: $lote,
                        tipo: 'salida_dispensacion',
                        cantidad: $tomar,
                        stockAnterior: $stockAnterior,
                        stockNuevo: $stockNuevo,
                        userId: $request->user()->id,
                        dispensacionId: $dispensacion->id,
                        motivo: "Dispensación {$dispensacion->codigo} · Paciente {$dispensacion->paciente_dni}"
                    );

                    $totalGeneral += $subtotal;
                    $pendiente -= $tomar;
                }
            }

            $dispensacion->update([
                'total' => round($totalGeneral, 2),
            ]);

            return $dispensacion;
        });

        return redirect()->route('dispensaciones.show', $dispensacion)
            ->with('ok', "Dispensación {$dispensacion->codigo} registrada correctamente.");
    }

    public function show(Request $request, Dispensacion $dispensacion)
    {
        $usuario = $request->user();

        abort_unless(
            $usuario->tieneRol('ADMIN_CENTRAL') || $dispensacion->establecimiento_id === $usuario->establecimiento_id,
            403
        );

        $dispensacion->load([
            'establecimiento',
            'usuario',
            'detalles.medicamento',
            'detalles.inventario',
        ]);

        return view('dispensaciones.show', [
            'dispensacion' => $dispensacion,
        ]);
    }
}