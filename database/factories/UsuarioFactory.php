<?php

namespace Database\Factories;

use App\Enums\Rol;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Usuario>
 */
class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->firstName(),
            'apellidos' => fake()->lastName().' '.fake()->lastName(),
            'correo' => Str::lower(fake()->unique()->safeEmail()),
            'password' => 'Password123',
            'rol' => Rol::Cliente,
            'telefono' => fake()->numerify('961 ### ####'),
        ];
    }

    public function administrador(): static
    {
        return $this->state(fn () => ['rol' => Rol::Administrador]);
    }

    public function gerente(): static
    {
        return $this->empleado();
    }

    public function empleado(): static
    {
        return $this->state(fn () => ['rol' => Rol::Empleado]);
    }

    public function cliente(): static
    {
        return $this->state(fn () => ['rol' => Rol::Cliente]);
    }
}
