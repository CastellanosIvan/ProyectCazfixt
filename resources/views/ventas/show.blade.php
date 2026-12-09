@extends('layouts.app')

@section('titulo', 'Venta '.$venta->folio)

@push('estilos')
    <style>
        @page { size: A4 portrait; margin: 12mm; }

        @media print {
            html, body {
                width: 100%;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                color: #111 !important;
                font-size: 9pt !important;
            }

            body { display: block !important; }
            .cf-navbar, .cf-footer, .skip-link, .no-print { display: none !important; }
            main#contenido { width: 100% !important; max-width: none !important; margin: 0 !important; padding: 0 !important; }
            .ticket-page, .ticket-page > .col-lg-8 { width: 100% !important; max-width: none !important; margin: 0 !important; padding: 0 !important; }
            .ticket-card {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow: visible !important;
                border: 0 !important;
                border-radius: 0 !important;
                background: #fff !important;
                color: #111 !important;
                box-shadow: none !important;
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }
            .ticket-card h1, .ticket-card .fw-bold, .ticket-card th, .ticket-card td,
            .ticket-card .texto-muted, .ticket-card .eyebrow { color: #111 !important; }
            .ticket-card .row { --bs-gutter-y: .4rem; }
            .ticket-card .mb-4 { margin-bottom: .6rem !important; }
            .ticket-card .mt-4 { margin-top: .6rem !important; }
            .ticket-card .p-3 { padding: .45rem !important; }
            .ticket-card .table-responsive { overflow: visible !important; }
            .ticket-card .table { width: 100% !important; table-layout: fixed; }
            .ticket-card .table th, .ticket-card .table td {
                padding: .35rem .4rem !important;
                font-size: 8pt !important;
                overflow-wrap: anywhere;
            }
            .ticket-card .cf-card-soft, .ticket-card .cf-alert { break-inside: avoid !important; }
            .ticket-card a { color: #111 !important; text-decoration: none !important; }
        }
    </style>
@endpush

@section('contenido')
    <div class="row justify-content-center ticket-page">
        <div class="col-lg-8">
            <nav aria-label="Ruta de navegación" class="mb-3 no-print">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Mi panel</a></li>
                    @can('viewAny', App\Models\Venta::class)
                        <li class="breadcrumb-item"><a href="{{ route('ventas.index') }}">{{ auth()->user()->can('ver-todas-las-ventas') ? 'Ventas' : 'Mis compras' }}</a></li>
                    @endcan
                    <li class="breadcrumb-item active" aria-current="page">{{ $venta->folio }}</li>
                </ol>
            </nav>

            <div class="card p-4 p-lg-5 ticket-card">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                    <div>
                        <span class="eyebrow">Comprobante de compra</span>
                        <h1 class="titulo-seccion h2 mt-2 mb-0">{{ $venta->folio }}</h1>
                        <div class="small texto-muted mt-1">{{ $venta->fecha->translatedFormat('d \d\e F \d\e Y, H:i') }} h</div>
                    </div>
                    <span class="badge badge-rol badge-cliente"><i class="bi bi-check-circle me-1"></i>Pagada</span>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="cf-card-soft p-3 h-100">
                            <div class="kpi-etiqueta mb-1">Cliente</div>
                            <div class="fw-bold">{{ $venta->cliente?->nombre_completo }}</div>
                            <div class="small texto-muted">{{ $venta->cliente?->correo }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="cf-card-soft p-3 h-100">
                            <div class="kpi-etiqueta mb-1">Vendedor</div>
                            <div class="fw-bold">{{ $venta->vendedor?->nombre_completo }}</div>
                            <div class="small texto-muted">{{ $venta->vendedor?->correo }}</div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-end">Precio unitario</th>
                                <th class="text-end">Importe</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <a class="text-white" href="{{ route('productos.show', $venta->producto_id) }}">
                                        {{ $venta->producto?->nombre }}
                                    </a>
                                    <div class="small texto-muted">{{ $venta->producto?->sku }}</div>
                                </td>
                                <td class="text-center">{{ $venta->cantidad }}</td>
                                <td class="text-end">${{ number_format((float) $venta->precio_unitario, 2) }}</td>
                                <td class="text-end">${{ number_format((float) $venta->total, 2) }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th class="text-end fs-5">${{ number_format((float) $venta->total, 2) }} MXN</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="cf-alert cf-alert-info mt-4 small">
                    <i class="bi bi-shield-check me-1"></i>
                    Operación registrada en la bitácora de ventas. Conserva este folio para cualquier aclaración.
                </div>

                @if ($venta->comprobante_path)
                    <div class="cf-card-soft p-3 mt-3 d-flex flex-wrap align-items-center justify-content-between gap-2 no-print">
                        <span><i class="bi bi-file-earmark-lock2 me-2"></i>Comprobante guardado de forma privada.</span>
                        <a class="btn btn-outline-cf btn-sm" href="{{ route('ventas.comprobante', $venta) }}">
                            <i class="bi bi-download me-1"></i>Descargar comprobante
                        </a>
                    </div>
                @endif

                <div class="d-flex flex-wrap gap-2 mt-4 no-print">
                    <a class="btn btn-cf" href="{{ route('productos.index') }}">Seguir comprando</a>
                    <a class="btn btn-outline-cf" href="{{ route('dashboard') }}">Ir a mi panel</a>
                    @can('viewAny', App\Models\Venta::class)
                        <a class="btn btn-outline-cf" href="{{ route('ventas.index') }}">{{ auth()->user()->can('ver-todas-las-ventas') ? 'Ver todas las ventas' : 'Ver mis compras' }}</a>
                    @endcan
                    <button type="button" class="btn btn-outline-cf ms-auto" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i>Imprimir
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
