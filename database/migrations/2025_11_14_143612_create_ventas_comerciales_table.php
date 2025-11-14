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
        Schema::create('ventas_comerciales', function (Blueprint $table) {
            $table->integer('id_venta', true);
            $table->integer('id_cliente')->index('idx_id_cliente');
            $table->string('numero_venta', 20)->unique('uk_numero_venta');
            $table->enum('responsable_iva', ['responsable', 'no_responsable'])->default('no_responsable');
            $table->enum('tipo_vinculacion', ['nuevo', 'renovacion', 'actualizacion', 'reingreso'])->default('nuevo');
            $table->enum('servicio_solicitado', ['compra_gps', 'comodato'])->default('compra_gps');
            $table->enum('metodo_pago', ['credito', 'sistecredito', 'efectivo', 'transferencia'])->default('efectivo');
            $table->enum('periodicidad_pago', ['mensual', 'trimestral', 'anual', 'unico_pago', 'otro'])->default('unico_pago');
            $table->decimal('valor_periodico', 10)->nullable();
            $table->json('plataformas')->nullable();
            $table->decimal('total_instalacion', 10)->default(0);
            $table->enum('estado', ['pendiente', 'aprobada', 'rechazada', 'completada'])->default('pendiente')->index('idx_estado');
            $table->integer('id_usuario')->index('idx_id_usuario');
            $table->timestamp('fecha_creacion')->useCurrent()->index('idx_fecha_creacion');
            $table->timestamp('fecha_actualizacion')->useCurrentOnUpdate()->nullable();
            $table->text('nota_periodicidad')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas_comerciales');
    }
};
