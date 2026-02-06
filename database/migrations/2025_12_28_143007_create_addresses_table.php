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
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            
            // Esta sola línea crea dos columnas: 'addressable_id' y 'addressable_type'
            // Estas columnas guardarán el ID del empleado/proveedor y su Nombre de Modelo.
            $table->morphs('addressable'); 
            
            $table->string('address')->nullable();
            $table->decimal('latitude', 10, 10)->nullable();
            $table->decimal('longitude', 10, 10)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
