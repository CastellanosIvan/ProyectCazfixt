@extends('layouts.app')

@section('titulo', $categoria->nombre)

@section('contenido')
    <nav aria-label="Ruta de navegación" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('categorias.index') }}">Categorías</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $categoria->nombre }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <span class="eyebrow">Categoría</span>
            <h1 class="titulo-seccion h2 mt-2 mb-1">{{ $categoria->nombre }}</h1>
            <p class="texto-muted mb-0">{{ $categoria->descripcion ?: 'Productos disponibles en esta categoría.' }}</p>
        </div>
        <div class="d-flex gap-2">
            @can('update', $categoria)
                <a class="btn btn-outline-cf btn-sm" href="{{ route('categorias.edit', $categoria) }}">
                    <i class="bi bi-pencil me-1"></i>Editar
                </a>
            @endcan
            <a class="btn btn-outline-cf btn-sm" href="{{ route('productos.index', ['categoria_id' => $categoria->id]) }}">
                Ver en catálogo <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($productos as $producto)
            <div class="col-md-6 col-lg-4">
                @include('partials.producto-card', ['producto' => $producto])
            </div>
        @empty
            <div class="col-12">
                <div class="card empty-state">
                    <i class="bi bi-box"></i>
                    <p class="mb-2">Aún no hay productos activos en esta categoría.</p>
                    @can('create', App\Models\Producto::class)
                        <a class="btn btn-cf btn-sm" href="{{ route('productos.create') }}">Publicar el primero</a>
                    @endcan
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $productos->links() }}</div>
@endsection
