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
        Schema::create('historial_transferencias', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('id_gps')->index('id_gps');
            $table->integer('tecnico_origen')->nullable()->index('tecnico_origen');
            $table->integer('tecnico_destino')->index('tecnico_destino');
            $table->timestamp('fecha_transferencia')->useCurrent();
            $table->enum('estado', ['completada', 'rechazada']);
            $table->text('notas')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_transferencias');
    }
};
