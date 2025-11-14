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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('username', 50)->unique('username');
            $table->string('password');
            $table->timestamp('created_at')->useCurrent();
            $table->enum('rol', ['usuario', 'admin'])->default('usuario');
            $table->integer('id_tecnico')->nullable()->index('id_tecnico');

            $table->unique(['id'], 'uk_usuarios_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
