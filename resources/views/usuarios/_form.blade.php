@php $editando = $usuario->exists; @endphp

<form method="POST"
      action="{{ $editando ? route('usuarios.update', $usuario) : route('usuarios.store') }}"
      novalidate>
    @csrf
    @if ($editando)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $usuario->nombre) }}"
                   class="form-control @error('nombre') is-invalid @enderror" minlength="2" maxlength="80" required>
            @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="apellidos" class="form-label">Apellidos</label>
            <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos', $usuario->apellidos) }}"
                   class="form-control @error('apellidos') is-invalid @enderror" minlength="2" maxlength="120" required>
            @error('apellidos')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-7">
            <label for="correo" class="form-label">Correo electrónico</label>
            <input type="email" id="correo" name="correo" value="{{ old('correo', $usuario->correo) }}"
                   class="form-control @error('correo') is-invalid @enderror" maxlength="190" required>
            @error('correo')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-5">
            <label for="telefono" class="form-label">Teléfono <span class="texto-muted">(opcional)</span></label>
            <input type="tel" id="telefono" name="telefono" value="{{ old('telefono', $usuario->telefono) }}"
                   class="form-control @error('telefono') is-invalid @enderror" maxlength="20" placeholder="961 123 4567">
            @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-5">
            <label for="rol" class="form-label">Rol</label>
            @can('gestionar-usuarios')
                <select id="rol" name="rol" class="form-select @error('rol') is-invalid @enderror" required>
                    @foreach (\App\Enums\Rol::opciones() as $valor => $etiqueta)
                        <option value="{{ $valor }}" @selected(old('rol', $usuario->rol?->value ?? 'cliente') === $valor)>{{ $etiqueta }}</option>
                    @endforeach
                </select>
                @error('rol')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @else
                <input type="text" class="form-control" value="{{ $usuario->rol?->etiqueta() }}" disabled>
                <input type="hidden" name="rol" value="{{ $usuario->rol?->value }}">
                <div class="form-text">Sólo un administrador puede cambiar roles.</div>
            @endcan
        </div>

        <div class="col-12"><hr class="border-secondary opacity-25 my-2"></div>

        <div class="col-md-6">
            <label for="clave" class="form-label">
                {{ $editando ? 'Nueva contraseña' : 'Contraseña' }}
                @if ($editando)<span class="texto-muted">(opcional)</span>@endif
            </label>
            <input type="password" id="clave" name="clave" class="form-control @error('clave') is-invalid @enderror"
                   minlength="8" autocomplete="new-password" {{ $editando ? '' : 'required' }}
                   placeholder="{{ $editando ? 'Déjala vacía para conservarla' : 'Mínimo 8 caracteres' }}">
            @error('clave')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Mayúscula, minúscula y número.</div>
        </div>
        <div class="col-md-6">
            <label for="clave_confirmation" class="form-label">Confirmar contraseña</label>
            <input type="password" id="clave_confirmation" name="clave_confirmation" class="form-control"
                   minlength="8" autocomplete="new-password" {{ $editando ? '' : 'required' }}>
        </div>

        <div class="col-12 d-flex flex-wrap gap-2 pt-2">
            <button type="submit" class="btn btn-cf">
                <i class="bi bi-check2-circle me-1"></i>{{ $editando ? 'Guardar cambios' : 'Crear usuario' }}
            </button>
            <a class="btn btn-outline-cf" href="{{ route('usuarios.index') }}">Cancelar</a>
        </div>
    </div>
</form>
