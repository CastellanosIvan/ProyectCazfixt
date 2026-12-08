@component('emails.layout', ['titulo' => 'Compra confirmada'])
    <p style="color:#5d6b82;margin-top:0;">Hola, <strong>{{ $venta->cliente?->nombre }}</strong>:</p>
    <h1 style="color:#172033;font-size:25px;margin:0 0 12px;">Tu compra fue confirmada</h1>
    <p>Gracias por comprar en CazFixt. La venta se registró correctamente y ya puedes conservar este mensaje como comprobante digital.</p>
    <div style="background:#edf9f1;border:1px solid #b8e2c5;border-radius:12px;padding:18px;margin:22px 0;">
        <strong>Folio {{ $venta->folio }}</strong><br>
        {{ $venta->producto?->nombre }}<br>
        Cantidad: {{ $venta->cantidad }}<br>
        Total: <strong>${{ number_format((float) $venta->total, 2) }} MXN</strong>
    </div>
    <h2 style="font-size:18px;">Contacto del vendedor</h2>
    <p>Para consultar disponibilidad, garantía o cualquier detalle relacionado con el producto, escribe directamente al vendedor utilizando el correo indicado:</p>
    <p style="background:#f5f8fc;border-radius:10px;padding:14px;font-size:17px;"><strong>{{ $venta->vendedor?->nombre_completo }}</strong><br><a href="mailto:{{ $venta->vendedor?->correo }}">{{ $venta->vendedor?->correo }}</a></p>
    <p style="color:#68768c;font-size:13px;">Al contactar, incluye tu folio {{ $venta->folio }} para que podamos ayudarte más rápido.</p>
@endcomponent
