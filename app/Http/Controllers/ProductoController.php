<?php

namespace App\Http\Controllers;

use App\Http\Requests\Productos\ProductoIndexRequest;
use App\Http\Requests\Productos\ProductoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use App\Support\Bitacora;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function index(ProductoIndexRequest $request): View
    {
        $filtros = $request->validated();

        $productos = Producto::with(['categorias', 'vendedor'])
            ->activos()
            ->buscar($filtros['q'] ?? null)
            ->deCategoria(isset($filtros['categoria_id']) ? (int) $filtros['categoria_id'] : null)
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        $categorias = Categoria::withCount('productos')
            ->orderBy('nombre')
            ->get();

        return view('productos.index', [
            'productos' => $productos,
            'categorias' => $categorias,
            'q' => $filtros['q'] ?? null,
            'categoriaSeleccionada' => isset($filtros['categoria_id']) ? (int) $filtros['categoria_id'] : null,
        ]);
    }

    public function show(Producto $producto): View
    {
        $this->authorize('view', $producto);

        $producto->load(['categorias', 'vendedor']);

        $idsCategorias = $producto->categorias->pluck('id');

        $relacionados = Producto::with(['categorias', 'vendedor'])
            ->whereKeyNot($producto->id)
            ->whereHas('categorias', fn ($query) => $query->whereIn('categorias.id', $idsCategorias))
            ->disponibles()
            ->take(3)
            ->get();

        return view('productos.show', compact('producto', 'relacionados'));
    }

    public function create(): View
    {
        $this->authorize('create', Producto::class);

        return view('productos.create', [
            'producto' => new Producto,
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function store(ProductoRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        $atributos = Arr::except($datos, ['categorias', 'imagen']);
        $atributos['usuario_id'] = $request->user()->id;
        $atributos['activo'] = $request->boolean('activo');

        if ($request->hasFile('imagen')) {
            $atributos['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto = Producto::create($atributos);
        $producto->categorias()->sync($datos['categorias']);

        Bitacora::registrar('productos', 'Producto creado', [
            'producto_id' => $producto->id,
            'nombre' => $producto->nombre,
            'precio' => (float) $producto->precio,
            'existencia' => $producto->existencia,
            'vendedor_id' => $producto->usuario_id,
        ]);

        return redirect()
            ->route('productos.show', $producto)
            ->with('success', 'El producto se publicó correctamente.');
    }

    public function edit(Producto $producto): View
    {
        $this->authorize('update', $producto);

        return view('productos.edit', [
            'producto' => $producto->load('categorias'),
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function update(ProductoRequest $request, Producto $producto): RedirectResponse
    {
        $datos = $request->validated();

        $atributos = Arr::except($datos, ['categorias', 'imagen']);
        $atributos['activo'] = $request->boolean('activo');

        if ($request->hasFile('imagen')) {
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }

            $atributos['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($atributos);
        $producto->categorias()->sync($datos['categorias']);

        Bitacora::registrar('productos', 'Producto actualizado', [
            'producto_id' => $producto->id,
            'nombre' => $producto->nombre,
            'precio' => (float) $producto->precio,
            'existencia' => $producto->existencia,
        ]);

        return redirect()
            ->route('productos.show', $producto)
            ->with('success', 'Los cambios del producto se guardaron.');
    }

    public function destroy(Request $request, Producto $producto): RedirectResponse
    {
        $this->authorize('delete', $producto);

        if ($producto->ventas()->exists()) {
            return back()->with('error', 'No se puede eliminar un producto con ventas registradas. Puedes marcarlo como inactivo.');
        }

        if ($producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $producto->categorias()->detach();
        $producto->delete();

        Bitacora::registrar('productos', 'Producto eliminado', [
            'producto_id' => $producto->id,
            'nombre' => $producto->nombre,
        ]);

        return redirect()
            ->route('productos.index')
            ->with('success', 'El producto se eliminó del catálogo.');
    }
}
