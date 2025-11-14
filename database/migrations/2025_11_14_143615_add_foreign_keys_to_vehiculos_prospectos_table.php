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
        Schema::table('vehiculos_prospectos', function (Blueprint $table) {
            $table->foreign(['gps_id'], 'fk_vehiculos_gps')->references(['id'])->on('gps_devices')->onUpdate('cascade')->onDelete('set null');
            $table->foreign(['tecnico_asignado'], 'fk_vehiculos_tecnico')->references(['IDTECNICO'])->on('tecnicos')->onUpdate('cascade')->onDelete('set null');
            $table->foreign(['id_venta'], 'fk_vehiculos_venta')->references(['id_venta'])->on('ventas_comerciales')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehiculos_prospectos', function (Blueprint $table) {
            $table->dropForeign('fk_vehiculos_gps');
            $table->dropForeign('fk_vehiculos_tecnico');
            $table->dropForeign('fk_vehiculos_venta');
        });
    }
};
