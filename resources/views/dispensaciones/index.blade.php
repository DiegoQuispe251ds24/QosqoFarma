@extends('layouts.app')

@section('titulo', 'Dispensaciones')

@section('contenido')
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1>Dispensación de medicamentos</h1>
            <p>Historial de entregas a pacientes con descuento automático por lote (FEFO).</p>
        </div>

        @if (auth()->user()->tieneRol('ADMIN_CENTRAL') || auth()->user()->tieneRol('QF'))
            <a href="{{ route('dispensaciones.create') }}" role="button">+ Nueva dispensación</a>
        @endif
    </div>

    <form method="GET" action="{{ route('dispensaciones.index') }}">
        <div class="grid">
            <label>Buscar (código, DNI o paciente)
                <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Ej. DISP-, 45891234, Quispe">
            </label>

            @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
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
            @endif

            <label>Desde
                <input type="date" name="desde" value="{{ request('desde') }}">
            </label>

            <label>Hasta
                <input type="date" name="hasta" value="{{ request('hasta') }}">
            </label>

            <div class="acciones" style="align-self: end;">
                <button type="submit">Filtrar</button>
                @if (request()->hasAny(['buscar', 'establecimiento', 'desde', 'hasta']))
                    <a href="{{ route('dispensaciones.index') }}">Limpiar</a>
                @endif
            </div>
        </div>
    </form>

    @if ($dispensaciones->isEmpty())
        <article>
            <p>No se encontraron dispensaciones registradas con los criterios seleccionados.</p>
        </article>
    @else
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Fecha y hora</th>
                    <th>Paciente</th>
                    @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
                        <th>Establecimiento</th>
                    @endif
                    <th>Ítems</th>
                    <th>Total (S/)</th>
                    <th>Responsable</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dispensaciones as $disp)
                    <tr>
                        <td><code>{{ $disp->codigo }}</code></td>
                        <td>{{ $disp->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <strong>{{ $disp->paciente_nombre }}</strong>
                            <br><small>DNI/Doc: {{ $disp->paciente_dni }}</small>
                        </td>
                        @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
                            <td>{{ $disp->establecimiento->nombre }}</td>
                        @endif
                        <td>{{ $disp->detalles_count }}</td>
                        <td><strong>S/ {{ number_format((float) $disp->total, 2) }}</strong></td>
                        <td>{{ $disp->usuario->name }}</td>
                        <td><a href="{{ route('dispensaciones.show', $disp) }}">Ver detalle</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $dispensaciones->links() }}
    @endif
@endsection