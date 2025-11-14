<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contratos_comerciales', function (Blueprint $table) {
            $table->integer('id_contrato', true);
            $table->integer('id_venta')->index('idx_venta');
            $table->string('numero_contrato', 20)->nullable()->unique('numero_contrato');
            $table->date('fecha_inicio')->index('idx_fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->enum('periodicidad', ['mensual', 'trimestral', 'anual']);
            $table->decimal('monto_periodico', 15);
            $table->decimal('monto_total', 15);
            $table->enum('estado', ['activo', 'suspendido', 'cancelado', 'completado'])->nullable()->default('activo')->index('idx_estado');
            $table->date('proximo_pago')->nullable()->index('idx_proximo_pago');
            $table->date('ultimo_pago')->nullable();
            $table->text('condiciones')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamp('fecha_creacion')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contratos_comerciales');
    }
};
