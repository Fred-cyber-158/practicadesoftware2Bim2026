<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema; // 👈 Esta es la clase que necesitamos

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 📋 CORREGIDO: Cambiamos 'Route' por 'Schema'
        Schema::table('users', function (Blueprint $table) {
            $table->softDeletes(); // Esto creará la columna deleted_at automáticamente
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Esto elimina la columna si alguna vez decides dar marcha atrás
            $table->dropSoftDeletes(); 
        });
    }
};