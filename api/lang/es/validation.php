<?php

// Mensajes de las reglas que usa el API.
return [
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser texto.',
    'integer' => 'El campo :attribute debe ser un número entero, sin decimales.',
    'in' => 'El campo :attribute no es válido.',
    'regex' => 'El campo :attribute no tiene un formato válido.',
    'date_format' => 'El campo :attribute debe ser una fecha válida.',
    'after_or_equal' => 'El campo :attribute debe ser una fecha desde :date.',
    'before' => 'El campo :attribute debe ser una fecha anterior a :date.',
    'max' => ['string' => 'El campo :attribute admite máximo :max caracteres.'],
    'min' => ['numeric' => 'El campo :attribute debe ser mínimo :min.'],
    'between' => ['numeric' => 'El campo :attribute debe estar entre :min y :max.'],

    'custom' => [
        'cedula' => ['regex' => 'La cédula solo lleva dígitos, de 6 a 10.'],
        'cuota_inicial' => ['lt' => 'La cuota inicial debe ser menor que el valor del equipo.'],
        'referencia' => ['regex' => 'La referencia solo admite letras, números, punto, guion y barra, sin espacios.'],
    ],

    'attributes' => [
        'cedula' => 'cédula',
        'valor_equipo' => 'valor del equipo',
        'cuota_inicial' => 'cuota inicial',
        'numero_cuotas' => 'número de cuotas',
        'fecha_inicio' => 'fecha de inicio',
        'fecha_pago' => 'fecha del pago',
    ],
];
