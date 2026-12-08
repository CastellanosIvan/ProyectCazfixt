@extends('layouts.app')

@section('titulo', 'Nuevo usuario')

@section('contenido')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <span class="eyebrow">Administración</span>
                <h1 class="titulo-seccion h2 mt-2 mb-1">Nuevo usuario</h1>
                <p class="texto-muted mb-0">Crea una cuenta y asigna uno de los tres roles del sistema.</p>
            </div>

            <div class="card p-4 p-lg-5">
                @include('usuarios._form', ['usuario' => $usuario])
            </div>
        </div>
    </div>
@endsection
