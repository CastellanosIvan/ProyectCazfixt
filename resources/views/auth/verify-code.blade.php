@extends('layouts.app')

@section('titulo', 'Verificar acceso')

@section('contenido')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card p-4 p-lg-5">
                <div class="text-center mb-4">
                    <span class="kpi-icono d-inline-grid mb-3"><i class="bi bi-shield-lock"></i></span>
                    <h1 class="h4 fw-bold">Confirma tu acceso</h1>
                    <p class="texto-muted mb-0">Enviamos un código de seis dígitos a <strong>{{ $correo }}</strong>.</p>
                </div>

                @if (session('error'))
                    <div class="cf-alert cf-alert-danger mb-3">{{ session('error') }}</div>
                @endif
                @if (session('success'))
                    <div class="cf-alert cf-alert-success mb-3">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('login.verificar.codigo') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="codigo" class="form-label">Código de verificación</label>
                        <input type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" minlength="6"
                               id="codigo" name="codigo" value="{{ old('codigo') }}"
                               class="form-control form-control-lg text-center letter-spacing-otp @error('codigo') is-invalid @enderror"
                               autocomplete="one-time-code" required autofocus>
                        @error('codigo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">El código vence en 5 minutos y sólo puede utilizarse una vez.</div>
                    </div>
                    <button type="submit" class="btn btn-cf w-100">Verificar y entrar</button>
                </form>

                <form method="POST" action="{{ route('login.reenviar') }}" class="text-center mt-3">
                    @csrf
                    <button type="submit" class="btn btn-link">No recibí el código, reenviarlo</button>
                </form>

                <div class="text-center mt-2">
                    <a href="{{ route('login') }}" class="small texto-muted">Cancelar y volver al inicio de sesión</a>
                </div>
            </div>
        </div>
    </div>
@endsection
