<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\PurchaseStatus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
        $table->id();
        
        // Datos de control
        $table->dateTime('purchase_date');
        $table->string('invoice_number')->nullable();
        $table->decimal('total_amount', 10, 2);
        $table->enum('payment_method',['Efectivo','QR','Tarjeta']);
        $table->string('purchase_status')->default(PurchaseStatus::COMPLETED->value);;
        // Relaciones
        $table->foreignId('supplier_id')->constrained(); // ¿A quién le compramos?
        $table->foreignId('employee_id')->constrained(); // ¿Quién registró la compra?
        
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
