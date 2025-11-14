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
        Schema::create('configuracion', function (Blueprint $table) {
            $table->integer('id_config', true);
            $table->string('clave', 50)->unique('clave');
            $table->text('valor')->nullable();
            $table->text('descripcion')->nullable();
            $table->dateTime('fecha_registro')->nullable()->useCurrent();
            $table->dateTime('fecha_actualizacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuracion');
    }
};
