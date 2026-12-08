@extends('layouts.app')

@section('titulo', 'Crear cuenta')

@section('contenido')
    <div class="auth-card-ancho">
        <div class="text-center mb-4">
            <span class="eyebrow">Únete a CazFixt</span>
            <h1 class="titulo-seccion h2 mt-2">Crear cuenta de Cliente</h1>
            <p class="texto-muted mb-0">Compra refacciones y publica tus propios productos cuando quieras.</p>
        </div>

        <div class="card p-4 p-lg-5">
            <form method="POST" action="{{ route('registro') }}" novalidate>
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}"
                               class="form-control @error('nombre') is-invalid @enderror" required maxlength="80"
                               autocomplete="given-name" placeholder="Ej. Ana">
                        @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="apellidos" class="form-label">Apellidos</label>
                        <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos') }}"
                               class="form-control @error('apellidos') is-invalid @enderror" required maxlength="120"
                               autocomplete="family-name" placeholder="Ej. López Pérez">
                        @error('apellidos')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <input type="email" id="correo" name="correo" value="{{ old('correo') }}"
                               class="form-control @error('correo') is-invalid @enderror" required maxlength="190"
                               autocomplete="username" placeholder="tucorreo@dominio.com">
                        @error('correo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="clave" class="form-label">Contraseña</label>
                        <input type="password" id="clave" name="clave"
                               class="form-control @error('clave') is-invalid @enderror" required minlength="8"
                               autocomplete="new-password" placeholder="Mínimo 8 caracteres">
                        @error('clave')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Incluye mayúscula, minúscula y número.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="clave_confirmation" class="form-label">Confirmar contraseña</label>
                        <input type="password" id="clave_confirmation" name="clave_confirmation"
                               class="form-control" required minlength="8" autocomplete="new-password"
                               placeholder="Repite la contraseña">
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input @error('terminos') is-invalid @enderror" type="checkbox"
                                   id="terminos" name="terminos" value="1" {{ old('terminos') ? 'checked' : '' }} required>
                            <label class="form-check-label" for="terminos">
                                Acepto los términos y el aviso de privacidad de CazFixt.
                            </label>
                            @error('terminos')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-cf w-100">
                            <i class="bi bi-person-plus me-2"></i>Registrarme como Cliente
                        </button>
                    </div>
                </div>

                <p class="text-center small texto-muted mt-4 mb-0">
                    ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="fw-semibold">Inicia sesión</a>
                </p>
            </form>
        </div>

        <div class="cf-alert cf-alert-info mt-3">
            <i class="bi bi-info-circle me-1"></i>
            El registro público crea siempre cuentas con rol <strong>Cliente</strong>. Los roles de Empleado y
            Administrador sólo los asigna un administrador.
        </div>
    </div>
@endsection
