@extends('layouts.app')

@section('titulo', 'Medicamentos')

@section('contenido')
    <hgroup>
        <h1>Catálogo de Medicamentos</h1>
        <p>{{ $medicamentos->total() }} medicamentos registrados</p>
    </hgroup>

    <form method="GET" action="{{ route('medicamentos.index') }}" role="search">
        <input type="search" name="buscar" value="{{ $buscar }}"
               placeholder="Buscar por código DIGEMID, nombre genérico o comercial">
        <button type="submit">Buscar</button>
    </form>

   @if (auth()->user()->tieneRol('ADMIN_CENTRAL', 'QF'))
        <p>
            <a href="{{ route('medicamentos.create') }}" role="button">+ Registrar medicamento</a>
        </p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Código DIGEMID</th>
                <th>Nombre genérico y concentración</th>
                <th>Nombre comercial</th>
                <th>Forma</th>
                <th>Receta</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($medicamentos as $medicamento)
                <tr>
                    <td><code>{{ $medicamento->codigo_digemid }}</code></td>
                    <td>{{ $medicamento->nombre_generico }} ({{ $medicamento->concentracion }})</td>
                    <td>{{ $medicamento->nombre_comercial ?? '—' }}</td>
                    <td>{{ $medicamento->forma_farmaceutica }}</td>
                    <td>{{ $medicamento->requiere_receta ? 'Sí' : 'No' }}</td>
                    <td>
                        <a href="{{ route('medicamentos.show', $medicamento) }}">Ver</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No se encontraron medicamentos.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if ($medicamentos->hasPages())
        <nav aria-label="Paginación">
            <ul>
                <li>
                    @if ($medicamentos->onFirstPage())
                        <span>{!! __('pagination.previous') !!}</span>
                    @else
                        <a href="{{ $medicamentos->previousPageUrl() }}">{!! __('pagination.previous') !!}</a>
                    @endif
                </li>
            </ul>
            <ul>
                <li>Página {{ $medicamentos->currentPage() }} de {{ $medicamentos->lastPage() }}</li>
            </ul>
            <ul>
                <li>
                    @if ($medicamentos->hasMorePages())
                        <a href="{{ $medicamentos->nextPageUrl() }}">{!! __('pagination.next') !!}</a>
                    @else
                        <span>{!! __('pagination.next') !!}</span>
                    @endif
                </li>
            </ul>
        </nav>
    @endif
@endsection