@extends('layouts.app')

@section('titulo', 'Mi perfil')

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <span class="eyebrow">Cuenta</span>
            <h1 class="titulo-seccion h2 mt-2 mb-1">Mi perfil</h1>
            <div class="d-flex align-items-center gap-2">
                <span class="{{ $usuario->rol->claseInsignia() }}">{{ $usuario->rol->etiqueta() }}</span>
                <span class="small texto-muted">Miembro desde {{ $usuario->created_at->translatedFormat('F Y') }}</span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card p-4 p-lg-5">
                <h2 class="h5 fw-bold mb-1">Datos personales</h2>
                <p class="small texto-muted mb-4">Actualiza tu información de contacto.</p>

                <form method="POST" action="{{ route('perfil.update') }}" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $usuario->nombre) }}"
                                   class="form-control @error('nombre') is-invalid @enderror" minlength="2" maxlength="80" required>
                            @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos', $usuario->apellidos) }}"
                                   class="form-control @error('apellidos') is-invalid @enderror" minlength="2" maxlength="120" required>
                            @error('apellidos')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-7">
                            <label for="correo" class="form-label">Correo electrónico</label>
                            <input type="email" id="correo" name="correo" value="{{ old('correo', $usuario->correo) }}"
                                   class="form-control @error('correo') is-invalid @enderror" maxlength="190" required>
                            @error('correo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5">
                            <label for="telefono" class="form-label">Teléfono <span class="texto-muted">(opcional)</span></label>
                            <input type="tel" id="telefono" name="telefono" value="{{ old('telefono', $usuario->telefono) }}"
                                   class="form-control @error('telefono') is-invalid @enderror" maxlength="20" placeholder="961 123 4567">
                            @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-cf"><i class="bi bi-check2-circle me-1"></i>Guardar datos</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card p-4 mb-4">
                <h2 class="h6 fw-bold mb-1">Cambiar contraseña</h2>
                <p class="small texto-muted mb-3">Se cerrarán las demás sesiones la próxima vez que ingreses.</p>

                <form method="POST" action="{{ route('perfil.password') }}" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="actual" class="form-label">Contraseña actual</label>
                        <input type="password" id="actual" name="actual"
                               class="form-control @error('actual') is-invalid @enderror" required autocomplete="current-password">
                        @error('actual')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="clave" class="form-label">Nueva contraseña</label>
                        <input type="password" id="clave" name="clave"
                               class="form-control @error('clave') is-invalid @enderror" minlength="8" required autocomplete="new-password">
                        @error('clave')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Mayúscula, minúscula y número.</div>
                    </div>
                    <div class="mb-3">
                        <label for="clave_confirmation" class="form-label">Confirmar nueva contraseña</label>
                        <input type="password" id="clave_confirmation" name="clave_confirmation"
                               class="form-control" minlength="8" required autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-outline-cf w-100">Actualizar contraseña</button>
                </form>
            </div>

            <div class="card p-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="kpi-icono verde"><i class="bi bi-shield-check"></i></span>
                    <div>
                        <div class="fw-bold">Seguridad de la cuenta</div>
                        <div class="small texto-muted">Tu acceso se protege con correo y contraseña.</div>
                    </div>
                </div>
                <p class="small texto-muted mt-3 mb-0">Puedes actualizar tu contraseña desde este perfil cuando lo necesites.</p>
            </div>
        </div>
    </div>
@endsection
