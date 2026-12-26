<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// R9
class RegistrarPagoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // El límite superior evita desbordar la columna. El saldo se revisa en PagoService.
            'monto' => ['required', 'integer:strict', 'between:1,1000000000'],
            'fecha_pago' => ['required', 'date_format:Y-m-d', 'after_or_equal:2000-01-01', 'before_or_equal:today'],
            'referencia' => ['required', 'string', 'max:60', 'regex:/\A[A-Za-z0-9._\/-]+\z/'],
        ];
    }

    public function messages(): array
    {
        return ['fecha_pago.before_or_equal' => 'La fecha del pago no puede ser futura.'];
    }
}
