<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Rol;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Usuario;
use App\Support\Bitacora;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        $usuario = Usuario::create([
            'nombre' => $datos['nombre'],
            'apellidos' => $datos['apellidos'],
            'correo' => $datos['correo'],
            'password' => $datos['clave'],
            'rol' => Rol::Cliente,
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        Bitacora::registrar('autenticacion', 'Registro de nuevo cliente', [
            'usuario_id' => $usuario->id,
            'correo' => $usuario->correo,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', "¡Bienvenido a CazFixt, {$usuario->nombre}! Tu cuenta de Cliente está lista.");
    }
}
