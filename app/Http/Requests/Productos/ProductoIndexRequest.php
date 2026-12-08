<?php

namespace App\Http\Requests\Productos;

use App\Http\Requests\FormularioRequest;

class ProductoIndexRequest extends FormularioRequest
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
            'q' => ['nullable', 'string', 'max:80'],
            'categoria_id' => ['nullable', 'integer', 'exists:categorias,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'q' => 'término de búsqueda',
            'categoria_id' => 'categoría',
        ];
    }
}
