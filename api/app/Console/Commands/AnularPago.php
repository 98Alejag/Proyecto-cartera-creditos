<?php

namespace App\Console\Commands;

use App\Exceptions\PagoRechazado;
use App\Services\PagoService;
use Illuminate\Console\Command;

class AnularPago extends Command
{
    protected $signature = 'pagos:anular {referencia} {motivo}';

    protected $description = 'Anula el último pago de un crédito y guarda el rastro (ver docs/SOPORTE.md)';

    public function handle(PagoService $pagos): int
    {
        try {
            $pago = $pagos->anular($this->argument('referencia'), $this->argument('motivo'));
        } catch (PagoRechazado $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
        $this->info("Pago {$pago->referencia} anulado en el crédito {$pago->credito_id}.");

        return self::SUCCESS;
    }
}
