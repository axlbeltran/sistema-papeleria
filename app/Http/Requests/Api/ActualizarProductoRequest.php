<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActualizarProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $datos = [];

        if ($this->has('codigo')) {
            $datos['codigo'] = strtoupper(
                trim((string) $this->input('codigo'))
            );
        }

        if ($this->has('nombre')) {
            $datos['nombre'] = trim(
                (string) $this->input('nombre')
            );
        }

        if ($this->has('marca')) {
            $datos['marca'] = $this->textoOpcional('marca');
        }

        if ($this->has('descripcion')) {
            $datos['descripcion'] = $this->textoOpcional('descripcion');
        }

        if ($this->has('activo')) {
            $datos['activo'] = $this->boolean('activo');
        }

        $this->merge($datos);
    }

    public function rules(): array
    {
        return [
            'categoria_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:categorias,id',
            ],
            'codigo' => [
                'sometimes',
                'required',
                'string',
                'min:2',
                'max:50',
                Rule::unique('productos', 'codigo')
                    ->ignore($this->route('producto')),
            ],
            'nombre' => [
                'sometimes',
                'required',
                'string',
                'min:3',
                'max:150',
            ],
            'marca' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],
            'descripcion' => [
                'sometimes',
                'nullable',
                'string',
                'max:1000',
            ],
            'precio_compra' => [
                'sometimes',
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],
            'precio_venta' => [
                'sometimes',
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],
            'existencias' => [
                'sometimes',
                'required',
                'integer',
                'min:0',
            ],
            'stock_minimo' => [
                'sometimes',
                'required',
                'integer',
                'min:0',
            ],
            'activo' => [
                'sometimes',
                'required',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'codigo.unique' => 'Ya existe un producto con ese código.',
            'nombre.min' => 'El nombre debe contener al menos 3 caracteres.',
            'precio_compra.min' => 'El precio de compra no puede ser negativo.',
            'precio_venta.min' => 'El precio de venta no puede ser negativo.',
            'existencias.min' => 'Las existencias no pueden ser negativas.',
            'stock_minimo.min' => 'El stock mínimo no puede ser negativo.',
        ];
    }

    private function textoOpcional(string $campo): ?string
    {
        $valor = trim((string) $this->input($campo));

        return $valor === '' ? null : $valor;
    }
}