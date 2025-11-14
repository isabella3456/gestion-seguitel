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
        Schema::table('vehiculos_dispositivos', function (Blueprint $table) {
            $table->foreign(['gps_device_id'], 'vehiculos_dispositivos_ibfk_1')->references(['id'])->on('gps_devices')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['simcard_id'], 'vehiculos_dispositivos_ibfk_2')->references(['id'])->on('simcards')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehiculos_dispositivos', function (Blueprint $table) {
            $table->dropForeign('vehiculos_dispositivos_ibfk_1');
            $table->dropForeign('vehiculos_dispositivos_ibfk_2');
        });
    }
};
