@extends('layouts.app')

@section('titulo', 'Editar establecimiento')

@section('contenido')
    <h1>Editar establecimiento</h1>

    <form method="POST" action="{{ route('establecimientos.update', $establecimiento) }}" novalidate>
        @csrf
        @method('PUT')
        @include('establecimientos._form')

        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('establecimientos.show', $establecimiento) }}">Cancelar</a>
        </div>
    </form>
@endsection