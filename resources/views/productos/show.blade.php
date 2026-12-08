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
