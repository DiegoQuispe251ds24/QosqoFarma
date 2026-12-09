<div class="grid">
    <label>Código RENAES
        <input name="codigo" maxlength="15"
               value="{{ old('codigo', $establecimiento->codigo) }}"
               placeholder="Ej. 00002345"
               @error('codigo') aria-invalid="true" @enderror>
        @error('codigo') <small>{{ $message }}</small> @enderror
    </label>

    <label>Nivel de atención
        <select name="nivel_atencion" @error('nivel_atencion') aria-invalid="true" @enderror>
            <option value="">Seleccione…</option>
            @foreach (\App\Models\Establecimiento::NIVELES_ATENCION as $niv)
                <option value="{{ $niv }}"
                    @selected(old('nivel_atencion', $establecimiento->nivel_atencion) === $niv)>
                    Nivel {{ $niv }}
                </option>
            @endforeach
        </select>
        @error('nivel_atencion') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Nombre del establecimiento
        <input name="nombre" maxlength="150"
               value="{{ old('nombre', $establecimiento->nombre) }}"
               placeholder="Ej. C.S. Túpac Amaru"
               @error('nombre') aria-invalid="true" @enderror>
        @error('nombre') <small>{{ $message }}</small> @enderror
    </label>

    <label>Distrito (Cusco)
        <select name="distrito_id" @error('distrito_id') aria-invalid="true" @enderror>
            <option value="">Seleccione un distrito…</option>
            @foreach ($distritos as $distrito)
                <option value="{{ $distrito->id }}"
                    @selected(old('distrito_id', $establecimiento->distrito_id) == $distrito->id)>
                    {{ $distrito->nombre }} ({{ $distrito->codigo }})
                </option>
            @endforeach
        </select>
        @error('distrito_id') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Latitud (opcional)
        <input name="lat"
               value="{{ old('lat', $establecimiento->lat) }}"
               placeholder="Ej. -13.5319500"
               @error('lat') aria-invalid="true" @enderror>
        @error('lat') <small>{{ $message }}</small> @enderror
    </label>

    <label>Longitud (opcional)
        <input name="lng"
               value="{{ old('lng', $establecimiento->lng) }}"
               placeholder="Ej. -71.9674600"
               @error('lng') aria-invalid="true" @enderror>
        @error('lng') <small>{{ $message }}</small> @enderror
    </label>
</div>