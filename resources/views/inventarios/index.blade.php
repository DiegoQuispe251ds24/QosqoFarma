@extends('layouts.app')

@section('titulo', 'Inventarios')

@section('contenido')
    <h1>Control de Inventario y Lotes</h1>

    <form method="GET" action="{{ route('inventarios.index') }}" class="grid">
        @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
            <label>Establecimiento
                <select name="establecimiento">
                    <option value="">Todos</option>
                    @foreach ($establecimientos as $est)
                        <option value="{{ $est->id }}"
                            @selected(request('establecimiento') == $est->id)>
                            {{ $est->nombre }}
                        </option>
                    @endforeach
                </select>
            </label>
        @endif

        <label>Estado
            <select name="estado">
                <option value="">Todos</option>
                @foreach (\App\Models\Inventario::ESTADOS as $e)
                    <option value="{{ $e }}" @selected(request('estado') === $e)>
                        {{ ucfirst(str_replace('_', ' ', $e)) }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>Lote o medicamento
            <input type="search" name="buscar" placeholder="N° lote o nombre genérico"
                   value="{{ request('buscar') }}">
        </label>

        <button type="submit">Filtrar</button>
    </form>

    <div class="acciones">
        <a href="{{ route('inventarios.index', ['alerta' => 'por_vencer']) }}">Próximos a vencer (30 d)</a>
        <a href="{{ route('inventarios.index', ['alerta' => 'critico']) }}">Stock crítico (&lt; 20)</a>
        <a href="{{ route('inventarios.index') }}">Quitar filtros</a>
        @if (auth()->user()->tieneRol('ADMIN_CENTRAL', 'QF'))
            <a href="{{ route('inventarios.create') }}" role="button">+ Registrar lote</a>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Lote</th>
                <th>Medicamento</th>
                <th>Establecimiento</th>
                <th>Vencimiento</th>
                <th>Stock</th>
                <th>P. Unit.</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse ($inventarios as $inv)
            <tr>
                <td><code>{{ $inv->lote }}</code></td>
                <td>
                    <strong>{{ $inv->medicamento->nombre_generico }}</strong> {{ $inv->medicamento->concentracion }}
                    <br><small>{{ $inv->medicamento->forma_farmaceutica }}</small>
                </td>
                <td>{{ $inv->establecimiento->nombre }}</td>
                <td>{{ $inv->fecha_vencimiento->format('d/m/Y') }}</td>
                <td>{{ $inv->stock }} unid.</td>
                <td>S/ {{ number_format((float) $inv->precio_unitario, 2) }}</td>
                <td><x-estado-inventario :estado="$inv->estado" /></td>
                <td><a href="{{ route('inventarios.show', $inv) }}">Ver</a></td>
            </tr>
        @empty
            <tr><td colspan="8">No hay lotes registrados con esos filtros.</td></tr>
        @endforelse
        </tbody>
    </table>

    @if ($inventarios->hasPages())
        <nav aria-label="Paginación">
            <ul>
                <li>
                    @if ($inventarios->onFirstPage())
                        <span>&laquo; Anterior</span>
                    @else
                        <a href="{{ $inventarios->previousPageUrl() }}">&laquo; Anterior</a>
                    @endif
                </li>
            </ul>
            <ul>
                <li>Página {{ $inventarios->currentPage() }} de {{ $inventarios->lastPage() }}</li>
            </ul>
            <ul>
                <li>
                    @if ($inventarios->hasMorePages())
                        <a href="{{ $inventarios->nextPageUrl() }}">Siguiente &raquo;</a>
                    @else
                        <span>Siguiente &raquo;</span>
                    @endif
                </li>
            </ul>
        </nav>
    @endif
@endsection