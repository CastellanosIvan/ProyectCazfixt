@extends('layouts.app')

@section('titulo', 'Carrito de compra')

@section('contenido')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <span class="eyebrow">Compra</span>
            <h1 class="titulo-seccion h2 mt-2 mb-1">Carrito de compra</h1>
            <p class="texto-muted mb-0">Selecciona todo para pagar el carrito completo o sólo los productos que necesites ahora.</p>
        </div>
        <a class="btn btn-outline-cf" href="{{ route('productos.index') }}">
            <i class="bi bi-arrow-left me-1"></i>Seguir comprando
        </a>
    </div>

    @if ($errors->has('carrito'))
        <div class="cf-alert cf-alert-danger mb-3">{{ $errors->first('carrito') }}</div>
    @endif

    <form id="checkout-form" method="POST" action="{{ route('carrito.checkout') }}" enctype="multipart/form-data">
        @csrf
    </form>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card overflow-hidden">
                <div class="card-header py-3 d-flex justify-content-between align-items-center gap-3">
                    <span><i class="bi bi-cart3 me-2"></i>Productos en tu carrito</span>
                    @if ($items->isNotEmpty())
                        <label class="small texto-muted d-flex align-items-center gap-2 mb-0">
                            <input type="checkbox" class="form-check-input mt-0" id="seleccionar-todo" form="checkout-form" checked>
                            Seleccionar todo
                        </label>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 44px;"></th>
                                <th>Producto</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-end">Precio</th>
                                <th class="text-end">Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                <tr>
                                    <td>
                                        <input class="form-check-input carrito-seleccion" type="checkbox"
                                               name="seleccionados[]" value="{{ $item['producto']->id }}"
                                               data-cantidad="{{ $item['cantidad'] }}"
                                               data-subtotal="{{ $item['subtotal'] }}"
                                               form="checkout-form" checked
                                               aria-label="Seleccionar {{ $item['producto']->nombre }}">
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $item['producto']->nombre }}</div>
                                        <div class="small texto-muted">{{ $item['producto']->existencia }} disponibles</div>
                                    </td>
                                    <td class="text-center">{{ $item['cantidad'] }}</td>
                                    <td class="text-end">${{ number_format((float) $item['producto']->precio, 2) }}</td>
                                    <td class="text-end fw-semibold">${{ number_format($item['subtotal'], 2) }}</td>
                                    <td class="text-end">
                                        <form method="POST" action="{{ route('carrito.remove', $item['producto']) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger-soft" type="submit" aria-label="Quitar producto">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <i class="bi bi-cart3"></i>
                                            <p class="mb-2">Aún no has seleccionado productos.</p>
                                            <a class="btn btn-cf btn-sm" href="{{ route('productos.index') }}">Explorar catálogo</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card p-4 position-sticky" style="top: 92px;">
                <h2 class="h5 fw-bold mb-3">Resumen de pago</h2>
                <div class="d-flex justify-content-between mb-2">
                    <span class="texto-muted">Productos seleccionados</span>
                    <span id="carrito-unidades">{{ $items->sum('cantidad') }} unidades</span>
                </div>
                <div class="divisor my-3"></div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Total seleccionado</span>
                    <span class="precio" id="carrito-total">${{ number_format($total, 2) }}</span>
                </div>
                @if ($items->isNotEmpty())
                    <label for="comprobante-carrito" class="form-label mt-4">Comprobante de pago</label>
                    <input type="file" id="comprobante-carrito" name="comprobante" form="checkout-form" accept="application/pdf,image/jpeg,image/png,image/webp" class="form-control @error('comprobante') is-invalid @enderror" required>
                    @error('comprobante')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <div class="form-text">PDF, JPG, PNG o WEBP · máximo 5 MB.</div>
                    <button class="btn btn-cf w-100 mt-4" type="submit" form="checkout-form">
                        <i class="bi bi-bag-check me-2"></i>Pagar seleccionados
                    </button>
                    <p class="small texto-muted mt-2 mb-0">Los productos que no selecciones permanecerán en tu carrito.</p>
                    <form class="mt-3" method="POST" action="{{ route('carrito.clear') }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-cf w-100" type="submit">Vaciar carrito</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const seleccionarTodo = document.getElementById('seleccionar-todo');
            const selecciones = [...document.querySelectorAll('.carrito-seleccion')];
            const total = document.getElementById('carrito-total');
            const unidades = document.getElementById('carrito-unidades');

            const actualizarResumen = () => {
                const activas = selecciones.filter((checkbox) => checkbox.checked);
                const importe = activas.reduce((suma, checkbox) => suma + Number(checkbox.dataset.subtotal || 0), 0);
                const cantidad = activas.reduce((suma, checkbox) => suma + Number(checkbox.dataset.cantidad || 0), 0);
                if (unidades) unidades.textContent = `${cantidad} unidad${cantidad === 1 ? '' : 'es'} seleccionada${cantidad === 1 ? '' : 's'}`;
                if (total) total.textContent = importe.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
                if (seleccionarTodo) {
                    seleccionarTodo.checked = activas.length === selecciones.length;
                    seleccionarTodo.indeterminate = activas.length > 0 && activas.length < selecciones.length;
                }
            };

            seleccionarTodo?.addEventListener('change', () => {
                selecciones.forEach((checkbox) => { checkbox.checked = seleccionarTodo.checked; });
                actualizarResumen();
            });
            selecciones.forEach((checkbox) => checkbox.addEventListener('change', actualizarResumen));
            actualizarResumen();
        })();
    </script>
@endpush
