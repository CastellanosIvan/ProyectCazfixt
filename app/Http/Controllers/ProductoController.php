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

        $productos = Producto::with(['categorias', 'vendedor', 'imagenes'])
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

        $producto->load(['categorias', 'vendedor', 'imagenes']);

        $usuario = auth()->user();
        $puedeResenar = $usuario
            ? $usuario->compras()->where('producto_id', $producto->id)->exists()
            : false;
        $yaReseno = $usuario
            ? $usuario->resenas()->where('producto_id', $producto->id)->exists()
            : false;
        $resenas = $producto->resenas()->with('usuario')->latest()->take(10)->get();
        $totalResenas = $producto->resenas()->count();
        $promedioResenas = (float) ($producto->resenas()->avg('puntuacion') ?? 0);

        $idsCategorias = $producto->categorias->pluck('id');

        $relacionados = Producto::with(['categorias', 'vendedor', 'imagenes'])
            ->whereKeyNot($producto->id)
            ->whereHas('categorias', fn ($query) => $query->whereIn('categorias.id', $idsCategorias))
            ->disponibles()
            ->take(3)
            ->get();

        return view('productos.show', compact(
            'producto',
            'relacionados',
            'resenas',
            'totalResenas',
            'promedioResenas',
            'puedeResenar',
            'yaReseno'
        ));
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

        $atributos = Arr::except($datos, ['categorias', 'imagenes', 'eliminar_imagenes']);
        $atributos['usuario_id'] = $request->user()->id;
        $atributos['activo'] = $request->boolean('activo');

        $producto = Producto::create($atributos);
        $producto->categorias()->sync($datos['categorias']);

        foreach ($request->file('imagenes', []) as $orden => $imagen) {
            $ruta = $imagen->store('productos', 'public');
            $producto->imagenes()->create(['ruta' => $ruta, 'orden' => $orden]);
        }
        $producto->update(['imagen' => $producto->imagenes()->value('ruta')]);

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
            'producto' => $producto->load(['categorias', 'imagenes']),
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function update(ProductoRequest $request, Producto $producto): RedirectResponse
    {
        $datos = $request->validated();

        $atributos = Arr::except($datos, ['categorias', 'imagenes', 'eliminar_imagenes']);
        $atributos['activo'] = $request->boolean('activo');

        $producto->update($atributos);
        $producto->categorias()->sync($datos['categorias']);

        $producto->imagenes()->whereIn('id', $datos['eliminar_imagenes'] ?? [])->get()->each(function ($imagen): void {
            Storage::disk('public')->delete($imagen->ruta);
            $imagen->delete();
        });

        $siguienteOrden = (int) ($producto->imagenes()->max('orden') ?? -1) + 1;
        foreach ($request->file('imagenes', []) as $imagen) {
            $ruta = $imagen->store('productos', 'public');
            $producto->imagenes()->create(['ruta' => $ruta, 'orden' => $siguienteOrden++]);
        }
        $producto->update(['imagen' => $producto->imagenes()->value('ruta')]);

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

        $producto->imagenes()->get()->each(fn ($imagen) => Storage::disk('public')->delete($imagen->ruta));
        if ($producto->imagen && ! $producto->imagenes()->where('ruta', $producto->imagen)->exists()) {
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

    public function destroyImage(Request $request, Producto $producto, \App\Models\ProductoImagen $imagen): RedirectResponse
    {
        $this->authorize('update', $producto);
        abort_unless($imagen->producto_id === $producto->id, 404);

        Storage::disk('public')->delete($imagen->ruta);
        $imagen->delete();
        $producto->update(['imagen' => $producto->imagenes()->value('ruta')]);

        return back()->with('success', 'Imagen eliminada correctamente.');
    }
}
