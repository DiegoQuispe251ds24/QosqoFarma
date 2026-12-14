@extends('layouts.app')

@section('titulo', 'Historial de movimientos')

@section('contenido')
    <h1>Historial de movimientos de inventario</h1>
    <p>Registro cronológico de entradas, salidas por dispensación, ajustes y bajas por lote.</p>

    <form method="GET" action="{{ route('kardex.index') }}">
        <div class="grid">
            <label>Buscar (lote, medicamento o código disp.)
                <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Ej. LOT-01, Paracetamol, DISP-...">
            </label>

            <label>Tipo de movimiento
                <select name="tipo">
                    <option value="">Todos los tipos</option>
                    @foreach ($tipos as $clave => $etiqueta)
                        <option value="{{ $clave }}" @selected(request('tipo') === $clave)>
                            {{ $etiqueta }}
                        </option>
                    @endforeach
                </select>
            </label>

            @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
                <label>Establecimiento (IPRESS)
                    <select name="establecimiento">
                        <option value="">Todos</option>
                        @foreach ($establecimientos as $est)
                            <option value="{{ $est->id }}" @selected(request('establecimiento') == $est->id)>
                                {{ $est->nombre }}
                            </option>
                        @endforeach
                    </select>
                </label>
            @endif
        </div>

        <div class="grid">
            <label>Medicamento
                <select name="medicamento">
                    <option value="">Todos los medicamentos</option>
                    @foreach ($medicamentos as $med)
                        <option value="{{ $med->id }}" @selected(request('medicamento') == $med->id)>
                            {{ $med->nombre_generico }} · {{ $med->concentracion }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>Desde
                <input type="date" name="desde" value="{{ request('desde') }}">
            </label>

            <label>Hasta
                <input type="date" name="hasta" value="{{ request('hasta') }}">
            </label>

            <div class="acciones" style="align-self: end;">
                <button type="submit">Filtrar</button>
                @if (request()->hasAny(['buscar', 'tipo', 'establecimiento', 'medicamento', 'desde', 'hasta']))
                    <a href="{{ route('kardex.index') }}">Limpiar</a>
                @endif
            </div>
        </div>
    </form>

    @if ($movimientos->isEmpty())
        <article>
            <p>No se encontraron movimientos con los filtros seleccionados.</p>
        </article>
    @else
        <table>
            <thead>
                <tr>
                    <th>Fecha y hora</th>
                    <th>Tipo</th>
                    <th>Medicamento</th>
                    <th>Lote</th>
                    @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
                        <th>Establecimiento</th>
                    @endif
                    <th>Cant.</th>
                    <th>Stock (Ant. → Nuevo)</th>
                    <th>Responsable / Detalle</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($movimientos as $mov)
                    @php
                        $esEntrada = in_array($mov->tipo, ['entrada', 'ajuste_positivo']);
                    @endphp
                    <tr>
                        <td>{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $mov->etiquetaTipo() }}</td>
                        <td>{{ $mov->medicamento->nombre_generico }} · {{ $mov->medicamento->concentracion }}</td>
                        <td>
                            <a href="{{ route('inventarios.show', $mov->inventario_id) }}">
                                <code>{{ $mov->inventario->lote }}</code>
                            </a>
                        </td>
                        @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
                            <td>{{ $mov->establecimiento->nombre }}</td>
                        @endif
                        <td>
                            <strong>{{ $esEntrada ? '+' : '-' }}{{ $mov->cantidad }}</strong>
                        </td>
                        <td>{{ $mov->stock_anterior }} → <strong>{{ $mov->stock_nuevo }}</strong></td>
                        <td>
                            {{ $mov->usuario->name }}
                            @if ($mov->dispensacion)
                                <br><small>Dispensación: <code>{{ $mov->dispensacion->codigo }}</code></small>
                            @elseif ($mov->motivo)
                                <br><small>{{ $mov->motivo }}</small>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $movimientos->links() }}
    @endif
@endsection