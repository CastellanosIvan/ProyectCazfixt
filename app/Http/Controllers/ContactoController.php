<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactoRequest;
use App\Support\Bitacora;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactoController extends Controller
{
    public function show(): View
    {
        return view('paginas.contacto');
    }

    public function store(ContactoRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        Bitacora::registrar('contacto', 'Mensaje de contacto recibido', [
            'nombre' => $datos['nombre'],
            'correo' => $datos['correo'],
            'telefono' => $datos['telefono'] ?? null,
            'mensaje' => $datos['mensaje'],
        ]);

        return redirect()
            ->route('contacto')
            ->with('success', 'Recibimos tu mensaje. Un técnico de CazFixt te contactará en horario de atención.');
    }
}
