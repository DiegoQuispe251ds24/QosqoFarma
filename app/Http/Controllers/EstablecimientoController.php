<?php

namespace App\Http\Controllers;

use App\Models\Establecimiento;
use App\Http\Requests\StoreEstablecimientoRequest;
use App\Http\Requests\UpdateEstablecimientoRequest;
use Illuminate\Http\Request;
use App\Models\Ubigeo;


class EstablecimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));
        $nivel  = $request->input('nivel_atencion');
        $estado = $request->input('estado', 'activos');

        $establecimientos = Establecimiento::query()
            ->with('distrito')
            ->deNivel($nivel)
            ->when($estado === 'activos', fn ($q) => $q->activos())
            ->when($estado === 'inactivos', fn ($q) => $q->where('activo', false))
            ->when($buscar, function ($q, $buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'ilike', "%$buscar%")
                      ->orWhere('codigo', 'ilike', "$buscar%");
                });
            })
            ->withCount('inventarios')
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('establecimientos.index',
            compact('establecimientos', 'buscar', 'nivel', 'estado'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('establecimientos.create', [
            'establecimiento' => new Establecimiento(),
            'distritos'       => $this->distritosDisponibles(),
        ]);
    }

    public function store(StoreEstablecimientoRequest $request)
    {
        Establecimiento::create($request->validated());

        return redirect()->route('establecimientos.index')
            ->with('ok', 'Establecimiento registrado correctamente.');
    }

    private function distritosDisponibles()
    {
        return Ubigeo::whereNotNull('padre_id')
            ->orderBy('nombre')
            ->get();
    }

    /**
     * Display the specified resource.
     */
    public function show(Establecimiento $establecimiento)
    {
        $inventarios = $establecimiento->inventarios()
            ->with('medicamento')
            ->orderBy('fecha_vencimiento')
            ->take(10)
            ->get();

        $usuarios = $establecimiento->users()
            ->orderBy('name')
            ->get();

        return view('establecimientos.show', [
            'establecimiento' => $establecimiento->load('distrito'),
            'inventarios'     => $inventarios,
            'usuarios'        => $usuarios,
        ]);
    }

    public function edit(Establecimiento $establecimiento)
    {
        return view('establecimientos.edit', [
            'establecimiento' => $establecimiento,
            'distritos'       => $this->distritosDisponibles(),
        ]);
    }

    public function update(UpdateEstablecimientoRequest $request, Establecimiento $establecimiento)
    {
        $establecimiento->update($request->validated());

        return redirect()->route('establecimientos.show', $establecimiento)
            ->with('ok', 'Datos del establecimiento actualizados.');
    }

    public function cambiarEstado(Establecimiento $establecimiento)
    {
        $establecimiento->update(['activo' => ! $establecimiento->activo]);

        if ($establecimiento->activo) {
            return back()->with('ok', 'Establecimiento activado.');
        }

        $lotesActivos = $establecimiento->inventarios()
            ->where('stock', '>', 0)
            ->count();

        $aviso = 'Establecimiento desactivado: ya no recibirá nuevas asignaciones (RN04).';
        if ($lotesActivos > 0) {
            $aviso .= " Tiene $lotesActivos lotes con stock en inventario por redistribuir.";
        }

        return back()->with('ok', $aviso);
    }

    /**
     * Remove the specified resource from storage.
     */
}
