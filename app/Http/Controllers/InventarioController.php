<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInventarioRequest;
use App\Http\Requests\UpdateInventarioRequest;
use App\Models\Establecimiento;
use App\Models\Inventario;
use App\Models\Medicamento;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'establecimiento' => ['nullable', 'integer'],
            'estado'          => ['nullable', Rule::in(Inventario::ESTADOS)],
            'alerta'          => ['nullable', Rule::in(['por_vencer', 'vencidos', 'critico'])],
        ], [
            'estado.in' => 'El estado del filtro no es válido.',
            'alerta.in' => 'La alerta del filtro no es válida.',
        ]);

        $inventarios = Inventario::query()
            ->visiblesPara($request->user())
            ->with(['establecimiento', 'medicamento'])
            ->when($request->filled('establecimiento'),
                fn ($q) => $q->where('establecimiento_id', $request->input('establecimiento')))
            ->when($request->filled('estado'),
                fn ($q) => $q->where('estado', $request->input('estado')))
            ->when($request->input('alerta') === 'por_vencer',
                fn ($q) => $q->porVencer())
            ->when($request->input('alerta') === 'vencidos',
                fn ($q) => $q->vencidos())
            ->when($request->input('alerta') === 'critico',
                fn ($q) => $q->activos()->where('stock', '<', Inventario::STOCK_MINIMO_ALERTA))
            ->when($request->filled('buscar'), function ($q) use ($request) {
                $buscar = trim($request->input('buscar'));
                $q->where(function ($q) use ($buscar) {
                    $q->where('lote', 'ilike', "$buscar%")
                      ->orWhereHas('medicamento', function ($m) use ($buscar) {
                          $m->where('nombre_generico', 'ilike', "%$buscar%");
                      });
                });
            })
            ->orderBy('fecha_vencimiento')
            ->paginate(15)
            ->withQueryString();

        return view('inventarios.index', [
            'inventarios'      => $inventarios,
            'establecimientos' => Establecimiento::orderBy('nombre')->get(),
        ]);
    }

    public function create(Request $request)
    {
        $usuario = $request->user();

        $inventario = new Inventario([
            'establecimiento_id' => $usuario->tieneRol('QF')
                ? $usuario->establecimiento_id
                : $request->query('establecimiento'),
            'medicamento_id'     => $request->query('medicamento'),
        ]);

        return view('inventarios.create', $this->datosFormulario($inventario));
    }

    public function store(StoreInventarioRequest $request)
    {
        $inventario = DB::transaction(function () use ($request) {
            $inventario = Inventario::create($request->validated() + [
                'estado' => 'disponible',
            ]);

            MovimientoInventario::registrar(
                inventario: $inventario,
                tipo: 'entrada',
                cantidad: (int) $inventario->stock,
                stockAnterior: 0,
                stockNuevo: (int) $inventario->stock,
                userId: $request->user()->id,
                motivo: 'Registro inicial de lote'
            );

            return $inventario;
        });

        return redirect()->route('inventarios.show', $inventario)
            ->with('ok', "Lote {$inventario->lote} registrado correctamente.");
    }

    public function show(Inventario $inventario)
    {
        Gate::authorize('view', $inventario);

        $inventario->load(['establecimiento', 'medicamento']);

        $movimientos = MovimientoInventario::where('inventario_id', $inventario->id)
            ->with(['usuario', 'dispensacion'])
            ->latest()
            ->get();

        return view('inventarios.show', [
            'inventario'  => $inventario,
            'movimientos' => $movimientos,
        ]);
    }

    public function edit(Inventario $inventario)
    {
        Gate::authorize('update', $inventario);

        return view('inventarios.edit', $this->datosFormulario($inventario));
    }

    public function update(UpdateInventarioRequest $request, Inventario $inventario)
    {
        Gate::authorize('update', $inventario);

        DB::transaction(function () use ($request, $inventario) {
            $stockAnterior = (int) $inventario->stock;

            $inventario->update($request->validated());

            $stockNuevo = (int) $inventario->stock;

            if ($stockNuevo !== $stockAnterior) {
                $esPositivo = $stockNuevo > $stockAnterior;

                MovimientoInventario::registrar(
                    inventario: $inventario,
                    tipo: $esPositivo ? 'ajuste_positivo' : 'ajuste_negativo',
                    cantidad: abs($stockNuevo - $stockAnterior),
                    stockAnterior: $stockAnterior,
                    stockNuevo: $stockNuevo,
                    userId: $request->user()->id,
                    motivo: 'Ajuste manual en edición de lote'
                );
            }
        });

        return redirect()->route('inventarios.show', $inventario)
            ->with('ok', "Lote {$inventario->lote} actualizado correctamente.");
    }

    public function cambiarEstado(Request $request, Inventario $inventario)
    {
        Gate::authorize('cambiarEstado', $inventario);

        $permitidas = $inventario->transicionesPermitidas();

        $datos = $request->validate([
            'estado' => ['required', Rule::in($permitidas)],
        ], [
            'estado.required' => 'Selecciona el nuevo estado.',
            'estado.in'       => 'La transición de estado solicitada no está permitida (RN05).',
        ]);

        DB::transaction(function () use ($request, $inventario, $datos) {
            $stockAnterior = (int) $inventario->stock;
            $actualizacion = ['estado' => $datos['estado']];

            if ($datos['estado'] === 'agotado') {
                $actualizacion['stock'] = 0;
            }

            $inventario->update($actualizacion);

            if ($datos['estado'] === 'agotado' && $stockAnterior > 0) {
                MovimientoInventario::registrar(
                    inventario: $inventario,
                    tipo: 'ajuste_negativo',
                    cantidad: $stockAnterior,
                    stockAnterior: $stockAnterior,
                    stockNuevo: 0,
                    userId: $request->user()->id,
                    motivo: 'Lote marcado como agotado'
                );
            } elseif ($datos['estado'] === 'retirado' && $stockAnterior > 0) {
                MovimientoInventario::registrar(
                    inventario: $inventario,
                    tipo: 'baja',
                    cantidad: $stockAnterior,
                    stockAnterior: $stockAnterior,
                    stockNuevo: $stockAnterior,
                    userId: $request->user()->id,
                    motivo: 'Lote retirado de circulación'
                );
            }
        });

        return redirect()->route('inventarios.show', $inventario)
            ->with('ok', "Estado del lote {$inventario->lote} actualizado a " . ucfirst(str_replace('_', ' ', $datos['estado'])) . '.');
    }

    private function datosFormulario(Inventario $inventario): array
    {
        return [
            'inventario'       => $inventario,
            'establecimientos' => Establecimiento::activos()->orderBy('nombre')->get(),
            'medicamentos'     => Medicamento::orderBy('nombre_generico')->get(),
        ];
    }
}