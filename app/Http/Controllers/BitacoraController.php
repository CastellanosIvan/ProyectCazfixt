<?php

namespace App\Http\Controllers;

use App\Support\Bitacora;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BitacoraController extends Controller
{
    public function index(): View
    {
        $bitacoras = collect(Bitacora::CANALES)
            ->mapWithKeys(fn (string $canal) => [$canal => Bitacora::leer($canal, 150)]);

        return view('bitacoras.index', compact('bitacoras'));
    }

    public function clear(string $canal): RedirectResponse
    {
        Bitacora::limpiar($canal);

        Bitacora::registrar('autenticacion', 'Bitácora vaciada por el administrador', [
            'canal' => $canal,
        ], 'warning');

        return redirect()
            ->route('bitacoras.index')
            ->with('success', "La bitácora de {$canal} se vació correctamente.");
    }
}
