<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Categoria>
 */
class CategoriaFactory extends Factory
{
    protected $model = Categoria::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nombre = 'Categoría '.Str::title(fake()->unique()->words(2, true));

        return [
            'nombre' => $nombre,
            'descripcion' => fake()->sentence(12),
        ];
    }
}
