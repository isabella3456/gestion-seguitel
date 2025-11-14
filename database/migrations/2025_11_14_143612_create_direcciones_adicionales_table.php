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
        Schema::create('direcciones_adicionales', function (Blueprint $table) {
            $table->integer('id_direccion', true);
            $table->integer('id_cliente')->index('id_cliente');
            $table->enum('tipo_direccion', ['Sede Principal', 'Sucursal', 'Bodega', 'Fábrica', 'Otro']);
            $table->string('direccion', 200);
            $table->string('ciudad', 50)->nullable();
            $table->string('departamento', 50)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->enum('estado', ['Activo', 'Inactivo'])->default('Activo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('direcciones_adicionales');
    }
};
