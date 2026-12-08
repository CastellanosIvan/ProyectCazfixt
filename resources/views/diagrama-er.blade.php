@extends('layouts.app')

@section('titulo', 'Diagrama entidad-relación')

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <span class="eyebrow">Arquitectura</span>
            <h1 class="titulo-seccion h2 mt-2 mb-1">Diagrama entidad-relación</h1>
            <p class="texto-muted mb-0">Modelo de datos de CazFixt y demostración de relaciones Eloquent.</p>
        </div>
        <a class="btn btn-outline-cf btn-sm" href="{{ route('dashboard') }}">Volver al panel</a>
    </div>

    <div class="card p-3 p-lg-4 mb-4">
        <div class="mermaid">
erDiagram
    USUARIOS ||--o{ PRODUCTOS : publica
    USUARIOS ||--o{ VENTAS : compra
    USUARIOS ||--o{ VENTAS : vende
    PRODUCTOS ||--o{ VENTAS : contiene
    PRODUCTOS }o--o{ CATEGORIAS : clasifica

    USUARIOS {
        bigint id PK
        string nombre
        string apellidos
        string correo UK
        string password
        string rol
    }
    CATEGORIAS {
        bigint id PK
        string nombre UK
        text descripcion
    }
    PRODUCTOS {
        bigint id PK
        bigint usuario_id FK
        string nombre
        text descripcion
        decimal precio
        int existencia
        string imagen
        boolean activo
    }
    CATEGORIA_PRODUCTO {
        bigint id PK
        bigint producto_id FK
        bigint categoria_id FK
    }
    VENTAS {
        bigint id PK
        bigint producto_id FK
        bigint vendedor_id FK
        bigint cliente_id FK
        int cantidad
        decimal precio_unitario
        decimal total
        datetime fecha
    }
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card p-4 h-100">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-diagram-2 me-2"></i>Relaciones implementadas</h2>
                <ul class="list-unstyled d-grid gap-3 mb-0 small">
                    <li><code class="text-info">Usuario hasMany Producto</code><br><span class="texto-muted">Un cliente puede publicar muchos productos (es vendedor).</span></li>
                    <li><code class="text-info">Producto belongsToMany Categoria</code><br><span class="texto-muted">Tabla pivote <code>categoria_producto</code> con unicidad por par.</span></li>
                    <li><code class="text-info">Producto hasMany Venta</code><br><span class="texto-muted">Cada operación conserva precio unitario y total históricos.</span></li>
                    <li><code class="text-info">Venta belongsTo Usuario (cliente / vendedor)</code><br><span class="texto-muted">Dos claves foráneas hacia la misma tabla.</span></li>
                    <li><code class="text-info">Usuario hasManyThrough Venta, Producto</code><br><span class="texto-muted">Ventas generadas por todos los productos de un vendedor.</span></li>
                    <li><code class="text-info">Producto hasManyThrough Usuario, Venta</code><br><span class="texto-muted">Compradores que adquirieron un producto.</span></li>
                </ul>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card p-4 h-100">
                <h2 class="h6 fw-bold mb-3"><i class="bi bi-bezier2 me-2"></i>Demostración hasManyThrough</h2>
                @if ($ejemplo)
                    <p class="small texto-muted">
                        Vendedor: <strong class="text-white">{{ $ejemplo->nombre_completo }}</strong>
                        ({{ $ejemplo->rol->etiqueta() }}). Ventas obtenidas mediante
                        <code>$usuario->ventasDeMisProductos()</code>, sin SQL directo:
                    </p>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead><tr><th>Venta</th><th>Producto</th><th class="text-end">Total</th></tr></thead>
                            <tbody>
                                @foreach ($ejemplo->ventasDeMisProductos as $venta)
                                    <tr>
                                        <td>{{ $venta->folio }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($venta->producto?->nombre, 34) }}</td>
                                        <td class="text-end">${{ number_format((float) $venta->total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="small texto-muted mb-0">Aún no hay ventas suficientes para mostrar la relación.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="card p-4 mt-4">
        <h2 class="h6 fw-bold mb-3"><i class="bi bi-shop me-2"></i>Vendedores y sus productos</h2>
        <div class="row g-3">
            @foreach ($vendedores as $vendedor)
                <div class="col-md-6">
                    <div class="cf-card-soft p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="fw-semibold">{{ $vendedor->nombre_completo }}</div>
                            <span class="badge badge-suave">{{ $vendedor->productos_count }} productos</span>
                        </div>
                        <div class="small texto-muted">
                            @foreach ($vendedor->productos->take(3) as $producto)
                                <div class="d-flex justify-content-between gap-2 py-1 border-bottom" style="border-color: var(--cf-border-soft) !important;">
                                    <span class="text-truncate">{{ $producto->nombre }}</span>
                                    <span class="text-nowrap">${{ number_format((float) $producto->precio, 2) }}</span>
                                </div>
                            @endforeach
                            @if ($vendedor->productos->count() > 3)
                                <div class="pt-1">y {{ $vendedor->productos->count() - 3 }} más…</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/mermaid@10/dist/mermaid.min.js"></script>
    <script>
        mermaid.initialize({
            startOnLoad: true,
            theme: 'dark',
            themeVariables: {
                background: '#0d0f16',
                primaryColor: '#131a27',
                primaryTextColor: '#e8ecf6',
                primaryBorderColor: '#2f7de1',
                lineColor: '#4b6b96',
                secondaryColor: '#0f1420',
                tertiaryColor: '#0b0d13',
                fontFamily: 'Manrope, system-ui, sans-serif'
            }
        });
    </script>
@endpush
