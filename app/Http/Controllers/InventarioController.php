<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInventarioRequest;
use App\Http\Requests\UpdateInventarioRequest;
use App\Models\Establecimiento;
use App\Models\Inventario;
use Illuminate\Http\Request;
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

    public function create()
    {
        // Bloque C
    }

    public function store(StoreInventarioRequest $request)
    {
        // Bloque C
    }

    public function show(Inventario $inventario)
    {
        // Bloque E
    }

    public function edit(Inventario $inventario)
    {
        // Bloque E
    }

    public function update(UpdateInventarioRequest $request, Inventario $inventario)
    {
        // Bloque E
    }

    public function cambiarEstado(Request $request, Inventario $inventario)
    {
        // Bloque E
    }
}