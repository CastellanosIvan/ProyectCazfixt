<?php

namespace App\Http\Requests\Ventas;

use App\Enums\Rol;
use App\Http\Requests\FormularioRequest;
use App\Models\Producto;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class VentaRequest extends FormularioRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\Venta::class) ?? false;
    }

    /**
     * Un cliente sólo puede comprar para sí mismo; administrador y empleado
     * pueden registrar la venta a nombre de un cliente.
     */
    protected function prepareForValidation(): void
    {
        if (! $this->user()?->can('vender-a-terceros')) {
            $this->merge(['cliente_id' => null]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'producto_id' => [
                'required',
                'integer',
                Rule::exists('productos', 'id')->where('activo', true),
            ],
            'cantidad' => ['required', 'integer', 'between:1,50'],
            'cliente_id' => [
                'nullable',
                'integer',
                Rule::exists('usuarios', 'id')->where('rol', Rol::Cliente->value),
            ],
            'comprobante' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $producto = Producto::find($this->input('producto_id'));
            $cantidad = (int) $this->input('cantidad');

            if ($producto && $cantidad > $producto->existencia) {
                $validator->errors()->add(
                    'cantidad',
                    "Existencias insuficientes: sólo quedan {$producto->existencia} unidades de {$producto->nombre}."
                );
            }

            $comprador = $this->input('cliente_id') ? (int) $this->input('cliente_id') : (int) $this->user()?->id;

            if ($producto && $producto->usuario_id === $comprador) {
                $validator->errors()->add(
                    'producto_id',
                    'No puedes comprar un producto que tú mismo publicaste.'
                );
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'producto_id.exists' => 'El producto seleccionado no existe o ya no está disponible.',
            'cantidad.between' => 'Puedes comprar entre 1 y 50 unidades por operación.',
            'cliente_id.exists' => 'El cliente seleccionado no es válido.',
            'comprobante.required' => 'Adjunta el comprobante de pago para completar la compra.',
            'comprobante.mimes' => 'El comprobante debe ser PDF, JPG, PNG o WEBP.',
            'comprobante.max' => 'El comprobante no debe pesar más de 5 MB.',
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'producto_id' => 'producto',
            'cantidad' => 'cantidad',
            'cliente_id' => 'cliente',
        ];
    }
}
