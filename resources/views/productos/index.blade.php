@extends('layouts.app')

@section('titulo', 'Catálogo de refacciones y herramientas')
@section('descripcion', 'Compra pantallas, baterías, centros de carga y herramienta profesional para reparación de dispositivos móviles.')

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <span class="eyebrow">Catálogo</span>
            <h1 class="titulo-seccion h2 mt-2 mb-1">Refacciones y herramientas</h1>
            <p class="texto-muted mb-0">
                Displays originales, módulos de carga, baterías de alta capacidad y herramienta para servicio técnico móvil.
            </p>
        </div>
        @can('create', App\Models\Producto::class)
            <a class="btn btn-cf" href="{{ route('productos.create') }}">
                <i class="bi bi-plus-lg me-1"></i> Publicar producto
            </a>
        @endcan
    </div>

    <div class="d-flex gap-2 overflow-auto pb-2 mb-3">
        <a class="chip {{ $categoriaSeleccionada ? '' : 'activo' }}"
           href="{{ route('productos.index', array_filter(['q' => $q])) }}">
            <i class="bi bi-grid"></i> Todas
        </a>
        @foreach ($categorias as $categoria)
            <a class="chip {{ $categoriaSeleccionada === $categoria->id ? 'activo' : '' }}"
               href="{{ route('productos.index', array_filter(['q' => $q, 'categoria_id' => $categoria->id])) }}">
                {{ $categoria->nombre }}
                <span class="badge badge-suave">{{ $categoria->productos_count }}</span>
            </a>
        @endforeach
    </div>

    <div class="card p-3 mb-4">
        <form method="GET" action="{{ route('productos.index') }}" class="row g-2 align-items-center">
            <div class="col-md">
                <label class="visually-hidden" for="q">Buscar producto</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" id="q" name="q" value="{{ $q }}" class="form-control"
                           placeholder="Buscar por modelo: iPhone 13, Galaxy S23, Sugon, T7000...">
                </div>
            </div>
            @if ($categoriaSeleccionada)
                <input type="hidden" name="categoria_id" value="{{ $categoriaSeleccionada }}">
            @endif
            <div class="col-md-auto d-flex gap-2">
                <button class="btn btn-cf" type="submit">Buscar</button>
                <a class="btn btn-outline-cf" href="{{ route('productos.index') }}">Limpiar</a>
            </div>
        </form>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="small texto-muted mb-0">
            {{ $productos->total() }} {{ $productos->total() === 1 ? 'producto encontrado' : 'productos encontrados' }}
            @if ($q) para “{{ $q }}” @endif
        </p>
    </div>

    <div class="row g-4">
        @forelse ($productos as $producto)
            <div class="col-md-6 col-lg-4">
                @include('partials.producto-card', ['producto' => $producto])
            </div>
        @empty
            <div class="col-12">
                <div class="card empty-state">
                    <i class="bi bi-search"></i>
                    <h2 class="h5 text-white">Sin resultados</h2>
                    <p class="mb-3">No encontramos productos con esos filtros. Prueba con otro modelo o categoría.</p>
                    <a class="btn btn-outline-cf btn-sm" href="{{ route('productos.index') }}">Ver todo el catálogo</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $productos->links() }}
    </div>
@endsection
