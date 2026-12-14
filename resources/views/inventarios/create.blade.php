@extends('layouts.app')

@section('titulo', 'Registrar lote')

@section('contenido')
    <h1>Registrar lote en inventario</h1>
    <p>Solo los establecimientos activos pueden recibir nuevos lotes (RN04).</p>

    <form method="POST" action="{{ route('inventarios.store') }}" novalidate>
        @csrf
        @include('inventarios._form')
        <div class="acciones">
            <button type="submit">Guardar lote</button>
            <a href="{{ route('inventarios.index') }}">Cancelar</a>
        </div>
    </form>
@endsection