<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\FormularioRequest;

class RegisterRequest extends FormularioRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'min:2', 'max:80', 'regex:/^[\pL\s.\'-]+$/u'],
            'apellidos' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[\pL\s.\'-]+$/u'],
            'correo' => ['required', 'string', 'email:rfc,dns', 'max:190', 'unique:usuarios,correo'],
            'clave' => [
                'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)\S+$/',
            ],
            'terminos' => ['required', 'accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'nombre.regex' => 'El nombre sólo puede contener letras, espacios, puntos y guiones.',
            'apellidos.regex' => 'Los apellidos sólo pueden contener letras, espacios, puntos y guiones.',
            'correo.unique' => 'Este correo ya se encuentra registrado. Inicia sesión o usa otro correo.',
            'clave.regex' => 'La contraseña debe incluir al menos una mayúscula, una minúscula y un número, sin espacios.',
            'clave.confirmed' => 'Las contraseñas no coinciden.',
            'terminos.accepted' => 'Debes aceptar los términos y el aviso de privacidad.',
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
            'clave' => 'contraseña',
            'terminos' => 'términos y condiciones',
        ];
    }
}
