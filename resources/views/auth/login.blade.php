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
                        <div class="input-group">
                            <input type="password" id="clave" name="clave"
                                   class="form-control @error('clave') is-invalid @enderror"
                                   placeholder="••••••••" required autocomplete="current-password">
                            <button class="btn btn-outline-cf" type="button" id="alternarClave"
                                    aria-label="Mostrar contraseña" aria-pressed="false" title="Mostrar contraseña">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('clave')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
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

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const campoClave = document.getElementById('clave');
        const botonAlternarClave = document.getElementById('alternarClave');

        botonAlternarClave.addEventListener('click', () => {
            const mostrar = campoClave.type === 'password';
            campoClave.type = mostrar ? 'text' : 'password';
            botonAlternarClave.setAttribute('aria-pressed', String(mostrar));
            botonAlternarClave.setAttribute('aria-label', mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña');
            botonAlternarClave.title = mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña';
            botonAlternarClave.innerHTML = `<i class="bi ${mostrar ? 'bi-eye-slash' : 'bi-eye'}" aria-hidden="true"></i>`;
        });
    </script>
@endpush
