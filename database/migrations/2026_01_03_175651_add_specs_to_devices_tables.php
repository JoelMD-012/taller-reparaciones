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
        // 1. Agregar columna JSON a la tabla de DISPOSITIVOS
        Schema::table('devices', function (Blueprint $table) {
            // Aquí guardaremos los valores: {"Procesador": "i7", "RAM": "16GB"}
            $table->json('specifications')->nullable()->after('device_detail');
        });

        // 2. Agregar columna JSON a TIPOS DE DISPOSITIVO (Plantillas)
        Schema::table('device_types', function (Blueprint $table) {
            // Aquí definimos qué campos pedir: ["Procesador", "RAM", "Tarjeta Gráfica"]
            $table->json('suggested_features')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devices_tables', function (Blueprint $table) {
            //
        });
    }
};
