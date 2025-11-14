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
        Schema::table('gps_simcard_asignacion', function (Blueprint $table) {
            $table->foreign(['gps_id'], 'gps_simcard_asignacion_ibfk_1')->references(['id'])->on('gps_devices')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['simcard_id'], 'gps_simcard_asignacion_ibfk_2')->references(['id'])->on('simcards')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gps_simcard_asignacion', function (Blueprint $table) {
            $table->dropForeign('gps_simcard_asignacion_ibfk_1');
            $table->dropForeign('gps_simcard_asignacion_ibfk_2');
        });
    }
};
