<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\View\View;

class DiagramaController extends Controller
{
    public function index(): View
    {
        $vendedores = Usuario::has('productos')
            ->with(['productos.categorias'])
            ->withCount('productos')
            ->orderByDesc('productos_count')
            ->get();

        $ejemplo = Usuario::with(['ventasDeMisProductos.producto'])
            ->has('ventasDeMisProductos')
            ->first();

        return view('diagrama-er', compact('vendedores', 'ejemplo'));
    }
}
