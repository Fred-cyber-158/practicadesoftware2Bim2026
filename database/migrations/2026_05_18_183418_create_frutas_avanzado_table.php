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
        Schema::create('frutas', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->integer('temperatura');
        $table->integer('tiempo');
        $table->string('imagen')->nullable(); // Imagen de la fruta
        $table->string('ficha_pdf')->nullable(); // Documento PDF adjunto
        $table->softDeletes(); // Para eliminación lógica (Soft Delete)
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frutas_avanzado');
    }
};
