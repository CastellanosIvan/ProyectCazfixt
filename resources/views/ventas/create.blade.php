@extends('layouts.app')

@section('titulo', 'Registrar venta')

@section('contenido')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <span class="eyebrow">Punto de venta</span>
                <h1 class="titulo-seccion h2 mt-2 mb-1">Registrar venta</h1>
                <p class="texto-muted mb-0">
                    @can('vender-a-terceros')
                        Registra una venta en mostrador a nombre de un cliente.
                    @else
                        Confirma tu compra: el total se calcula con el precio actual del producto.
                    @endcan
                </p>
            </div>

            <div class="card p-4 p-lg-5">
                @if ($productos->isEmpty())
                    <div class="empty-state">
                        <i class="bi bi-box-seam"></i>
                        <p class="mb-2">No hay productos con existencias disponibles.</p>
                        <a class="btn btn-outline-cf btn-sm" href="{{ route('productos.index') }}">Volver al catálogo</a>
                    </div>
                @else
                    <form method="POST" action="{{ route('ventas.store') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="producto_id" class="form-label">Producto</label>
                            <select id="producto_id" name="producto_id"
                                    class="form-select @error('producto_id') is-invalid @enderror" required>
                                <option value="">Selecciona un producto...</option>
                                @foreach ($productos as $producto)
                                    <option value="{{ $producto->id }}"
                                            data-precio="{{ (float) $producto->precio }}"
                                            data-existencia="{{ $producto->existencia }}"
                                            @selected((int) old('producto_id', $productoSeleccionado) === $producto->id)>
                                        {{ $producto->nombre }} — ${{ number_format((float) $producto->precio, 2) }}
                                        ({{ $producto->existencia }} disp.)
                                    </option>
                                @endforeach
                            </select>
                            @error('producto_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="cantidad" class="form-label">Cantidad</label>
                                <input type="number" id="cantidad" name="cantidad" value="{{ old('cantidad', 1) }}"
                                       min="1" max="50" class="form-control @error('cantidad') is-invalid @enderror" required>
                                @error('cantidad')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text" id="stock-info">Máximo 50 unidades por operación.</div>
                            </div>

                            @can('vender-a-terceros')
                                <div class="col-md-8">
                                    <label for="cliente_id" class="form-label">Cliente <span class="texto-muted">(opcional)</span></label>
                                    <select id="cliente_id" name="cliente_id"
                                            class="form-select @error('cliente_id') is-invalid @enderror">
                                        <option value="">Venta a nombre del usuario actual</option>
                                        @foreach ($clientes as $cliente)
                                            <option value="{{ $cliente->id }}" @selected((int) old('cliente_id') === $cliente->id)>
                                                {{ $cliente->nombre_completo }} — {{ $cliente->correo }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('cliente_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            @endcan
                        </div>

                        <div class="cf-card-soft p-3 mt-4 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="kpi-etiqueta">Total estimado</div>
                                <div class="small texto-muted" id="detalle-total">Selecciona un producto</div>
                            </div>
                            <div class="precio" id="total-estimado" style="font-size: 1.8rem;">$0.00</div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" class="btn btn-cf">
                                <i class="bi bi-bag-check me-2"></i>Confirmar venta
                            </button>
                            <a class="btn btn-outline-cf" href="{{ route('productos.index') }}">Seguir comprando</a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const producto = document.getElementById('producto_id');
            const cantidad = document.getElementById('cantidad');
            const total = document.getElementById('total-estimado');
            const detalle = document.getElementById('detalle-total');
            const stockInfo = document.getElementById('stock-info');

            if (!producto || !cantidad) return;

            const formato = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' });

            const actualizar = () => {
                const opcion = producto.options[producto.selectedIndex];
                const precio = Number(opcion?.dataset.precio || 0);
                const existencia = Number(opcion?.dataset.existencia || 0);
                const unidades = Math.max(1, Number(cantidad.value || 1));

                cantidad.max = Math.min(50, existencia || 50);
                stockInfo.textContent = existencia
                    ? `Disponibles: ${existencia} unidades · máximo por operación: ${Math.min(50, existencia)}.`
                    : 'Máximo 50 unidades por operación.';

                const importe = precio * unidades;
                total.textContent = formato.format(importe);
                detalle.textContent = precio
                    ? `${unidades} × ${formato.format(precio)} + IVA incluido`
                    : 'Selecciona un producto';
            };

            producto.addEventListener('change', actualizar);
            cantidad.addEventListener('input', actualizar);
            actualizar();
        })();
    </script>
@endpush
