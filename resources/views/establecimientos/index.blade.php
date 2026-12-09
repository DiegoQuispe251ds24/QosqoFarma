@extends('layouts.app')

@section('titulo', 'Establecimientos')

@section('contenido')
    <hgroup>
        <h1>Establecimientos de Salud (IPRESS)</h1>
        <p>{{ $establecimientos->total() }} establecimientos encontrados</p>
    </hgroup>

    <form method="GET" action="{{ route('establecimientos.index') }}">
        <div class="grid">
            <input type="search" name="buscar" value="{{ $buscar }}"
                   placeholder="Nombre o código RENAES">
            <select name="nivel_atencion">
                <option value="">Todos los niveles</option>
                @foreach (\App\Models\Establecimiento::NIVELES_ATENCION as $niv)
                    <option value="{{ $niv }}" @selected($nivel === $niv)>
                        Nivel {{ $niv }}
                    </option>
                @endforeach
            </select>
            <select name="estado">
                <option value="activos" @selected($estado === 'activos')>Activos</option>
                <option value="inactivos" @selected($estado === 'inactivos')>Inactivos</option>
                <option value="todos" @selected($estado === 'todos')>Todos</option>
            </select>
            <button type="submit">Filtrar</button>
        </div>
    </form>

    <p>
        <a href="{{ route('establecimientos.create') }}" role="button">+ Registrar establecimiento</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Establecimiento</th>
                <th>Distrito</th>
                <th>Nivel</th>
                <th>Lotes</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($establecimientos as $est)
                <tr>
                    <td><code>{{ $est->codigo }}</code></td>
                    <td>{{ $est->nombre }}</td>
                    <td>{{ $est->distrito?->nombre ?? '—' }}</td>
                    <td>{{ $est->nivel_atencion }}</td>
                    <td>{{ $est->inventarios_count }}</td>
                    <td><x-estado :activo="$est->activo" /></td>
                    <td>
                        <a href="{{ route('establecimientos.show', $est) }}">Ver</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No se encontraron establecimientos.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if ($establecimientos->hasPages())
        <nav aria-label="Paginación">
            <ul>
                <li>
                    @if ($establecimientos->onFirstPage())
                        <span>{!! __('pagination.previous') !!}</span>
                    @else
                        <a href="{{ $establecimientos->previousPageUrl() }}">{!! __('pagination.previous') !!}</a>
                    @endif
                </li>
            </ul>
            <ul>
                <li>Página {{ $establecimientos->currentPage() }} de {{ $establecimientos->lastPage() }}</li>
            </ul>
            <ul>
                <li>
                    @if ($establecimientos->hasMorePages())
                        <a href="{{ $establecimientos->nextPageUrl() }}">{!! __('pagination.next') !!}</a>
                    @else
                        <span>{!! __('pagination.next') !!}</span>
                    @endif
                </li>
            </ul>
        </nav>
    @endif
@endsection