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
        Schema::create('gps_devices', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('numero_inventario', 50)->unique('numero_inventario');
            $table->string('imei', 20)->unique('imei');
            $table->string('marca', 50);
            $table->string('modelo', 50)->nullable();
            $table->date('fecha_compra');
            $table->enum('estado', ['disponible', 'instalado', 'obsoleto', 'otra_plataforma', 'EN_TRANSITO', 'eliminado venta'])->nullable()->default('disponible')->index('idx_gps_estado');
            $table->text('notas')->nullable();
            $table->string('ultima_placa', 50);
            $table->integer('simcard_id')->nullable()->index('fk_gps_simcard');
            $table->string('simcard_numero', 200)->nullable();
            $table->enum('ubicacion', ['BODEGA', 'PRESTAMO', 'PLATAFORMA WIALON', 'OTRA PLATAFORMA'])->nullable()->default('BODEGA');
            $table->integer('tecnico_id')->nullable()->index('fk_gps_tecnico');
            $table->date('fecha_prestamo')->nullable();
            $table->string('placa_instalada', 20)->nullable();
            $table->string('usuario', 100)->nullable();
            $table->string('password', 100)->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->date('fecha_instalacion')->nullable();
            $table->string('instalado_por', 100)->nullable();
            $table->timestamp('fecha_actualizacion')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['id'], 'uk_gps_devices_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gps_devices');
    }
};
