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
        Schema::create('cliente_etiqueta', function (Blueprint $table) {
            $table->integer('id_cliente');
            $table->integer('id_etiqueta')->index('id_etiqueta');
            $table->dateTime('fecha_asignacion')->useCurrent();

            $table->primary(['id_cliente', 'id_etiqueta']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cliente_etiqueta');
    }
};
