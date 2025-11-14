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
        Schema::create('documentos_cliente', function (Blueprint $table) {
            $table->integer('id_documento', true);
            $table->integer('id_cliente')->index('id_cliente');
            $table->string('nombre_documento', 100);
            $table->enum('tipo_documento', ['Contrato', 'Factura', 'Cotización', 'RUT', 'Cámara', 'Otro']);
            $table->string('ruta_archivo');
            $table->date('fecha_documento')->nullable();
            $table->text('observaciones')->nullable();
            $table->dateTime('fecha_carga')->useCurrent();
            $table->string('usuario_carga', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos_cliente');
    }
};
