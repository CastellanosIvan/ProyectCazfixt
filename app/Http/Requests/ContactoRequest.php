<?php

namespace App\Http\Requests;

class ContactoRequest extends FormularioRequest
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
            'correo' => ['required', 'string', 'email:rfc,dns', 'max:190'],
            'telefono' => ['nullable', 'string', 'regex:/^(\+?52)?[\s-]?\d{3}[\s-]?\d{3}[\s-]?\d{4}$/'],
            'mensaje' => ['required', 'string', 'min:20', 'max:1000'],
            'privacidad' => ['required', 'accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'mensaje.min' => 'Cuéntanos un poco más: describe tu equipo y la falla (mínimo 20 caracteres).',
            'privacidad.accepted' => 'Debes aceptar el aviso de privacidad para enviar tu mensaje.',
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nombre' => 'nombre',
            'correo' => 'correo electrónico',
            'telefono' => 'teléfono',
            'mensaje' => 'mensaje',
            'privacidad' => 'aviso de privacidad',
        ];
    }
}
