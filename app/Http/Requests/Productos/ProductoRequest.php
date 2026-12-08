<?php

namespace App\Http\Requests\Productos;

use App\Http\Requests\FormularioRequest;

class ProductoRequest extends FormularioRequest
{
    public function authorize(): bool
    {
        $producto = $this->route('producto');

        if ($producto) {
            return $this->user()?->can('update', $producto) ?? false;
        }

        return $this->user()?->can('create', \App\Models\Producto::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $precio = $this->input('precio');

        if (is_string($precio)) {
            $precio = str_replace(['$', ',', ' '], '', trim($precio));
        }

        $this->merge([
            'precio' => $precio,
            'activo' => $this->boolean('activo'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                'min:5',
                'max:150',
                'regex:/^[\pL0-9\s.,()\/+\-º°"\'&]+$/u',
            ],
            'descripcion' => ['required', 'string', 'min:20', 'max:2000'],
            'precio' => ['required', 'numeric', 'decimal:0,2', 'between:1,999999.99'],
            'existencia' => ['required', 'integer', 'between:0,100000'],
            'categorias' => ['required', 'array', 'min:1', 'max:5'],
            'categorias.*' => ['integer', 'distinct', 'exists:categorias,id'],
            'imagenes' => ['nullable', 'array', 'max:8'],
            'imagenes.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'dimensions:min_width=400,min_height=300,max_width=3000,max_height=3000',
                'max:2048',
            ],
            'eliminar_imagenes' => ['nullable', 'array'],
            'eliminar_imagenes.*' => ['integer', 'exists:producto_imagenes,id'],
            'activo' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'nombre.regex' => 'El nombre sólo admite letras, números, espacios y signos como . , ( ) / + - º ° " & \'.',
            'precio.between' => 'El precio debe estar entre $1.00 y $999,999.99 MXN.',
            'precio.decimal' => 'El precio admite como máximo dos decimales.',
            'existencia.between' => 'La existencia debe estar entre 0 y 100,000 unidades.',
            'categorias.required' => 'Selecciona al menos una categoría para el producto.',
            'categorias.max' => 'Un producto puede pertenecer como máximo a 5 categorías.',
            'imagenes.max' => 'Puedes subir hasta 8 imágenes por producto.',
            'imagenes.*.dimensions' => 'Cada imagen debe medir entre 400x300 y 3000x3000 píxeles.',
            'imagenes.*.max' => 'Cada imagen no debe pesar más de 2 MB.',
            'imagenes.*.mimes' => 'Las imágenes deben ser JPG, PNG o WEBP.',
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nombre' => 'nombre del producto',
            'descripcion' => 'descripción',
            'precio' => 'precio',
            'existencia' => 'existencia',
            'categorias' => 'categorías',
            'imagenes' => 'imágenes',
        ];
    }
}
