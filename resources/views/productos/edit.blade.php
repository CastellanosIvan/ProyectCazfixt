@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="mb-4">
                <span class="eyebrow">Editar producto</span>
                <h1 class="titulo-seccion h2 mt-2 mb-1">{{ $producto->nombre }}</h1>
                <p class="texto-muted mb-0">Actualiza precio, existencias, categorías o imágenes.</p>
            </div>

            <div class="card p-4 p-lg-5">
                @include('productos._form', ['producto' => $producto, 'categorias' => $categorias])
            </div>
        </div>
    </div>
@endsection
