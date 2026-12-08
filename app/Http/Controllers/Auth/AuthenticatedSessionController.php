<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Mail\CodigoVerificacionLogin;
use App\Models\CodigoOtp;
use App\Models\Usuario;
use App\Support\Bitacora;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->ensureIsNotRateLimited();

        $credenciales = [
            'correo' => (string) $request->validated('correo'),
            'password' => (string) $request->validated('clave'),
        ];

        if (! Auth::validate($credenciales)) {
            $request->hit();
            Bitacora::registrar('autenticacion', 'Intento de acceso fallido', [
                'correo' => $credenciales['correo'],
                'motivo' => 'Credenciales inválidas',
            ], 'warning');
            throw ValidationException::withMessages([
                'correo' => 'Las credenciales no coinciden con nuestros registros. Verifica tu correo y contraseña.',
            ]);
        }

        $request->clearRateLimiter();
        /** @var Usuario $usuario */
        $usuario = Usuario::where('correo', $credenciales['correo'])->firstOrFail();

        $codigoPlano = (string) random_int(100000, 999999);
        CodigoOtp::where('usuario_id', $usuario->id)->whereNull('usado_en')->delete();
        $otp = CodigoOtp::create([
            'usuario_id' => $usuario->id,
            'codigo' => Hash::make($codigoPlano),
            'expira_en' => now()->addMinutes(5),
            'ip_address' => $request->ip(),
        ]);

        try {
            Mail::to($usuario->correo)->send(new CodigoVerificacionLogin($usuario, $codigoPlano));
        } catch (Throwable $exception) {
            $otp->delete();
            report($exception);
            Bitacora::registrar('autenticacion', 'No se pudo enviar el código 2FA', [
                'usuario_id' => $usuario->id,
                'correo' => $usuario->correo,
                'motivo' => $exception->getMessage(),
            ], 'error');
            throw ValidationException::withMessages([
                'correo' => 'No pudimos enviar el código de verificación. Revisa la configuración del correo e inténtalo de nuevo.',
            ]);
        }

        $request->session()->put([
            'login_2fa_usuario_id' => $usuario->id,
            'login_2fa_recordarme' => $request->boolean('recordarme'),
        ]);

        Bitacora::registrar('autenticacion', 'Código 2FA enviado', [
            'usuario_id' => $usuario->id,
            'correo' => $usuario->correo,
        ]);

        return redirect()->route('login.verificar')->with('success', 'Te enviamos un código de verificación a tu correo.');
    }

    public function showVerification(Request $request): View|RedirectResponse
    {
        $usuario = $this->usuarioPendiente($request);
        if (! $usuario) {
            return redirect()->route('login')->with('error', 'Inicia sesión para solicitar un código de verificación.');
        }

        return view('auth.verify-code', ['correo' => $this->correoEnmascarado($usuario->correo)]);
    }

    public function verifyCode(Request $request): RedirectResponse
    {
        $usuario = $this->usuarioPendiente($request);
        if (! $usuario) {
            return redirect()->route('login')->with('error', 'La verificación expiró. Inicia sesión nuevamente.');
        }

        $datos = $request->validate([
            'codigo' => ['required', 'digits:6'],
        ], [
            'codigo.required' => 'Escribe el código que recibiste por correo.',
            'codigo.digits' => 'El código debe tener exactamente 6 dígitos.',
        ]);

        $otp = CodigoOtp::where('usuario_id', $usuario->id)->whereNull('usado_en')->latest('id')->first();
        if (! $otp || ! $otp->estaVigente()) {
            return back()->withErrors(['codigo' => 'El código expiró o ya no es válido. Solicita uno nuevo.']);
        }

        if (! Hash::check($datos['codigo'], $otp->codigo)) {
            $otp->increment('intentos');
            $restantes = max(0, 5 - $otp->fresh()->intentos);
            return back()->withErrors(['codigo' => $restantes > 0
                ? "El código no coincide. Te quedan {$restantes} intento(s)."
                : 'El código quedó bloqueado. Solicita uno nuevo.']);
        }

        $otp->update(['usado_en' => now()]);
        $recordarme = (bool) $request->session()->pull('login_2fa_recordarme', false);
        $request->session()->forget('login_2fa_usuario_id');
        Auth::login($usuario, $recordarme);
        $request->session()->regenerate();

        Bitacora::registrar('autenticacion', 'Login exitoso con 2FA', [
            'usuario_id' => $usuario->id,
            'correo' => $usuario->correo,
            'rol' => $usuario->rol->value,
        ]);

        return redirect()->intended(route('dashboard'))
            ->with('success', "¡Bienvenido(a), {$usuario->nombre}! Tu acceso fue verificado correctamente.");
    }

    public function resendCode(Request $request): RedirectResponse
    {
        $usuario = $this->usuarioPendiente($request);
        if (! $usuario) {
            return redirect()->route('login')->with('error', 'La verificación expiró. Inicia sesión nuevamente.');
        }

        $ultimo = CodigoOtp::where('usuario_id', $usuario->id)->latest('id')->first();
        if ($ultimo && $ultimo->created_at?->gt(now()->subSeconds(60))) {
            return back()->with('error', 'Espera un minuto antes de solicitar otro código.');
        }

        $codigoPlano = (string) random_int(100000, 999999);
        CodigoOtp::where('usuario_id', $usuario->id)->whereNull('usado_en')->delete();
        $otp = CodigoOtp::create([
            'usuario_id' => $usuario->id,
            'codigo' => Hash::make($codigoPlano),
            'expira_en' => now()->addMinutes(5),
            'ip_address' => $request->ip(),
        ]);

        try {
            Mail::to($usuario->correo)->send(new CodigoVerificacionLogin($usuario, $codigoPlano));
        } catch (Throwable $exception) {
            $otp->delete();
            report($exception);
            return back()->with('error', 'No pudimos reenviar el código. Revisa la configuración del correo.');
        }

        return back()->with('success', 'Generamos un nuevo código y lo enviamos a tu correo.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $usuario = $request->user();
        if ($usuario) {
            Bitacora::registrar('autenticacion', 'Cierre de sesión', [
                'usuario_id' => $usuario->id,
                'correo' => $usuario->correo,
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Tu sesión se cerró correctamente.');
    }

    private function usuarioPendiente(Request $request): ?Usuario
    {
        $id = $request->session()->get('login_2fa_usuario_id');
        return $id ? Usuario::find($id) : null;
    }

    private function correoEnmascarado(string $correo): string
    {
        [$nombre, $dominio] = explode('@', $correo, 2);
        $visible = mb_substr($nombre, 0, 2);
        return $visible.str_repeat('*', max(2, mb_strlen($nombre) - 2)).'@'.$dominio;
    }
}
