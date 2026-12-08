@extends('layouts.app')

@section('titulo', 'Editar usuario')

@section('contenido')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <span class="eyebrow">Administración</span>
                <h1 class="titulo-seccion h2 mt-2 mb-1">{{ $usuario->nombre_completo }}</h1>
                <div class="d-flex align-items-center gap-2 mt-2">
                    <span class="{{ $usuario->rol->claseInsignia() }}">{{ $usuario->rol->etiqueta() }}</span>
                    <span class="small texto-muted">{{ $usuario->correo }}</span>
                </div>
            </div>

            <div class="card p-4 p-lg-5">
                @include('usuarios._form', ['usuario' => $usuario])
            </div>
        </div>
    </div>
@endsection
