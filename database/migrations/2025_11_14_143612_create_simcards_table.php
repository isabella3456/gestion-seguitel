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
        Schema::create('simcards', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('numero', 200)->unique('numero');
            $table->string('iccid', 50)->unique('iccid');
            $table->string('plan', 50);
            $table->string('operador', 50)->nullable();
            $table->text('notas')->nullable();
            $table->string('estado', 22);
            $table->date('fecha_compra')->nullable();
            $table->integer('gps_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simcards');
    }
};
