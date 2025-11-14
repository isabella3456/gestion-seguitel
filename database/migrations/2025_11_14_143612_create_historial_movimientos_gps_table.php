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
        Schema::create('historial_movimientos_gps', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('imei', 50)->nullable();
            $table->string('numero_inventario', 50)->nullable();
            $table->string('estado_anterior', 50)->nullable();
            $table->string('ubicacion_anterior', 50)->nullable();
            $table->string('estado_nuevo', 50)->nullable();
            $table->string('ubicacion_nueva', 50)->nullable();
            $table->timestamp('fecha_cambio')->useCurrent();
            $table->string('tipo_cambio', 50)->nullable();
            $table->string('placa_vehiculo', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_movimientos_gps');
    }
};
