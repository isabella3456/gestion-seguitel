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
        Schema::create('contactos_cliente', function (Blueprint $table) {
            $table->integer('id_contacto', true);
            $table->integer('id_cliente')->index('id_cliente');
            $table->string('nombre', 100);
            $table->string('cargo', 50)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('celular', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->boolean('es_principal')->default(false);
            $table->enum('estado', ['Activo', 'Inactivo'])->default('Activo');
            $table->dateTime('fecha_registro')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contactos_cliente');
    }
};
