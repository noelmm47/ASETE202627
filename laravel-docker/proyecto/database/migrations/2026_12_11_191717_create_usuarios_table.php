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
            $table->id();                                  // BIGINT UNSIGNED AUTO_INCREMENT
            $table->string('email', 100)->unique();
            $table->string('password_hash', 255);          // ← el nombre de TU tabla, no 'password'
            $table->enum('rol', ['user', 'admin'])->default('user');
            $table->timestamp('creado_en')->useCurrent();
            $table->rememberToken();                      // solo si vas a usar «recordarme»
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
