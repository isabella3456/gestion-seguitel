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
        Schema::create('vehiculos_prospectos', function (Blueprint $table) {
            $table->integer('id_vehiculo_prospecto', true);
            $table->integer('id_venta')->index('idx_id_venta');
            $table->string('placa', 10);
            $table->string('marca', 50);
            $table->enum('tipo_vehiculo', ['automovil', 'camioneta', 'motocicleta', 'camion', 'bus', 'maquinaria', 'otro']);
            $table->string('propietario', 100);
            $table->integer('gps_id')->nullable()->index('idx_gps_id');
            $table->string('cui_gps', 50)->nullable();
            $table->decimal('costo_instalacion', 10)->default(0);
            $table->integer('tecnico_asignado')->nullable()->index('idx_tecnico_asignado');
            $table->enum('estado', ['pendiente', 'instalando', 'instalado', 'cancelado'])->default('pendiente')->index('idx_estado_veh');
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('fecha_actualizacion')->useCurrentOnUpdate()->nullable();
            $table->string('tipo_maquinaria', 50)->nullable();

            $table->unique(['placa', 'id_venta'], 'uk_placa_venta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiculos_prospectos');
    }
};
