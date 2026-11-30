<?php

declare(strict_types=1);

namespace App\Http\Requests;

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
        $this->merge([
            'activo' => $this->boolean('activo'),
        ]);
    }

    public function rules(): array
    {
        return [
            'categoria_id' => [
                'required',
                'integer',
                Rule::exists('categorias', 'id')->where(function ($query): void {
                    $query->where('activo', true)
                        ->orWhere('id', $this->route('producto')->categoria_id);
                }),
            ],
            'codigo' => [
                'required',
                'string',
                'min:2',
                'max:50',
                Rule::unique('productos', 'codigo')
                    ->ignore($this->route('producto')),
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
            'imagen' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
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
            'categoria_id.required' => 'Selecciona una categoría.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',

            'codigo.required' => 'El código del producto es obligatorio.',
            'codigo.min' => 'El código debe contener al menos 2 caracteres.',
            'codigo.max' => 'El código no debe superar los 50 caracteres.',
            'codigo.unique' => 'Ya existe un producto con ese código.',

            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.min' => 'El nombre debe contener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no debe superar los 150 caracteres.',

            'marca.max' => 'La marca no debe superar los 100 caracteres.',
            'descripcion.max' => 'La descripción no debe superar los 1000 caracteres.',

            'precio_compra.required' => 'El precio de compra es obligatorio.',
            'precio_compra.numeric' => 'El precio de compra debe ser un número.',
            'precio_compra.min' => 'El precio de compra no puede ser negativo.',
            'precio_compra.decimal' => 'El precio de compra debe tener máximo 2 decimales.',

            'precio_venta.required' => 'El precio de venta es obligatorio.',
            'precio_venta.numeric' => 'El precio de venta debe ser un número.',
            'precio_venta.min' => 'El precio de venta no puede ser negativo.',
            'precio_venta.decimal' => 'El precio de venta debe tener máximo 2 decimales.',
            'precio_venta.gte' => 'El precio de venta debe ser mayor o igual al precio de compra.',

            'existencias.required' => 'Las existencias son obligatorias.',
            'existencias.integer' => 'Las existencias deben ser un número entero.',
            'existencias.min' => 'Las existencias no pueden ser negativas.',

            'stock_minimo.required' => 'El stock mínimo es obligatorio.',
            'stock_minimo.integer' => 'El stock mínimo debe ser un número entero.',
            'stock_minimo.min' => 'El stock mínimo no puede ser negativo.',

            'imagen.image' => 'El archivo seleccionado debe ser una imagen.',
            'imagen.mimes' => 'La imagen debe ser JPG, JPEG, PNG o WEBP.',
            'imagen.max' => 'La imagen no debe pesar más de 2 MB.',
        ];
    }
}