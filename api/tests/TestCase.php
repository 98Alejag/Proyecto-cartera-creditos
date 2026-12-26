<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Testing\TestResponse;

abstract class TestCase extends BaseTestCase
{
    // Crea un crédito por el API. $cambios reemplaza los datos por defecto.
    protected function crearCredito(array $cambios = []): TestResponse
    {
        return $this->postJson('/api/creditos', [
            'cedula' => '1000000001',
            'nombre' => 'Cliente de Prueba',
            'equipo' => 'Samsung Galaxy A16',
            'valor_equipo' => 1_200_000,
            'cuota_inicial' => 200_000,
            'numero_cuotas' => 6,
            'fecha_inicio' => '2027-01-31',
            ...$cambios,
        ]);
    }

    protected function pagar(int $creditoId, int $monto, string $referencia, array $cambios = []): TestResponse
    {
        return $this->postJson("/api/creditos/{$creditoId}/pagos", [
            'monto' => $monto,
            'fecha_pago' => today()->toDateString(),
            'referencia' => $referencia,
            ...$cambios,
        ]);
    }
}
