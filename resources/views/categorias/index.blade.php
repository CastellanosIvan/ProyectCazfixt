@extends('layouts.app')

@section('titulo', 'Categorías')

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <span class="eyebrow">Organización</span>
            <h1 class="titulo-seccion h2 mt-2 mb-1">Categorías</h1>
            <p class="texto-muted mb-0">Explora el catálogo por tipo de refacción, herramienta o consumible.</p>
        </div>
        @can('create', App\Models\Categoria::class)
            <a class="btn btn-cf" href="{{ route('categorias.create') }}">
                <i class="bi bi-plus-lg me-1"></i> Nueva categoría
            </a>
        @endcan
    </div>

    <div class="card p-3 mb-4">
        <form method="GET" action="{{ route('categorias.index') }}" class="row g-2 align-items-center">
            <div class="col-md">
                <label class="visually-hidden" for="q">Buscar categoría</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" id="q" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar categoría...">
                </div>
            </div>
            <div class="col-md-auto d-flex gap-2">
                <button class="btn btn-cf" type="submit">Buscar</button>
                <a class="btn btn-outline-cf" href="{{ route('categorias.index') }}">Limpiar</a>
            </div>
        </form>
    </div>

    <div class="row g-3">
        @forelse ($categorias as $categoria)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="categoria-icono"><i class="bi bi-tag"></i></span>
                        <span class="badge badge-suave">{{ $categoria->productos_count }} productos</span>
                    </div>
                    <h2 class="h5 fw-bold mb-2">
                        <a class="enlace-sutil" href="{{ route('categorias.show', $categoria) }}">{{ $categoria->nombre }}</a>
                    </h2>
                    <p class="small texto-muted flex-grow-1">{{ \Illuminate\Support\Str::limit($categoria->descripcion, 110) ?: 'Sin descripción.' }}</p>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <a class="btn btn-sm btn-outline-cf" href="{{ route('categorias.show', $categoria) }}">Ver productos</a>
                        @can('update', $categoria)
                            <a class="btn btn-sm btn-outline-cf" href="{{ route('categorias.edit', $categoria) }}">
                                <i class="bi bi-pencil"></i>
                            </a>
                        @endcan
                        @can('delete', $categoria)
                            <form method="POST" action="{{ route('categorias.destroy', $categoria) }}"
                                  onsubmit="return confirm('¿Eliminar la categoría {{ $categoria->nombre }}? Los productos no se eliminarán.');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger-soft" type="submit"><i class="bi bi-trash"></i></button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card empty-state">
                    <i class="bi bi-tags"></i>
                    <p class="mb-2">No hay categorías que coincidan con la búsqueda.</p>
                    <a class="btn btn-outline-cf btn-sm" href="{{ route('categorias.index') }}">Ver todas</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $categorias->links() }}</div>
@endsection
