<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pago extends Model
{
    protected $table = 'pagos';

    public $timestamps = false;

    protected $fillable = ['credito_id', 'referencia', 'monto', 'fecha_pago'];

    // A qué cuotas se aplicó el pago. pivot->valor es la parte que recibió cada una.
    public function cuotas(): BelongsToMany
    {
        return $this->belongsToMany(Cuota::class, 'cuota_pago')->withPivot('valor')->orderBy('numero');
    }
}
