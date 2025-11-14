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
        Schema::create('productos_comerciales', function (Blueprint $table) {
            $table->integer('id_producto', true);
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->enum('tipo', ['servicio', 'producto', 'instalacion'])->nullable()->default('servicio')->index('idx_tipo');
            $table->decimal('precio_base', 15)->default(0);
            $table->decimal('precio_venta', 15)->default(0);
            $table->decimal('precio_mensual', 15)->nullable();
            $table->decimal('precio_trimestral', 15)->nullable();
            $table->decimal('precio_anual', 15)->nullable();
            $table->string('plataforma_asociada', 50)->nullable()->index('idx_plataforma');
            $table->boolean('requiere_instalacion')->nullable()->default(true);
            $table->enum('estado', ['activo', 'inactivo'])->nullable()->default('activo')->index('idx_estado');
            $table->timestamp('fecha_creacion')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos_comerciales');
    }
};
