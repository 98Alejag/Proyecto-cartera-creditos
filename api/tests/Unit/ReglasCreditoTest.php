<?php

namespace Tests\Unit;

use App\Services\ReglasCredito;
use PHPUnit\Framework\TestCase;

class ReglasCreditoTest extends TestCase
{
    public function test_ejemplo_del_enunciado(): void
    {
        $total = ReglasCredito::total(1_000_000, 6);
        $plan = ReglasCredito::plan($total, 6, '2027-01-31');

        $this->assertSame(1_120_000, $total);
        $this->assertSame([186_666, 186_666, 186_666, 186_666, 186_666, 186_670], array_column($plan, 'valor'));
        $this->assertSame(
            ['2027-02-28', '2027-03-31', '2027-04-30', '2027-05-31', '2027-06-30', '2027-07-31'],
            array_column($plan, 'fecha_vencimiento'),
        );
    }

    public function test_r2_redondea_al_peso(): void
    {
        $this->assertSame(1_021, ReglasCredito::total(1_001, 1)); // 1021,02
        $this->assertSame(1_046, ReglasCredito::total(1_025, 1)); // 1045,5
    }

    public function test_r3_la_suma_de_cuotas_da_el_total(): void
    {
        foreach (range(1, 12) as $cuotas) {
            $total = ReglasCredito::total(987_653, $cuotas);
            $plan = ReglasCredito::plan($total, $cuotas, '2026-05-10');

            $this->assertCount($cuotas, $plan);
            $this->assertSame($total, array_sum(array_column($plan, 'valor')));
        }
    }

    public function test_r4_ano_bisiesto_y_cambio_de_ano(): void
    {
        $plan = ReglasCredito::plan(300, 3, '2027-12-30');

        $this->assertSame(['2028-01-30', '2028-02-29', '2028-03-30'], array_column($plan, 'fecha_vencimiento'));
    }

    public function test_r5_reparte_desde_la_primera_cuota_pendiente(): void
    {
        $saldos = [1 => 0, 2 => 50, 3 => 100, 4 => 100];

        $this->assertSame([2 => 50, 3 => 100, 4 => 20], ReglasCredito::repartir($saldos, 170));
        $this->assertSame([2 => 30], ReglasCredito::repartir($saldos, 30));
    }
}
