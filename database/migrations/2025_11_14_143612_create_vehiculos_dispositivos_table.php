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
        Schema::create('vehiculos_dispositivos', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('placa', 20)->index('idx_vehiculo_placa');
            $table->integer('gps_device_id')->unique('gps_unico');
            $table->integer('simcard_id')->unique('simcard_unica');
            $table->date('fecha_instalacion');
            $table->enum('estado', ['activo', 'inactivo'])->nullable()->default('activo');
            $table->string('instalador', 100)->nullable();
            $table->text('notas')->nullable();
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrentOnUpdate()->useCurrent();

            $table->unique(['placa'], 'placa_unica');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiculos_dispositivos');
    }
};
