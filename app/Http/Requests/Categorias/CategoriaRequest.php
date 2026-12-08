<?php

namespace App\Http\Requests\Categorias;

use App\Http\Requests\FormularioRequest;
use Illuminate\Validation\Rule;

class CategoriaRequest extends FormularioRequest
{
    public function authorize(): bool
    {
        $categoria = $this->route('categoria');

        if ($categoria) {
            return $this->user()?->can('update', $categoria) ?? false;
        }

        return $this->user()?->can('create', \App\Models\Categoria::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $categoria = $this->route('categoria');

        return [
            'nombre' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[\pL0-9\s.,&\/()\-]+$/u',
                Rule::unique('categorias', 'nombre')->ignore($categoria?->id),
            ],
            'descripcion' => ['nullable', 'string', 'min:10', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'nombre.regex' => 'El nombre de la categoría sólo admite letras, números, espacios y . , & / ( ) -.',
            'nombre.unique' => 'Ya existe una categoría con este nombre.',
            'descripcion.min' => 'Si agregas una descripción, debe tener al menos 10 caracteres.',
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nombre' => 'nombre de la categoría',
            'descripcion' => 'descripción',
        ];
    }
}
