<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ResenaController extends Controller
{
    public function store(Request $request, Producto $producto): RedirectResponse
    {
        $datos = $request->validate([
            'puntuacion' => ['required', 'integer', 'between:1,5'],
            'comentario' => ['required', 'string', 'max:1000'],
        ]);

        $usuario = $request->user();

        if (! $usuario->compras()->where('producto_id', $producto->id)->exists()) {
            return redirect()->back()->with('error', 'Solo los clientes que compraron este producto pueden reseñarlo.');
        }

        if ($producto->resenas()->where('usuario_id', $usuario->id)->exists()) {
            return redirect()->back()->with('error', 'Ya publicaste una reseña para este producto.');
        }

        $producto->resenas()->create([
            'usuario_id' => $usuario->id,
            'puntuacion' => $datos['puntuacion'],
            'comentario' => trim($datos['comentario']),
        ]);

        return redirect(route('productos.show', $producto).'#resenas')
            ->with('success', 'Tu reseña se publicó correctamente.');
    }
}
