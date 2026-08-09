<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class IniciarSesionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
            'nombre_dispositivo' => trim(
                (string) $this->input('nombre_dispositivo', 'postman')
            ),
        ]);
    }

    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email:rfc',
                'max:255',
            ],
            'password' => [
                'required',
                'string',
            ],
            'nombre_dispositivo' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico no tiene un formato válido.',
            'email.max' => 'El correo electrónico no debe superar los 255 caracteres.',

            'password.required' => 'La contraseña es obligatoria.',

            'nombre_dispositivo.required' => 'El nombre del dispositivo es obligatorio.',
            'nombre_dispositivo.min' => 'El nombre del dispositivo debe contener al menos 2 caracteres.',
            'nombre_dispositivo.max' => 'El nombre del dispositivo no debe superar los 100 caracteres.',
        ];
    }
}