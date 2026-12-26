<?php

namespace App\Services;

use Carbon\CarbonImmutable;

// Cálculos del negocio. No usan la base de datos, por eso se prueban solos.
class ReglasCredito
{
    // R2: interés simple del 2 % mensual, con enteros. El +50 redondea medio peso hacia arriba.
    public static function total(int $financiado, int $numeroCuotas): int
    {
        return intdiv($financiado * (100 + 2 * $numeroCuotas) + 50, 100);
    }

    // R3 y R4: cuotas iguales, la última absorbe la diferencia.
    public static function plan(int $total, int $numeroCuotas, string $fechaInicio): array
    {
        $inicio = CarbonImmutable::parse($fechaInicio);
        $valor = intdiv($total, $numeroCuotas);
        $plan = [];

        for ($numero = 1; $numero <= $numeroCuotas; $numero++) {
            $plan[] = [
                'numero' => $numero,
                // Siempre se suma desde la fecha de inicio, así se conserva el día 31.
                // NoOverflow usa el último día del mes cuando ese día no existe.
                'fecha_vencimiento' => $inicio->addMonthsNoOverflow($numero)->toDateString(),
                'valor' => $numero === $numeroCuotas ? $total - $valor * ($numeroCuotas - 1) : $valor,
            ];
        }

        return $plan;
    }

    /**
     * R5: reparte el monto desde la primera cuota pendiente.
     *
     * @param  array<int, int>  $saldos  saldo de cada cuota, en orden: [id de la cuota => saldo]
     * @return array<int, int> valor aplicado: [id de la cuota => valor]
     */
    public static function repartir(array $saldos, int $monto): array
    {
        $aplicado = [];

        foreach ($saldos as $id => $saldo) {
            $valor = min($monto, $saldo);
            if ($valor > 0) {
                $aplicado[$id] = $valor;
                $monto -= $valor;
            }
        }

        return $aplicado;
    }
}
