<div class="grid">
    <label>Establecimiento (IPRESS)
        @if (auth()->user()->tieneRol('QF'))
            <input type="text"
                   value="{{ auth()->user()->establecimiento?->nombre ?? 'Sin establecimiento asignado' }}"
                   disabled>
            <input type="hidden" name="establecimiento_id"
                   value="{{ auth()->user()->establecimiento_id }}">
        @else
            <select name="establecimiento_id"
                    @error('establecimiento_id') aria-invalid="true" @enderror>
                <option value="">Selecciona un establecimiento activo…</option>
                @foreach ($establecimientos as $est)
                    <option value="{{ $est->id }}"
                        @selected(old('establecimiento_id', $inventario->establecimiento_id) == $est->id)>
                        {{ $est->nombre }} ({{ $est->codigo }})
                    </option>
                @endforeach
            </select>
        @endif
        @error('establecimiento_id') <small>{{ $message }}</small> @enderror
    </label>

    <label>Medicamento
        <select name="medicamento_id"
                @error('medicamento_id') aria-invalid="true" @enderror>
            <option value="">Selecciona un medicamento…</option>
            @foreach ($medicamentos as $med)
                <option value="{{ $med->id }}"
                    @selected(old('medicamento_id', $inventario->medicamento_id) == $med->id)>
                    {{ $med->nombre_generico }} · {{ $med->concentracion }}
                    @if ($med->forma_farmaceutica) ({{ $med->forma_farmaceutica }}) @endif
                </option>
            @endforeach
        </select>
        @error('medicamento_id') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Código de Lote
        <input name="lote" maxlength="30"
               value="{{ old('lote', $inventario->lote) }}"
               placeholder="Ej. LOT-2026-A01"
               @error('lote') aria-invalid="true" @enderror>
        @error('lote') <small>{{ $message }}</small> @enderror
    </label>

    <label>Fecha de vencimiento
        <input type="date" name="fecha_vencimiento"
               value="{{ old('fecha_vencimiento', $inventario->fecha_vencimiento?->toDateString()) }}"
               @error('fecha_vencimiento') aria-invalid="true" @enderror>
        @error('fecha_vencimiento') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Stock (unidades)
        <input type="number" name="stock" min="1" step="1"
               value="{{ old('stock', $inventario->stock) }}"
               placeholder="Ej. 150"
               @error('stock') aria-invalid="true" @enderror>
        @error('stock') <small>{{ $message }}</small> @enderror
    </label>

    <label>Precio unitario (S/)
        <input type="number" name="precio_unitario" min="0.01" step="0.01"
               value="{{ old('precio_unitario', $inventario->precio_unitario) }}"
               placeholder="Ej. 1.50"
               @error('precio_unitario') aria-invalid="true" @enderror>
        @error('precio_unitario') <small>{{ $message }}</small> @enderror
    </label>
</div>