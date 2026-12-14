<?php

namespace App\Http\Controllers;

use App\Models\Establecimiento;
use App\Models\Medicamento;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KardexController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'establecimiento' => ['nullable', 'integer'],
            'medicamento'     => ['nullable', 'integer'],
            'tipo'            => ['nullable', Rule::in(MovimientoInventario::TIPOS)],
            'desde'           => ['nullable', 'date'],
            'hasta'           => ['nullable', 'date', 'after_or_equal:desde'],
            'buscar'          => ['nullable', 'string', 'max:100'],
        ], [
            'tipo.in'              => 'El tipo de movimiento seleccionado no es válido.',
            'hasta.after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
        ]);

        $movimientos = MovimientoInventario::query()
            ->visiblesPara($request->user())
            ->with(['inventario', 'establecimiento', 'medicamento', 'usuario', 'dispensacion'])
            ->when(
                $request->user()->tieneRol('ADMIN_CENTRAL') && $request->filled('establecimiento'),
                fn ($q) => $q->where('establecimiento_id', $request->input('establecimiento'))
            )
            ->when(
                $request->filled('medicamento'),
                fn ($q) => $q->where('medicamento_id', $request->input('medicamento'))
            )
            ->when(
                $request->filled('tipo'),
                fn ($q) => $q->where('tipo', $request->input('tipo'))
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
                    $q->whereHas('inventario', fn ($i) => $i->where('lote', 'ilike', "$buscar%"))
                      ->orWhereHas('medicamento', fn ($m) => $m->where('nombre_generico', 'ilike', "%$buscar%"))
                      ->orWhereHas('dispensacion', fn ($d) => $d->where('codigo', 'ilike', "$buscar%"));
                });
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('kardex.index', [
            'movimientos'      => $movimientos,
            'establecimientos' => Establecimiento::orderBy('nombre')->get(),
            'medicamentos'     => Medicamento::orderBy('nombre_generico')->get(),
            'tipos'            => MovimientoInventario::ETIQUETAS,
        ]);
    }
}