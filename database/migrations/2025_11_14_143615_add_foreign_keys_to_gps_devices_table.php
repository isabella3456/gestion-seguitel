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
        Schema::table('gps_devices', function (Blueprint $table) {
            $table->foreign(['simcard_id'], 'fk_gps_simcard')->references(['id'])->on('simcards')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['tecnico_id'], 'fk_gps_tecnico')->references(['IDTECNICO'])->on('tecnicos')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gps_devices', function (Blueprint $table) {
            $table->dropForeign('fk_gps_simcard');
            $table->dropForeign('fk_gps_tecnico');
        });
    }
};
