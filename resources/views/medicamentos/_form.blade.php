<div class="grid">
    <label>Código DIGEMID
        <input name="codigo_digemid" maxlength="20"
               value="{{ old('codigo_digemid', $medicamento->codigo_digemid) }}"
               placeholder="Ej. DIG-900101"
               @error('codigo_digemid') aria-invalid="true" @enderror>
        @error('codigo_digemid') <small>{{ $message }}</small> @enderror
    </label>

    <label>Forma farmacéutica
        <select name="forma_farmaceutica" @error('forma_farmaceutica') aria-invalid="true" @enderror>
            <option value="">Seleccione…</option>
            @foreach (['Tableta', 'Cápsula', 'Jarabe', 'Suspensión', 'Crema', 'Inyectable', 'Gotas'] as $forma)
                <option value="{{ $forma }}" @selected(old('forma_farmaceutica', $medicamento->forma_farmaceutica) === $forma)>
                    {{ $forma }}
                </option>
            @endforeach
        </select>
        @error('forma_farmaceutica') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Nombre genérico (DCI)
        <input name="nombre_generico" maxlength="120"
               value="{{ old('nombre_generico', $medicamento->nombre_generico) }}"
               placeholder="Ej. Amoxicilina"
               @error('nombre_generico') aria-invalid="true" @enderror>
        @error('nombre_generico') <small>{{ $message }}</small> @enderror
    </label>

    <label>Nombre comercial (opcional)
        <input name="nombre_comercial" maxlength="120"
               value="{{ old('nombre_comercial', $medicamento->nombre_comercial) }}"
               placeholder="Ej. Amoxil"
               @error('nombre_comercial') aria-invalid="true" @enderror>
        @error('nombre_comercial') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Concentración
        <input name="concentracion" maxlength="50"
               value="{{ old('concentracion', $medicamento->concentracion) }}"
               placeholder="Ej. 500 mg"
               @error('concentracion') aria-invalid="true" @enderror>
        @error('concentracion') <small>{{ $message }}</small> @enderror
    </label>

    <label style="display: flex; align-items: center; gap: 0.5rem; margin-top: 1.8rem;">
        <input type="checkbox" name="requiere_receta" value="1"
               @checked(old('requiere_receta', $medicamento->requiere_receta))>
        Requiere receta médica
    </label>
</div>