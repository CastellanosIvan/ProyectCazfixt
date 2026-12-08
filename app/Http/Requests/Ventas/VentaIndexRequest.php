<?php

namespace App\Http\Requests\Ventas;

use App\Http\Requests\FormularioRequest;

class VentaIndexRequest extends FormularioRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('viewAny', \App\Models\Venta::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:80'],
            'cliente_id' => ['nullable', 'integer', 'exists:usuarios,id'],
            'desde' => ['nullable', 'date', 'before_or_equal:hasta'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'desde.before_or_equal' => 'La fecha inicial no puede ser posterior a la fecha final.',
            'hasta.after_or_equal' => 'La fecha final no puede ser anterior a la fecha inicial.',
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'q' => 'término de búsqueda',
            'cliente_id' => 'cliente',
            'desde' => 'fecha inicial',
            'hasta' => 'fecha final',
        ];
    }
}
