@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <hgroup>
        <h1>QosqoFarma</h1>
        <p>Sistema de gestión de medicamentos e inventarios de la red de establecimientos de Cusco.</p>
    </hgroup>

    <article>
        <h2>Módulos disponibles</h2>
        <p>Accede al catálogo PNUME / DIGEMID para consultar, registrar, editar o eliminar medicamentos.</p>
        <a href="{{ route('medicamentos.index') }}" role="button">Ir a Medicamentos</a>
    </article>
@endsection