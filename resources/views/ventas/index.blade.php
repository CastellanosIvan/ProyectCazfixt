@extends('layouts.app')

@section('titulo', auth()->user()->can('ver-todas-las-ventas') ? 'Ventas' : 'Mis compras')

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <span class="eyebrow">{{ auth()->user()->can('ver-todas-las-ventas') ? 'Operación' : 'Actividad personal' }}</span>
            <h1 class="titulo-seccion h2 mt-2 mb-1">{{ auth()->user()->can('ver-todas-las-ventas') ? 'Ventas' : 'Mis compras' }}</h1>
            <p class="texto-muted mb-0">{{ auth()->user()->can('ver-todas-las-ventas') ? 'Historial de operaciones registradas en CazFixt.' : 'Historial de compras realizadas con tu cuenta.' }}</p>
        </div>
        @can('vender-a-terceros')
            <a class="btn btn-cf" href="{{ route('ventas.create') }}">
                <i class="bi bi-plus-lg me-1"></i> Registrar venta
            </a>
        @endcan
    </div>

    <div class="card p-3 mb-4">
        <form method="GET" action="{{ route('ventas.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="q" class="form-label">Buscar</label>
                <input type="search" id="q" name="q" value="{{ $filtros['q'] ?? '' }}" class="form-control"
                       placeholder="Producto{{ auth()->user()->can('ver-todas-las-ventas') ? ', cliente o vendedor' : '' }}">
            </div>
            @can('ver-todas-las-ventas')
                <div class="col-md-3">
                    <label for="cliente_id" class="form-label">Cliente</label>
                    <select id="cliente_id" name="cliente_id" class="form-select">
                        <option value="">Todos</option>
                        @foreach ($clientes as $cliente)
                            <option value="{{ $cliente->id }}" @selected((int) ($filtros['cliente_id'] ?? 0) === $cliente->id)>
                                {{ $cliente->nombre_completo }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endcan
            <div class="col-6 col-md-2">
                <label for="desde" class="form-label">Desde</label>
                <input type="date" id="desde" name="desde" value="{{ $filtros['desde'] ?? '' }}" class="form-control">
            </div>
            <div class="col-6 col-md-2">
                <label for="hasta" class="form-label">Hasta</label>
                <input type="date" id="hasta" name="hasta" value="{{ $filtros['hasta'] ?? '' }}" class="form-control">
            </div>
            <div class="col-md-1 d-grid">
                <button class="btn btn-cf" type="submit"><i class="bi bi-funnel"></i></button>
            </div>
        </form>
    </div>

    <div class="card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Fecha</th>
                        <th>Producto</th>
                        <th>Cliente</th>
                        <th>Vendedor</th>
                        <th class="text-center">Cant.</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ventas as $venta)
                        <tr>
                            <td class="fw-semibold">{{ $venta->folio }}</td>
                            <td class="texto-muted small">{{ $venta->fecha->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('productos.show', $venta->producto_id) }}" class="text-white">
                                    {{ \Illuminate\Support\Str::limit($venta->producto?->nombre, 42) }}
                                </a>
                            </td>
                            <td>{{ $venta->cliente?->nombre_completo }}</td>
                            <td class="texto-muted">{{ $venta->vendedor?->nombre_completo }}</td>
                            <td class="text-center">{{ $venta->cantidad }}</td>
                            <td class="text-end fw-bold">${{ number_format((float) $venta->total, 2) }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-cf" href="{{ route('ventas.show', $venta) }}">
                                    Ver <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="bi bi-receipt"></i>
                                    <p class="mb-2">No hay ventas que coincidan con los filtros.</p>
                                    <a class="btn btn-outline-cf btn-sm" href="{{ route('ventas.index') }}">Limpiar filtros</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $ventas->links() }}</div>
@endsection
