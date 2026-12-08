<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $titulo ?? 'CazFixt' }}</title>
</head>
<body style="margin:0;background:#f2f5f9;color:#172033;font-family:Arial,Helvetica,sans-serif;line-height:1.55;">
    <div style="max-width:640px;margin:28px auto;padding:0 16px;">
        <div style="background:#080b12;border-radius:16px 16px 0 0;padding:22px 28px;text-align:center;">
            @php($logo = public_path('img/logo.png'))
            @if (is_file($logo))
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents($logo)) }}" alt="CazFixt" style="max-width:180px;max-height:52px;">
            @else
                <strong style="color:#fff;font-size:25px;letter-spacing:.04em;">CazFixt</strong>
            @endif
        </div>
        <div style="background:#fff;border:1px solid #dfe5ee;border-top:0;border-radius:0 0 16px 16px;padding:32px 30px;">
            {{ $slot }}
        </div>
        <p style="font-size:12px;color:#738096;text-align:center;margin:18px 10px;">Este mensaje fue enviado automáticamente por CazFixt. Por favor, no respondas directamente a este correo.</p>
    </div>
</body>
</html>
