@extends('layouts.app')

@section('titulo', 'Quiénes somos')
@section('descripcion', 'Conoce a CazFixt, taller de reparación de dispositivos móviles en Tuxtla Gutiérrez, Chiapas.')

@section('contenido')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <span class="eyebrow">Nuestra historia</span>
            <h1 class="titulo-seccion display-6 mt-2">Quiénes somos</h1>
            <p class="texto-muted lead mt-3">
                CazFixt es un taller especializado en la reparación de dispositivos móviles. Contamos con técnicos
                certificados, refacciones de calidad y un servicio transparente: te explicamos el diagnóstico y el
                costo antes de reparar.
            </p>

            <div class="row g-4 mt-4">
                <div class="col-md-6">
                    <div class="card h-100 p-4">
                        <span class="kpi-icono mb-3"><i class="bi bi-wrench-adjustable"></i></span>
                        <h2 class="h5 fw-bold">Taller especializado</h2>
                        <p class="texto-muted mb-0">
                            Trabajamos con microscopio, estaciones de calor y herramienta de precisión para reparar
                            desde un cambio de pantalla hasta fallas de placa a nivel componente.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 p-4">
                        <span class="kpi-icono verde mb-3"><i class="bi bi-bag-check"></i></span>
                        <h2 class="h5 fw-bold">E-commerce de refacciones</h2>
                        <p class="texto-muted mb-0">
                            Además de reparaciones, ofrecemos venta de accesorios, refacciones y herramienta
                            profesional en línea, con existencias actualizadas en tiempo real.
                        </p>
                    </div>
                </div>
            </div>

            <div class="card p-4 p-lg-5 mt-4">
                <h2 class="h5 fw-bold mb-3">Lo que nos distingue</h2>
                <div class="row g-3">
                    <div class="col-md-6"><i class="bi bi-check2-circle text-success me-2"></i>Diagnóstico honesto y sin compromiso</div>
                    <div class="col-md-6"><i class="bi bi-check2-circle text-success me-2"></i>Refacciones originales y Service Pack</div>
                    <div class="col-md-6"><i class="bi bi-check2-circle text-success me-2"></i>Garantía por escrito</div>
                    <div class="col-md-6"><i class="bi bi-check2-circle text-success me-2"></i>Atención cercana y seguimiento</div>
                    <div class="col-md-6"><i class="bi bi-check2-circle text-success me-2"></i>Precios claros desde el inicio</div>
                    <div class="col-md-6"><i class="bi bi-check2-circle text-success me-2"></i>Compra en línea segura</div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a class="btn btn-cf" href="{{ route('productos.index') }}">Explorar el catálogo</a>
                <a class="btn btn-outline-cf" href="{{ route('contacto') }}">Contactar al taller</a>
            </div>
        </div>
    </div>
@endsection
