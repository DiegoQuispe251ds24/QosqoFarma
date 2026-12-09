<?php

namespace App\Http\Controllers;

use App\Models\Establecimiento;
use App\Http\Requests\StoreEstablecimientoRequest;
use App\Http\Requests\UpdateEstablecimientoRequest;
use Illuminate\Http\Request;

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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEstablecimientoRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Establecimiento $establecimiento)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Establecimiento $establecimiento)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEstablecimientoRequest $request, Establecimiento $establecimiento)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
}
