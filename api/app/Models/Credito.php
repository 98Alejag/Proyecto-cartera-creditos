<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Credito extends Model
{
    protected $table = 'creditos';

    public $timestamps = false;

    protected $fillable = [
        'cedula', 'nombre', 'equipo', 'valor_equipo', 'cuota_inicial',
        'numero_cuotas', 'fecha_inicio', 'total_a_pagar',
    ];

    public function cuotas(): HasMany
    {
        return $this->hasMany(Cuota::class)->orderBy('numero');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class)->orderBy('id');
    }
}
