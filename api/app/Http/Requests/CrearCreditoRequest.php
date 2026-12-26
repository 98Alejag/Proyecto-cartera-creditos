<?php

namespace App\Http\Requests;

use App\Services\ReglasCredito;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

// R9. Laravel valida antes de entrar al controlador. Si algo falla responde 422.
class CrearCreditoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'cedula' => ['required', 'string', 'regex:/\A[0-9]{6,10}\z/'],
            'nombre' => ['required', 'string', 'max:120'],
            'equipo' => ['required', 'string', 'max:80'],
            // strict: exige un número JSON. Rechaza textos, decimales y true.
            'valor_equipo' => ['required', 'integer:strict', 'between:1000,100000000'],
            'cuota_inicial' => ['required', 'integer:strict', 'min:0', 'lt:valor_equipo'],
            'numero_cuotas' => ['required', 'integer:strict', 'between:1,12'],
            'fecha_inicio' => ['required', 'date_format:Y-m-d', 'after_or_equal:2000-01-01', 'before:2100-01-01'],
        ];
    }

    // Cada cuota debe valer al menos un peso.
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            $cuotas = $this->integer('numero_cuotas');
            $financiado = $this->integer('valor_equipo') - $this->integer('cuota_inicial');
            if (ReglasCredito::total($financiado, $cuotas) < $cuotas) {
                $validator->errors()->add('numero_cuotas', 'El valor financiado es muy bajo para ese número de cuotas.');
            }
        }];
    }
}
