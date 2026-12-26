<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CreditosTest extends TestCase
{
    use RefreshDatabase;

    public function test_a1_crea_el_credito_con_su_plan(): void
    {
        $this->crearCredito()
            ->assertCreated()
            ->assertJson(['total_a_pagar' => 1_120_000, 'saldo' => 1_120_000, 'estado' => 'al_dia', 'pagos' => []])
            ->assertJsonCount(6, 'cuotas')
            ->assertJsonPath('cuotas.0', [
                'numero' => 1, 'fecha_vencimiento' => '2027-02-28', 'valor' => 186_666,
                'valor_pagado' => 0, 'estado' => 'pendiente',
            ])
            ->assertJsonPath('cuotas.5.valor', 186_670);
    }

    #[DataProvider('datosInvalidos')]
    public function test_r9_rechaza_datos_invalidos(string $campo, mixed $valor): void
    {
        $this->crearCredito([$campo => $valor])->assertUnprocessable()->assertJsonValidationErrors($campo);
        $this->assertDatabaseEmpty('creditos');
    }

    public static function datosInvalidos(): array
    {
        return [
            'cédula corta' => ['cedula', '12345'],
            'cédula larga' => ['cedula', '12345678901'],
            'cédula con letras' => ['cedula', '12345a'],
            'nombre vacío' => ['nombre', '  '],
            'valor con decimales' => ['valor_equipo', 1_200_000.5],
            'valor como texto' => ['valor_equipo', '1200000'],
            'inicial igual al valor' => ['cuota_inicial', 1_200_000],
            'inicial negativa' => ['cuota_inicial', -1],
            'cero cuotas' => ['numero_cuotas', 0],
            'trece cuotas' => ['numero_cuotas', 13],
            'fecha que no existe' => ['fecha_inicio', '2027-02-30'],
            'fecha ausente' => ['fecha_inicio', null],
        ];
    }

    public function test_rechaza_cuotas_de_cero_pesos(): void
    {
        $this->crearCredito(['valor_equipo' => 1_000, 'cuota_inicial' => 999, 'numero_cuotas' => 12])
            ->assertJsonValidationErrors('numero_cuotas');
    }

    public function test_a2_lista_y_busca_por_cedula(): void
    {
        $this->crearCredito();
        $this->crearCredito(['cedula' => '2000000002']);

        $this->getJson('/api/creditos')->assertOk()->assertJsonCount(2);
        $this->getJson('/api/creditos?cedula=2000')->assertJsonCount(1)->assertJsonPath('0.cedula', '2000000002');
        $this->getJson('/api/creditos?cedula=abc')->assertUnprocessable();
        $this->getJson('/api/creditos?activos=1&cedula=2000')->assertUnprocessable();
    }

    public function test_activos_no_incluye_creditos_terminados(): void
    {
        $id = $this->crearCredito()->json('id');
        $this->crearCredito();
        $this->pagar($id, 1_120_000, 'R-1');

        $this->getJson('/api/creditos?activos=1&cedula=1000000001')->assertJsonCount(1);
    }

    public function test_r8_la_mora_empieza_despues_de_tres_dias(): void
    {
        $id = $this->crearCredito(['numero_cuotas' => 1])->json('id');

        foreach ([3 => 'al_dia', 4 => 'en_mora'] as $dias => $estado) {
            DB::table('cuotas')->update(['fecha_vencimiento' => today()->subDays($dias)->toDateString()]);

            $this->getJson("/api/creditos/{$id}")
                ->assertJsonPath('estado', $estado)
                ->assertJsonPath('cuotas.0.estado', 'vencida');
        }
    }

    public function test_credito_inexistente(): void
    {
        $this->getJson('/api/creditos/999')->assertNotFound()->assertJson(['message' => 'El recurso no existe.']);
        $this->pagar(999, 1_000, 'R-1')->assertNotFound();
    }
}
