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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            
            $table->string('device_detail'); //Informacion sobre el dispositivo Memoria, procesador, etc.
            $table->string('serial_number')->nullable();

            $table->foreignId('model_id')->constrained(); //Hace referencia a un modelo y el modelo hace referencia a un fabricante
            $table->foreignId('customer_id')->constrained(); // Dueño
            $table->foreignId('device_type_id')->constrained(); //Tabla normalizada para tipos de dispositivos
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};