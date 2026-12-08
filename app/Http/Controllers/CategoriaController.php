<?php

namespace App\Http\Controllers;

use App\Http\Requests\Categorias\CategoriaIndexRequest;
use App\Http\Requests\Categorias\CategoriaRequest;
use App\Models\Categoria;
use App\Support\Bitacora;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(CategoriaIndexRequest $request): View
    {
        $categorias = Categoria::withCount('productos')
            ->buscar($request->validated('q'))
            ->orderBy('nombre')
            ->paginate(12)
            ->withQueryString();

        return view('categorias.index', [
            'categorias' => $categorias,
            'q' => $request->validated('q'),
        ]);
    }

    public function show(Categoria $categoria): View
    {
        $this->authorize('view', $categoria);

        $productos = $categoria->productos()
            ->with('vendedor')
            ->activos()
            ->latest('id')
            ->paginate(9);

        return view('categorias.show', compact('categoria', 'productos'));
    }

    public function create(): View
    {
        $this->authorize('create', Categoria::class);

        return view('categorias.create', ['categoria' => new Categoria]);
    }

    public function store(CategoriaRequest $request): RedirectResponse
    {
        $categoria = Categoria::create($request->validated());

        Bitacora::registrar('productos', 'Categoría creada', [
            'categoria_id' => $categoria->id,
            'nombre' => $categoria->nombre,
        ]);

        return redirect()
            ->route('categorias.index')
            ->with('success', 'La categoría se creó correctamente.');
    }

    public function edit(Categoria $categoria): View
    {
        $this->authorize('update', $categoria);

        return view('categorias.edit', compact('categoria'));
    }

    public function update(CategoriaRequest $request, Categoria $categoria): RedirectResponse
    {
        $categoria->update($request->validated());

        Bitacora::registrar('productos', 'Categoría actualizada', [
            'categoria_id' => $categoria->id,
            'nombre' => $categoria->nombre,
        ]);

        return redirect()
            ->route('categorias.index')
            ->with('success', 'La categoría se actualizó correctamente.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        $this->authorize('delete', $categoria);

        $categoria->productos()->detach();
        $categoria->delete();

        Bitacora::registrar('productos', 'Categoría eliminada', [
            'categoria_id' => $categoria->id,
            'nombre' => $categoria->nombre,
        ]);

        return redirect()
            ->route('categorias.index')
            ->with('success', 'La categoría se eliminó y sus productos quedaron sin esa clasificación.');
    }
}
