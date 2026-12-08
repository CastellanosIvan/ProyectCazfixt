<?php

namespace App\Http\Requests\Categorias;

use App\Http\Requests\FormularioRequest;

class CategoriaIndexRequest extends FormularioRequest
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
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['q' => 'término de búsqueda'];
    }
}
