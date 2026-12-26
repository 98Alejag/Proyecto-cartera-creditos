<?php

namespace App\Services;

use App\Models\Credito;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CreditoService
{
    // El crédito y su plan se guardan juntos o no se guarda nada.
    public function crear(array $datos): int
    {
        return DB::transaction(function () use ($datos) {
            $total = ReglasCredito::total($datos['valor_equipo'] - $datos['cuota_inicial'], $datos['numero_cuotas']);
            $credito = Credito::create([...$datos, 'total_a_pagar' => $total]);
            $credito->cuotas()->createMany(
                ReglasCredito::plan($total, $datos['numero_cuotas'], $datos['fecha_inicio'])
            );

            return $credito->id;
        });
    }

    // El saldo y el estado salen de la vista vista_creditos.
    // Con $activos busca la cédula completa y solo créditos con saldo, para registrar pagos.
    public function listar(string $cedula, bool $activos): Collection
    {
        return DB::table('vista_creditos')
            ->when($activos, fn ($q) => $q->where('cedula', $cedula)->where('saldo', '>', 0))
            ->when(! $activos, fn ($q) => $q->where('cedula', 'like', $cedula.'%'))
            ->orderByDesc('id')
            ->get();
    }

    public function ver(int $id): array
    {
        $credito = Credito::with(['cuotas', 'pagos'])->findOrFail($id);
        $hoy = today()->toDateString();

        return [
            ...(array) DB::table('vista_creditos')->where('id', $id)->first(),
            'cuotas' => $credito->cuotas->map(fn ($cuota) => [
                'numero' => $cuota->numero,
                'fecha_vencimiento' => $cuota->fecha_vencimiento,
                'valor' => $cuota->valor,
                'valor_pagado' => $cuota->valor_pagado,
                'estado' => $cuota->estado($hoy),
            ]),
            'pagos' => $credito->pagos->map->only(['id', 'referencia', 'monto', 'fecha_pago']),
        ];
    }
}
