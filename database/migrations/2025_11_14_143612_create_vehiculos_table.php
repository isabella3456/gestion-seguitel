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
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('placa', 20);
            $table->string('imei', 50)->nullable()->default('No disponible');
            $table->string('simcard', 50)->nullable()->default('No disponible');
            $table->string('empresa', 100)->nullable()->default('Sin asignar');
            $table->string('marca', 50)->nullable();
            $table->string('tipo_vehiculo', 50)->nullable();
            $table->decimal('latitud', 10, 6)->nullable();
            $table->decimal('longitud', 10, 6)->nullable();
            $table->integer('velocidad')->nullable();
            $table->integer('gsm_signal')->nullable();
            $table->timestamp('ultima_actualizacion')->useCurrentOnUpdate()->useCurrent();
            $table->dateTime('ultimo_mensaje')->nullable();
            $table->string('wialon_id', 50)->nullable()->unique('wialon_id');
            $table->string('estado', 20)->nullable();
            $table->string('operador', 50)->nullable()->default('Desconocido');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
