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
        Schema::create('etiquetas_cliente', function (Blueprint $table) {
            $table->integer('id_etiqueta', true);
            $table->string('nombre_etiqueta', 50);
            $table->string('descripcion', 200)->nullable();
            $table->string('color', 20)->nullable()->default('#3498db');
            $table->enum('estado', ['Activo', 'Inactivo'])->default('Activo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etiquetas_cliente');
    }
};
