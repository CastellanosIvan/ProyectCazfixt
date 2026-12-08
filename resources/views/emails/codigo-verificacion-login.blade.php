@component('emails.layout', ['titulo' => 'Código de acceso'])
    <p style="color:#5d6b82;margin-top:0;">Hola, <strong>{{ $usuario->nombre }}</strong>:</p>
    <h1 style="color:#172033;font-size:25px;margin:0 0 12px;">Confirma tu inicio de sesión</h1>
    <p>Recibimos una solicitud para acceder a tu cuenta de CazFixt. Utiliza el siguiente código para completar la verificación en dos pasos:</p>
    <div style="background:#edf5ff;border:1px solid #b9d7fb;border-radius:12px;color:#1565c0;font-size:34px;font-weight:800;letter-spacing:10px;text-align:center;padding:18px 12px;margin:24px 0;">{{ $codigo }}</div>
    <p><strong>Este código es válido durante 5 minutos</strong> y sólo puede utilizarse una vez. Si no solicitaste este acceso, ignora este mensaje y considera cambiar tu contraseña.</p>
    <p style="color:#68768c;font-size:13px;">Por seguridad, nunca compartas este código. El equipo de CazFixt jamás te lo solicitará por teléfono o mensajería.</p>
    <p style="margin-bottom:0;">Gracias por confiar en CazFixt.</p>
@endcomponent
