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
        Schema::create('materiales', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['libro', 'revista', 'dvd']);
            $table->string('titulo', 200);
            $table->string('autor', 150);
            $table->integer('anio')->nullable();
            $table->string('isbn', 20)->nullable();        // solo libros
            $table->integer('numero')->nullable();         // solo revistas
            $table->integer('duracion_min')->nullable();   // solo DVDs
            $table->boolean('disponible')->default(true);
            $table->timestamp('creado_en')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materiales');
    }
};
