<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarVentaRequest extends FormRequest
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

        $clienteId = $this->input('cliente_id');

        $this->merge([
            'cliente_id' => $clienteId === null || $clienteId === ''
                ? null
                : (int) $clienteId,
            'fecha_venta' => trim((string) $this->input('fecha_venta')),
            'impuesto' => $this->input('impuesto') === null
                || $this->input('impuesto') === ''
                    ? 0
                    : round((float) $this->input('impuesto'), 2),
            'pago_recibido' => $this->input('pago_recibido') === null
                || $this->input('pago_recibido') === ''
                    ? 0
                    : round((float) $this->input('pago_recibido'), 2),
            'metodo_pago' => strtolower(
                trim((string) $this->input('metodo_pago'))
            ),
            'notas' => $this->normalizarTextoOpcional('notas'),
            'productos' => $productos,
        ]);
    }

    public function rules(): array
    {
        return [
            'cliente_id' => [
                'nullable',
                'integer',
                'exists:clientes,id',
            ],
            'fecha_venta' => [
                'required',
                'date',
            ],
            'impuesto' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],
            'pago_recibido' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],
            'metodo_pago' => [
                'required',
                'string',
                Rule::in([
                    'efectivo',
                    'tarjeta',
                    'transferencia',
                ]),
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
            'cliente_id.exists' => 'El cliente seleccionado no existe.',

            'fecha_venta.required' => 'La fecha de venta es obligatoria.',
            'fecha_venta.date' => 'La fecha de venta no tiene un formato válido.',

            'impuesto.required' => 'El impuesto es obligatorio.',
            'impuesto.numeric' => 'El impuesto debe ser un número.',
            'impuesto.min' => 'El impuesto no puede ser negativo.',
            'impuesto.decimal' => 'El impuesto debe tener máximo 2 decimales.',

            'pago_recibido.required' => 'El pago recibido es obligatorio.',
            'pago_recibido.numeric' => 'El pago recibido debe ser un número.',
            'pago_recibido.min' => 'El pago recibido no puede ser negativo.',
            'pago_recibido.decimal' => 'El pago recibido debe tener máximo 2 decimales.',

            'metodo_pago.required' => 'Selecciona un método de pago.',
            'metodo_pago.in' => 'El método de pago seleccionado no es válido.',

            'notas.max' => 'Las notas no deben superar los 1000 caracteres.',

            'productos.required' => 'Agrega al menos un producto a la venta.',
            'productos.array' => 'La lista de productos no tiene un formato válido.',
            'productos.min' => 'Agrega al menos un producto a la venta.',

            'productos.*.producto_id.required' => 'Selecciona un producto en cada fila.',
            'productos.*.producto_id.distinct' => 'No puedes repetir el mismo producto en la venta.',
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
            'cliente_id' => 'cliente',
            'fecha_venta' => 'fecha de venta',
            'impuesto' => 'impuesto',
            'pago_recibido' => 'pago recibido',
            'metodo_pago' => 'método de pago',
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