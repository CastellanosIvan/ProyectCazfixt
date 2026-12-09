@extends('layouts.app')

@section('titulo', 'Mi panel')

@section('contenido')
    @php($usuario = auth()->user())

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <span class="eyebrow">Panel personal</span>
            <h1 class="titulo-seccion h2 mt-2 mb-1">Hola, {{ $usuario->nombre }}</h1>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="{{ $usuario->rol->claseInsignia() }}">{{ $usuario->rol->etiqueta() }}</span>
                <span class="small texto-muted">{{ $usuario->correo }}</span>
                <span class="separador-puntos">·</span>
                <span class="small texto-muted">{{ now()->translatedFormat('l, d \d\e F \d\e Y') }}</span>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('create', App\Models\Producto::class)
                <a class="btn btn-cf btn-sm" href="{{ route('productos.create') }}"><i class="bi bi-plus-lg me-1"></i>Publicar producto</a>
            @endcan
            @can('vender-a-terceros')
                <a class="btn btn-outline-cf btn-sm" href="{{ route('ventas.create') }}"><i class="bi bi-bag-plus me-1"></i>Registrar venta</a>
            @endcan
        </div>
    </div>

    {{-- KPIs personales: aplican a todos los roles --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="kpi">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-etiqueta">Mis compras</div>
                        <div class="kpi-valor mt-1">{{ $datosPersonales['compras']->count() }}</div>
                    </div>
                    <span class="kpi-icono"><i class="bi bi-bag-check"></i></span>
                </div>
                <div class="small texto-muted mt-2">Operaciones realizadas</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-etiqueta">Gasto total</div>
                        <div class="kpi-valor mt-1">${{ number_format($datosPersonales['gastoTotal'], 2) }}</div>
                    </div>
                    <span class="kpi-icono verde"><i class="bi bi-cash-stack"></i></span>
                </div>
                <div class="small texto-muted mt-2">MXN en refacciones</div>
            </div>
        </div>
        @can('create', App\Models\Producto::class)
        <div class="col-6 col-xl-3">
            <div class="kpi">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-etiqueta">Mis productos</div>
                        <div class="kpi-valor mt-1">{{ $datosPersonales['productos']->count() }}</div>
                    </div>
                    <span class="kpi-icono dorado"><i class="bi bi-box-seam"></i></span>
                </div>
                <div class="small texto-muted mt-2">Publicados como vendedor</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="kpi">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-etiqueta">Ingresos por ventas</div>
                        <div class="kpi-valor mt-1">${{ number_format($datosPersonales['ingresoComoVendedor'], 2) }}</div>
                    </div>
                    <span class="kpi-icono morado"><i class="bi bi-graph-up-arrow"></i></span>
                </div>
                <div class="small texto-muted mt-2">{{ $datosPersonales['unidadesVendidas'] }} unidades vendidas</div>
            </div>
        </div>
        @endcan
    </div>

    @can('ver-panel-gerencia')
        @if ($metricasComerciales)
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mt-5 mb-3">
                <div>
                    <span class="eyebrow">Comercial</span>
                    <h2 class="h4 fw-bold mb-0 mt-1">Panel de ventas</h2>
                </div>
                @can('viewAny', App\Models\Venta::class)
                    <a class="small" href="{{ route('ventas.index') }}">Ver todas las ventas <i class="bi bi-arrow-right"></i></a>
                @endcan
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="kpi">
                        <div class="kpi-etiqueta">Ingresos acumulados</div>
                        <div class="kpi-valor mt-1">${{ number_format($metricasComerciales['totalIngresos'], 2) }}</div>
                        <div class="small texto-muted mt-2">Todas las ventas registradas</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="kpi">
                        <div class="kpi-etiqueta">Operaciones</div>
                        <div class="kpi-valor mt-1">{{ $metricasComerciales['operaciones'] }}</div>
                        <div class="small texto-muted mt-2">Tickets emitidos</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="kpi">
                        <div class="kpi-etiqueta">Ticket promedio</div>
                        <div class="kpi-valor mt-1">${{ number_format($metricasComerciales['ticketPromedio'], 2) }}</div>
                        <div class="small texto-muted mt-2">Por operación</div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-8">
                    <div class="card p-3 p-lg-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h6 fw-bold mb-0">Ingresos de los últimos 6 meses</h3>
                            <span class="badge badge-suave">MXN</span>
                        </div>
                        <div style="height: 290px;"><canvas id="graficaVentasMes" aria-label="Ingresos por mes" role="img"></canvas></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card p-3 p-lg-4 h-100">
                        <h3 class="h6 fw-bold mb-3">Ingresos por categoría</h3>
                        <div style="height: 290px;"><canvas id="graficaCategorias" aria-label="Ingresos por categoría" role="img"></canvas></div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header py-3"><i class="bi bi-trophy me-2"></i>Productos más vendidos</div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead><tr><th>Producto</th><th class="text-center">Unid.</th><th class="text-end">Ingresos</th></tr></thead>
                                <tbody>
                                    @forelse ($metricasComerciales['topProductos'] as $producto)
                                        <tr>
                                            <td class="text-truncate" style="max-width: 260px;">{{ $producto['nombre'] }}</td>
                                            <td class="text-center">{{ $producto['unidades'] }}</td>
                                            <td class="text-end fw-semibold">${{ number_format($producto['total'], 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center texto-muted py-4">Aún no hay ventas registradas.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header py-3"><i class="bi bi-people me-2"></i>Clientes con mayor compra</div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead><tr><th>Cliente</th><th class="text-center">Compras</th><th class="text-end">Total</th></tr></thead>
                                <tbody>
                                    @forelse ($metricasComerciales['topClientes'] as $cliente)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $cliente->nombre_completo }}</div>
                                                <div class="small texto-muted">{{ $cliente->correo }}</div>
                                            </td>
                                            <td class="text-center">{{ $cliente->compras_count }}</td>
                                            <td class="text-end fw-semibold">${{ number_format((float) $cliente->compras_sum_total, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center texto-muted py-4">Todavía no hay clientes con compras.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-receipt me-2"></i>Ventas recientes</span>
                    <a class="small" href="{{ route('ventas.index') }}">Ver historial</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Folio</th><th>Fecha</th><th>Producto</th><th>Cliente</th><th class="text-end">Total</th></tr></thead>
                        <tbody>
                            @forelse ($metricasComerciales['ventasRecientes'] as $venta)
                                <tr>
                                    <td><a href="{{ route('ventas.show', $venta) }}">{{ $venta->folio }}</a></td>
                                    <td class="texto-muted small">{{ $venta->fecha->format('d/m/Y H:i') }}</td>
                                    <td class="text-truncate" style="max-width: 280px;">{{ $venta->producto?->nombre }}</td>
                                    <td>{{ $venta->cliente?->nombre_completo }}</td>
                                    <td class="text-end fw-semibold">${{ number_format((float) $venta->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center texto-muted py-4">Sin ventas registradas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endcan

    @can('ver-panel-administracion')
        @if ($metricasAdministracion)
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mt-5 mb-3">
                <div>
                    <span class="eyebrow">Administración</span>
                    <h2 class="h4 fw-bold mb-0 mt-1">Panel del sistema</h2>
                </div>
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-cf btn-sm" href="{{ route('bitacoras.index') }}"><i class="bi bi-journal-text me-1"></i>Bitácoras AAA</a>
                    <a class="btn btn-outline-cf btn-sm" href="{{ route('diagrama-er') }}"><i class="bi bi-diagram-3 me-1"></i>Diagrama ER</a>
                </div>
            </div>

            @if ($metricasAdministracion['productosAgotados'] > 0 || $metricasAdministracion['productosPorAgotarse'] > 0)
                <div class="cf-alert {{ $metricasAdministracion['productosAgotados'] > 0 ? 'cf-alert-danger' : 'cf-alert-warning' }} mb-4" role="status">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Alerta de inventario:</strong>
                    @if ($metricasAdministracion['productosAgotados'] > 0)
                        {{ $metricasAdministracion['productosAgotados'] }} producto(s) agotado(s).
                    @endif
                    @if ($metricasAdministracion['productosPorAgotarse'] > 0)
                        {{ $metricasAdministracion['productosPorAgotarse'] }} producto(s) con pocas existencias (de 1 a 5 unidades).
                    @endif
                    <a class="alert-link ms-1" href="{{ route('productos.index') }}">Revisar catálogo</a>
                </div>
            @else
                <div class="cf-alert cf-alert-success mb-4" role="status">
                    <i class="bi bi-check-circle me-2"></i>Inventario sin alertas: los productos activos tienen más de 5 unidades.
                </div>
            @endif

            <div class="row g-3 mb-4">
                <div class="col-6 col-xl-3">
                    <div class="kpi">
                        <div class="kpi-etiqueta">Usuarios</div>
                        <div class="kpi-valor mt-1">{{ $metricasAdministracion['totalUsuarios'] }}</div>
                        <div class="small texto-muted mt-2">Cuentas activas</div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="kpi">
                        <div class="kpi-etiqueta">Productos</div>
                        <div class="kpi-valor mt-1">{{ $metricasAdministracion['totalProductos'] }}</div>
                        <div class="small texto-muted mt-2">En el catálogo</div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="kpi">
                        <div class="kpi-etiqueta">Categorías</div>
                        <div class="kpi-valor mt-1">{{ $metricasAdministracion['totalCategorias'] }}</div>
                        <div class="small texto-muted mt-2">Clasificaciones</div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="kpi">
                        <div class="kpi-etiqueta">Ventas</div>
                        <div class="kpi-valor mt-1">{{ $metricasAdministracion['totalVentas'] }}</div>
                        <div class="small texto-muted mt-2">Operaciones totales</div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6"><div class="kpi"><div class="kpi-etiqueta">Total de vendedores</div><div class="kpi-valor mt-1">{{ $metricasAdministracion['totalVendedores'] }}</div><div class="small texto-muted mt-2">Usuarios con productos publicados</div></div></div>
                <div class="col-md-6"><div class="kpi"><div class="kpi-etiqueta">Total de compradores</div><div class="kpi-valor mt-1">{{ $metricasAdministracion['totalCompradores'] }}</div><div class="small texto-muted mt-2">Usuarios con compras registradas</div></div></div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-4">
                    <div class="card p-3 p-lg-4 h-100">
                        <h3 class="h6 fw-bold mb-3">Usuarios por rol</h3>
                        <div style="height: 250px;"><canvas id="graficaUsuariosRol" aria-label="Usuarios por rol" role="img"></canvas></div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-exclamation-triangle me-2"></i>Stock bajo (≤ 5 unidades)</span>
                            <a class="small" href="{{ route('productos.index') }}">Ir al catálogo</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead><tr><th>Producto</th><th>Vendedor</th><th class="text-center">Existencia</th><th class="text-end">Precio</th></tr></thead>
                                <tbody>
                                    @forelse ($metricasAdministracion['stockBajo'] as $producto)
                                        <tr>
                                            <td><a class="text-white" href="{{ route('productos.show', $producto) }}">{{ \Illuminate\Support\Str::limit($producto->nombre, 46) }}</a></td>
                                            <td class="texto-muted small">{{ $producto->vendedor?->nombre_completo }}</td>
                                            <td class="text-center"><span class="badge badge-rol badge-admin">{{ $producto->existencia }}</span></td>
                                            <td class="text-end">${{ number_format((float) $producto->precio, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center texto-muted py-4">Todo el catálogo tiene existencias suficientes.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-4"><div class="card h-100"><div class="card-header py-3"><i class="bi bi-award me-2"></i>Producto más vendido</div><div class="card-body">
                    @if ($metricasAdministracion['productoMasVendido'])
                        <div class="h5 text-white mb-2">{{ $metricasAdministracion['productoMasVendido']['nombre'] }}</div><div class="texto-muted">{{ $metricasAdministracion['productoMasVendido']['unidades'] }} unidades vendidas</div>
                    @else
                        <div class="texto-muted">Aún no hay ventas registradas.</div>
                    @endif
                </div></div></div>
                <div class="col-lg-8"><div class="card h-100"><div class="card-header py-3"><i class="bi bi-person-check me-2"></i>Comprador más frecuente por categoría</div><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Categoría</th><th>Comprador</th><th class="text-end">Unidades</th></tr></thead><tbody>
                    @forelse ($metricasAdministracion['compradorFrecuentePorCategoria'] as $fila)
                        <tr><td>{{ $fila['categoria'] }}</td><td>{{ $fila['cliente'] }}</td><td class="text-end">{{ $fila['compras'] }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="text-center texto-muted py-3">Sin datos de compras.</td></tr>
                    @endforelse
                </tbody></table></div></div></div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-person-plus me-2"></i>Usuarios recientes</span>
                            @can('viewAny', App\Models\Usuario::class)
                                <a class="small" href="{{ route('usuarios.index') }}">Gestionar</a>
                            @endcan
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead><tr><th>Usuario</th><th>Rol</th><th class="text-end">Registro</th></tr></thead>
                                <tbody>
                                    @foreach ($metricasAdministracion['usuariosRecientes'] as $reciente)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $reciente->nombre_completo }}</div>
                                                <div class="small texto-muted">{{ $reciente->correo }}</div>
                                            </td>
                                            <td><span class="{{ $reciente->rol->claseInsignia() }}">{{ $reciente->rol->etiqueta() }}</span></td>
                                            <td class="text-end texto-muted small">{{ $reciente->created_at->format('d/m/Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-tags me-2"></i>Categorías con más productos</span>
                            <a class="small" href="{{ route('categorias.index') }}">Ver todas</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead><tr><th>Categoría</th><th class="text-end">Productos</th></tr></thead>
                                <tbody>
                                    @foreach ($metricasAdministracion['categorias'] as $categoria)
                                        <tr>
                                            <td><a class="text-white" href="{{ route('categorias.show', $categoria) }}">{{ $categoria->nombre }}</a></td>
                                            <td class="text-end">{{ $categoria->productos_count }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endcan

    {{-- Panel personal detallado --}}
    <div class="mt-5 mb-3">
        <span class="eyebrow">Actividad</span>
        <h2 class="h4 fw-bold mb-0 mt-1">Mi actividad</h2>
    </div>

    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-compras" data-bs-toggle="tab" data-bs-target="#panel-compras" type="button" role="tab">
                <i class="bi bi-bag-check me-1"></i>Mis compras
            </button>
        </li>
        @can('create', App\Models\Producto::class)
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-productos" data-bs-toggle="tab" data-bs-target="#panel-productos" type="button" role="tab">
                    <i class="bi bi-box-seam me-1"></i>Mis productos
                </button>
            </li>
        @endcan
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-grafica" data-bs-toggle="tab" data-bs-target="#panel-grafica" type="button" role="tab">
                <i class="bi bi-bar-chart me-1"></i>Compras por mes
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="panel-compras" role="tabpanel">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Folio</th><th>Fecha</th><th>Producto</th><th class="text-center">Cant.</th><th class="text-end">Total</th><th class="text-end"></th></tr></thead>
                        <tbody>
                            @forelse ($datosPersonales['compras'] as $compra)
                                <tr>
                                    <td class="fw-semibold">{{ $compra->folio }}</td>
                                    <td class="texto-muted small">{{ $compra->fecha->format('d/m/Y') }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($compra->producto?->nombre, 52) }}</td>
                                    <td class="text-center">{{ $compra->cantidad }}</td>
                                    <td class="text-end fw-semibold">${{ number_format((float) $compra->total, 2) }}</td>
                                    <td class="text-end"><a class="btn btn-sm btn-outline-cf" href="{{ route('ventas.show', $compra) }}">Ver</a></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <i class="bi bi-bag"></i>
                                            <p class="mb-2">Aún no has realizado compras.</p>
                                            <a class="btn btn-cf btn-sm" href="{{ route('productos.index') }}">Explorar catálogo</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @can('create', App\Models\Producto::class)
        <div class="tab-pane fade" id="panel-productos" role="tabpanel">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Producto</th><th>Categorías</th><th class="text-end">Precio</th><th class="text-center">Existencia</th><th class="text-center">Ventas</th><th class="text-end">Acciones</th></tr></thead>
                        <tbody>
                            @forelse ($datosPersonales['productos'] as $producto)
                                <tr>
                                    <td>
                                        <a class="text-white" href="{{ route('productos.show', $producto) }}">{{ \Illuminate\Support\Str::limit($producto->nombre, 44) }}</a>
                                        <div class="small texto-muted">{{ $producto->sku }}</div>
                                    </td>
                                    <td>
                                        @foreach ($producto->categorias->take(2) as $categoria)
                                            <span class="chip-mini">{{ $categoria->nombre }}</span>
                                        @endforeach
                                    </td>
                                    <td class="text-end">${{ number_format((float) $producto->precio, 2) }}</td>
                                    <td class="text-center">{{ $producto->existencia }}</td>
                                    <td class="text-center">{{ $producto->ventas_count }}</td>
                                    <td class="text-end">
                                        @can('update', $producto)
                                            <a class="btn btn-sm btn-outline-cf" href="{{ route('productos.edit', $producto) }}"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <i class="bi bi-box-seam"></i>
                                            <p class="mb-2">Todavía no has publicado productos.</p>
                                            @can('create', App\Models\Producto::class)
                                                <a class="btn btn-cf btn-sm" href="{{ route('productos.create') }}">Publicar mi primer producto</a>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endcan

        <div class="tab-pane fade" id="panel-grafica" role="tabpanel">
            <div class="card p-3 p-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="h6 fw-bold mb-0">Gasto de los últimos 6 meses</h3>
                    <span class="badge badge-suave">MXN</span>
                </div>
                <div style="height: 300px;"><canvas id="graficaComprasMes" aria-label="Compras por mes" role="img"></canvas></div>
            </div>
        </div>
    </div>

    <div class="card p-4 mt-4">
        <div class="d-flex align-items-center gap-3">
            <span class="kpi-icono verde"><i class="bi bi-shield-check"></i></span>
            <div>
                <div class="fw-bold">Seguridad de la cuenta</div>
                <div class="small texto-muted">Tu acceso se protege con correo y contraseña. Puedes cambiarla desde tu perfil.</div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        (() => {
            if (typeof Chart === 'undefined') return;

            Chart.defaults.color = '#98a2b8';
            Chart.defaults.borderColor = 'rgba(255,255,255,.06)';
            Chart.defaults.font.family = "'Manrope', system-ui, sans-serif";

            const pesos = (valor) => '$' + Number(valor).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const paleta = ['#2f7de1', '#eab308', '#22c55e', '#a855f7', '#ef4444', '#14b8a6', '#f97316'];

            const opcionesLinea = (conOperaciones = false) => ({
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: conOperaciones },
                    tooltip: {
                        callbacks: {
                            label: (contexto) => contexto.dataset.yAxisID === 'y1'
                                ? `${contexto.dataset.label}: ${contexto.parsed.y}`
                                : `${contexto.dataset.label}: ${pesos(contexto.parsed.y)}`
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#8b97ae' } },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255,255,255,.05)' },
                        ticks: { color: '#8b97ae', callback: (valor) => '$' + Number(valor).toLocaleString('es-MX') }
                    },
                    ...(conOperaciones ? {
                        y1: {
                            position: 'right', beginAtZero: true,
                            grid: { drawOnChartArea: false },
                            ticks: { color: '#8b97ae', precision: 0 }
                        }
                    } : {})
                }
            });

            @if ($metricasComerciales)
                const ventasMes = document.getElementById('graficaVentasMes');
                if (ventasMes) {
                    new Chart(ventasMes, {
                        type: 'line',
                        data: {
                            labels: @json($metricasComerciales['serie']['etiquetas']),
                            datasets: [
                                {
                                    label: 'Ingresos',
                                    data: @json($metricasComerciales['serie']['totales']),
                                    borderColor: '#2f7de1',
                                    backgroundColor: 'rgba(47,125,225,.16)',
                                    fill: true,
                                    tension: .35,
                                    pointRadius: 3,
                                    pointBackgroundColor: '#2f7de1',
                                    borderWidth: 2.5
                                },
                                {
                                    label: 'Operaciones',
                                    data: @json($metricasComerciales['serie']['operaciones']),
                                    yAxisID: 'y1',
                                    borderColor: '#eab308',
                                    backgroundColor: 'transparent',
                                    tension: .35,
                                    pointRadius: 2,
                                    borderWidth: 2,
                                    borderDash: [5, 4]
                                }
                            ]
                        },
                        options: opcionesLinea(true)
                    });
                }

                const categorias = document.getElementById('graficaCategorias');
                if (categorias) {
                    new Chart(categorias, {
                        type: 'doughnut',
                        data: {
                            labels: @json($metricasComerciales['porCategoria']['etiquetas']),
                            datasets: [{
                                data: @json($metricasComerciales['porCategoria']['valores']),
                                backgroundColor: paleta,
                                borderColor: '#0d0f16',
                                borderWidth: 3
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '62%',
                            plugins: {
                                legend: { position: 'bottom', labels: { boxWidth: 10, padding: 12, font: { size: 11 } } },
                                tooltip: { callbacks: { label: (contexto) => `${contexto.label}: ${pesos(contexto.parsed)}` } }
                            }
                        }
                    });
                }
            @endif

            @if ($metricasAdministracion)
                const usuariosRol = document.getElementById('graficaUsuariosRol');
                if (usuariosRol) {
                    new Chart(usuariosRol, {
                        type: 'doughnut',
                        data: {
                            labels: @json($metricasAdministracion['porRol']['etiquetas']),
                            datasets: [{
                                data: @json($metricasAdministracion['porRol']['valores']),
                                backgroundColor: ['#ef4444', '#eab308', '#2f7de1'],
                                borderColor: '#0d0f16',
                                borderWidth: 3
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '64%',
                            plugins: {
                                legend: { position: 'bottom', labels: { boxWidth: 10, padding: 12, font: { size: 11 } } }
                            }
                        }
                    });
                }
            @endif

            const comprasMes = document.getElementById('graficaComprasMes');
            if (comprasMes) {
                new Chart(comprasMes, {
                    type: 'bar',
                    data: {
                        labels: @json($datosPersonales['serieCompras']['etiquetas']),
                        datasets: [{
                            label: 'Gasto',
                            data: @json($datosPersonales['serieCompras']['totales']),
                            backgroundColor: 'rgba(47,125,225,.55)',
                            borderColor: '#2f7de1',
                            borderWidth: 1,
                            borderRadius: 6,
                            maxBarThickness: 44
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: (contexto) => pesos(contexto.parsed.y) } }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,.05)' }, ticks: { callback: (valor) => '$' + Number(valor).toLocaleString('es-MX') } }
                        }
                    }
                });
            }
        })();
    </script>
@endpush

@push('estilos')
    <style>
        .nav-tabs { border-bottom: 1px solid var(--cf-border); }
        .nav-tabs .nav-link {
            color: #aeb8cb; border: 0; border-bottom: 2px solid transparent;
            border-radius: 0; font-weight: 600; font-size: .9rem; padding: .6rem .9rem;
        }
        .nav-tabs .nav-link:hover { color: #fff; }
        .nav-tabs .nav-link.active {
            color: #fff; background: transparent; border-bottom-color: var(--cf-blue);
        }
    </style>
@endpush
