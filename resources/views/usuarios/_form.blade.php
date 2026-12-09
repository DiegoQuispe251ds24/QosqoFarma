<div class="grid">
    <label>Nombre completo
        <input name="name" value="{{ old('name', $usuario->name) }}"
               @error('name') aria-invalid="true" @enderror>
        @error('name') <small>{{ $message }}</small> @enderror
    </label>

    <label>Correo electrónico
        <input type="email" name="email"
               value="{{ old('email', $usuario->email) }}"
               @error('email') aria-invalid="true" @enderror>
        @error('email') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Rol
        <select name="rol" @error('rol') aria-invalid="true" @enderror>
            <option value="">Selecciona…</option>
            @foreach (\App\Models\User::ROLES as $clave => $etiqueta)
                <option value="{{ $clave }}"
                    @selected(old('rol', $usuario->rol) === $clave)>
                    {{ $etiqueta }}
                </option>
            @endforeach
        </select>
        @error('rol') <small>{{ $message }}</small> @enderror
    </label>

    <label>Establecimiento asignado (opcional)
        <select name="establecimiento_id" @error('establecimiento_id') aria-invalid="true" @enderror>
            <option value="">Sede Central / Ninguno</option>
            @foreach ($establecimientos as $est)
                <option value="{{ $est->id }}"
                    @selected(old('establecimiento_id', $usuario->establecimiento_id) == $est->id)>
                    {{ $est->nombre }} ({{ $est->codigo }})
                </option>
            @endforeach
        </select>
        @error('establecimiento_id') <small>{{ $message }}</small> @enderror
    </label>
</div>

<label>N° CMP (opcional, solo médicos)
    <input name="cmp_numero" maxlength="20"
           value="{{ old('cmp_numero', $usuario->cmp_numero) }}"
           placeholder="Ej. 065432"
           @error('cmp_numero') aria-invalid="true" @enderror>
    @error('cmp_numero') <small>{{ $message }}</small> @enderror
</label>

<div class="grid">
    <label>Contraseña
        <input type="password" name="password" autocomplete="new-password"
               @error('password') aria-invalid="true" @enderror>
        @error('password') <small>{{ $message }}</small> @enderror
    </label>

    <label>Confirmar contraseña
        <input type="password" name="password_confirmation"
               autocomplete="new-password">
    </label>
</div>