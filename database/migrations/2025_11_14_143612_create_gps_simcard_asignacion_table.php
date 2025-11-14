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
        Schema::create('gps_simcard_asignacion', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('gps_id')->nullable()->index('gps_id');
            $table->integer('simcard_id')->nullable()->index('simcard_id');
            $table->dateTime('fecha_asignacion')->nullable();
            $table->enum('estado', ['activo', 'inactivo'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gps_simcard_asignacion');
    }
};
