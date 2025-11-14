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
        Schema::create('seguimiento_cliente', function (Blueprint $table) {
            $table->integer('id_seguimiento', true);
            $table->integer('id_cliente')->index('id_cliente');
            $table->enum('tipo_interaccion', ['Llamada', 'Correo', 'Reunión', 'Visita', 'Otro']);
            $table->dateTime('fecha_interaccion');
            $table->string('asunto', 100);
            $table->text('detalle')->nullable();
            $table->text('resultado')->nullable();
            $table->enum('estado', ['Pendiente', 'En proceso', 'Completado', 'Cancelado'])->default('Pendiente');
            $table->date('fecha_proximo_seguimiento')->nullable();
            $table->integer('id_usuario')->nullable();
            $table->dateTime('fecha_registro')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seguimiento_cliente');
    }
};
