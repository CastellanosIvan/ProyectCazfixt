@if (session('success'))
    <div class="container mt-3">
        <div class="alert cf-alert cf-alert-success alert-dismissible fade show d-flex align-items-start gap-2" role="status">
            <i class="bi bi-check-circle-fill mt-1"></i>
            <div class="flex-grow-1">{{ session('success') }}</div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    </div>
@endif

@if (session('error'))
    <div class="container mt-3">
        <div class="alert cf-alert cf-alert-danger alert-dismissible fade show d-flex align-items-start gap-2" role="alert">
            <i class="bi bi-exclamation-octagon-fill mt-1"></i>
            <div class="flex-grow-1">{{ session('error') }}</div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    </div>
@endif

@if (session('warning'))
    <div class="container mt-3">
        <div class="alert cf-alert cf-alert-warning alert-dismissible fade show d-flex align-items-start gap-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill mt-1"></i>
            <div class="flex-grow-1">{{ session('warning') }}</div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    </div>
@endif

@if (session('status'))
    <div class="container mt-3">
        <div class="alert cf-alert cf-alert-info alert-dismissible fade show" role="status">
            {{ session('status') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    </div>
@endif

@if ($errors->any() && ! View::hasSection('ocultar-resumen-errores'))
    <div class="container mt-3">
        <div class="alert cf-alert cf-alert-danger alert-dismissible fade show d-flex align-items-start gap-2" role="alert">
            <i class="bi bi-shield-exclamation mt-1"></i>
            <div class="flex-grow-1">
                <strong class="d-block mb-1">Revisa la información:</strong>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    </div>
@endif
