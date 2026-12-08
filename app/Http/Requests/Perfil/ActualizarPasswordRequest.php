<?php

namespace App\Http\Requests\Perfil;

use App\Http\Requests\FormularioRequest;

class ActualizarPasswordRequest extends FormularioRequest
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
            'actual' => ['required', 'string', 'current_password'],
            'clave' => [
                'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',
                'different:actual',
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
            'actual.current_password' => 'La contraseña actual no es correcta.',
            'clave.different' => 'La nueva contraseña debe ser diferente a la actual.',
            'clave.regex' => 'La contraseña debe incluir al menos una mayúscula, una minúscula y un número, sin espacios.',
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'actual' => 'contraseña actual',
            'clave' => 'nueva contraseña',
        ];
    }
}
