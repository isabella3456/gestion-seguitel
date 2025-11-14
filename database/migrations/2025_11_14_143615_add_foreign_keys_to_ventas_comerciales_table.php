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
        Schema::table('ventas_comerciales', function (Blueprint $table) {
            $table->foreign(['id_cliente'], 'fk_ventas_cliente')->references(['id_cliente'])->on('clientes')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['id_usuario'], 'fk_ventas_usuario')->references(['id'])->on('usuarios')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventas_comerciales', function (Blueprint $table) {
            $table->dropForeign('fk_ventas_cliente');
            $table->dropForeign('fk_ventas_usuario');
        });
    }
};
