@extends('layouts.app')

@section('titulo', 'Ficha del establecimiento')

@section('contenido')
    <hgroup>
        <h1>{{ $establecimiento->nombre }}</h1>
        <p>Código RENAES: <code>{{ $establecimiento->codigo }}</code> ·
           Nivel {{ $establecimiento->nivel_atencion }} ·
           <x-estado :activo="$establecimiento->activo" /></p>
    </hgroup>

    <article>
        <p><strong>Distrito:</strong> {{ $establecimiento->distrito?->nombre ?? '—' }}</p>
        <p><strong>Coordenadas:</strong>
           @if ($establecimiento->lat && $establecimiento->lng)
               {{ $establecimiento->lat }}, {{ $establecimiento->lng }}
           @else
               No registradas
           @endif
        </p>
    </article>

    <h2>Personal asignado</h2>
    @forelse ($usuarios as $usuario)
        <p>{{ $usuario->name }} ({{ $usuario->email }}) · Rol: <code>{{ $usuario->rol }}</code></p>
    @empty
        <p>Este establecimiento no tiene personal asignado.</p>
    @endforelse

    <h2>Lotes en inventario</h2>
    @forelse ($inventarios as $inv)
        <p>
            <strong>{{ $inv->medicamento->nombre_generico }} ({{ $inv->medicamento->concentracion }})</strong> ·
            Lote <code>{{ $inv->lote }}</code> ·
            Stock: {{ $inv->stock }} unid. ·
            Vence: {{ $inv->fecha_vencimiento->format('d/m/Y') }} ·
            ({{ $inv->estado }})
        </p>
    @empty
        <p>Este establecimiento no tiene lotes registrados en inventario.</p>
    @endforelse

    <div class="acciones">
        <a href="{{ route('establecimientos.edit', $establecimiento) }}" role="button">Editar</a>
        <form method="POST" action="{{ route('establecimientos.estado', $establecimiento) }}"
              onsubmit="return confirm('¿Cambiar el estado de este establecimiento?')">
            @csrf
            @method('PATCH')
            <button type="submit" class="secondary">
                {{ $establecimiento->activo ? 'Desactivar' : 'Activar' }}
            </button>
        </form>
        <a href="{{ route('establecimientos.index') }}">Volver al listado</a>
    </div>
@endsection