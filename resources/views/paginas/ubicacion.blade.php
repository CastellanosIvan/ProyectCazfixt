@extends('layouts.app')

@section('titulo', 'Ubicación')

@section('contenido')
    <div class="row g-4 align-items-stretch">
        <div class="col-lg-4">
            <span class="eyebrow">Visítanos</span>
            <h1 class="titulo-seccion h2 mt-2">Ubicación</h1>
            <p class="texto-muted mt-3">Estamos en el corazón de Tuxtla Gutiérrez, Chiapas.</p>

            <div class="card p-4 mt-4">
                <div class="d-flex gap-3 mb-3">
                    <span class="kpi-icono"><i class="bi bi-geo-alt"></i></span>
                    <div>
                        <div class="fw-bold">Dirección</div>
                        <div class="small texto-muted">Tuxtla Gutiérrez, Chiapas, México.</div>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <span class="kpi-icono verde"><i class="bi bi-clock"></i></span>
                    <div>
                        <div class="fw-bold">Horario</div>
                        <div class="small texto-muted">Lunes a sábado de 9:00 a 19:00 h.</div>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <span class="kpi-icono dorado"><i class="bi bi-telephone"></i></span>
                    <div>
                        <div class="fw-bold">Teléfono / WhatsApp</div>
                        <div class="small texto-muted">961 192 4644</div>
                    </div>
                </div>
            </div>

            <a href="https://maps.app.goo.gl/DfaQ5KARzMDAyof26" target="_blank" rel="noopener" class="btn btn-cf w-100 mt-3">
                <i class="bi bi-map me-2"></i>Abrir en Google Maps
            </a>
        </div>

        <div class="col-lg-8">
            <div class="card overflow-hidden h-100" style="min-height: 460px;">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3820.0114890129676!2d-93.190941!3d16.776104!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMTbCsDQ2JzM0LjAiTiA5M8KwMTEnMjcuNCJX!5e0!3m2!1ses-419!2smx!4v1792131383973!5m2!1ses-419!2smx"
                    width="100%"
                    height="100%"
                    style="border:0; min-height: 460px; filter: grayscale(.25) contrast(1.05);"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"
                    title="Ubicación de CazFixt en Tuxtla Gutiérrez">
                </iframe>
            </div>
        </div>
    </div>
@endsection
