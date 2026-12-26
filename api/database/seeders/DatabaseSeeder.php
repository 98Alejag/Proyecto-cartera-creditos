<?php

namespace Database\Seeders;

use App\Models\Credito;
use App\Services\CreditoService;
use App\Services\PagoService;
use Illuminate\Database\Seeder;

// B1: 12 créditos ficticios. Las fechas son relativas a hoy para que los estados se mantengan.
// Usa los mismos servicios que el API, así los datos cumplen las reglas.
class DatabaseSeeder extends Seeder
{
    // [meses y días desde el inicio, valor, inicial, cuotas, cuotas pagadas (admite media)]
    private const CASOS = [
        [7, 0, 900_000, 100_000, 6, 6],       // terminado
        [5, 0, 650_000, 150_000, 4, 4],       // terminado
        [2, 0, 500_000, 100_000, 1, 1],       // terminado
        [3, 10, 1_200_000, 200_000, 6, 3],    // al día
        [2, 5, 1_500_000, 300_000, 12, 2],    // al día
        [0, 12, 800_000, 80_000, 8, 0],       // al día, sin vencimientos
        [1, 2, 700_000, 100_000, 5, 0],       // al día: vencida hace 2 días
        [1, 10, 950_000, 150_000, 6, 0],      // en mora: 10 días
        [3, 15, 1_100_000, 100_000, 10, 1.5], // en mora con abono parcial
        [5, 5, 1_800_000, 300_000, 12, 1],    // en mora: más de 30 días
        [6, 0, 2_000_000, 500_000, 9, 2],     // en mora: más de 30 días
        [4, 20, 600_000, 50_000, 6, 0],       // en mora: sin pagos
    ];

    private const EQUIPOS = ['Samsung Galaxy A16', 'Motorola Moto G35', 'Xiaomi Redmi 14C', 'Tecno Spark 30'];

    public function run(CreditoService $creditos, PagoService $pagos): void
    {
        if (Credito::exists()) {
            $this->command->warn('La base ya tiene créditos. No se cargó nada.');

            return;
        }

        foreach (self::CASOS as $i => [$meses, $dias, $valor, $inicial, $cuotas, $pagadas]) {
            // Los créditos 4 y 5 son del mismo cliente: una persona puede tener varios abiertos.
            $cliente = $i === 4 ? 4 : $i + 1;

            $id = $creditos->crear([
                'cedula' => (string) (1000000000 + $cliente),
                'nombre' => "Cliente de Prueba {$cliente}",
                'equipo' => self::EQUIPOS[$i % 4],
                'valor_equipo' => $valor,
                'cuota_inicial' => $inicial,
                'numero_cuotas' => $cuotas,
                'fecha_inicio' => today()->subDays($dias)->subMonthsNoOverflow($meses)->toDateString(),
            ]);

            foreach (Credito::find($id)->cuotas->take((int) ceil($pagadas)) as $cuota) {
                $pagos->registrar($id, [
                    'monto' => $cuota->numero <= $pagadas ? $cuota->valor : intdiv($cuota->valor, 2),
                    'fecha_pago' => min($cuota->fecha_vencimiento, today()->toDateString()),
                    'referencia' => 'DEMO-'.($i + 1).'-'.$cuota->numero,
                ]);
            }
        }

        $this->command->info('Se cargaron '.count(self::CASOS).' créditos de ejemplo.');
    }
}
