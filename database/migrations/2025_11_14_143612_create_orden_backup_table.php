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
        Schema::create('orden_backup', function (Blueprint $table) {
            $table->integer('IDCONS', true);
            $table->integer('CONSECUTIVO');
            $table->date('FECHA');
            $table->string('EMPRESA', 22);
            $table->string('PLACA', 22);
            $table->string('M_VEHICULO', 22);
            $table->string('LINEA', 22);
            $table->string('COLOR', 22);
            $table->integer('MODELO');
            $table->integer('N_INTERNO');
            $table->integer('M_GPS')->index('m_gps');
            $table->bigInteger('IMEI');
            $table->bigInteger('SIMCARD');
            $table->integer('OPERADOR')->index('operador');
            $table->integer('TIPO_SERVICIO')->index('tipo_servicio');
            $table->integer('TECNICO')->index('tecnico');
            $table->string('OBS', 1024);
            $table->double('lat');
            $table->float('log', 10);
            $table->string('firma_tecnico')->nullable();
            $table->string('firma_conductor')->nullable();
            $table->string('foto1')->nullable();
            $table->string('foto2')->nullable();
            $table->string('foto3')->nullable();
            $table->string('usuario', 50)->nullable();
            $table->timestamp('backup_date')->useCurrent();
            $table->string('backup_reason', 50)->nullable();
            $table->string('accion', 20)->nullable();
            $table->string('usuario_accion', 50)->nullable();
            $table->dateTime('fecha_registro')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orden_backup');
    }
};
