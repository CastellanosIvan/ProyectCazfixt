@extends('layouts.app')

@section('titulo', 'Nueva categoría')

@section('contenido')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="mb-4">
                <span class="eyebrow">Catálogo</span>
                <h1 class="titulo-seccion h2 mt-2 mb-1">Nueva categoría</h1>
                <p class="texto-muted mb-0">Agrupa productos para facilitar la búsqueda de los clientes.</p>
            </div>

            <div class="card p-4 p-lg-5">
                @include('categorias._form', ['categoria' => $categoria])
            </div>
        </div>
    </div>
@endsection
