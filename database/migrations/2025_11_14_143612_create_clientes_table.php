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
        Schema::create('clientes', function (Blueprint $table) {
            $table->integer('id_cliente', true);
            $table->enum('tipo_documento', ['NIT', 'CC', 'CE', 'Pasaporte', 'Otro']);
            $table->string('numero_documento', 20);
            $table->string('nombre_razon_social', 100);
            $table->string('direccion', 200)->nullable();
            $table->string('ciudad', 50)->nullable();
            $table->string('departamento', 50)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('sitio_web', 100)->nullable();
            $table->enum('tipo_cliente', ['Empresa', 'Persona Natural']);
            $table->enum('categoria', ['Potencial', 'Nuevo', 'Recurrente', 'VIP'])->default('Nuevo');
            $table->enum('estado', ['Activo', 'Inactivo'])->default('Activo');
            $table->dateTime('fecha_registro')->useCurrent();
            $table->dateTime('fecha_actualizacion')->useCurrentOnUpdate()->nullable();
            $table->text('notas')->nullable();
            $table->string('usuario_registro', 50)->nullable();
            $table->text('metadata')->nullable()->comment('Metadatos adicionales en formato JSON');

            $table->unique(['tipo_documento', 'numero_documento'], 'tipo_documento');
            $table->unique(['id_cliente'], 'uk_clientes_id_cliente');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
