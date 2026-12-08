<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Taller y refacciones para dispositivos móviles') | CazFixt</title>
    <meta name="description" content="@yield('descripcion', 'CazFixt: taller de reparación de dispositivos móviles y e-commerce de refacciones, herramientas y accesorios en Tuxtla Gutiérrez, Chiapas.')">
    <meta property="og:title" content="@yield('titulo', 'CazFixt')">
    <meta property="og:description" content="Diagnóstico, reparación y refacciones de calidad con garantía.">
    <meta property="og:type" content="website">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --cf-bg: #06070b;
            --cf-surface: #0d0f16;
            --cf-surface-2: #13161f;
            --cf-border: #222736;
            --cf-border-soft: #1a1e2b;
            --cf-text: #e8ecf6;
            --cf-muted: #98a2b8;
            --cf-blue: #2f7de1;
            --cf-blue-dark: #1565c0;
            --cf-blue-soft: rgba(47, 125, 225, .14);
            --cf-gold: #eab308;
            --cf-green: #22c55e;
            --cf-red: #ef4444;
            --cf-radius: 16px;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background:
                radial-gradient(1100px 520px at 85% -10%, rgba(47, 125, 225, .12), transparent 60%),
                radial-gradient(900px 500px at -10% 30%, rgba(234, 179, 8, .05), transparent 60%),
                var(--cf-bg);
            color: var(--cf-text);
            font-family: 'Manrope', 'Segoe UI', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main { flex: 1 0 auto; }

        a { color: #7fb2f5; text-decoration: none; }
        a:hover { color: #a9cbfa; }

        .skip-link {
            position: absolute; left: -999px; top: 0; z-index: 2000;
            background: var(--cf-blue); color: #fff; padding: .6rem 1rem; border-radius: 0 0 8px 0;
        }
        .skip-link:focus { left: 0; color: #fff; }

        /* ---------- Barra de navegación ---------- */
        .cf-navbar {
            background: rgba(6, 7, 11, .86);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--cf-border);
            padding-top: .65rem;
            padding-bottom: .65rem;
        }
        .cf-navbar .navbar-brand img { height: 32px; width: auto; display: block; }
        .cf-navbar .nav-link {
            color: #b8c1d4;
            font-weight: 600;
            font-size: .9rem;
            padding: .45rem .7rem;
            border-radius: 8px;
            transition: color .15s ease, background .15s ease;
        }
        .cf-navbar .nav-link:hover,
        .cf-navbar .nav-link.active { color: #fff; background: rgba(255, 255, 255, .06); }
        .cf-navbar .navbar-toggler { border-color: var(--cf-border); }
        .navbar-usuario {
            display: flex; align-items: center; gap: .6rem;
            color: var(--cf-text); font-weight: 600; font-size: .9rem;
        }
        .avatar {
            width: 36px; height: 36px; border-radius: 50%;
            display: grid; place-items: center;
            background: linear-gradient(135deg, var(--cf-blue), #0b3f7a);
            color: #fff; font-weight: 800; font-size: .8rem;
            border: 1px solid rgba(255, 255, 255, .15);
        }
        .dropdown-menu {
            background: #11141d; border: 1px solid var(--cf-border);
            border-radius: 12px; box-shadow: 0 18px 40px rgba(0, 0, 0, .55);
        }
        .dropdown-item { color: #cbd5e1; font-size: .9rem; padding: .55rem .9rem; }
        .dropdown-item:hover { background: #1a1f2c; color: #fff; }
        .dropdown-divider { border-color: var(--cf-border); }
        .dropdown-header { color: var(--cf-muted); font-size: .72rem; text-transform: uppercase; letter-spacing: .08em; }

        /* ---------- Tipografía y secciones ---------- */
        .eyebrow {
            text-transform: uppercase; letter-spacing: .18em;
            font-size: .72rem; font-weight: 800; color: #6ea8f0;
        }
        .titulo-seccion { font-weight: 800; letter-spacing: -.02em; }
        .texto-muted { color: var(--cf-muted) !important; }
        .seccion { padding: 4.5rem 0; }
        .seccion-compacta { padding: 2.5rem 0; }
        .divisor { border-top: 1px solid var(--cf-border-soft); }

        /* ---------- Hero ---------- */
        .hero {
            position: relative;
            min-height: 76vh;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(6, 7, 11, .98) 0%, rgba(6, 7, 11, .82) 42%, rgba(6, 7, 11, .25) 100%),
                url('{{ asset('img/hero-reparacion.jpg') }}') center/cover no-repeat;
            border-bottom: 1px solid var(--cf-border);
        }
        .hero-titulo {
            font-size: clamp(2.8rem, 6.2vw, 4.9rem);
            font-weight: 800; line-height: 1.02; letter-spacing: -.035em;
        }
        .hero-texto { font-size: 1.12rem; color: #c3cbdc; max-width: 560px; }
        .hero-panel {
            background: rgba(10, 12, 18, .6);
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 20px; padding: 1.2rem;
            backdrop-filter: blur(8px);
        }

        /* ---------- Botones ---------- */
        .btn { font-weight: 700; border-radius: 10px; padding: .62rem 1.05rem; font-size: .92rem; }
        .btn-cf {
            background: linear-gradient(135deg, var(--cf-blue), var(--cf-blue-dark));
            border: 0; color: #fff;
            box-shadow: 0 8px 22px rgba(21, 101, 192, .28);
        }
        .btn-cf:hover, .btn-cf:focus { background: linear-gradient(135deg, #3d8bee, #1a6fce); color: #fff; }
        .btn-outline-cf { border: 1px solid #34405a; color: #dbe4f3; background: transparent; }
        .btn-outline-cf:hover { border-color: var(--cf-blue); color: #fff; background: rgba(47, 125, 225, .12); }
        .btn-ghost { background: rgba(255, 255, 255, .06); color: #fff; border: 1px solid rgba(255, 255, 255, .1); }
        .btn-ghost:hover { background: rgba(255, 255, 255, .12); color: #fff; }
        .btn-danger-soft { background: rgba(239, 68, 68, .12); color: #fca5a5; border: 1px solid rgba(239, 68, 68, .35); }
        .btn-danger-soft:hover { background: rgba(239, 68, 68, .2); color: #fecaca; }
        .btn-sm { padding: .35rem .65rem; font-size: .82rem; border-radius: 8px; }

        /* ---------- Tarjetas ---------- */
        .card { background: var(--cf-surface); border: 1px solid var(--cf-border); border-radius: var(--cf-radius); color: var(--cf-text); }
        .card-header { background: transparent; border-bottom: 1px solid var(--cf-border); font-weight: 700; }
        .card-footer { background: transparent; border-top: 1px solid var(--cf-border); }
        .cf-card-soft { background: var(--cf-surface-2); border: 1px solid var(--cf-border); border-radius: var(--cf-radius); }

        .producto-card { overflow: hidden; transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease; }
        .producto-card:hover {
            transform: translateY(-4px); border-color: #31507f;
            box-shadow: 0 18px 40px rgba(0, 0, 0, .45);
        }
        .producto-card .card-body { padding: 1rem 1.05rem 1.1rem; }
        .producto-card h3 a { color: #fff; }
        .producto-card h3 a:hover { color: #9ec6f8; }
        .producto-imagen { height: 195px; width: 100%; object-fit: cover; display: block; background: #0a0d15; }
        .producto-placeholder {
            height: 195px; display: grid; place-items: center;
            background:
                radial-gradient(280px 140px at 50% 0%, rgba(47, 125, 225, .22), transparent 70%),
                linear-gradient(145deg, #121a2a, #090c13);
            color: #3d5f93; font-size: 3.1rem;
        }
        .sku { font-size: .7rem; letter-spacing: .06em; color: #6b7690; font-weight: 700; }
        .precio { font-size: 1.3rem; font-weight: 800; color: #fff; letter-spacing: -.02em; }
        .chip-mini {
            display: inline-block; font-size: .68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .05em; color: #9db4d8; background: #161d2b;
            border: 1px solid #273249; border-radius: 6px; padding: .22rem .5rem;
        }

        /* ---------- Categorías / chips ---------- */
        .chip {
            display: inline-flex; align-items: center; gap: .35rem;
            border: 1px solid var(--cf-border); color: #aeb8cb; background: #0e1118;
            border-radius: 999px; padding: .45rem .9rem; font-size: .84rem; font-weight: 600;
            text-decoration: none; white-space: nowrap; transition: all .15s ease;
        }
        .chip:hover, .chip.activo { background: var(--cf-blue); border-color: var(--cf-blue); color: #fff; }
        .categoria-tile { display: block; padding: 1.2rem; border-radius: 14px; background: var(--cf-surface); border: 1px solid var(--cf-border); transition: all .2s ease; height: 100%; }
        .categoria-tile:hover { border-color: #31507f; transform: translateY(-3px); }
        .categoria-icono { width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center; background: var(--cf-blue-soft); color: #7fb2f5; font-size: 1.25rem; }

        /* ---------- KPIs ---------- */
        .kpi {
            height: 100%; padding: 1.15rem 1.2rem; border-radius: 14px;
            background: linear-gradient(160deg, #121621, #0b0d13);
            border: 1px solid var(--cf-border);
        }
        .kpi-icono { width: 40px; height: 40px; border-radius: 11px; display: grid; place-items: center; font-size: 1.1rem; background: var(--cf-blue-soft); color: #7fb2f5; }
        .kpi-valor { font-size: 1.85rem; font-weight: 800; letter-spacing: -.03em; line-height: 1.1; }
        .kpi-etiqueta { font-size: .78rem; color: var(--cf-muted); font-weight: 600; text-transform: uppercase; letter-spacing: .06em; }
        .kpi-icono.verde { background: rgba(34, 197, 94, .12); color: #86efac; }
        .kpi-icono.dorado { background: rgba(234, 179, 8, .12); color: #fde047; }
        .kpi-icono.rojo { background: rgba(239, 68, 68, .12); color: #fca5a5; }
        .kpi-icono.morado { background: rgba(168, 85, 247, .14); color: #d8b4fe; }

        /* ---------- Insignias de rol ---------- */
        .badge-rol {
            display: inline-flex; align-items: center; gap: .3rem;
            padding: .3rem .6rem; border-radius: 999px;
            font-size: .68rem; font-weight: 800; text-transform: uppercase; letter-spacing: .05em;
        }
        .badge-admin { background: rgba(239, 68, 68, .13); color: #fca5a5; border: 1px solid rgba(239, 68, 68, .35); }
        .badge-gerente { background: rgba(234, 179, 8, .12); color: #fde047; border: 1px solid rgba(234, 179, 8, .35); }
        .badge-cliente { background: rgba(47, 125, 225, .14); color: #93c5fd; border: 1px solid rgba(47, 125, 225, .35); }
        .badge-suave { background: #171d29; color: #b7c2d6; border: 1px solid #2a3448; font-weight: 600; }

        /* ---------- Formularios ---------- */
        .form-label { font-weight: 600; font-size: .85rem; color: #c6cfdf; margin-bottom: .35rem; }
        .form-control, .form-select {
            background-color: #090b11; border: 1px solid #2a3142; color: var(--cf-text);
            border-radius: 10px; padding: .6rem .75rem; font-size: .92rem;
        }
        .form-control::placeholder { color: #5d687f; }
        .form-control:focus, .form-select:focus {
            background-color: #090b11; color: #fff; border-color: var(--cf-blue);
            box-shadow: 0 0 0 .2rem rgba(47, 125, 225, .15);
        }
        .form-select option { background: #0d0f16; }
        .form-check-input { background-color: #0a0c12; border-color: #39435a; }
        .form-check-input:checked { background-color: var(--cf-blue); border-color: var(--cf-blue); }
        .form-check-label { font-size: .9rem; color: #c6cfdf; }
        .form-text { color: #7f8aa3; }
        .input-group-text { background: #0d1017; border-color: #2a3142; color: #8b97ae; }
        .invalid-feedback { color: #fca5a5; }
        .form-control.is-invalid, .form-select.is-invalid { border-color: #b91c1c; }
        .auth-card { width: 100%; max-width: 470px; margin-inline: auto; }
        .auth-card-ancho { width: 100%; max-width: 760px; margin-inline: auto; }

        /* ---------- Alertas ---------- */
        .cf-alert { border-radius: 12px; border: 1px solid; padding: .85rem 1rem; font-size: .9rem; }
        .cf-alert-success { background: rgba(34, 197, 94, .1); border-color: rgba(34, 197, 94, .35); color: #bbf7d0; }
        .cf-alert-danger { background: rgba(239, 68, 68, .1); border-color: rgba(239, 68, 68, .35); color: #fecaca; }
        .cf-alert-info { background: rgba(47, 125, 225, .1); border-color: rgba(47, 125, 225, .35); color: #bfdbfe; }
        .cf-alert-warning { background: rgba(234, 179, 8, .1); border-color: rgba(234, 179, 8, .35); color: #fef08a; }

        /* ---------- Tablas ---------- */
        .table { --bs-table-bg: transparent; --bs-table-color: var(--cf-text); --bs-table-border-color: var(--cf-border); margin-bottom: 0; }
        .table > thead th {
            font-size: .7rem; text-transform: uppercase; letter-spacing: .07em;
            color: #8b97ae; font-weight: 700; border-bottom: 1px solid var(--cf-border);
            padding: .8rem .75rem; white-space: nowrap;
        }
        .table > tbody > tr > td { padding: .8rem .75rem; vertical-align: middle; border-color: var(--cf-border-soft); font-size: .9rem; }
        .table-hover > tbody > tr:hover > * { --bs-table-accent-bg: rgba(255, 255, 255, .02); color: #fff; }

        /* ---------- Paginación ---------- */
        .pagination { --bs-pagination-bg: #0d1017; --bs-pagination-border-color: var(--cf-border); --bs-pagination-color: #c3ccdd; --bs-pagination-hover-bg: #1a1f2c; --bs-pagination-hover-color: #fff; --bs-pagination-hover-border-color: #31507f; --bs-pagination-active-bg: var(--cf-blue); --bs-pagination-active-border-color: var(--cf-blue); --bs-pagination-disabled-bg: #0a0c12; --bs-pagination-disabled-color: #5d687f; --bs-pagination-disabled-border-color: var(--cf-border); }
        .pagination .page-link { border-radius: 8px; margin: 0 2px; font-size: .85rem; }
        .pagination .page-item.active .page-link { color: #fff; }

        /* ---------- Pie de página ---------- */
        .cf-footer { border-top: 1px solid var(--cf-border); background: #05060a; margin-top: 3rem; }
        .cf-footer h6 { font-size: .75rem; text-transform: uppercase; letter-spacing: .12em; color: #8b97ae; font-weight: 800; }
        .cf-footer a { color: #b6c0d2; font-size: .9rem; }
        .cf-footer a:hover { color: #fff; }

        /* ---------- Varios ---------- */
        .log-viewer {
            background: #05070c; border: 1px solid var(--cf-border); border-radius: 12px;
            padding: 1rem; max-height: 460px; overflow: auto;
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: .78rem; line-height: 1.55; white-space: pre-wrap; word-break: break-word;
        }
        .log-info { color: #7dd3fc; }
        .log-warning { color: #fde047; }
        .log-error { color: #fca5a5; }
        .log-fecha { color: #64748b; }
        .qr-caja { background: #fff; padding: 12px; border-radius: 12px; display: inline-block; }
        .codigo-recuperacion { font-family: ui-monospace, monospace; background: #0a0d13; border: 1px dashed #31507f; border-radius: 8px; padding: .35rem .6rem; color: #bfdbfe; letter-spacing: .04em; }
        .timeline-item { border-left: 2px solid #2a3448; padding-left: 1rem; position: relative; }
        .timeline-item::before { content: ''; position: absolute; left: -5px; top: .35rem; width: 8px; height: 8px; border-radius: 50%; background: var(--cf-blue); }
        .empty-state { text-align: center; padding: 3rem 1rem; color: var(--cf-muted); }
        .empty-state i { font-size: 2.6rem; color: #3b4a68; display: block; margin-bottom: .6rem; }
        .ratio-video { border-radius: 16px; overflow: hidden; border: 1px solid #2a3448; box-shadow: 0 20px 50px rgba(0, 0, 0, .6); }
        .enlace-sutil { color: #b6c0d2; }
        .enlace-sutil:hover { color: #fff; }
        .separador-puntos { color: #4a5568; margin: 0 .4rem; }
        .min-w-0 { min-width: 0; }
        .texto-ajustado { overflow-wrap: anywhere; }

        @media (max-width: 991.98px) {
            .cf-navbar .navbar-collapse { padding-top: .75rem; }
            .cf-navbar .nav-link { padding: .55rem .4rem; }
            .navbar-usuario { margin-top: .75rem; }
            .hero { min-height: 68vh; }
        }
        @media (max-width: 575.98px) {
            .seccion { padding: 3rem 0; }
            .hero-titulo { font-size: 2.6rem; }
            .kpi-valor { font-size: 1.55rem; }
        }
    </style>
    @stack('estilos')
</head>
<body>
    <a class="skip-link" href="#contenido">Saltar al contenido</a>

    <nav class="navbar navbar-expand-lg navbar-dark cf-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}" aria-label="CazFixt, inicio">
                <img src="{{ asset('img/logo.png') }}" alt="CazFixt">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                    aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('productos.*') ? 'active' : '' }}" href="{{ route('productos.index') }}">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}" href="{{ route('categorias.index') }}">Categorías</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('quienes-somos') ? 'active' : '' }}" href="{{ route('quienes-somos') }}">Quiénes somos</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('ubicacion') ? 'active' : '' }}" href="{{ route('ubicacion') }}">Ubicación</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contacto') ? 'active' : '' }}" href="{{ route('contacto') }}">Contacto</a></li>

                    @auth
                        @can('viewAny', App\Models\Venta::class)
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('ventas.*') ? 'active' : '' }}" href="{{ route('ventas.index') }}">{{ auth()->user()->can('ver-todas-las-ventas') ? 'Ventas' : 'Mis compras' }}</a></li>
                        @endcan
                        @can('viewAny', App\Models\Usuario::class)
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}" href="{{ route('usuarios.index') }}">Usuarios</a></li>
                        @endcan
                        @can('ver-bitacoras')
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('bitacoras.*') ? 'active' : '' }}" href="{{ route('bitacoras.index') }}">Bitácoras</a></li>
                        @endcan
                    @endauth
                </ul>

                <div class="d-flex align-items-lg-center gap-2 flex-column flex-lg-row">
                    @guest
                        <a class="btn btn-outline-cf btn-sm" href="{{ route('login') }}">Iniciar sesión</a>
                        <a class="btn btn-cf btn-sm" href="{{ route('registro') }}">Crear cuenta</a>
                    @else
                        @can('create', App\Models\Producto::class)
                            <a class="btn btn-cf btn-sm d-none d-lg-inline-flex" href="{{ route('productos.create') }}">
                                <i class="bi bi-plus-lg me-1"></i> Publicar producto
                            </a>
                        @endcan

                        <div class="dropdown">
                            <button class="navbar-usuario btn btn-link p-0 text-decoration-none dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="avatar">{{ auth()->user()->iniciales }}</span>
                                <span class="d-none d-xl-inline">{{ auth()->user()->nombre }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li class="px-3 py-2">
                                    <div class="fw-bold text-white">{{ auth()->user()->nombre_completo }}</div>
                                    <div class="small texto-muted">{{ auth()->user()->correo }}</div>
                                    <span class="{{ auth()->user()->rol->claseInsignia() }} mt-2">{{ auth()->user()->rol->etiqueta() }}</span>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Mi panel</a></li>
                                <li><a class="dropdown-item" href="{{ route('carrito.index') }}"><i class="bi bi-cart3 me-2"></i>Resumen de compra</a></li>
                                <li><a class="dropdown-item" href="{{ route('perfil.edit') }}"><i class="bi bi-person-gear me-2"></i>Mi perfil</a></li>
                                @can('ver-bitacoras')
                                    <li><a class="dropdown-item" href="{{ route('bitacoras.index') }}"><i class="bi bi-journal-text me-2"></i>Bitácoras AAA</a></li>
                                @endcan
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    @include('partials.flash')

    <main id="contenido" class="@yield('contenedor', 'container py-4 py-lg-5')">
        @yield('contenido')
    </main>

    <footer class="cf-footer">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-4">
                    <img src="{{ asset('img/logo.png') }}" alt="CazFixt" style="height: 34px;" class="mb-3">
                    <p class="texto-muted small mb-0">
                        Taller especializado en reparación de dispositivos móviles y e-commerce de refacciones,
                        herramientas y accesorios. Diagnóstico honesto, refacciones de calidad y garantía.
                    </p>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="mb-3">Tienda</h6>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a href="{{ route('productos.index') }}">Catálogo</a></li>
                        <li><a href="{{ route('categorias.index') }}">Categorías</a></li>
                        @can('ver-panel-administracion')
                            <li><a href="{{ route('diagrama-er') }}">Diagrama ER</a></li>
                        @endcan
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="mb-3">CazFixt</h6>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a href="{{ route('quienes-somos') }}">Quiénes somos</a></li>
                        <li><a href="{{ route('mision-vision') }}">Misión y visión</a></li>
                        <li><a href="{{ route('ubicacion') }}">Ubicación</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="mb-3">Contacto</h6>
                    <ul class="list-unstyled d-grid gap-2 mb-0 small">
                        <li class="texto-muted"><i class="bi bi-geo-alt me-2"></i>Tuxtla Gutiérrez, Chiapas, México</li>
                        <li class="texto-muted"><i class="bi bi-telephone me-2"></i>961 192 4644</li>
                        <li class="texto-muted"><i class="bi bi-envelope me-2"></i>cazivannunez@gmail.com</li>
                        <li class="texto-muted"><i class="bi bi-clock me-2"></i>Lun a sáb · 9:00 a 19:00 h</li>
                    </ul>
                </div>
            </div>
            <div class="divisor mt-4 pt-4 d-flex flex-column flex-md-row justify-content-between gap-2 small texto-muted">
                <span>© {{ now()->year }} CazFixt — Reparación de dispositivos móviles.</span>
                <span>Laravel {{ Illuminate\Foundation\Application::VERSION }} · PHP {{ PHP_VERSION }}</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
