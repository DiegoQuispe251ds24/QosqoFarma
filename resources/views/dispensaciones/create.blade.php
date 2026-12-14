@extends('layouts.app')

@section('titulo', 'Nueva dispensación')

@section('contenido')
    <h1>Registrar dispensación de medicamentos</h1>
    <p>El descuento de inventario se aplica automáticamente por <strong>FEFO</strong> (primero los lotes vigentes más próximos a vencer).</p>

    @if ($errors->any())
        <article style="border-left: 5px solid #b3261e;">
            <strong>Corrige los siguientes errores antes de registrar:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </article>
    @endif

    @php
        $catalogoMeds = $medicamentos->map(fn ($m) => [
            'id'    => $m->id,
            'texto' => "{$m->nombre_generico} · {$m->concentracion} ({$m->forma_farmaceutica})",
        ])->values();
    @endphp

    <form method="POST"
          action="{{ route('dispensaciones.store') }}"
          id="form-dispensacion"
          data-stock="{{ json_encode($stockDisponible) }}"
          data-medicamentos="{{ json_encode($catalogoMeds) }}">
        @csrf

        <article>
            <header><strong>1. Datos del establecimiento y paciente</strong></header>

            <div class="grid">
                @if (auth()->user()->tieneRol('ADMIN_CENTRAL'))
                    <label>Establecimiento (IPRESS) *
                        <select name="establecimiento_id" id="establecimiento_id" required>
                            <option value="">Selecciona un establecimiento...</option>
                            @foreach ($establecimientos as $est)
                                <option value="{{ $est->id }}" @selected(old('establecimiento_id') == $est->id)>
                                    {{ $est->nombre }} ({{ $est->codigo }})
                                </option>
                            @endforeach
                        </select>
                    </label>
                @else
                    @php $estAsignado = $establecimientos->first(); @endphp
                    <label>Establecimiento (IPRESS)
                        <input type="text" value="{{ $estAsignado ? "{$estAsignado->nombre} ({$estAsignado->codigo})" : 'Sin establecimiento activo' }}" disabled>
                        <input type="hidden" id="establecimiento_id" value="{{ $estAsignado?->id }}">
                    </label>
                @endif

                <label>DNI / Documento del paciente *
                    <input type="text" name="paciente_dni" value="{{ old('paciente_dni') }}" maxlength="15" placeholder="Ej. 45891234" required>
                </label>
            </div>

            <div class="grid">
                <label>Apellidos y nombres del paciente *
                    <input type="text" name="paciente_nombre" value="{{ old('paciente_nombre') }}" maxlength="150" placeholder="Ej. Quispe Mamani, Juan Carlos" required>
                </label>

                <label>Observaciones / N.° de receta (opcional)
                    <input type="text" name="observaciones" value="{{ old('observaciones') }}" maxlength="255" placeholder="Ej. Receta externa #1042">
                </label>
            </div>
        </article>

        <article>
            <header style="display: flex; justify-content: space-between; align-items: center;">
                <strong>2. Medicamentos a dispensar</strong>
                <button type="button" id="btn-agregar-fila" class="outline">+ Agregar medicamento</button>
            </header>

            @php
                $itemsIniciales = old('items', [
                    ['medicamento_id' => '', 'cantidad' => 1],
                ]);
            @endphp

            <table>
                <thead>
                    <tr>
                        <th style="width: 52%;">Medicamento disponible *</th>
                        <th style="width: 18%;">Stock vigente</th>
                        <th style="width: 18%;">Cantidad *</th>
                        <th style="width: 12%;"></th>
                    </tr>
                </thead>
                <tbody id="tabla-items">
                    @foreach ($itemsIniciales as $idx => $item)
                        <tr class="fila-item">
                            <td>
                                <select name="items[{{ $idx }}][medicamento_id]"
                                        class="select-medicamento"
                                        data-selected="{{ $item['medicamento_id'] ?? '' }}"
                                        required>
                                    <option value="">Selecciona medicamento...</option>
                                </select>
                                @error("items.$idx.medicamento_id")
                                    <small style="color: #b3261e;">{{ $message }}</small>
                                @enderror
                            </td>
                            <td class="celda-stock">
                                <small>—</small>
                            </td>
                            <td>
                                <input type="number" name="items[{{ $idx }}][cantidad]" class="input-cantidad" value="{{ $item['cantidad'] ?? 1 }}" min="1" max="10000" required>
                                @error("items.$idx.cantidad")
                                    <small style="color: #b3261e;">{{ $message }}</small>
                                @enderror
                            </td>
                            <td>
                                <button type="button" class="btn-quitar outline secondary">Quitar</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </article>

        <div class="acciones">
            <button type="submit">Registrar dispensación</button>
            <a href="{{ route('dispensaciones.index') }}">Cancelar</a>
        </div>
    </form>

    <template id="plantilla-fila">
        <tr class="fila-item">
            <td>
                <select class="select-medicamento" required>
                    <option value="">Selecciona medicamento...</option>
                </select>
            </td>
            <td class="celda-stock">
                <small>—</small>
            </td>
            <td>
                <input type="number" class="input-cantidad" value="1" min="1" max="10000" required>
            </td>
            <td>
                <button type="button" class="btn-quitar outline secondary">Quitar</button>
            </td>
        </tr>
    </template>

    <script>
        (function () {
            const formDisp = document.getElementById('form-dispensacion');
            const stockPorEstablecimiento = JSON.parse(formDisp.dataset.stock || '{}');
            const catalogoMedicamentos = JSON.parse(formDisp.dataset.medicamentos || '[]');
            const selectEst = document.getElementById('establecimiento_id');
            const tbody = document.getElementById('tabla-items');
            const btnAgregar = document.getElementById('btn-agregar-fila');
            const plantilla = document.getElementById('plantilla-fila');

            function reindexarFilas() {
                const filas = tbody.querySelectorAll('.fila-item');
                filas.forEach((fila, idx) => {
                    fila.querySelector('.select-medicamento').name = `items[${idx}][medicamento_id]`;
                    fila.querySelector('.input-cantidad').name = `items[${idx}][cantidad]`;
                    fila.querySelector('.btn-quitar').disabled = filas.length === 1;
                });
            }

            function actualizarStockFila(fila) {
                const estId = selectEst ? selectEst.value : '';
                const medId = fila.querySelector('.select-medicamento').value;
                const celda = fila.querySelector('.celda-stock');

                if (!estId || !medId) {
                    celda.innerHTML = '<small>—</small>';
                    return;
                }

                const stock = (stockPorEstablecimiento[estId] && stockPorEstablecimiento[estId][medId])
                    ? Number(stockPorEstablecimiento[estId][medId])
                    : 0;

                celda.innerHTML = stock > 0
                    ? `<strong>${stock}</strong> u.`
                    : '<small style="color: #b3261e;">0 u.</small>';
            }

            function sincronizarOpcionesFila(fila) {
                const estId = selectEst ? selectEst.value : '';
                const selectMed = fila.querySelector('.select-medicamento');
                const valorPrevio = selectMed.dataset.selected || selectMed.value;
                delete selectMed.dataset.selected;

                const stockEst = estId ? (stockPorEstablecimiento[estId] || {}) : {};
                const disponibles = catalogoMedicamentos.filter(m => Number(stockEst[m.id] || 0) > 0);

                selectMed.innerHTML = '';

                const opcionDefault = document.createElement('option');
                opcionDefault.value = '';
                if (!estId) {
                    opcionDefault.textContent = 'Selecciona primero un establecimiento...';
                } else if (disponibles.length === 0) {
                    opcionDefault.textContent = 'Sin medicamentos con stock disponible';
                } else {
                    opcionDefault.textContent = 'Selecciona medicamento...';
                }
                selectMed.appendChild(opcionDefault);

                disponibles.forEach(med => {
                    const opt = document.createElement('option');
                    opt.value = med.id;
                    opt.textContent = `${med.texto} (${stockEst[med.id]} u.)`;
                    if (String(med.id) === String(valorPrevio)) {
                        opt.selected = true;
                    }
                    selectMed.appendChild(opt);
                });

                actualizarStockFila(fila);
            }

            function sincronizarTodasLasFilas() {
                tbody.querySelectorAll('.fila-item').forEach(sincronizarOpcionesFila);
            }

            btnAgregar.addEventListener('click', () => {
                const clon = plantilla.content.cloneNode(true);
                tbody.appendChild(clon);
                reindexarFilas();
                sincronizarOpcionesFila(tbody.lastElementChild);
            });

            tbody.addEventListener('click', (e) => {
                if (e.target.classList.contains('btn-quitar')) {
                    if (tbody.querySelectorAll('.fila-item').length > 1) {
                        e.target.closest('.fila-item').remove();
                        reindexarFilas();
                    }
                }
            });

            tbody.addEventListener('change', (e) => {
                if (e.target.classList.contains('select-medicamento')) {
                    actualizarStockFila(e.target.closest('.fila-item'));
                }
            });

            if (selectEst) {
                selectEst.addEventListener('change', sincronizarTodasLasFilas);
            }

            reindexarFilas();
            sincronizarTodasLasFilas();
        })();
    </script>
@endsection