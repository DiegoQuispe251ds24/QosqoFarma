@extends('layouts.app')

@section('titulo', 'Semáforo de inventarios')

@section('contenido')
    <h1>Semáforo de vencimientos y stock crítico</h1>
    <p>Monitoreo preventivo de lotes vencidos, próximos a vencer (30 días) y existencias mínimas (RF15, RF16).</p>

    @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
        <form method="GET" action="{{ route('semaforo.index') }}" class="grid">
            <label>Establecimiento (IPRESS)
                <select name="establecimiento">
                    <option value="">Todos los establecimientos</option>
                    @foreach ($establecimientos as $est)
                        <option value="{{ $est->id }}" @selected(request('establecimiento') == $est->id)>
                            {{ $est->nombre }} ({{ $est->codigo }})
                        </option>
                    @endforeach
                </select>
            </label>
            <div class="acciones" style="align-self: end;">
                <button type="submit">Filtrar</button>
                @if (request()->filled('establecimiento'))
                    <a href="{{ route('semaforo.index') }}">Limpiar</a>
                @endif
            </div>
        </form>
    @endif

    <div class="grid">
        <article class="sem-rojo">
            <strong>Vencidos</strong>
            <h2>{{ $vencidos->count() }}</h2>
            <small>Lotes con fecha expirada</small>
        </article>

        <article class="sem-ambar">
            <strong>Por vencer (≤ 30 días)</strong>
            <h2>{{ $porVencer->count() }}</h2>
            <small>Lotes activos próximos a expirar</small>
        </article>

        <article class="sem-critico">
            <strong>Stock crítico (&lt; {{ \App\Models\Inventario::STOCK_MINIMO_ALERTA }} u.)</strong>
            <h2>{{ $stockCritico->count() }}</h2>
            <small>Lotes activos bajo el mínimo</small>
        </article>

        <article class="sem-verde">
            <strong>Vigentes (&gt; 30 días)</strong>
            <h2>{{ $vigentesCount }}</h2>
            <small>Lotes activos en rango seguro</small>
        </article>
    </div>

    <article class="sem-rojo">
        <header><strong>Lotes vencidos ({{ $vencidos->count() }})</strong></header>
        @if ($vencidos->isEmpty())
            <p><small>No hay lotes vencidos pendientes de atención.</small></p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Lote</th>
                        <th>Medicamento</th>
                        @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
                            <th>Establecimiento</th>
                        @endif
                        <th>Vencimiento</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vencidos as $item)
                        <tr>
                            <td><code>{{ $item->lote }}</code></td>
                            <td>{{ $item->medicamento->nombre_generico }} · {{ $item->medicamento->concentracion }}</td>
                            @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
                                <td>{{ $item->establecimiento->nombre }}</td>
                            @endif
                            <td>
                                {{ $item->fecha_vencimiento->format('d/m/Y') }}
                                <br><small>Hace {{ abs($item->diasParaVencer()) }} día(s)</small>
                            </td>
                            <td>{{ $item->stock }}</td>
                            <td><x-estado-inventario :estado="$item->estado" /></td>
                            <td><a href="{{ route('inventarios.show', $item) }}">Ver</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </article>

    <article class="sem-ambar">
        <header><strong>Lotes por vencer en los próximos 30 días ({{ $porVencer->count() }})</strong></header>
        @if ($porVencer->isEmpty())
            <p><small>No hay lotes activos próximos a vencer.</small></p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Lote</th>
                        <th>Medicamento</th>
                        @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
                            <th>Establecimiento</th>
                        @endif
                        <th>Vencimiento</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($porVencer as $item)
                        @php $dias = $item->diasParaVencer(); @endphp
                        <tr>
                            <td><code>{{ $item->lote }}</code></td>
                            <td>{{ $item->medicamento->nombre_generico }} · {{ $item->medicamento->concentracion }}</td>
                            @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
                                <td>{{ $item->establecimiento->nombre }}</td>
                            @endif
                            <td>
                                {{ $item->fecha_vencimiento->format('d/m/Y') }}
                                <br><small>{{ $dias === 0 ? 'Vence hoy' : "En {$dias} día(s)" }}</small>
                            </td>
                            <td>{{ $item->stock }}</td>
                            <td><x-estado-inventario :estado="$item->estado" /></td>
                            <td><a href="{{ route('inventarios.show', $item) }}">Ver</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </article>

    <article class="sem-critico">
        <header><strong>Lotes con stock crítico ({{ $stockCritico->count() }})</strong></header>
        @if ($stockCritico->isEmpty())
            <p><small>No hay lotes activos con stock crítico.</small></p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Lote</th>
                        <th>Medicamento</th>
                        @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
                            <th>Establecimiento</th>
                        @endif
                        <th>Stock</th>
                        <th>Vencimiento</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stockCritico as $item)
                        <tr>
                            <td><code>{{ $item->lote }}</code></td>
                            <td>{{ $item->medicamento->nombre_generico }} · {{ $item->medicamento->concentracion }}</td>
                            @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
                                <td>{{ $item->establecimiento->nombre }}</td>
                            @endif
                            <td><strong>{{ $item->stock }}</strong> u.</td>
                            <td>{{ $item->fecha_vencimiento->format('d/m/Y') }}</td>
                            <td><x-estado-inventario :estado="$item->estado" /></td>
                            <td><a href="{{ route('inventarios.show', $item) }}">Ver</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </article>

    <div class="acciones">
        <a href="{{ route('inventarios.index') }}">Ir al listado de inventarios</a>
    </div>
@endsection