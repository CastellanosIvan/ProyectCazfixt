<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $usuario = $request->user();

        // El panel personal siempre muestra únicamente las compras del usuario.
        $misCompras = $usuario->compras()
            ->with(['producto.categorias', 'vendedor'])
            ->orderByDesc('fecha')
            ->get();

        $puedeGestionarProductos = $usuario->can('create', Producto::class);
        $misProductos = $puedeGestionarProductos
            ? $usuario->productos()
                ->with('categorias')
                ->withCount('ventas')
                ->orderByDesc('created_at')
                ->get()
            : collect();

        $ingresoComoVendedor = $puedeGestionarProductos
            ? round((float) $usuario->ventasDeMisProductos()->sum('total'), 2)
            : 0.0;
        $unidadesVendidas = $puedeGestionarProductos
            ? (int) $usuario->ventasDeMisProductos()->sum('cantidad')
            : 0;

        $datosPersonales = [
            'compras' => $misCompras,
            'productos' => $misProductos,
            'gastoTotal' => round((float) $misCompras->sum('total'), 2),
            'ingresoComoVendedor' => $ingresoComoVendedor,
            'unidadesVendidas' => $unidadesVendidas,
            'serieCompras' => $this->serieMensual($misCompras),
        ];

        // Los bloques se calculan sólo si el usuario tiene la habilidad; la
        // vista los muestra con @can, sin comparar roles.
        $metricasComerciales = $usuario->can('ver-panel-gerencia')
            ? $this->metricasComerciales()
            : null;

        $metricasAdministracion = $usuario->can('ver-panel-administracion')
            ? $this->metricasAdministracion()
            : null;

        return view('dashboard', compact('datosPersonales', 'metricasComerciales', 'metricasAdministracion'));
    }

    /**
     * Serie de los últimos seis meses calculada en PHP sobre colecciones ya
     * cargadas con Eloquent (sin SQL directo ni DB::raw).
     *
     * @param  Collection<int, Venta>  $ventas
     * @return array{etiquetas: array<int, string>, totales: array<int, float>, operaciones: array<int, int>}
     */
    private function serieMensual(Collection $ventas): array
    {
        $meses = collect(range(5, 0))
            ->map(fn (int $desplazamiento) => now()->startOfMonth()->subMonthsNoOverflow($desplazamiento));

        return [
            'etiquetas' => $meses->map(fn ($mes) => $mes->translatedFormat('M Y'))->all(),
            'totales' => $meses->map(fn ($mes) => round((float) $ventas
                ->filter(fn (Venta $venta) => $venta->fecha->format('Y-m') === $mes->format('Y-m'))
                ->sum('total'), 2))->all(),
            'operaciones' => $meses->map(fn ($mes) => $ventas
                ->filter(fn (Venta $venta) => $venta->fecha->format('Y-m') === $mes->format('Y-m'))
                ->count())->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function metricasComerciales(): array
    {
        $ventas = Venta::with(['producto.categorias', 'cliente', 'vendedor'])
            ->orderByDesc('fecha')
            ->get();

        $total = (float) $ventas->sum('total');
        $operaciones = $ventas->count();

        $porCategoria = $ventas
            ->flatMap(function (Venta $venta): Collection {
                if (! $venta->producto) {
                    return collect();
                }

                return $venta->producto->categorias->map(fn (Categoria $categoria) => [
                    'categoria' => $categoria->nombre,
                    'total' => (float) $venta->total,
                ]);
            })
            ->groupBy('categoria')
            ->map(fn (Collection $grupo, string $nombre) => [
                'categoria' => $nombre,
                'total' => round((float) $grupo->sum('total'), 2),
            ])
            ->sortByDesc('total')
            ->values();

        $topProductos = $ventas
            ->groupBy('producto_id')
            ->map(function (Collection $grupo): array {
                $producto = $grupo->first()->producto;

                return [
                    'nombre' => $producto?->nombre ?? 'Producto eliminado',
                    'unidades' => (int) $grupo->sum('cantidad'),
                    'total' => round((float) $grupo->sum('total'), 2),
                ];
            })
            ->sortByDesc('total')
            ->take(5)
            ->values();

        $topClientes = Usuario::has('compras')
            ->withCount('compras')
            ->withSum('compras', 'total')
            ->orderByDesc('compras_sum_total')
            ->take(5)
            ->get();

        return [
            'totalIngresos' => round($total, 2),
            'operaciones' => $operaciones,
            'ticketPromedio' => $operaciones > 0 ? round($total / $operaciones, 2) : 0.0,
            'serie' => $this->serieMensual($ventas),
            'porCategoria' => [
                'etiquetas' => $porCategoria->pluck('categoria')->all(),
                'valores' => $porCategoria->pluck('total')->all(),
            ],
            'topProductos' => $topProductos,
            'topClientes' => $topClientes,
            'ventasRecientes' => $ventas->take(6),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function metricasAdministracion(): array
    {
        $usuarios = Usuario::withCount(['productos', 'compras'])->get();
        $ventas = Venta::with(['producto.categorias', 'cliente'])->get();

        $porRol = $usuarios
            ->groupBy(fn (Usuario $usuario) => $usuario->rol->etiqueta())
            ->map->count();

        $ventasPorCategoria = $ventas
            ->flatMap(fn (Venta $venta): Collection => $venta->producto?->categorias->map(fn (Categoria $categoria) => [
                'categoria' => $categoria->nombre,
                'unidades' => (int) $venta->cantidad,
            ]) ?? collect())
            ->groupBy('categoria')
            ->map(fn (Collection $grupo, string $categoria): array => [
                'categoria' => $categoria,
                'unidades' => (int) $grupo->sum('unidades'),
            ])
            ->sortByDesc('unidades')
            ->values();

        $productoMasVendido = $ventas
            ->groupBy('producto_id')
            ->map(fn (Collection $grupo): array => [
                'nombre' => $grupo->first()->producto?->nombre ?? 'Producto eliminado',
                'unidades' => (int) $grupo->sum('cantidad'),
            ])
            ->sortByDesc('unidades')
            ->first();

        $compradorFrecuentePorCategoria = $ventas
            ->flatMap(fn (Venta $venta): Collection => $venta->producto?->categorias->map(fn (Categoria $categoria) => [
                'categoria' => $categoria->nombre,
                'cliente_id' => $venta->cliente_id,
                'cliente' => $venta->cliente?->nombre_completo ?? 'Cliente eliminado',
                'compras' => (int) $venta->cantidad,
            ]) ?? collect())
            ->groupBy(fn (array $item): string => $item['categoria'].'|'.$item['cliente_id'])
            ->map(fn (Collection $grupo): array => [
                'categoria' => $grupo->first()['categoria'],
                'cliente' => $grupo->first()['cliente'],
                'compras' => (int) $grupo->sum('compras'),
            ])
            ->groupBy('categoria')
            ->map(fn (Collection $grupo): array => $grupo->sortByDesc('compras')->first())
            ->values();

        return [
            'totalUsuarios' => $usuarios->count(),
            'totalVendedores' => $usuarios->where('productos_count', '>', 0)->count(),
            'totalCompradores' => $usuarios->where('compras_count', '>', 0)->count(),
            'totalProductos' => Producto::count(),
            'totalCategorias' => Categoria::count(),
            'totalVentas' => Venta::count(),
            'productosAgotados' => Producto::where('activo', true)->where('existencia', 0)->count(),
            'productosPorAgotarse' => Producto::where('activo', true)->whereBetween('existencia', [1, 5])->count(),
            'porRol' => [
                'etiquetas' => $porRol->keys()->all(),
                'valores' => $porRol->values()->all(),
            ],
            'stockBajo' => Producto::with('vendedor')
                ->where('activo', true)
                ->where('existencia', '<=', 5)
                ->orderBy('existencia')
                ->take(5)
                ->get(),
            'categorias' => Categoria::withCount('productos')
                ->orderByDesc('productos_count')
                ->take(5)
                ->get(),
            'productosPorCategoria' => $ventasPorCategoria,
            'productoMasVendido' => $productoMasVendido,
            'compradorFrecuentePorCategoria' => $compradorFrecuentePorCategoria,
            'usuariosRecientes' => Usuario::latest()->take(5)->get(),
        ];
    }
}
