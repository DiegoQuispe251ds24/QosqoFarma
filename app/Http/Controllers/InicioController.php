<?php

namespace App\Http\Controllers;

use App\Models\Dispensacion;
use App\Models\Inventario;
use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function index(Request $request)
    {
        $usuario = $request->user();

        $baseInventario = Inventario::query()->visiblesPara($usuario);

        $metricas = [
            'lotes_activos' => (clone $baseInventario)->activos()->count(),
            'por_vencer'    => (clone $baseInventario)->porVencer()->count(),
            'vencidos'      => (clone $baseInventario)->vencidos()->count(),
            'stock_critico' => (clone $baseInventario)
                ->activos()
                ->where('stock', '<', Inventario::STOCK_MINIMO_ALERTA)
                ->count(),
            'dispensaciones_hoy' => Dispensacion::query()
                ->visiblesPara($usuario)
                ->whereDate('created_at', today())
                ->count(),
            'total_hoy' => (float) Dispensacion::query()
                ->visiblesPara($usuario)
                ->whereDate('created_at', today())
                ->sum('total'),
        ];

        $lotesAlerta = (clone $baseInventario)
            ->with(['medicamento', 'establecimiento'])
            ->where(function ($q) {
                $q->porVencer()->orWhere(fn ($sub) => $sub->vencidos());
            })
            ->orderBy('fecha_vencimiento')
            ->take(5)
            ->get();

        $ultimasDispensaciones = Dispensacion::query()
            ->visiblesPara($usuario)
            ->with(['establecimiento', 'usuario'])
            ->latest('id')
            ->take(5)
            ->get();

        return view('inicio', [
            'metricas'              => $metricas,
            'lotesAlerta'           => $lotesAlerta,
            'ultimasDispensaciones' => $ultimasDispensaciones,
        ]);
    }
}