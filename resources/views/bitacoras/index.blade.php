@extends('layouts.app')

@section('titulo', 'Bitácoras AAA')

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <span class="eyebrow">Auditoría</span>
            <h1 class="titulo-seccion h2 mt-2 mb-1">Bitácoras AAA</h1>
            <p class="texto-muted mb-0">
                Autenticación, autorización y auditoría. Archivos en <code>storage/logs/</code>.
            </p>
        </div>
        <span class="badge badge-rol badge-admin"><i class="bi bi-lock me-1"></i>Acceso exclusivo del Administrador</span>
    </div>

    <ul class="nav nav-pills gap-2 mb-3" role="tablist">
        @foreach ($bitacoras as $canal => $lineas)
            <li class="nav-item" role="presentation">
                <button class="chip {{ $loop->first ? 'activo' : '' }}" data-bs-toggle="pill"
                        data-bs-target="#canal-{{ $canal }}" type="button" role="tab">
                    <i class="bi bi-file-earmark-text"></i> {{ ucfirst($canal) }}
                    <span class="badge badge-suave">{{ count($lineas) }}</span>
                </button>
            </li>
        @endforeach
    </ul>

    <div class="tab-content">
        @foreach ($bitacoras as $canal => $lineas)
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="canal-{{ $canal }}" role="tabpanel">
                <div class="card p-3 p-lg-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h2 class="h6 fw-bold mb-0">Bitácora de {{ $canal }}</h2>
                            <span class="small texto-muted">Mostrando las últimas {{ count($lineas) }} entradas.</span>
                        </div>
                        <form method="POST" action="{{ route('bitacoras.clear', $canal) }}"
                              onsubmit="return confirm('¿Vaciar la bitácora de {{ $canal }}? Se registrará la acción en autenticación.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger-soft btn-sm"><i class="bi bi-eraser me-1"></i>Vaciar bitácora</button>
                        </form>
                    </div>

                    @if (empty($lineas))
                        <div class="empty-state">
                            <i class="bi bi-journal"></i>
                            <p class="mb-0">Sin registros todavía.</p>
                        </div>
                    @else
                        <pre class="log-viewer mb-0">@foreach ($lineas as $linea)
@php
    $clase = str_contains($linea, '.WARNING') ? 'log-warning' : (str_contains($linea, '.ERROR') || str_contains($linea, '.CRITICAL') ? 'log-error' : 'log-info');
    $partes = explode(' ', $linea, 2);
@endphp
<span class="log-fecha">{{ $partes[0] ?? '' }}</span> <span class="{{ $clase }}">{{ $partes[1] ?? $linea }}</span>
@endforeach</pre>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endsection
