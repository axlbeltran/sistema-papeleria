<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class GuardarProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'codigo' => strtoupper(trim((string) $this->input('codigo'))),
            'nombre' => trim((string) $this->input('nombre')),
            'marca' => $this->textoOpcional('marca'),
            'descripcion' => $this->textoOpcional('descripcion'),
            'activo' => $this->has('activo')
                ? $this->boolean('activo')
                : true,
        ]);
    }

    public function rules(): array
    {
        return [
            'categoria_id' => [
                'required',
                'integer',
                'exists:categorias,id',
            ],
            'codigo' => [
                'required',
                'string',
                'min:2',
                'max:50',
                'unique:productos,codigo',
            ],
            'nombre' => [
                'required',
                'string',
                'min:3',
                'max:150',
            ],
            'marca' => [
                'nullable',
                'string',
                'max:100',
            ],
            'descripcion' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'precio_compra' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],
            'precio_venta' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
                'gte:precio_compra',
            ],
            'existencias' => [
                'required',
                'integer',
                'min:0',
            ],
            'stock_minimo' => [
                'required',
                'integer',
                'min:0',
            ],
            'activo' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'categoria_id.required' => 'La categoría es obligatoria.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'codigo.required' => 'El código es obligatorio.',
            'codigo.unique' => 'Ya existe un producto con ese código.',
            'nombre.required' => 'El nombre es obligatorio.',
            'precio_compra.required' => 'El precio de compra es obligatorio.',
            'precio_venta.required' => 'El precio de venta es obligatorio.',
            'precio_venta.gte' => 'El precio de venta debe ser mayor o igual al precio de compra.',
            'existencias.required' => 'Las existencias son obligatorias.',
            'stock_minimo.required' => 'El stock mínimo es obligatorio.',
        ];
    }

    private function textoOpcional(string $campo): ?string
    {
        $valor = trim((string) $this->input($campo));

        return $valor === '' ? null : $valor;
    }
}