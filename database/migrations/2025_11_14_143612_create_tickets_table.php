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
        Schema::create('tickets', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('asunto');
            $table->text('descripcion');
            $table->integer('id_tipo')->index('id_tipo');
            $table->integer('id_creador')->index('id_creador');
            $table->integer('id_asignado')->nullable()->index('id_asignado');
            $table->enum('estado', ['nuevo', 'asignado', 'en_proceso', 'escalado', 'resuelto', 'cerrado', 'reabierto'])->nullable()->default('nuevo');
            $table->enum('prioridad', ['baja', 'media', 'alta'])->nullable()->default('media');
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('fecha_actualizacion')->useCurrentOnUpdate()->useCurrent();
            $table->enum('resolucion', ['resuelto', 'no_resuelto'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
