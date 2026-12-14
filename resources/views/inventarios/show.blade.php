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
        <article>
        <header><strong>Historial de movimientos de este lote ({{ $movimientos->count() }})</strong></header>
        @if ($movimientos->isEmpty())
            <p><small>Aún no hay movimientos registrados para este lote.</small></p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Fecha y hora</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Stock</th>
                        <th>Responsable / Detalle</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($movimientos as $mov)
                        @php $esEntrada = in_array($mov->tipo, ['entrada', 'ajuste_positivo']); @endphp
                        <tr>
                            <td>{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $mov->etiquetaTipo() }}</td>
                            <td><strong>{{ $esEntrada ? '+' : '-' }}{{ $mov->cantidad }}</strong></td>
                            <td>{{ $mov->stock_anterior }} → <strong>{{ $mov->stock_nuevo }}</strong></td>
                            <td>
                                {{ $mov->usuario->name }}
                                @if ($mov->dispensacion)
                                    · <code>{{ $mov->dispensacion->codigo }}</code>
                                @elseif ($mov->motivo)
                                    · <small>{{ $mov->motivo }}</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </article>
        <a href="{{ route('inventarios.index') }}">Volver al listado</a>
    </div>
@endsection