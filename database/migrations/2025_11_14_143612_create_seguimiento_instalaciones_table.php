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
        Schema::create('seguimiento_instalaciones', function (Blueprint $table) {
            $table->integer('id_seguimiento', true);
            $table->integer('id_vehiculo_prospecto')->index('idx_vehiculo');
            $table->integer('id_tecnico')->index('idx_tecnico');
            $table->date('fecha_programada')->nullable()->index('idx_fecha_programada');
            $table->date('fecha_realizada')->nullable();
            $table->time('hora_programada')->nullable();
            $table->time('hora_realizada')->nullable();
            $table->enum('estado', ['programada', 'en_proceso', 'completada', 'cancelada', 'reprogramada'])->nullable()->default('programada')->index('idx_estado');
            $table->string('plataforma_instalada', 50)->nullable();
            $table->string('imei_gps_instalado', 50)->nullable();
            $table->string('numero_serie_gps', 100)->nullable();
            $table->text('ubicacion_instalacion')->nullable();
            $table->text('observaciones')->nullable();
            $table->text('problemas_reportados')->nullable();
            $table->enum('calidad_instalacion', ['excelente', 'buena', 'regular', 'mala'])->nullable();
            $table->tinyInteger('calificacion_cliente')->nullable();
            $table->integer('id_usuario_registra');
            $table->timestamp('fecha_creacion')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seguimiento_instalaciones');
    }
};
