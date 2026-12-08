<article class="card producto-card h-100">
    <a href="{{ route('productos.show', $producto) }}" class="text-decoration-none" aria-label="Ver {{ $producto->nombre }}">
        @if ($producto->imagen_url)
            <img src="{{ $producto->imagen_url }}" class="producto-imagen" alt="{{ $producto->nombre }}" loading="lazy">
        @else
            <div class="producto-placeholder" aria-hidden="true"><i class="bi bi-cpu"></i></div>
        @endif
    </a>
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
            <span class="chip-mini text-truncate">{{ $producto->categorias->first()?->nombre ?? 'Refacción' }}</span>
            <span class="sku">{{ $producto->sku }}</span>
        </div>
        <h3 class="h6 mb-2 lh-sm">
            <a href="{{ route('productos.show', $producto) }}">{{ $producto->nombre }}</a>
        </h3>
        <p class="small texto-muted flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($producto->descripcion, 88) }}</p>
        <div class="d-flex justify-content-between align-items-end gap-2">
            <div>
                <div class="precio">${{ number_format((float) $producto->precio, 2) }}</div>
                <div class="small {{ $producto->existencia > 0 ? 'texto-muted' : 'text-warning' }}">
                    {{ $producto->existencia > 0 ? $producto->existencia.' disponibles' : 'Agotado' }}
                </div>
            </div>
            @auth
                @if ($producto->esta_disponible)
                    <form method="POST" action="{{ route('carrito.add', $producto) }}" class="d-inline">@csrf<button class="btn btn-sm btn-cf" type="submit"><i class="bi bi-cart-plus me-1"></i>Agregar</button></form>
                @else
                    <a class="btn btn-sm btn-outline-cf" href="{{ route('productos.show', $producto) }}">Ver</a>
                @endif
            @else
                <a class="btn btn-sm btn-outline-cf" href="{{ route('login') }}">Inicia sesión</a>
            @endauth
        </div>
    </div>
</article>
