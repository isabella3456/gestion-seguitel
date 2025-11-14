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
        Schema::create('otraplataforma', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('imei', 50)->index('imei');
            $table->string('simcard', 50)->nullable();
            $table->string('usuario', 100)->nullable();
            $table->string('password', 100)->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->date('fecha_instalacion')->nullable();
            $table->string('instalado_por', 100)->nullable();
            $table->string('placa', 50)->nullable();
            $table->integer('simcard_id')->nullable()->index('simcard_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otraplataforma');
    }
};
