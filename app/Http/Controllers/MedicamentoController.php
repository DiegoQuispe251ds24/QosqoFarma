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
    $medicamento = Medicamento::create($request->validated());

    return redirect()->route('medicamentos.show', $medicamento)
        ->with('ok', 'Medicamento registrado correctamente.');
}

public function show(Medicamento $medicamento)
{
    $inventarios = $medicamento->inventarios()
        ->with('establecimiento')
        ->latest('fecha_vencimiento')
        ->take(5)
        ->get();

    return view('medicamentos.show', compact('medicamento', 'inventarios'));
}

public function edit(Medicamento $medicamento)
{
    return view('medicamentos.edit', compact('medicamento'));
}

public function update(UpdateMedicamentoRequest $request, Medicamento $medicamento)
{
    $medicamento->update($request->validated());

    return redirect()->route('medicamentos.show', $medicamento)
        ->with('ok', 'Datos del medicamento actualizados.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicamento $medicamento)
{
    if ($medicamento->inventarios()->exists()) {
        return back()->with('error',
            'No se puede eliminar: el medicamento tiene lotes registrados en inventario.');
    }

    $medicamento->delete();

    return redirect()->route('medicamentos.index')
        ->with('ok', 'Medicamento eliminado del catálogo.');
}
}
