<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Venta>
 */
class VentaFactory extends Factory
{
    protected $model = Venta::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $producto = Producto::factory()->create();
        $cantidad = fake()->numberBetween(1, 3);
        $precio = (float) $producto->precio;

        return [
            'producto_id' => $producto->id,
            'vendedor_id' => $producto->usuario_id,
            'cliente_id' => Usuario::factory()->cliente(),
            'cantidad' => $cantidad,
            'precio_unitario' => $precio,
            'total' => round($precio * $cantidad, 2),
            'fecha' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
