<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagosTest extends TestCase
{
    use RefreshDatabase;

    private int $id;

    protected function setUp(): void
    {
        parent::setUp();
        $this->id = $this->crearCredito()->json('id');
    }

    public function test_r5_ejemplo_del_enunciado(): void
    {
        $this->pagar($this->id, 200_000, 'R-1')
            ->assertCreated()
            ->assertJson(['duplicado' => false, 'saldo' => 920_000, 'estado' => 'al_dia'])
            ->assertJsonPath('aplicado_a', [
                ['cuota' => 1, 'valor_aplicado' => 186_666, 'saldo_cuota' => 0],
                ['cuota' => 2, 'valor_aplicado' => 13_334, 'saldo_cuota' => 173_332],
            ]);

        $this->getJson("/api/creditos/{$this->id}")
            ->assertJsonPath('cuotas.0.estado', 'pagada')
            ->assertJsonPath('cuotas.1.estado', 'parcial')
            ->assertJsonCount(1, 'pagos');
    }

    public function test_r6_rechaza_el_pago_que_supera_el_saldo(): void
    {
        $this->pagar($this->id, 1_120_001, 'R-1')
            ->assertUnprocessable()
            ->assertJson(['message' => 'El pago de $1.120.001 supera el saldo pendiente de $1.120.000.']);

        $this->assertDatabaseEmpty('pagos');
        $this->getJson("/api/creditos/{$this->id}")->assertJson(['saldo' => 1_120_000]);
    }

    public function test_r8_el_pago_total_termina_el_credito(): void
    {
        $this->pagar($this->id, 1_120_000, 'R-1')->assertJson(['saldo' => 0, 'estado' => 'terminado']);
        $this->pagar($this->id, 1, 'R-2')->assertUnprocessable();
    }

    public function test_r7_la_misma_referencia_se_guarda_una_vez(): void
    {
        $this->pagar($this->id, 1_120_000, 'R-1')->assertCreated();
        // También funciona cuando ya no hay saldo, y sin distinguir mayúsculas.
        $this->pagar($this->id, 1_120_000, 'r-1')->assertOk()->assertJson(['duplicado' => true, 'saldo' => 0]);

        $this->assertDatabaseCount('pagos', 1);
    }

    public function test_r7_la_misma_referencia_con_otros_datos_se_rechaza(): void
    {
        $otro = $this->crearCredito()->json('id');
        $this->pagar($this->id, 50_000, 'R-1');

        $this->pagar($this->id, 60_000, 'R-1')->assertConflict();
        $this->pagar($otro, 50_000, 'R-1')->assertConflict();
        $this->assertDatabaseCount('pagos', 1);
    }

    public function test_r9_rechaza_datos_invalidos(): void
    {
        $manana = today()->addDay()->toDateString();

        $this->pagar($this->id, 0, 'R-1')->assertJsonValidationErrors('monto');
        $this->pagar($this->id, 100, 'R-1', ['monto' => 100.5])->assertJsonValidationErrors('monto');
        $this->pagar($this->id, 100, 'R-1', ['fecha_pago' => $manana])->assertJsonValidationErrors('fecha_pago');
        $this->pagar($this->id, 100, '')->assertJsonValidationErrors('referencia');
        $this->assertDatabaseEmpty('pagos');
    }

    public function test_anular_devuelve_el_valor_y_deja_rastro(): void
    {
        $this->pagar($this->id, 200_000, 'R-1');
        $this->pagar($this->id, 200_000, 'R-2');

        // R-1 no es el último pago, no se anula.
        $this->artisan('pagos:anular', ['referencia' => 'R-1', 'motivo' => 'Prueba'])->assertFailed();
        $this->artisan('pagos:anular', ['referencia' => 'NO-EXISTE', 'motivo' => 'Prueba'])->assertFailed();
        $this->artisan('pagos:anular', ['referencia' => 'R-2', 'motivo' => 'Duplicado'])->assertSuccessful();

        $this->getJson("/api/creditos/{$this->id}")->assertJson(['saldo' => 920_000])->assertJsonCount(1, 'pagos');
        $this->assertDatabaseHas('pagos_anulados', ['referencia' => 'R-2', 'motivo' => 'Duplicado']);
    }
}
