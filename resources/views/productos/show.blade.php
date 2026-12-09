@extends('layouts.app')

@section('titulo', $producto->nombre)
@section('descripcion', \Illuminate\Support\Str::limit($producto->descripcion, 155))

@section('contenido')
    <nav aria-label="Ruta de navegación" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('productos.index') }}">Catálogo</a></li>
            @if ($producto->categorias->first())
                <li class="breadcrumb-item">
                    <a href="{{ route('categorias.show', $producto->categorias->first()) }}">{{ $producto->categorias->first()->nombre }}</a>
                </li>
            @endif
            <li class="breadcrumb-item active text-truncate" aria-current="page" style="max-width: 280px;">{{ $producto->nombre }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card overflow-hidden">
                @if ($producto->imagenes_urls)
                    <div class="row g-2 p-2">
                        @foreach ($producto->imagenes_urls as $url)
                            <div class="col-{{ $loop->first ? '12' : '6' }}">
                                <img src="{{ $url }}" alt="{{ $producto->nombre }}" class="w-100" style="height: {{ $loop->first ? '420px' : '150px' }}; object-fit: cover; border-radius: 8px;">
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="producto-placeholder" style="height: 420px; font-size: 5rem;"><i class="bi bi-cpu"></i></div>
                @endif
            </div>

            @if (! $producto->imagenes_urls)
                <p class="small texto-muted mt-2 mb-0">
                    <i class="bi bi-info-circle me-1"></i>Este producto aún no tiene fotografía; su descripción y SKU son la referencia.
                </p>
            @endif
        </div>

        <div class="col-lg-6">
            <div class="d-flex flex-wrap gap-2 mb-2">
                @foreach ($producto->categorias as $categoria)
                    <a href="{{ route('categorias.show', $categoria) }}" class="chip-mini text-decoration-none">{{ $categoria->nombre }}</a>
                @endforeach
                <span class="sku ms-auto">{{ $producto->sku }}</span>
            </div>

            <h1 class="titulo-seccion h2">{{ $producto->nombre }}</h1>

            <div class="d-flex align-items-center gap-3 mt-3">
                <div class="precio" style="font-size: 2rem;">${{ number_format((float) $producto->precio, 2) }}</div>
                <span class="texto-muted small">MXN</span>
                @if ($producto->esta_disponible)
                    <span class="badge badge-rol badge-cliente">{{ $producto->existencia }} disponibles</span>
                @else
                    <span class="badge badge-rol badge-admin">Agotado</span>
                @endif
            </div>

            <p class="texto-muted mt-3">{{ $producto->descripcion }}</p>

            <div class="card p-3 mt-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="avatar">{{ $producto->vendedor?->iniciales }}</span>
                    <div>
                        <div class="small texto-muted">Publicado por</div>
                        <div class="fw-bold">{{ $producto->vendedor?->nombre_completo }}</div>
                    </div>
                    @if ($producto->vendedor)
                        <span class="{{ $producto->vendedor->rol->claseInsignia() }} ms-auto">{{ $producto->vendedor->rol->etiqueta() }}</span>
                    @endif
                </div>

                @auth
                    @if ($producto->esta_disponible)
                        <div class="row g-2 align-items-end">
                            <form method="POST" action="{{ route('carrito.add', $producto) }}" class="col-md-6">
                                @csrf
                                <label for="cantidad-carrito" class="form-label">Cantidad para carrito</label>
                                <div class="input-group">
                                    <input type="number" id="cantidad-carrito" name="cantidad" value="{{ old('cantidad', 1) }}"
                                           min="1" max="{{ min(50, $producto->existencia) }}" class="form-control" required>
                                    <button type="submit" class="btn btn-outline-cf">
                                        <i class="bi bi-cart-plus me-1"></i>Agregar
                                    </button>
                                </div>
                            </form>
                            <form method="POST" action="{{ route('ventas.store') }}" class="col-md-6" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                <label for="cantidad" class="form-label">Cantidad para comprar</label>
                                <div class="input-group">
                                    <input type="number" id="cantidad" name="cantidad" value="{{ old('cantidad', 1) }}"
                                           min="1" max="{{ min(50, $producto->existencia) }}" class="form-control @error('cantidad') is-invalid @enderror" required>
                                    <button type="submit" class="btn btn-cf">
                                        <i class="bi bi-bag-check me-1"></i>Comprar ahora
                                    </button>
                                </div>
                                <label for="comprobante-directo" class="form-label mt-2">Comprobante de pago</label>
                                <input type="file" id="comprobante-directo" name="comprobante" accept="application/pdf,image/jpeg,image/png,image/webp" class="form-control @error('comprobante') is-invalid @enderror" required>
                                @error('comprobante')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                <div class="form-text">PDF, JPG, PNG o WEBP · máximo 5 MB.</div>
                                @error('cantidad')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </form>
                        </div>
                    @else
                        <button class="btn btn-outline-cf w-100" disabled>Sin existencias</button>
                    @endif
                @else
                    <a class="btn btn-cf w-100" href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Inicia sesión para comprar
                    </a>
                    <p class="small texto-muted text-center mt-2 mb-0">
                        ¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate como Cliente</a>
                    </p>
                @endauth
            </div>

            @canany(['update', 'delete'], $producto)
                <div class="d-flex flex-wrap gap-2 mt-3">
                    @can('update', $producto)
                        <a class="btn btn-outline-cf btn-sm" href="{{ route('productos.edit', $producto) }}">
                            <i class="bi bi-pencil me-1"></i>Editar
                        </a>
                    @endcan
                    @can('delete', $producto)
                        <form method="POST" action="{{ route('productos.destroy', $producto) }}"
                              onsubmit="return confirm('¿Eliminar este producto del catálogo? Esta acción no se puede deshacer.');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger-soft btn-sm" type="submit">
                                <i class="bi bi-trash me-1"></i>Eliminar
                            </button>
                        </form>
                    @endcan
                </div>
            @endcanany
        </div>
    </div>

    <section class="mt-5" id="resenas">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <div>
                <span class="eyebrow">Opiniones de compradores</span>
                <h2 class="h4 fw-bold mt-1 mb-0">Reseñas del producto</h2>
            </div>
            @if ($totalResenas > 0)
                <div class="text-end" aria-label="Calificación promedio {{ number_format($promedioResenas, 1) }} de 5">
                    <div class="fw-bold">{{ number_format($promedioResenas, 1) }} / 5</div>
                    <div class="text-warning" aria-hidden="true">
                        @for ($estrella = 1; $estrella <= 5; $estrella++)
                            <i class="bi {{ $estrella <= round($promedioResenas) ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                    </div>
                    <div class="small texto-muted">{{ $totalResenas }} reseña(s)</div>
                </div>
            @else
                <span class="small texto-muted">Aún no hay reseñas.</span>
            @endif
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                @forelse ($resenas as $resena)
                    <article class="card p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <div class="fw-bold">{{ $resena->usuario?->nombre_completo ?? 'Comprador' }}</div>
                                <div class="small texto-muted">{{ $resena->created_at->translatedFormat('d \d\e F \d\e Y') }}</div>
                            </div>
                            <div class="text-warning" aria-label="{{ $resena->puntuacion }} de 5 estrellas">
                                @for ($estrella = 1; $estrella <= 5; $estrella++)
                                    <i class="bi {{ $estrella <= $resena->puntuacion ? 'bi-star-fill' : 'bi-star' }}" aria-hidden="true"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="mb-0 mt-3" style="white-space: pre-line;">{{ $resena->comentario }}</p>
                    </article>
                @empty
                    <div class="card p-4 texto-muted">Las opiniones de compradores aparecerán aquí.</div>
                @endforelse
                @if ($totalResenas > $resenas->count())
                    <p class="small texto-muted">Se muestran las 10 reseñas más recientes.</p>
                @endif
            </div>

            <div class="col-lg-5">
                <div class="card p-3 p-lg-4">
                    <h3 class="h6 fw-bold mb-3">Comparte tu experiencia</h3>
                    @auth
                        @if ($yaReseno)
                            <div class="cf-alert cf-alert-info mb-0" role="status">Ya publicaste una reseña para este producto.</div>
                        @elseif ($puedeResenar)
                            <p class="small texto-muted">Solo puedes reseñar productos que hayas comprado. Se permite una reseña por producto.</p>
                            <form method="POST" action="{{ route('productos.resenas.store', $producto) }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="puntuacion" class="form-label">Calificación</label>
                                    <select id="puntuacion" name="puntuacion" class="form-select @error('puntuacion') is-invalid @enderror" required>
                                        <option value="">Elige de 1 a 5 estrellas</option>
                                        @for ($valor = 5; $valor >= 1; $valor--)
                                            <option value="{{ $valor }}" @selected(old('puntuacion') == $valor)>{{ $valor }} {{ $valor === 1 ? 'estrella' : 'estrellas' }}</option>
                                        @endfor
                                    </select>
                                    @error('puntuacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="comentario" class="form-label">Comentario</label>
                                    <textarea id="comentario" name="comentario" rows="4" maxlength="1000"
                                              class="form-control @error('comentario') is-invalid @enderror" required>{{ old('comentario') }}</textarea>
                                    @error('comentario')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <button type="submit" class="btn btn-cf w-100"><i class="bi bi-send me-1"></i>Publicar reseña</button>
                            </form>
                        @else
                            <p class="small texto-muted mb-0">Para publicar una reseña, primero debes comprar este producto con tu cuenta.</p>
                        @endif
                    @else
                        <p class="small texto-muted">Inicia sesión con la cuenta con la que compraste este producto para compartir tu opinión.</p>
                        <a class="btn btn-outline-cf w-100" href="{{ route('login') }}">Iniciar sesión</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    @if ($relacionados->isNotEmpty())
        <section class="mt-5">
            <div class="d-flex justify-content-between align-items-end mb-3">
                <h2 class="h5 fw-bold mb-0">Productos relacionados</h2>
                <a class="small" href="{{ route('productos.index') }}">Ver todo</a>
            </div>
            <div class="row g-4">
                @foreach ($relacionados as $relacionado)
                    <div class="col-md-6 col-lg-4">
                        @include('partials.producto-card', ['producto' => $relacionado])
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
