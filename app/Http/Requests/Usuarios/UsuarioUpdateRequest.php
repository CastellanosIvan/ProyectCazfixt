<?php

namespace App\Http\Requests\Usuarios;

use App\Enums\Rol;
use App\Http\Requests\FormularioRequest;
use App\Models\Usuario;
use Illuminate\Validation\Rule;

class UsuarioUpdateRequest extends FormularioRequest
{
    public function authorize(): bool
    {
        $objetivo = $this->route('usuario');

        return $objetivo instanceof Usuario
            && ($this->user()?->can('update', $objetivo) ?? false);
    }

    /**
     * Un empleado puede editar datos de clientes, pero nunca su rol.
     */
    protected function prepareForValidation(): void
    {
        $objetivo = $this->route('usuario');

        if (! $this->user()?->can('gestionar-usuarios') && $objetivo instanceof Usuario) {
            $this->merge(['rol' => $objetivo->rol->value]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $objetivo = $this->route('usuario');

        return [
            'nombre' => ['required', 'string', 'min:2', 'max:80', 'regex:/^[\pL\s.\'-]+$/u'],
            'apellidos' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[\pL\s.\'-]+$/u'],
            'correo' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:190',
                Rule::unique('usuarios', 'correo')->ignore($objetivo?->id),
            ],
            'telefono' => ['nullable', 'string', 'regex:/^(\+?52)?[\s-]?\d{3}[\s-]?\d{3}[\s-]?\d{4}$/'],
            'rol' => ['required', Rule::enum(Rol::class)],
            'clave' => [
                'nullable',
                'string',
                'min:8',
                'max:72',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)\S+$/',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'telefono.regex' => 'El teléfono debe tener 10 dígitos, con lada opcional +52 (ej. 961 123 4567).',
            'clave.regex' => 'La nueva contraseña debe incluir al menos una mayúscula, una minúscula y un número, sin espacios.',
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nombre' => 'nombre',
            'apellidos' => 'apellidos',
            'correo' => 'correo electrónico',
            'telefono' => 'teléfono',
            'rol' => 'rol',
            'clave' => 'contraseña',
        ];
    }
}
