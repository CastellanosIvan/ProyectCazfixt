@php
    $editando = $producto->exists;
    $seleccionadas = old('categorias', $producto->categorias->pluck('id')->all());
@endphp

<form method="POST"
      action="{{ $editando ? route('productos.update', $producto) : route('productos.store') }}"
      enctype="multipart/form-data" novalidate>
    @csrf
    @if ($editando)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-12">
            <label for="nombre" class="form-label">Nombre del producto</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $producto->nombre) }}"
                   class="form-control @error('nombre') is-invalid @enderror"
                   maxlength="150" minlength="5" required
                   placeholder="Ej. Pantalla OLED Calidad Original iPhone 13 Pro">
            @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Describe modelo y calidad de la refacción. Mínimo 5 caracteres.</div>
        </div>

        <div class="col-12">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="5"
                      class="form-control @error('descripcion') is-invalid @enderror"
                      minlength="20" maxlength="2000" required
                      placeholder="Características técnicas, compatibilidad, garantía y condiciones del producto...">{{ old('descripcion', $producto->descripcion) }}</textarea>
            @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Entre 20 y 2000 caracteres.</div>
        </div>

        <div class="col-md-6">
            <label for="precio" class="form-label">Precio (MXN)</label>
            <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="text" id="precio" name="precio" value="{{ old('precio', $producto->precio) }}"
                       class="form-control @error('precio') is-invalid @enderror"
                       inputmode="decimal" required placeholder="2850.00">
                @error('precio')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-text">Acepta $2,850.00 o 2850.00. Máximo dos decimales.</div>
        </div>

        <div class="col-md-6">
            <label for="existencia" class="form-label">Existencia</label>
            <input type="number" id="existencia" name="existencia" value="{{ old('existencia', $producto->existencia ?? 0) }}"
                   class="form-control @error('existencia') is-invalid @enderror"
                   min="0" max="100000" step="1" required>
            @error('existencia')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Unidades disponibles para venta.</div>
        </div>

        <div class="col-12">
            <label class="form-label d-block">Categorías</label>
            <div class="row g-2">
                @foreach ($categorias as $categoria)
                    <div class="col-sm-6 col-lg-4">
                        <div class="form-check p-2 ps-4 rounded" style="background:#0a0d13;border:1px solid var(--cf-border);">
                            <input class="form-check-input @error('categorias') is-invalid @enderror"
                                   type="checkbox" name="categorias[]" value="{{ $categoria->id }}"
                                   id="categoria-{{ $categoria->id }}"
                                   {{ in_array($categoria->id, $seleccionadas) ? 'checked' : '' }}>
                            <label class="form-check-label" for="categoria-{{ $categoria->id }}">{{ $categoria->nombre }}</label>
                        </div>
                    </div>
                @endforeach
            </div>
            @error('categorias')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            <div class="form-text">Selecciona entre 1 y 5 categorías.</div>
        </div>

        <div class="col-md-7">
            <label for="imagenes" class="form-label">Imágenes <span class="texto-muted">(opcional, hasta 8)</span></label>
            <input type="file" id="imagenes" name="imagenes[]" accept="image/jpeg,image/png,image/webp" multiple
                   class="form-control @error('imagenes') is-invalid @enderror @error('imagenes.*') is-invalid @enderror">
            @error('imagenes')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @error('imagenes.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">JPG, PNG o WEBP · entre 400x300 y 3000x3000 px · máximo 2 MB por imagen.</div>
        </div>

        <div class="col-md-5">
            <label class="form-label">Estado</label>
            <div class="form-check form-switch p-2 ps-5 rounded" style="background:#0a0d13;border:1px solid var(--cf-border);">
                <input class="form-check-input" type="checkbox" role="switch" id="activo" name="activo" value="1"
                       {{ old('activo', $producto->activo ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="activo">Publicado en el catálogo</label>
            </div>
        </div>

        @if ($editando && $producto->imagenes->isNotEmpty())
            <div class="col-12">
                <div class="small texto-muted mb-2">Imágenes actuales. Marca las que quieras eliminar:</div>
                <div class="d-flex flex-wrap gap-3">
                    @foreach ($producto->imagenes as $imagen)
                        <label class="position-relative">
                            <img src="{{ Storage::disk('public')->url($imagen->ruta) }}" alt="Imagen actual" style="height: 90px; width: 120px; object-fit: cover; border-radius: 8px; border:1px solid var(--cf-border);">
                            <span class="d-block small mt-1"><input type="checkbox" name="eliminar_imagenes[]" value="{{ $imagen->id }}"> Eliminar</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="col-12 d-flex flex-wrap gap-2 pt-2">
            <button type="submit" class="btn btn-cf">
                <i class="bi bi-check2-circle me-1"></i>{{ $editando ? 'Guardar cambios' : 'Publicar producto' }}
            </button>
            <a class="btn btn-outline-cf" href="{{ $editando ? route('productos.show', $producto) : route('productos.index') }}">Cancelar</a>
        </div>
    </div>
</form>
