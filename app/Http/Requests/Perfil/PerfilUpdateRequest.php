<?php

namespace App\Http\Requests\Perfil;

use App\Http\Requests\FormularioRequest;
use Illuminate\Validation\Rule;

class PerfilUpdateRequest extends FormularioRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'min:2', 'max:80', 'regex:/^[\pL\s.\'-]+$/u'],
            'apellidos' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[\pL\s.\'-]+$/u'],
            'correo' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:190',
                Rule::unique('usuarios', 'correo')->ignore($this->user()->id),
            ],
            'telefono' => ['nullable', 'string', 'regex:/^(\+?52)?[\s-]?\d{3}[\s-]?\d{3}[\s-]?\d{4}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'telefono.regex' => 'El teléfono debe tener 10 dígitos, con lada opcional +52 (ej. 961 123 4567).',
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
        ];
    }
}
