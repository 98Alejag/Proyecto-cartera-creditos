<?php

namespace App\Services;

use App\Exceptions\PagoRechazado;
use App\Models\Credito;
use App\Models\Pago;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class PagoService
{
    public function registrar(int $creditoId, array $datos): array
    {
        try {
            return $this->guardar($creditoId, $datos);
        } catch (UniqueConstraintViolationException) {
            // Otra petición guardó la misma referencia al mismo tiempo. El segundo intento la encuentra.
            return $this->guardar($creditoId, $datos);
        }
    }

    // Si algo falla dentro de la transacción, no se guarda nada.
    private function guardar(int $creditoId, array $datos): array
    {
        return DB::transaction(function () use ($creditoId, $datos) {
            // Bloquea el crédito: dos pagos del mismo crédito se procesan uno después del otro.
            $credito = Credito::lockForUpdate()->findOrFail($creditoId);

            // R7. Va antes de R6: repetir el último pago no debe fallar por saldo.
            $existente = Pago::firstWhere('referencia', $datos['referencia']);
            if ($existente) {
                return $this->repetido($existente, $creditoId, $datos);
            }

            // R6
            $cuotas = $credito->cuotas()->get()->keyBy('id');
            $saldos = $cuotas->map->saldo();
            if ($datos['monto'] > $saldos->sum()) {
                throw new PagoRechazado(sprintf(
                    'El pago de %s supera el saldo pendiente de %s.',
                    self::pesos($datos['monto']), self::pesos($saldos->sum()),
                ), 422);
            }

            // R5
            $pago = Pago::create([...$datos, 'credito_id' => $creditoId]);
            foreach (ReglasCredito::repartir($saldos->all(), $datos['monto']) as $cuotaId => $valor) {
                $cuotas[$cuotaId]->increment('valor_pagado', $valor);
                $pago->cuotas()->attach($cuotaId, ['valor' => $valor]);
            }

            return $this->respuesta($pago, false);
        });
    }

    private function repetido(Pago $pago, int $creditoId, array $datos): array
    {
        $esElMismo = $pago->credito_id === $creditoId
            && $pago->monto === $datos['monto']
            && $pago->fecha_pago === $datos['fecha_pago'];

        if (! $esElMismo) {
            throw new PagoRechazado("La referencia {$pago->referencia} ya se usó en otro pago.", 409);
        }

        return $this->respuesta($pago, true);
    }

    private function respuesta(Pago $pago, bool $duplicado): array
    {
        $credito = DB::table('vista_creditos')->where('id', $pago->credito_id)->first();

        return [
            'duplicado' => $duplicado,
            'pago' => $pago->only(['id', 'referencia', 'monto', 'fecha_pago']),
            'aplicado_a' => $pago->cuotas()->get()->map(fn ($cuota) => [
                'cuota' => $cuota->numero,
                'valor_aplicado' => $cuota->pivot->valor,
                'saldo_cuota' => $cuota->saldo(),
            ]),
            'saldo' => $credito->saldo,
            'estado' => $credito->estado,
        ];
    }

    // Soporte (B4). Solo anula el último pago del crédito, porque los posteriores
    // se repartieron contando con él. Guarda el rastro en pagos_anulados.
    public function anular(string $referencia, string $motivo): Pago
    {
        return DB::transaction(function () use ($referencia, $motivo) {
            $creditoId = Pago::where('referencia', $referencia)->value('credito_id');
            Credito::whereKey($creditoId)->lockForUpdate()->first();

            $pago = Pago::with('cuotas')->firstWhere('referencia', $referencia);
            if (! $pago) {
                throw new PagoRechazado("No existe un pago con la referencia {$referencia}.", 404);
            }
            if ($pago->id !== Pago::where('credito_id', $creditoId)->max('id')) {
                throw new PagoRechazado('Solo se anula el último pago del crédito. Hay pagos posteriores.', 409);
            }

            DB::table('pagos_anulados')->insert([
                'pago_id' => $pago->id,
                ...$pago->only(['credito_id', 'referencia', 'monto', 'fecha_pago']),
                'motivo' => $motivo,
            ]);
            foreach ($pago->cuotas as $cuota) {
                $cuota->decrement('valor_pagado', $cuota->pivot->valor);
            }
            $pago->cuotas()->detach();
            $pago->delete();

            return $pago;
        });
    }

    private static function pesos(int $valor): string
    {
        return '$'.number_format($valor, 0, ',', '.');
    }
}
