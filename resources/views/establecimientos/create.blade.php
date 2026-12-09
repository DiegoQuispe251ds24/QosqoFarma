@extends('layouts.app')

@section('titulo', 'Registrar establecimiento')

@section('contenido')
    <h1>Registrar establecimiento</h1>

    <form method="POST" action="{{ route('establecimientos.store') }}" novalidate>
        @csrf
        @include('establecimientos._form')

        <div class="acciones">
            <button type="submit">Guardar</button>
            <a href="{{ route('establecimientos.index') }}">Cancelar</a>
        </div>
    </form>
@endsection