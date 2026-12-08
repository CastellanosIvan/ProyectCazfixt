<?php

namespace App\Http\Requests\Usuarios;

use App\Enums\Rol;
use App\Http\Requests\FormularioRequest;
use Illuminate\Validation\Rule;

class UsuarioIndexRequest extends FormularioRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('viewAny', \App\Models\Usuario::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:80'],
            'rol' => ['nullable', Rule::enum(Rol::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'q' => 'término de búsqueda',
            'rol' => 'rol',
        ];
    }
}
