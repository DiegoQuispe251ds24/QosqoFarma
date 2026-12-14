@extends('layouts.app')

@section('titulo', 'Lote ' . $inventario->lote)

@section('contenido')
    <h1>
        Lote <code>{{ $inventario->lote }}</code>
        <x-estado-inventario :estado="$inventario->estado" />
    </h1>

    @if (! $inventario->esEditable())
        <p><small>Este lote se encuentra en estado terminal (<strong>{{ ucfirst($inventario->estado) }}</strong>) y no admite modificaciones ni cambios de estado (RN06).</small></p>
    @endif

    <article>
        <div class="grid">
            <div>
                <strong>Medicamento</strong>
                <p>
                    {{ $inventario->medicamento->nombre_generico }} · {{ $inventario->medicamento->concentracion }}
                    @if ($inventario->medicamento->forma_farmaceutica)
                        <br><small>{{ $inventario->medicamento->forma_farmaceutica }}</small>
                    @endif
                </p>
            </div>

            <div>
                <strong>Establecimiento (IPRESS)</strong>
                <p>
                    {{ $inventario->establecimiento->nombre }}
                    <br><small>Código RENAES: {{ $inventario->establecimiento->codigo }}</small>
                </p>
            </div>
        </div>

        <div class="grid">
            <div>
                <strong>Fecha de vencimiento</strong>
                @php $dias = $inventario->diasParaVencer(); @endphp
                <p>
                    {{ $inventario->fecha_vencimiento->format('d/m/Y') }}
                    <br>
                    <small>
                        @if ($dias < 0)
                            Vencido hace {{ abs($dias) }} día(s)
                        @elseif ($dias === 0)
                            Vence hoy
                        @else
                            Vence en {{ $dias }} día(s)
                        @endif
                    </small>
                </p>
            </div>

            <div>
                <strong>Stock actual</strong>
                <p>{{ $inventario->stock }} unidades</p>
            </div>

            <div>
                <strong>Precio unitario</strong>
                <p>S/ {{ number_format((float) $inventario->precio_unitario, 2) }}</p>
            </div>
        </div>
    </article>

    @can('cambiarEstado', $inventario)
        <article>
            <header><strong>Cambiar estado del lote (RN05)</strong></header>
            <form method="POST" action="{{ route('inventarios.estado', $inventario) }}" class="grid">
                @csrf
                @method('PATCH')
                <label>Nuevo estado permitido
                    <select name="estado" @error('estado') aria-invalid="true" @enderror>
                        @foreach ($inventario->transicionesPermitidas() as $destino)
                            <option value="{{ $destino }}">
                                {{ ucfirst(str_replace('_', ' ', $destino)) }}
                            </option>
                        @endforeach
                    </select>
                    @error('estado') <small>{{ $message }}</small> @enderror
                </label>
                <button type="submit">Aplicar estado</button>
            </form>
        </article>
    @endcan

    <div class="acciones">
        @can('update', $inventario)
            <a href="{{ route('inventarios.edit', $inventario) }}" role="button">Editar lote</a>
        @endcan
        <a href="{{ route('inventarios.index') }}">Volver al listado</a>
    </div>
@endsection