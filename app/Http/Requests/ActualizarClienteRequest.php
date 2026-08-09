<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActualizarClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre' => trim((string) $this->input('nombre')),
            'apellidos' => $this->textoOpcional('apellidos'),
            'rfc' => $this->normalizarRfc(),
            'telefono' => $this->textoOpcional('telefono'),
            'correo' => $this->normalizarCorreo(),
            'direccion' => $this->textoOpcional('direccion'),
            'ciudad' => $this->textoOpcional('ciudad'),
            'estado' => $this->textoOpcional('estado'),
            'codigo_postal' => $this->textoOpcional('codigo_postal'),
            'notas' => $this->textoOpcional('notas'),
            'activo' => $this->boolean('activo'),
        ]);
    }

    public function rules(): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],
            'apellidos' => [
                'nullable',
                'string',
                'max:150',
            ],
            'rfc' => [
                'nullable',
                'string',
                'regex:/^[A-ZÑ&]{3,4}[0-9]{6}[A-Z0-9]{3}$/',
                Rule::unique('clientes', 'rfc')
                    ->ignore($this->route('cliente')),
            ],
            'telefono' => [
                'nullable',
                'string',
                'regex:/^[0-9+\-\s()]{7,20}$/',
            ],
            'correo' => [
                'nullable',
                'email:rfc',
                'max:150',
                Rule::unique('clientes', 'correo')
                    ->ignore($this->route('cliente')),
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
            'nombre.required' => 'El nombre del cliente es obligatorio.',
            'nombre.min' => 'El nombre debe contener al menos 2 caracteres.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'apellidos.max' => 'Los apellidos no deben superar los 150 caracteres.',
            'rfc.regex' => 'El RFC debe tener un formato válido.',
            'rfc.unique' => 'Ya existe un cliente registrado con ese RFC.',
            'telefono.regex' => 'El teléfono contiene caracteres o una longitud inválida.',
            'correo.email' => 'El correo electrónico debe tener un formato válido.',
            'correo.unique' => 'Ya existe un cliente registrado con ese correo.',
            'correo.max' => 'El correo no debe superar los 150 caracteres.',
            'direccion.max' => 'La dirección no debe superar los 255 caracteres.',
            'ciudad.max' => 'La ciudad no debe superar los 100 caracteres.',
            'estado.max' => 'El estado no debe superar los 100 caracteres.',
            'codigo_postal.regex' => 'El código postal debe contener exactamente 5 números.',
            'notas.max' => 'Las notas no deben superar los 1000 caracteres.',
        ];
    }

    private function textoOpcional(string $campo): ?string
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