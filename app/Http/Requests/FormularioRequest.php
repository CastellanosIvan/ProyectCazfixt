<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Base de todos los FormRequest de CazFixt.
 *
 * Centraliza los mensajes en español; cada formulario concreto añade sus
 * propios mensajes y nombres legibles en attributes().
 */
abstract class FormularioRequest extends FormRequest
{
    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'required_if' => 'El campo :attribute es obligatorio cuando :other es :value.',
            'string' => 'El campo :attribute debe ser texto.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'numeric' => 'El campo :attribute debe ser un valor numérico.',
            'decimal' => 'El campo :attribute debe tener entre :decimal lugares decimales.',
            'boolean' => 'El campo :attribute debe ser verdadero o falso.',
            'array' => 'El campo :attribute debe ser una lista.',
            'email' => 'El campo :attribute debe ser un correo electrónico válido.',
            'confirmed' => 'La confirmación de :attribute no coincide.',
            'accepted' => 'Debes aceptar :attribute para continuar.',
            'current_password' => 'La contraseña actual no es correcta.',
            'unique' => 'El valor de :attribute ya está registrado.',
            'exists' => 'El valor seleccionado en :attribute no existe.',
            'in' => 'El valor seleccionado en :attribute no es válido.',
            'digits' => 'El campo :attribute debe tener exactamente :digits dígitos.',
            'min' => [
                'string' => 'El campo :attribute debe tener al menos :min caracteres.',
                'numeric' => 'El campo :attribute debe ser mayor o igual a :min.',
                'array' => 'Debes seleccionar al menos :min elementos en :attribute.',
                'file' => 'El archivo de :attribute debe pesar al menos :min KB.',
            ],
            'max' => [
                'string' => 'El campo :attribute no debe superar :max caracteres.',
                'numeric' => 'El campo :attribute no debe ser mayor a :max.',
                'array' => 'No puedes seleccionar más de :max elementos en :attribute.',
                'file' => 'El archivo de :attribute no debe pesar más de :max KB.',
            ],
            'between' => [
                'numeric' => 'El campo :attribute debe estar entre :min y :max.',
                'string' => 'El campo :attribute debe tener entre :min y :max caracteres.',
                'integer' => 'El campo :attribute debe estar entre :min y :max.',
            ],
            'regex' => 'El formato del campo :attribute no es válido.',
            'image' => 'El archivo de :attribute debe ser una imagen.',
            'mimes' => 'La imagen de :attribute debe ser de tipo: :values.',
            'dimensions' => 'Las dimensiones de la imagen :attribute no son válidas (mínimo 400x300 px, máximo 3000x3000 px).',
            'size' => 'El archivo de :attribute debe pesar exactamente :size KB.',
            'distinct' => 'El campo :attribute contiene un valor duplicado.',
        ];
    }
}
