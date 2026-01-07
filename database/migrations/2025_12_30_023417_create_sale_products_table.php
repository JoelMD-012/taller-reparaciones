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
        Schema::create('sale_products', function (Blueprint $table) {
            $table->id();
            $table->integer('quantity');
            $table->date('warranty_expires_at')->nullable();
            $table->decimal('unit_price',10,2); //Precio al que se vencio al cliente
            $table->decimal('unit_cost',10,2); //Costo del producto al momento de la venta
            $table->foreignId('sale_id')->constrained();
            $table->foreignId('product_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_products');
    }
};
