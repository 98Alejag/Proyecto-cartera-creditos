<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cuota extends Model
{
    protected $table = 'cuotas';

    public $timestamps = false;

    protected $fillable = ['numero', 'fecha_vencimiento', 'valor', 'valor_pagado'];

    public function saldo(): int
    {
        return $this->valor - $this->valor_pagado;
    }

    // $hoy llega como AAAA-MM-DD, igual que la fecha de la base.
    public function estado(string $hoy): string
    {
        return match (true) {
            $this->saldo() === 0 => 'pagada',
            $this->fecha_vencimiento < $hoy => 'vencida',
            $this->valor_pagado > 0 => 'parcial',
            default => 'pendiente',
        };
    }
}
