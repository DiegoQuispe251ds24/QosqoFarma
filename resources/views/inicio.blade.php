@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <style>
        .alerta-ambar { border-left: 5px solid #d97706; }
        .alerta-roja  { border-left: 5px solid #b3261e; }
    </style>

    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1>Panel de control · QosqoFarma</h1>
            <p>
                Bienvenido, <strong>{{ auth()->user()->name }}</strong>
                @if (auth()->user()->establecimiento)
                    · {{ auth()->user()->establecimiento->nombre }}
                @else
                    · Administración Central
                @endif
            </p>
        </div>

        @if (auth()->user()->tieneRol('ADMIN_CENTRAL') || auth()->user()->tieneRol('QF'))
            <div class="acciones">
                <a href="{{ route('dispensaciones.create') }}" role="button">+ Nueva dispensación</a>
                <a href="{{ route('inventarios.create') }}" role="button" class="outline">+ Registrar lote</a>
            </div>
        @endif
    </div>

    <div class="grid">
        <article>
            <small>Lotes disponibles</small>
            <h2 style="margin: 0.25rem 0;">{{ $metricas['lotes_activos'] }}</h2>
            <a href="{{ route('inventarios.index', ['estado' => 'disponible']) }}">Ver inventario</a>
        </article>

        <article class="{{ $metricas['por_vencer'] > 0 ? 'alerta-ambar' : '' }}">
            <small>Próximos a vencer (30 d)</small>
            <h2 style="margin: 0.25rem 0;">{{ $metricas['por_vencer'] }}</h2>
            <a href="{{ route('inventarios.index', ['alerta' => 'por_vencer']) }}">Revisar lotes</a>
        </article>

        <article class="{{ $metricas['vencidos'] > 0 ? 'alerta-roja' : '' }}">
            <small>Lotes vencidos</small>
            <h2 style="margin: 0.25rem 0;">{{ $metricas['vencidos'] }}</h2>
            <a href="{{ route('inventarios.index', ['alerta' => 'vencidos']) }}">Gestionar bajas</a>
        </article>

        <article class="{{ $metricas['stock_critico'] > 0 ? 'alerta-ambar' : '' }}">
            <small>Stock crítico (&lt; {{ \App\Models\Inventario::STOCK_MINIMO_ALERTA }} u.)</small>
            <h2 style="margin: 0.25rem 0;">{{ $metricas['stock_critico'] }}</h2>
            <a href="{{ route('inventarios.index', ['alerta' => 'critico']) }}">Ver stock bajo</a>
        </article>

        <article>
            <small>Dispensaciones hoy</small>
            <h2 style="margin: 0.25rem 0;">{{ $metricas['dispensaciones_hoy'] }}</h2>
            <small>Valorizado: <strong>S/ {{ number_format($metricas['total_hoy'], 2) }}</strong></small>
        </article>
    </div>

    <div class="grid">
        <article>
            <header style="display: flex; justify-content: space-between; align-items: center;">
                <strong>Atención prioritaria por vencimiento</strong>
                <a href="{{ route('semaforo.index') }}"><small>Ver semáforo</small></a>
            </header>

            @if ($lotesAlerta->isEmpty())
                <p><small>No hay lotes vencidos ni próximos a vencer en los próximos 30 días.</small></p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Lote</th>
                            <th>Medicamento</th>
                            <th>Vence</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lotesAlerta as $lote)
                            <tr>
                                <td>
                                    <a href="{{ route('inventarios.show', $lote) }}">
                                        <code>{{ $lote->lote }}</code>
                                    </a>
                                </td>
                                <td>
                                    {{ $lote->medicamento->nombre_generico }}
                                    <br><small>{{ $lote->medicamento->concentracion }}</small>
                                </td>
                                <td>{{ $lote->fecha_vencimiento->format('d/m/Y') }}</td>
                                <td>{{ $lote->stock }} u.</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </article>

        <article>
            <header style="display: flex; justify-content: space-between; align-items: center;">
                <strong>Últimas dispensaciones</strong>
                <a href="{{ route('dispensaciones.index') }}"><small>Ver todas</small></a>
            </header>

            @if ($ultimasDispensaciones->isEmpty())
                <p><small>Aún no se registran dispensaciones.</small></p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Paciente</th>
                            <th>Total</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ultimasDispensaciones as $disp)
                            <tr>
                                <td>
                                    <a href="{{ route('dispensaciones.show', $disp) }}">
                                        <code>{{ $disp->codigo }}</code>
                                    </a>
                                </td>
                                <td>
                                    {{ $disp->paciente_nombre }}
                                    <br><small>Doc: {{ $disp->paciente_dni }}</small>
                                </td>
                                <td>S/ {{ number_format((float) $disp->total, 2) }}</td>
                                <td>{{ $disp->created_at->format('d/m H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </article>
    </div>
@endsection