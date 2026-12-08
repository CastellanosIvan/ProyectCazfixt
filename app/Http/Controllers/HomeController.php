<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categorias = Categoria::withCount('productos')
            ->orderByDesc('productos_count')
            ->take(7)
            ->get();

        $destacados = Producto::with(['categorias', 'vendedor'])
            ->disponibles()
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('categorias', 'destacados'));
    }

    public function quienesSomos(): View
    {
        return view('paginas.quienes-somos');
    }

    public function misionVision(): View
    {
        return view('paginas.mision-vision');
    }

    public function ubicacion(): View
    {
        return view('paginas.ubicacion');
    }
}
