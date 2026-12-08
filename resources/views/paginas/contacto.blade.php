@extends('layouts.app')

@section('titulo', 'Contáctanos')

@section('contenido')
    <div class="row g-4">
        <div class="col-lg-5">
            <span class="eyebrow">Estamos para ayudarte</span>
            <h1 class="titulo-seccion h2 mt-2">Contáctanos</h1>
            <p class="texto-muted mt-3">
                Cuéntanos qué equipo tienes y qué falla presenta. Un técnico te responderá con un diagnóstico
                preliminar y una cotización.
            </p>

            <div class="card p-4 mt-4">
                <div class="d-flex gap-3 mb-3">
                    <span class="kpi-icono verde"><i class="bi bi-whatsapp"></i></span>
                    <div>
                        <div class="fw-bold">WhatsApp</div>
                        <a class="small" href="https://wa.me/529611924644" target="_blank" rel="noopener">961 192 4644</a>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <span class="kpi-icono"><i class="bi bi-envelope"></i></span>
                    <div>
                        <div class="fw-bold">Correo</div>
                        <a class="small" href="mailto:cazivannunez@gmail.com">cazivannunez@gmail.com</a>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <span class="kpi-icono dorado"><i class="bi bi-geo-alt"></i></span>
                    <div>
                        <div class="fw-bold">Sucursal</div>
                        <a class="small" href="{{ route('ubicacion') }}">Tuxtla Gutiérrez, Chiapas · ver mapa</a>
                    </div>
                </div>
            </div>

            <div class="cf-alert cf-alert-info mt-3">
                <i class="bi bi-info-circle me-1"></i>
                Horario de atención: lunes a sábado de 9:00 a 19:00 h. Los mensajes enviados desde este formulario
                quedan registrados en la bitácora de contacto para su seguimiento.
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card p-4 p-lg-5">
                <h2 class="h5 fw-bold mb-3">Envíanos un mensaje</h2>

                <form method="POST" action="{{ route('contacto.store') }}" novalidate>
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nombre" class="form-label">Nombre completo</label>
                            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}"
                                   class="form-control @error('nombre') is-invalid @enderror" required maxlength="80"
                                   placeholder="Ej. Ana López">
                            @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="correo" class="form-label">Correo electrónico</label>
                            <input type="email" id="correo" name="correo" value="{{ old('correo') }}"
                                   class="form-control @error('correo') is-invalid @enderror" required maxlength="190"
                                   placeholder="tucorreo@dominio.com">
                            @error('correo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="telefono" class="form-label">Teléfono <span class="texto-muted">(opcional)</span></label>
                            <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}"
                                   class="form-control @error('telefono') is-invalid @enderror" maxlength="20"
                                   placeholder="961 123 4567">
                            @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="mensaje" class="form-label">Mensaje</label>
                            <textarea id="mensaje" name="mensaje" rows="5"
                                      class="form-control @error('mensaje') is-invalid @enderror" required
                                      minlength="20" maxlength="1000"
                                      placeholder="Describe tu equipo, la falla y desde cuándo ocurre...">{{ old('mensaje') }}</textarea>
                            @error('mensaje')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Mínimo 20 caracteres.</div>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input @error('privacidad') is-invalid @enderror" type="checkbox"
                                       id="privacidad" name="privacidad" value="1" {{ old('privacidad') ? 'checked' : '' }} required>
                                <label class="form-check-label" for="privacidad">
                                    Acepto el aviso de privacidad y el uso de mis datos para dar seguimiento a esta solicitud.
                                </label>
                                @error('privacidad')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-cf w-100">
                                <i class="bi bi-send me-2"></i>Enviar mensaje
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
