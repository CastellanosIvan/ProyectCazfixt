@php $editando = $categoria->exists; @endphp

<form method="POST"
      action="{{ $editando ? route('categorias.update', $categoria) : route('categorias.store') }}"
      novalidate>
    @csrf
    @if ($editando)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre de la categoría</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $categoria->nombre) }}"
               class="form-control @error('nombre') is-invalid @enderror"
               minlength="3" maxlength="100" required placeholder="Ej. Displays y Pantallas">
        @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-4">
        <label for="descripcion" class="form-label">Descripción <span class="texto-muted">(opcional)</span></label>
        <textarea id="descripcion" name="descripcion" rows="4"
                  class="form-control @error('descripcion') is-invalid @enderror"
                  minlength="10" maxlength="500"
                  placeholder="Qué tipo de productos agrupa esta categoría...">{{ old('descripcion', $categoria->descripcion) }}</textarea>
        @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Entre 10 y 500 caracteres si la agregas.</div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-cf">
            <i class="bi bi-check2-circle me-1"></i>{{ $editando ? 'Guardar cambios' : 'Crear categoría' }}
        </button>
        <a class="btn btn-outline-cf" href="{{ route('categorias.index') }}">Cancelar</a>
    </div>
</form>
