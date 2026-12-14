@extends('layouts.app')

@section('titulo', 'Editar lote ' . $inventario->lote)

@section('contenido')
    <h1>Editar lote <code>{{ $inventario->lote }}</code></h1>

    <form method="POST" action="{{ route('inventarios.update', $inventario) }}" novalidate>
        @csrf
        @method('PUT')
        @include('inventarios._form')
        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('inventarios.show', $inventario) }}">Cancelar</a>
        </div>
    </form>
@endsection