@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <div class="row justify-content-center align-items-center g-5">
        <div class="col-lg-6 d-none d-lg-block">
            <span class="eyebrow">Bienvenido de vuelta</span>
            <h1 class="titulo-seccion display-6 mt-2">Tu taller y tu tienda,<br>en un solo lugar.</h1>
            <p class="texto-muted mt-3" style="max-width: 460px;">
                Administra el catálogo, registra ventas, revisa tus compras o publica tus propias refacciones.
                Todo con la seguridad de CazFixt.
            </p>

            <div class="card overflow-hidden mt-4" style="max-width: 520px;">
                <img src="{{ asset('img/hero-reparacion.jpg') }}" alt="Técnico reparando un dispositivo móvil"
                     class="w-100" style="height: 240px; object-fit: cover;">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-2 small texto-muted">
                        <i class="bi bi-shield-lock text-primary"></i>
                        Acceso protegido con verificación en dos pasos opcional.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-9 col-lg-5">
            <div class="card p-4 p-lg-5">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="kpi-icono"><i class="bi bi-box-arrow-in-right"></i></span>
                    <h1 class="h4 fw-bold mb-0">Iniciar sesión</h1>
                </div>
                <p class="texto-muted small mb-4">Ingresa tus credenciales para acceder a tu panel según tu rol.</p>

                <form method="POST" action="{{ route('login') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <input type="email" id="correo" name="correo" value="{{ old('correo') }}"
                               class="form-control @error('correo') is-invalid @enderror"
                               placeholder="ejemplo@cazfixt.test" required autofocus autocomplete="username">
                        @error('correo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="clave" class="form-label">Contraseña</label>
                        <input type="password" id="clave" name="clave"
                               class="form-control @error('clave') is-invalid @enderror"
                               placeholder="••••••••" required autocomplete="current-password">
                        @error('clave')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="recordarme" name="recordarme" value="1"
                               {{ old('recordarme') ? 'checked' : '' }}>
                        <label class="form-check-label" for="recordarme">Recordarme en este equipo</label>
                    </div>

                    <button type="submit" class="btn btn-cf w-100">Entrar</button>

                    <p class="text-center small texto-muted mt-4 mb-0">
                        ¿Aún no tienes cuenta?
                        <a href="{{ route('registro') }}" class="fw-semibold">Regístrate aquí</a>
                    </p>
                </form>

                <hr class="border-secondary opacity-25 my-4">

                <div>
                    <p class="small texto-muted mb-2">
                        <i class="bi bi-lightning-charge me-1"></i>
                        Acceso rápido de demostración · contraseña <code class="text-success">Password123</code>
                    </p>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-cf btn-sm d-flex justify-content-between align-items-center demo-acceso"
                                data-correo="admin@cazfixt.test">
                            <span><i class="bi bi-person-fill-gear me-2"></i>admin@cazfixt.test</span>
                            <span class="badge-rol badge-admin">Administrador</span>
                        </button>
                        <button type="button" class="btn btn-outline-cf btn-sm d-flex justify-content-between align-items-center demo-acceso"
                                data-correo="empleado@cazfixt.test">
                            <span><i class="bi bi-person-badge me-2"></i>empleado@cazfixt.test</span>
                            <span class="badge-rol badge-empleado">Empleado</span>
                        </button>
                        <button type="button" class="btn btn-outline-cf btn-sm d-flex justify-content-between align-items-center demo-acceso"
                                data-correo="cliente@cazfixt.test">
                            <span><i class="bi bi-person me-2"></i>cliente@cazfixt.test</span>
                            <span class="badge-rol badge-cliente">Cliente</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.demo-acceso').forEach((boton) => {
            boton.addEventListener('click', () => {
                document.getElementById('correo').value = boton.dataset.correo;
                document.getElementById('clave').value = 'Password123';
                document.querySelector('form[method="POST"]').submit();
            });
        });
    </script>
@endpush
