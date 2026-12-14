<?php

namespace App\Http\Controllers;

use App\Models\Establecimiento;
use App\Models\Inventario;
use Illuminate\Http\Request;

class SemaforoController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'establecimiento' => ['nullable', 'integer'],
        ]);

        $base = Inventario::query()
            ->visiblesPara($request->user())
            ->with(['establecimiento', 'medicamento'])
            ->when(
                $request->user()->tieneRol('ADMIN_CENTRAL') && $request->filled('establecimiento'),
                fn ($q) => $q->where('establecimiento_id', $request->input('establecimiento'))
            );

        $vencidos = (clone $base)
            ->whereNotIn('estado', ['agotado', 'retirado'])
            ->vencidos()
            ->orderBy('fecha_vencimiento')
            ->get();

        $porVencer = (clone $base)
            ->activos()
            ->porVencer()
            ->orderBy('fecha_vencimiento')
            ->get();

        $stockCritico = (clone $base)
            ->activos()
            ->where('stock', '<', Inventario::STOCK_MINIMO_ALERTA)
            ->orderBy('stock')
            ->orderBy('fecha_vencimiento')
            ->get();

        $vigentesCount = (clone $base)
            ->activos()
            ->whereDate('fecha_vencimiento', '>', today()->addDays(30))
            ->count();

        return view('semaforo.index', [
            'vencidos'         => $vencidos,
            'porVencer'        => $porVencer,
            'stockCritico'     => $stockCritico,
            'vigentesCount'    => $vigentesCount,
            'establecimientos' => Establecimiento::orderBy('nombre')->get(),
        ]);
    }
}