<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use App\Support\Bitacora;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class CarritoController extends Controller
{
    public function index(Request $request): View
    {
        $carrito = collect($request->session()->get('carrito', []));
        $productos = Producto::with('categorias')->whereIn('id', $carrito->keys())->get()->keyBy('id');
        $items = $carrito->map(function ($cantidad, $id) use ($productos): ?array {
            $producto = $productos->get((int) $id);
            if (! $producto) return null;
            $cantidad = min((int) $cantidad, (int) $producto->existencia);
            return ['producto' => $producto, 'cantidad' => max(1, $cantidad), 'subtotal' => round((float) $producto->precio * max(1, $cantidad), 2)];
        })->filter()->values();

        return view('carrito.index', ['items' => $items, 'total' => round((float) $items->sum('subtotal'), 2)]);
    }

    public function add(Request $request, Producto $producto): RedirectResponse
    {
        abort_unless($producto->esta_disponible, 404);
        $cantidad = max(1, min(50, (int) $request->input('cantidad', 1)));
        $carrito = $request->session()->get('carrito', []);
        $carrito[$producto->id] = min($producto->existencia, ((int) ($carrito[$producto->id] ?? 0)) + $cantidad);
        $request->session()->put('carrito', $carrito);
        return back()->with('success', 'Producto agregado al carrito. Puedes seguir comprando.');
    }

    public function remove(Request $request, Producto $producto): RedirectResponse
    {
        $carrito = $request->session()->get('carrito', []);
        unset($carrito[$producto->id]);
        $request->session()->put('carrito', $carrito);
        return back()->with('success', 'Producto retirado del resumen.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget('carrito');
        return redirect()->route('carrito.index')->with('success', 'El resumen de compra quedó vacío.');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $request->validate([
            'comprobante' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'comprobante.required' => 'Adjunta el comprobante de pago para completar la compra.',
            'comprobante.mimes' => 'El comprobante debe ser PDF, JPG, PNG o WEBP.',
            'comprobante.max' => 'El comprobante no debe pesar más de 5 MB.',
        ]);

        $carrito = collect($request->session()->get('carrito', []));
        if ($carrito->isEmpty()) return back()->with('error', 'Agrega al menos un producto antes de confirmar.');

        $seleccionados = collect($request->input('seleccionados', []))
            ->map(fn (mixed $id): int => (int) $id)
            ->filter(fn (int $id): bool => $id > 0)
            ->unique()
            ->values();

        if ($seleccionados->isEmpty()) {
            return back()->with('error', 'Selecciona al menos un producto para pagar.');
        }

        $carritoSeleccionado = $carrito->filter(
            fn (mixed $cantidad, mixed $productoId): bool => $seleccionados->contains((int) $productoId)
        );

        if ($carritoSeleccionado->isEmpty()) {
            return back()->with('error', 'Los productos seleccionados ya no están en tu carrito.');
        }

        $comprobantePath = $request->file('comprobante')->store('comprobantes', 'private');

        try {
            $ventas = DB::transaction(function () use ($carritoSeleccionado, $request, $comprobantePath): array {
            $creadas = [];
            foreach ($carritoSeleccionado as $productoId => $cantidad) {
                $producto = Producto::lockForUpdate()->findOrFail($productoId);
                $cantidad = (int) $cantidad;
                if (! $producto->esta_disponible || $producto->existencia < $cantidad) {
                    throw ValidationException::withMessages(['carrito' => "No hay existencias suficientes de {$producto->nombre}."]);
                }
                if ($producto->usuario_id === $request->user()->id) {
                    throw ValidationException::withMessages(['carrito' => "No puedes comprar tu propio producto: {$producto->nombre}."]);
                }
                $producto->decrement('existencia', $cantidad);
                $creadas[] = Venta::create(['producto_id' => $producto->id, 'vendedor_id' => $producto->usuario_id, 'cliente_id' => $request->user()->id, 'cantidad' => $cantidad, 'precio_unitario' => $producto->precio, 'total' => round((float) $producto->precio * $cantidad, 2), 'fecha' => now(), 'comprobante_path' => $comprobantePath]);
            }
            return $creadas;
            });
        } catch (Throwable $exception) {
            Storage::disk('private')->delete($comprobantePath);
            throw $exception;
        }

        $restantes = $carrito->reject(
            fn (mixed $cantidad, mixed $productoId): bool => $seleccionados->contains((int) $productoId)
        )->all();
        if ($restantes === []) {
            $request->session()->forget('carrito');
        } else {
            $request->session()->put('carrito', $restantes);
        }

        foreach ($ventas as $venta) Bitacora::registrar('ventas', 'Compra múltiple registrada', ['venta_id' => $venta->id, 'cliente_id' => $request->user()->id, 'total' => (float) $venta->total]);
        return redirect()->route('dashboard')->with('success', 'Compra confirmada. Se generaron '.count($ventas).' ticket(s).');
    }
}
