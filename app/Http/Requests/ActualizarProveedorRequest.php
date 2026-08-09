<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActualizarProveedorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre_empresa' => trim((string) $this->input('nombre_empresa')),
            'nombre_contacto' => $this->convertirVacioEnNulo('nombre_contacto'),
            'rfc' => $this->normalizarRfc(),
            'telefono' => $this->convertirVacioEnNulo('telefono'),
            'correo' => $this->normalizarCorreo(),
            'direccion' => $this->convertirVacioEnNulo('direccion'),
            'ciudad' => $this->convertirVacioEnNulo('ciudad'),
            'estado' => $this->convertirVacioEnNulo('estado'),
            'codigo_postal' => $this->convertirVacioEnNulo('codigo_postal'),
            'notas' => $this->convertirVacioEnNulo('notas'),
            'activo' => $this->boolean('activo'),
        ]);
    }

    public function rules(): array
    {
        return [
            'nombre_empresa' => [
                'required',
                'string',
                'min:3',
                'max:150',
            ],
            'nombre_contacto' => [
                'nullable',
                'string',
                'min:3',
                'max:150',
            ],
            'rfc' => [
                'nullable',
                'string',
                'regex:/^[A-ZÑ&]{3,4}[0-9]{6}[A-Z0-9]{3}$/',
                Rule::unique('proveedores', 'rfc')
                    ->ignore($this->route('proveedor')),
            ],
            'telefono' => [
                'nullable',
                'string',
                'regex:/^[0-9+\-\s()]{7,20}$/',
            ],
            'correo' => [
                'nullable',
                'email:rfc,dns',
                'max:150',
            ],
            'direccion' => [
                'nullable',
                'string',
                'max:255',
            ],
            'ciudad' => [
                'nullable',
                'string',
                'max:100',
            ],
            'estado' => [
                'nullable',
                'string',
                'max:100',
            ],
            'codigo_postal' => [
                'nullable',
                'regex:/^[0-9]{5}$/',
            ],
            'notas' => [
                'nullable',
                'string',
                'max:1000',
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
            'nombre_empresa.required' => 'El nombre de la empresa es obligatorio.',
            'nombre_empresa.min' => 'El nombre de la empresa debe contener al menos 3 caracteres.',
            'nombre_empresa.max' => 'El nombre de la empresa no debe superar los 150 caracteres.',

            'nombre_contacto.min' => 'El nombre del contacto debe contener al menos 3 caracteres.',
            'nombre_contacto.max' => 'El nombre del contacto no debe superar los 150 caracteres.',

            'rfc.regex' => 'El RFC debe tener un formato válido.',
            'rfc.unique' => 'Ya existe un proveedor registrado con ese RFC.',

            'telefono.regex' => 'El teléfono contiene caracteres o una longitud inválida.',

            'correo.email' => 'El correo electrónico debe tener un formato válido.',
            'correo.max' => 'El correo electrónico no debe superar los 150 caracteres.',

            'direccion.max' => 'La dirección no debe superar los 255 caracteres.',
            'ciudad.max' => 'La ciudad no debe superar los 100 caracteres.',
            'estado.max' => 'El estado no debe superar los 100 caracteres.',

            'codigo_postal.regex' => 'El código postal debe contener exactamente 5 números.',

            'notas.max' => 'Las notas no deben superar los 1000 caracteres.',
        ];
    }

    private function convertirVacioEnNulo(string $campo): ?string
    {
        $valor = trim((string) $this->input($campo));

        return $valor === '' ? null : $valor;
    }

    private function normalizarRfc(): ?string
    {
        $rfc = strtoupper(trim((string) $this->input('rfc')));

        return $rfc === '' ? null : $rfc;
    }

    private function normalizarCorreo(): ?string
    {
        $correo = strtolower(trim((string) $this->input('correo')));

        return $correo === '' ? null : $correo;
    }
}