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
        Schema::table('orden', function (Blueprint $table) {
            $table->foreign(['OPERADOR'], 'orden_ibfk_1')->references(['IDOPERADOR'])->on('operador')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['TIPO_SERVICIO'], 'orden_ibfk_2')->references(['IDSERVICIO'])->on('servicio')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['TECNICO'], 'orden_ibfk_3')->references(['IDTECNICO'])->on('tecnicos')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['M_GPS'], 'orden_ibfk_4')->references(['IDMARCA'])->on('marcasgps')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orden', function (Blueprint $table) {
            $table->dropForeign('orden_ibfk_1');
            $table->dropForeign('orden_ibfk_2');
            $table->dropForeign('orden_ibfk_3');
            $table->dropForeign('orden_ibfk_4');
        });
    }
};
