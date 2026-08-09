<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuardarCompraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $productos = collect($this->input('productos', []))
            ->map(function ($producto): array {
                return [
                    'producto_id' => isset($producto['producto_id'])
                        ? (int) $producto['producto_id']
                        : null,
                    'cantidad' => isset($producto['cantidad'])
                        ? (int) $producto['cantidad']
                        : null,
                    'precio_unitario' => isset($producto['precio_unitario'])
                        ? round((float) $producto['precio_unitario'], 2)
                        : null,
                ];
            })
            ->values()
            ->all();

        $this->merge([
            'proveedor_id' => (int) $this->input('proveedor_id'),
            'fecha_compra' => trim((string) $this->input('fecha_compra')),
            'impuesto' => $this->input('impuesto') === null
                || $this->input('impuesto') === ''
                    ? 0
                    : round((float) $this->input('impuesto'), 2),
            'notas' => $this->normalizarTextoOpcional('notas'),
            'productos' => $productos,
        ]);
    }

    public function rules(): array
    {
        return [
            'proveedor_id' => [
                'required',
                'integer',
                'exists:proveedores,id',
            ],
            'fecha_compra' => [
                'required',
                'date',
            ],
            'impuesto' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],
            'notas' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'productos' => [
                'required',
                'array',
                'min:1',
            ],
            'productos.*.producto_id' => [
                'required',
                'integer',
                'distinct',
                'exists:productos,id',
            ],
            'productos.*.cantidad' => [
                'required',
                'integer',
                'min:1',
                'max:1000000',
            ],
            'productos.*.precio_unitario' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'proveedor_id.required' => 'Selecciona un proveedor.',
            'proveedor_id.exists' => 'El proveedor seleccionado no existe.',

            'fecha_compra.required' => 'La fecha de compra es obligatoria.',
            'fecha_compra.date' => 'La fecha de compra no tiene un formato válido.',

            'impuesto.required' => 'El impuesto es obligatorio.',
            'impuesto.numeric' => 'El impuesto debe ser un número.',
            'impuesto.min' => 'El impuesto no puede ser negativo.',
            'impuesto.decimal' => 'El impuesto debe tener máximo 2 decimales.',

            'notas.max' => 'Las notas no deben superar los 1000 caracteres.',

            'productos.required' => 'Agrega al menos un producto a la compra.',
            'productos.array' => 'La lista de productos no tiene un formato válido.',
            'productos.min' => 'Agrega al menos un producto a la compra.',

            'productos.*.producto_id.required' => 'Selecciona un producto en cada fila.',
            'productos.*.producto_id.distinct' => 'No puedes repetir el mismo producto en la compra.',
            'productos.*.producto_id.exists' => 'Uno de los productos seleccionados no existe.',

            'productos.*.cantidad.required' => 'La cantidad es obligatoria en cada producto.',
            'productos.*.cantidad.integer' => 'La cantidad debe ser un número entero.',
            'productos.*.cantidad.min' => 'La cantidad debe ser mayor que cero.',
            'productos.*.cantidad.max' => 'La cantidad supera el máximo permitido.',

            'productos.*.precio_unitario.required' => 'El precio unitario es obligatorio.',
            'productos.*.precio_unitario.numeric' => 'El precio unitario debe ser un número.',
            'productos.*.precio_unitario.min' => 'El precio unitario no puede ser negativo.',
            'productos.*.precio_unitario.decimal' => 'El precio unitario debe tener máximo 2 decimales.',
        ];
    }

    public function attributes(): array
    {
        return [
            'proveedor_id' => 'proveedor',
            'fecha_compra' => 'fecha de compra',
            'impuesto' => 'impuesto',
            'notas' => 'notas',
            'productos' => 'productos',
            'productos.*.producto_id' => 'producto',
            'productos.*.cantidad' => 'cantidad',
            'productos.*.precio_unitario' => 'precio unitario',
        ];
    }

    private function normalizarTextoOpcional(string $campo): ?string
    {
        $valor = trim((string) $this->input($campo));

        return $valor === '' ? null : $valor;
    }
}