@extends('layouts.app')

@section('titulo', 'Ficha de medicamento')

@section('contenido')
    <hgroup>
        <h1>{{ $medicamento->nombre_generico }} ({{ $medicamento->concentracion }})</h1>
        <p>Código DIGEMID: <code>{{ $medicamento->codigo_digemid }}</code></p>
    </hgroup>

    <article>
        <p><strong>Nombre comercial:</strong> {{ $medicamento->nombre_comercial ?? '—' }}</p>
        <p><strong>Forma farmacéutica:</strong> {{ $medicamento->forma_farmaceutica }}</p>
        <p><strong>Concentración:</strong> {{ $medicamento->concentracion }}</p>
        <p><strong>Requiere receta médica:</strong> {{ $medicamento->requiere_receta ? 'Sí' : 'No' }}</p>
    </article>

    <h2>Últimos lotes en inventario</h2>
    @forelse ($inventarios as $inv)
        <p>
            <strong>{{ $inv->establecimiento->nombre }}</strong> ·
            Lote <code>{{ $inv->lote }}</code> ·
            Stock: {{ $inv->stock }} unid. ·
            Vence: {{ $inv->fecha_vencimiento->format('d/m/Y') }} ·
            ({{ $inv->estado }})
        </p>
    @empty
        <p>Este medicamento no tiene lotes registrados en ningún establecimiento.</p>
    @endforelse

    <div class="acciones">
        @if (auth()->user()->tieneRol('ADMIN_CENTRAL', 'QF'))
            <a href="{{ route('medicamentos.edit', $medicamento) }}" role="button">Editar</a>
        @endif

        @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
            <form method="POST" action="{{ route('medicamentos.destroy', $medicamento) }}"
                  onsubmit="return confirm('¿Eliminar este medicamento del catálogo?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="secondary">Eliminar</button>
            </form>
        @endif

        <a href="{{ route('medicamentos.index') }}">Volver al listado</a>
    </div>
@endsection