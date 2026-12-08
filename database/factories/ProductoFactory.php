<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::factory(),
            'nombre' => 'Refacción '.fake()->unique()->words(3, true),
            'descripcion' => fake()->paragraph(3),
            'precio' => fake()->randomFloat(2, 80, 6000),
            'existencia' => fake()->numberBetween(1, 60),
            'activo' => true,
        ];
    }
}
