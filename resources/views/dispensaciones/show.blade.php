@extends('layouts.app')

@section('titulo', "Dispensación {$dispensacion->codigo}")

@section('contenido')
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1>Constancia de dispensación</h1>
            <p>Código: <code>{{ $dispensacion->codigo }}</code> · Fecha: <strong>{{ $dispensacion->created_at->format('d/m/Y H:i') }}</strong></p>
        </div>

        @if (auth()->user()->tieneRol('ADMIN_CENTRAL') || auth()->user()->tieneRol('QF'))
            <a href="{{ route('dispensaciones.create') }}" role="button">+ Nueva dispensación</a>
        @endif
    </div>

    <article>
        <header><strong>Datos generales</strong></header>
        <div class="grid">
            <div>
                <small>Establecimiento (IPRESS)</small>
                <p><strong>{{ $dispensacion->establecimiento->nombre }}</strong> ({{ $dispensacion->establecimiento->codigo }})</p>
            </div>
            <div>
                <small>Paciente</small>
                <p><strong>{{ $dispensacion->paciente_nombre }}</strong> · Doc: <code>{{ $dispensacion->paciente_dni }}</code></p>
            </div>
            <div>
                <small>Dispensado por</small>
                <p><strong>{{ $dispensacion->usuario->name }}</strong></p>
            </div>
        </div>

        @if ($dispensacion->observaciones)
            <div>
                <small>Observaciones / Receta</small>
                <p>{{ $dispensacion->observaciones }}</p>
            </div>
        @endif
    </article>

    <article>
        <header><strong>Detalle de medicamentos y lotes asignados (FEFO)</strong></header>

        <table>
            <thead>
                <tr>
                    <th>Medicamento</th>
                    <th>Lote descontado</th>
                    <th>Vencimiento</th>
                    <th>Cantidad</th>
                    <th>Precio unit.</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dispensacion->detalles as $det)
                    <tr>
                        <td>
                            <strong>{{ $det->medicamento->nombre_generico }}</strong>
                            <br><small>{{ $det->medicamento->concentracion }} · {{ $det->medicamento->forma_farmaceutica }}</small>
                        </td>
                        <td>
                            <a href="{{ route('inventarios.show', $det->inventario_id) }}">
                                <code>{{ $det->inventario->lote }}</code>
                            </a>
                        </td>
                        <td>{{ $det->inventario->fecha_vencimiento->format('d/m/Y') }}</td>
                        <td><strong>{{ $det->cantidad }}</strong> u.</td>
                        <td>S/ {{ number_format((float) $det->precio_unitario, 2) }}</td>
                        <td><strong>S/ {{ number_format((float) $det->subtotal, 2) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" style="text-align: right;">Total valorizado:</th>
                    <th><strong>S/ {{ number_format((float) $dispensacion->total, 2) }}</strong></th>
                </tr>
            </tfoot>
        </table>
    </article>

    <div class="acciones">
        <a href="{{ route('dispensaciones.index') }}">Volver al listado</a>
        <a href="{{ route('kardex.index', ['buscar' => $dispensacion->codigo]) }}">Ver en historial de movimientos</a>
    </div>
@endsection