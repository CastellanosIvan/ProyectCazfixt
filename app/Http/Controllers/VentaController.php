<?php

namespace App\Http\Controllers;

use App\Enums\Rol;
use App\Http\Requests\Ventas\VentaIndexRequest;
use App\Http\Requests\Ventas\VentaRequest;
use App\Mail\VentaValidadaComprador;
use App\Mail\VentaValidadaVendedor;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use App\Support\Bitacora;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class VentaController extends Controller
{
    public function index(VentaIndexRequest $request): View
    {
        $this->authorize('viewAny', Venta::class);
        $filtros = $request->validated();
        $ventas = Venta::with(['producto', 'cliente', 'vendedor'])
            ->when(! $request->user()->can('ver-todas-las-ventas'), fn ($query) => $query->where('cliente_id', $request->user()->id))
            ->when($filtros['q'] ?? null, function ($query, string $termino): void {
                $comodin = '%'.$termino.'%';
                $query->where(fn ($sub) => $sub->whereHas('producto', fn ($producto) => $producto->where('nombre', 'like', $comodin))
                    ->orWhereHas('cliente', fn ($cliente) => $cliente->where('nombre', 'like', $comodin)->orWhere('apellidos', 'like', $comodin)->orWhere('correo', 'like', $comodin))
                    ->orWhereHas('vendedor', fn ($vendedor) => $vendedor->where('nombre', 'like', $comodin)->orWhere('apellidos', 'like', $comodin)));
            })
            ->when($filtros['cliente_id'] ?? null, fn ($query, int $cliente) => $query->where('cliente_id', $cliente))
            ->when($filtros['desde'] ?? null, fn ($query, string $desde) => $query->where('fecha', '>=', $desde.' 00:00:00'))
            ->when($filtros['hasta'] ?? null, fn ($query, string $hasta) => $query->where('fecha', '<=', $hasta.' 23:59:59'))
            ->orderByDesc('fecha')->paginate(15)->withQueryString();

        return view('ventas.index', ['ventas' => $ventas, 'filtros' => $filtros, 'clientes' => $request->user()->can('ver-todas-las-ventas') ? Usuario::where('rol', Rol::Cliente)->orderBy('nombre')->get() : collect()]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->can('vender-a-terceros'), 403);
        return view('ventas.create', [
            'productos' => Producto::with('categorias')->disponibles()->orderBy('nombre')->get(),
            'clientes' => Usuario::where('rol', Rol::Cliente)->orderBy('nombre')->get(),
            'productoSeleccionado' => $request->integer('producto_id') ?: null,
        ]);
    }

    public function store(VentaRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $comprobantePath = $request->file('comprobante')->store('comprobantes', 'private');

        try {
            $venta = DB::transaction(function () use ($datos, $request, $comprobantePath): Venta {
            $producto = Producto::whereKey($datos['producto_id'])->lockForUpdate()->firstOrFail();
            if (! $producto->activo) throw ValidationException::withMessages(['producto_id' => 'El producto ya no está disponible para compra.']);
            if ($producto->existencia < $datos['cantidad']) throw ValidationException::withMessages(['cantidad' => "Existencias insuficientes: sólo quedan {$producto->existencia} unidades."]);
            $producto->decrement('existencia', $datos['cantidad']);
            return Venta::create([
                'producto_id' => $producto->id,
                'vendedor_id' => $producto->usuario_id,
                'cliente_id' => $datos['cliente_id'] ?? $request->user()->id,
                'cantidad' => $datos['cantidad'],
                'precio_unitario' => $producto->precio,
                'total' => round((float) $producto->precio * (int) $datos['cantidad'], 2),
                'fecha' => now(),
                'comprobante_path' => $comprobantePath,
            ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('private')->delete($comprobantePath);
            throw $exception;
        }

        $venta->load(['producto', 'cliente', 'vendedor']);
        Bitacora::registrar('ventas', 'Venta registrada', ['venta_id' => $venta->id, 'producto_id' => $venta->producto_id, 'producto_nombre' => $venta->producto?->nombre, 'cantidad' => $venta->cantidad, 'total' => (float) $venta->total, 'cliente_id' => $venta->cliente_id, 'vendedor_id' => $venta->vendedor_id]);

        $fallosCorreo = 0;
        foreach ([
            [$venta->vendedor?->correo, new VentaValidadaVendedor($venta)],
            [$venta->cliente?->correo, new VentaValidadaComprador($venta)],
        ] as [$destino, $mailable]) {
            try {
                if ($destino) Mail::to($destino)->send($mailable);
            } catch (Throwable $exception) {
                $fallosCorreo++;
                report($exception);
                Bitacora::registrar('ventas', 'No se pudo enviar notificación de venta', ['venta_id' => $venta->id, 'destino' => $destino, 'motivo' => $exception->getMessage()], 'error');
            }
        }

        $mensaje = 'Compra realizada con éxito. Folio '.$venta->folio.' por $'.number_format((float) $venta->total, 2).' MXN.';
        if ($fallosCorreo > 0) $mensaje .= ' La venta quedó registrada, pero una o más notificaciones no pudieron enviarse.';
        return redirect()->route('ventas.show', $venta)->with($fallosCorreo > 0 ? 'warning' : 'success', $mensaje);
    }

    public function show(Venta $venta): View
    {
        $this->authorize('view', $venta);
        $venta->load(['producto.categorias', 'cliente', 'vendedor']);
        return view('ventas.show', compact('venta'));
    }

    public function downloadReceipt(Venta $venta)
    {
        $this->authorize('view', $venta);
        abort_unless($venta->comprobante_path && Storage::disk('private')->exists($venta->comprobante_path), 404);

        $extension = pathinfo($venta->comprobante_path, PATHINFO_EXTENSION) ?: 'bin';
        return Storage::disk('private')->download($venta->comprobante_path, 'comprobante-'.$venta->folio.'.'.$extension);
    }
}
