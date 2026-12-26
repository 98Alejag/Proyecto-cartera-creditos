<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListarCreditosRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'activos' => ['nullable', 'in:0,1'],
            // Para pagar se exige la cédula completa. Para buscar basta el inicio.
            'cedula' => $this->query('activos') === '1'
                ? ['required', 'string', 'regex:/\A[0-9]{6,10}\z/']
                : ['nullable', 'string', 'regex:/\A[0-9]{1,10}\z/'],
        ];
    }

    public function messages(): array
    {
        return $this->query('activos') === '1'
            ? ['cedula.regex' => 'Escribe la cédula completa, de 6 a 10 dígitos.']
            : ['cedula.regex' => 'La búsqueda por cédula solo admite dígitos, máximo 10.'];
    }
}
