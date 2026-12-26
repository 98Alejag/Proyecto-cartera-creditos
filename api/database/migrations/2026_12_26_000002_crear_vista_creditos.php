<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Saldo y estado de cada crédito (R8). El API y db/consultas.sql usan esta misma vista,
// así la regla de mora está escrita una sola vez.
// "Hoy" es la fecha de Colombia (UTC-5), sin depender del reloj del servidor.
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE OR REPLACE SQL SECURITY INVOKER VIEW vista_creditos AS
            SELECT
              c.id, c.cedula, c.nombre, c.equipo, c.valor_equipo, c.cuota_inicial,
              c.numero_cuotas, c.fecha_inicio, c.total_a_pagar,
              CAST(SUM(q.valor - q.valor_pagado) AS SIGNED) AS saldo,
              CASE
                WHEN SUM(q.valor - q.valor_pagado) = 0 THEN 'terminado'
                WHEN SUM(q.valor_pagado < q.valor
                         AND DATEDIFF(DATE(UTC_TIMESTAMP() - INTERVAL 5 HOUR), q.fecha_vencimiento) > 3) > 0
                  THEN 'en_mora'
                ELSE 'al_dia'
              END AS estado
            FROM creditos c
            JOIN cuotas q ON q.credito_id = c.id
            GROUP BY c.id
            SQL);
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS vista_creditos');
    }
};
