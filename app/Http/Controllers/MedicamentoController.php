<?php

namespace App\Http\Controllers;

use App\Models\Medicamento;
use App\Http\Requests\StoreMedicamentoRequest;
use App\Http\Requests\UpdateMedicamentoRequest;
use Illuminate\Http\Request;


class MedicamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $buscar = trim($request->input('buscar', ''));

    $medicamentos = Medicamento::query()
        ->when($buscar, function ($consulta, $buscar) {
            $consulta->where('codigo_digemid', 'ilike', "$buscar%")
                     ->orWhere('nombre_generico', 'ilike', "%$buscar%")
                     ->orWhere('nombre_comercial', 'ilike', "%$buscar%");
        })
        ->orderBy('nombre_generico')
        ->orderBy('concentracion')
        ->paginate(10)
        ->withQueryString();

    return view('medicamentos.index', compact('medicamentos', 'buscar'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    return view('medicamentos.create', ['medicamento' => new Medicamento()]);
}

public function store(StoreMedicamentoRequest $request)
{
    Medicamento::create($request->validated());

    return redirect()->route('medicamentos.index')
        ->with('ok', 'Medicamento registrado correctamente.');
}

    /**
     * Display the specified resource.
     */
    public function show(Medicamento $medicamento)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medicamento $medicamento)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMedicamentoRequest $request, Medicamento $medicamento)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicamento $medicamento)
    {
        //
    }
}
