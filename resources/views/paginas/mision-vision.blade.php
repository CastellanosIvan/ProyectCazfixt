@extends('layouts.app')

@section('titulo', 'Misión y visión')

@section('contenido')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <span class="eyebrow">Norte de CazFixt</span>
            <h1 class="titulo-seccion display-6 mt-2">Misión y visión</h1>
            <p class="texto-muted lead mt-3">Lo que hacemos hoy y hacia dónde queremos llegar.</p>

            <div class="row g-4 mt-4">
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <span class="kpi-icono mb-3"><i class="bi bi-bullseye"></i></span>
                        <h2 class="h5 fw-bold">Misión</h2>
                        <p class="texto-muted mb-0">
                            Brindar reparaciones de dispositivos móviles rápidas, confiables y con garantía,
                            ofreciendo un trato honesto y cercano a cada cliente.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <span class="kpi-icono dorado mb-3"><i class="bi bi-binoculars"></i></span>
                        <h2 class="h5 fw-bold">Visión</h2>
                        <p class="texto-muted mb-0">
                            Ser el taller de reparación y comercio electrónico de tecnología móvil más reconocido de
                            la región por su calidad, innovación y confianza.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <span class="kpi-icono verde mb-3"><i class="bi bi-heart"></i></span>
                        <h2 class="h5 fw-bold">Valores</h2>
                        <p class="texto-muted mb-0">Honestidad, responsabilidad, calidad, puntualidad y servicio al cliente.</p>
                    </div>
                </div>
            </div>

            <div class="card p-4 p-lg-5 mt-4">
                <h2 class="h5 fw-bold mb-3">Nuestro compromiso contigo</h2>
                <p class="texto-muted mb-0">
                    Cada equipo que entra al taller recibe un diagnóstico claro y un presupuesto sin sorpresas.
                    Si la reparación no es viable, te lo decimos con transparencia y buscamos la mejor alternativa
                    para recuperar tu información o tu dispositivo.
                </p>
            </div>
        </div>
    </div>
@endsection
