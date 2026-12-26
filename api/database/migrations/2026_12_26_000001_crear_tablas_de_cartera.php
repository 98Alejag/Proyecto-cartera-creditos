<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// R1: todo el dinero es INT, en pesos enteros.
// Los CHECK repiten en la base las reglas más importantes del API.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('creditos', function (Blueprint $table) {
            $table->id();
            $table->string('cedula', 10)->index();
            $table->string('nombre', 120);
            $table->string('equipo', 80)->comment('Celular que se compra a crédito');
            $table->integer('valor_equipo');
            $table->integer('cuota_inicial');
            $table->tinyInteger('numero_cuotas');
            $table->date('fecha_inicio');
            $table->integer('total_a_pagar');
            $table->timestamp('creado_en')->useCurrent();
        });
        DB::statement('ALTER TABLE creditos
            ADD CONSTRAINT chk_cuota_inicial CHECK (cuota_inicial >= 0 AND cuota_inicial < valor_equipo),
            ADD CONSTRAINT chk_numero_cuotas CHECK (numero_cuotas BETWEEN 1 AND 12)');

        Schema::create('cuotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credito_id')->constrained('creditos');
            $table->tinyInteger('numero');
            $table->date('fecha_vencimiento');
            $table->integer('valor');
            $table->integer('valor_pagado')->default(0);
            $table->unique(['credito_id', 'numero']);
        });
        DB::statement('ALTER TABLE cuotas
            ADD CONSTRAINT chk_valor_pagado CHECK (valor_pagado >= 0 AND valor_pagado <= valor)');

        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credito_id')->constrained('creditos');
            $table->string('referencia', 60)->unique(); // R7
            $table->integer('monto');
            $table->date('fecha_pago');
            $table->timestamp('creado_en')->useCurrent();
        });
        DB::statement('ALTER TABLE pagos ADD CONSTRAINT chk_monto CHECK (monto > 0)');

        // A qué cuotas se aplicó cada pago.
        Schema::create('cuota_pago', function (Blueprint $table) {
            $table->foreignId('pago_id')->constrained('pagos');
            $table->foreignId('cuota_id')->constrained('cuotas');
            $table->integer('valor');
            $table->primary(['pago_id', 'cuota_id']);
        });

        // Rastro de los pagos anulados por soporte.
        Schema::create('pagos_anulados', function (Blueprint $table) {
            $table->unsignedBigInteger('pago_id')->primary();
            $table->foreignId('credito_id')->constrained('creditos');
            $table->string('referencia', 60);
            $table->integer('monto');
            $table->date('fecha_pago');
            $table->string('motivo');
            $table->timestamp('anulado_en')->useCurrent();
        });
    }

    public function down(): void
    {
        foreach (['pagos_anulados', 'cuota_pago', 'pagos', 'cuotas', 'creditos'] as $tabla) {
            Schema::dropIfExists($tabla);
        }
    }
};
