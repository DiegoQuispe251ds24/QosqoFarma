@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
    <h1>Usuarios del sistema</h1>
    <p><a href="{{ route('usuarios.create') }}" role="button">+ Nuevo usuario</a></p>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Establecimiento</th>
                <th>CMP</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @foreach ($usuarios as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->nombreRol() }}</td>
                <td>{{ $u->establecimiento?->nombre ?? 'Sede Central' }}</td>
                <td>{{ $u->cmp_numero ?? '—' }}</td>
                <td class="acciones">
                    <a href="{{ route('usuarios.edit', $u) }}">Editar</a>
                    @unless ($u->is(auth()->user()))
                        <form method="POST"
                              action="{{ route('usuarios.destroy', $u) }}"
                              onsubmit="return confirm('¿Eliminar a este usuario?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="secondary">Eliminar</button>
                        </form>
                    @endunless
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    @if ($usuarios->hasPages())
        <nav aria-label="Paginación">
            <ul>
                <li>
                    @if ($usuarios->onFirstPage())
                        <span>{!! __('pagination.previous') !!}</span>
                    @else
                        <a href="{{ $usuarios->previousPageUrl() }}">{!! __('pagination.previous') !!}</a>
                    @endif
                </li>
            </ul>
            <ul>
                <li>Página {{ $usuarios->currentPage() }} de {{ $usuarios->lastPage() }}</li>
            </ul>
            <ul>
                <li>
                    @if ($usuarios->hasMorePages())
                        <a href="{{ $usuarios->nextPageUrl() }}">{!! __('pagination.next') !!}</a>
                    @else
                        <span>{!! __('pagination.next') !!}</span>
                    @endif
                </li>
            </ul>
        </nav>
    @endif
@endsection