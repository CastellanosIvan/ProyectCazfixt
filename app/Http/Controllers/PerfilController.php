<?php

namespace App\Http\Controllers;

use App\Http\Requests\Perfil\ActualizarPasswordRequest;
use App\Http\Requests\Perfil\PerfilUpdateRequest;
use App\Support\Bitacora;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('perfil.edit', [
            'usuario' => $request->user(),
        ]);
    }

    public function update(PerfilUpdateRequest $request): RedirectResponse
    {
        $usuario = $request->user();

        $usuario->update($request->validated());

        Bitacora::registrar('autenticacion', 'Perfil actualizado', [
            'usuario_id' => $usuario->id,
            'correo' => $usuario->correo,
        ]);

        return redirect()
            ->route('perfil.edit')
            ->with('success', 'Tus datos se actualizaron correctamente.');
    }

    public function updatePassword(ActualizarPasswordRequest $request): RedirectResponse
    {
        $usuario = $request->user();

        $usuario->update(['password' => $request->validated('clave')]);

        Bitacora::registrar('autenticacion', 'Contraseña actualizada', [
            'usuario_id' => $usuario->id,
            'correo' => $usuario->correo,
        ], 'warning');

        return redirect()
            ->route('perfil.edit')
            ->with('success', 'Tu contraseña se cambió correctamente.');
    }
}
