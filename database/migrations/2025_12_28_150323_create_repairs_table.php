<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\RepairStatus;
use App\Enums\RepairType;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('repairs', function (Blueprint $table) {
            $table->id();
            $table->dateTime('admission_date');
            $table->dateTime('estimated_delivery_date')->nullable();
            $table->decimal('total_amount', 10, 2);

           $table->string('type')->default(RepairType::REPAIR->value);
            $table->text('details')->nullable(); // Un solo campo para describir todo
            // ---------------------

            $table->string('repair_status')->default(RepairStatus::IN_PROCESS->value);

            $table->foreignId('employee_id')->constrained();
            $table->foreignId('device_id')->constrained();
            $table->foreignId('customer_id')->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repairs');
    }
};
