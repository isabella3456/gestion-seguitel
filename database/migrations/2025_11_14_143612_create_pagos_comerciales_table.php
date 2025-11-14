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
        Schema::create('pagos_comerciales', function (Blueprint $table) {
            $table->integer('id_pago', true);
            $table->integer('id_venta')->index('idx_venta');
            $table->integer('id_contrato')->nullable()->index('idx_contrato');
            $table->string('numero_recibo', 20)->nullable()->unique('numero_recibo');
            $table->date('fecha_pago')->index('idx_fecha_pago');
            $table->decimal('monto', 15);
            $table->enum('metodo_pago', ['credito', 'sistecredito', 'efectivo', 'transferencia']);
            $table->enum('concepto', ['instalacion', 'mensual', 'trimestral', 'anual', 'otro']);
            $table->text('descripcion')->nullable();
            $table->enum('estado', ['pendiente', 'confirmado', 'rechazado', 'cancelado'])->nullable()->default('pendiente')->index('idx_estado');
            $table->integer('id_usuario_registra');
            $table->timestamp('fecha_creacion')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos_comerciales');
    }
};
