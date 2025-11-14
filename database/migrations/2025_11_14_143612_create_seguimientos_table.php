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
        Schema::create('seguimientos', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('id_ticket')->index('id_ticket');
            $table->integer('id_usuario')->index('id_usuario');
            $table->text('comentario');
            $table->timestamp('fecha_seguimiento')->useCurrent();
            $table->enum('tipo_seguimiento', ['nota', 'escalamiento', 'reapertura', 'cierre'])->nullable()->default('nota');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seguimientos');
    }
};
