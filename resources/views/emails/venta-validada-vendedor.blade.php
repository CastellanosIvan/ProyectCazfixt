@component('emails.layout', ['titulo' => 'Venta validada'])
    <p style="color:#5d6b82;margin-top:0;">Hola, <strong>{{ $venta->vendedor?->nombre }}</strong>:</p>
    <h1 style="color:#172033;font-size:25px;margin:0 0 12px;">Se validó una nueva venta</h1>
    <p>La operación quedó registrada correctamente en CazFixt. Estos son los datos para dar seguimiento a tu venta:</p>
    <table style="width:100%;border-collapse:collapse;margin:22px 0;">
        <tr><td style="padding:9px 0;color:#68768c;">Folio</td><td style="padding:9px 0;text-align:right;font-weight:700;">{{ $venta->folio }}</td></tr>
        <tr><td style="padding:9px 0;color:#68768c;">Producto</td><td style="padding:9px 0;text-align:right;font-weight:700;">{{ $venta->producto?->nombre }}</td></tr>
        <tr><td style="padding:9px 0;color:#68768c;">Cantidad</td><td style="padding:9px 0;text-align:right;">{{ $venta->cantidad }}</td></tr>
        <tr><td style="padding:9px 0;color:#68768c;">Total</td><td style="padding:9px 0;text-align:right;font-size:20px;font-weight:800;color:#1565c0;">${{ number_format((float) $venta->total, 2) }} MXN</td></tr>
    </table>
    <div style="background:#f5f8fc;border-radius:10px;padding:16px;margin-top:20px;">
        <strong>Datos del comprador</strong><br>
        {{ $venta->cliente?->nombre_completo }}<br>
        <a href="mailto:{{ $venta->cliente?->correo }}">{{ $venta->cliente?->correo }}</a>
    </div>
    <p style="color:#68768c;font-size:13px;">Conserva este folio para cualquier consulta relacionada con la operación.</p>
@endcomponent
