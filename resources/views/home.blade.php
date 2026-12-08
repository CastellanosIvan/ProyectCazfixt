@extends('layouts.app')

@section('titulo', 'Taller de reparación y refacciones para dispositivos móviles')
@section('contenedor', '')

@section('contenido')
    <section class="hero">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="eyebrow"><i class="bi bi-tools me-1"></i> Taller &amp; e-commerce</span>
                    <h1 class="hero-titulo mt-3">#1 Reparando<br>Equipos</h1>
                    <p class="hero-texto mt-3">
                        Diagnóstico rápido, refacciones de calidad y garantía en cada reparación.
                        Compra pantallas, baterías, centros de carga y herramienta profesional para tu taller.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="{{ route('productos.index') }}" class="btn btn-cf btn-lg"><i class="bi bi-grid me-2"></i>Ver catálogo</a>
                        @guest
                            <a href="{{ route('registro') }}" class="btn btn-ghost btn-lg">Crear cuenta</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-lg">Ir a mi panel</a>
                        @endguest
                        <a href="https://wa.me/529611924644?text=Hola%20CazFixt,%20me%20gustar%C3%ADa%20cotizar%20una%20reparaci%C3%B3n."
                           target="_blank" rel="noopener" class="btn btn-outline-cf btn-lg">
                            <i class="bi bi-whatsapp me-2"></i>Cotizar
                        </a>
                    </div>

                </div>

                <div class="col-lg-5 d-none d-lg-block">
                    <div class="hero-panel">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="kpi-icono"><i class="bi bi-shield-check"></i></span>
                            <div>
                                <div class="fw-bold">Garantía en cada reparación</div>
                                <div class="small texto-muted">Póliza y seguimiento de tu equipo</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="kpi-icono verde"><i class="bi bi-lightning-charge"></i></span>
                            <div>
                                <div class="fw-bold">Diagnóstico el mismo día</div>
                                <div class="small texto-muted">Te explicamos el costo antes de reparar</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="kpi-icono dorado"><i class="bi bi-box-seam"></i></span>
                            <div>
                                <div class="fw-bold">Refacciones originales y Service Pack</div>
                                <div class="small texto-muted">Displays, baterías y centros de carga</div>
                            </div>
                        </div>
                        <hr class="border-secondary opacity-25 my-3">
                        <div class="small texto-muted">
                            <i class="bi bi-geo-alt me-1"></i>Tuxtla Gutiérrez, Chiapas ·
                            <i class="bi bi-clock ms-2 me-1"></i>Lun a sáb, 9:00–19:00 h
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="seccion">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="eyebrow">Catálogo</span>
                    <h2 class="titulo-seccion h3 mb-1 mt-2">Categorías destacadas</h2>
                    <p class="texto-muted mb-0">Todo lo que tu taller necesita, organizado por tipo de refacción.</p>
                </div>
                <a class="btn btn-outline-cf btn-sm" href="{{ route('categorias.index') }}">
                    Ver todas <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-3">
                @foreach ($categorias as $categoria)
                    @php
                        $nombre = \Illuminate\Support\Str::lower($categoria->nombre);
                        $icono = match (true) {
                            str_contains($nombre, 'pantalla'), str_contains($nombre, 'display') => 'bi-phone',
                            str_contains($nombre, 'bater') => 'bi-battery-charging',
                            str_contains($nombre, 'carga'), str_contains($nombre, 'flex') => 'bi-plug',
                            str_contains($nombre, 'soldadura'), str_contains($nombre, 'estaci') => 'bi-fire',
                            str_contains($nombre, 'microscopio'), str_contains($nombre, 'diagn') => 'bi-search',
                            str_contains($nombre, 'quimic'), str_contains($nombre, 'consumible') => 'bi-droplet',
                            default => 'bi-tools',
                        };
                    @endphp
                    <div class="col-6 col-md-4 col-lg-3">
                        <a class="categoria-tile" href="{{ route('categorias.show', $categoria) }}">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="categoria-icono"><i class="bi {{ $icono }}"></i></span>
                                <span class="badge badge-suave">{{ $categoria->productos_count }} productos</span>
                            </div>
                            <div class="fw-bold text-white">{{ $categoria->nombre }}</div>
                            <div class="small texto-muted mt-1">{{ \Illuminate\Support\Str::limit($categoria->descripcion, 58) }}</div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="seccion pt-0">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="eyebrow">Recién publicado</span>
                    <h2 class="titulo-seccion h3 mb-1 mt-2">Refacciones y herramientas</h2>
                        <p class="texto-muted mb-0">Refacciones y herramientas disponibles en el catálogo CazFixt.</p>
                </div>
                <a class="btn btn-outline-cf btn-sm" href="{{ route('productos.index') }}">
                    Ver catálogo completo <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse ($destacados as $producto)
                    <div class="col-md-6 col-lg-4">
                        @include('partials.producto-card', ['producto' => $producto])
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card empty-state">
                            <i class="bi bi-box-seam"></i>
                            <p class="mb-2">Todavía no hay productos publicados.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="seccion" style="background: linear-gradient(rgba(6,7,11,.92), rgba(6,7,11,.96)), url('{{ asset('img/hero-reparacion.jpg') }}') center/cover fixed; border-block: 1px solid var(--cf-border);">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <span class="eyebrow">Servicio técnico</span>
                    <h2 class="titulo-seccion h2 mt-2">Cuenta con nosotros para cualquier reparación</h2>
                    <p class="texto-muted mt-3">
                        Pantallas, baterías, bocinas, cámaras, centros de carga y software. Nuestro taller trabaja con
                        equipo profesional y refacciones verificadas para devolverle la vida a tu dispositivo.
                    </p>
                    <ul class="list-unstyled d-grid gap-2 mt-4">
                        <li><i class="bi bi-check2-circle text-success me-2"></i>Diagnóstico sin compromiso</li>
                        <li><i class="bi bi-check2-circle text-success me-2"></i>Refacciones originales y Service Pack</li>
                        <li><i class="bi bi-check2-circle text-success me-2"></i>Garantía por escrito en cada reparación</li>
                    </ul>
                    <a href="https://wa.me/529611924644?text=Hola%20CazFixt,%20me%20gustar%C3%ADa%20cotizar%20una%20reparaci%C3%B3n."
                       target="_blank" rel="noopener" class="btn btn-lg mt-3" style="background:#25D366;color:#fff;">
                        <i class="bi bi-whatsapp me-2"></i>Cotiza aquí
                    </a>
                </div>
                <div class="col-lg-7">
                    <div class="ratio ratio-16x9 ratio-video">
                        <video controls playsinline poster="{{ asset('img/hero-reparacion.jpg') }}">
                            <source src="{{ asset('videos/intro.mp4') }}" type="video/mp4">
                            Tu navegador no soporta la etiqueta de video.
                        </video>
                    </div>
                    <p class="small texto-muted mt-2 mb-0 text-center">Conoce el taller CazFixt en menos de un minuto.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="seccion">
        <div class="container">
            <div class="text-center mb-5">
                <span class="eyebrow">Por qué elegirnos</span>
                <h2 class="titulo-seccion h3 mt-2">Servicio honesto, refacciones confiables</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <span class="kpi-icono mb-3"><i class="bi bi-tools"></i></span>
                        <h3 class="h5 fw-bold">Reparación especializada</h3>
                        <p class="texto-muted mb-0">Microelectrónica, cambio de display, batería, centros de carga y recuperación de software.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <span class="kpi-icono verde mb-3"><i class="bi bi-shield-check"></i></span>
                        <h3 class="h5 fw-bold">Garantía real</h3>
                        <p class="texto-muted mb-0">Cada reparación incluye póliza de garantía y seguimiento post-servicio.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 p-4">
                        <span class="kpi-icono dorado mb-3"><i class="bi bi-bag-check"></i></span>
                        <h3 class="h5 fw-bold">Compra en línea</h3>
                        <p class="texto-muted mb-0">Refacciones y herramienta profesional con existencias actualizadas y compra segura.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="seccion pt-0">
        <div class="container">
            <div class="card p-4 p-lg-5" style="background: linear-gradient(120deg, rgba(21,101,192,.28), rgba(13,15,22,.9) 60%); border-color:#2b4a76;">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h2 class="titulo-seccion h3 mb-2">¿Listo para revivir tu equipo?</h2>
                        <p class="texto-muted mb-0">Cotiza tu reparación o encuentra la refacción exacta en nuestro catálogo.</p>
                    </div>
                    <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                        <a class="btn btn-cf" href="{{ route('productos.index') }}">Ver catálogo</a>
                        @guest
                            <a class="btn btn-outline-cf" href="{{ route('registro') }}">Crear cuenta</a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
