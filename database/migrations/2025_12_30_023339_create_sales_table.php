<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\SaleStatus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->dateTime('sale_date');
            $table->foreignId('employee_id')->constrained();
            $table->foreignId('customer_id')->constrained();
            $table->decimal('total_amount',10,2);
            $table->string('sale_status')->default(SaleStatus::COMPLETED->value);
            $table->enum('payment_method',['Efectivo','QR','Tarjeta']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
