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
        Schema::create('payments', function (Blueprint $table) {
            $table->id('Payment_ID');
            $table->unsignedBigInteger('Order_ID');
            $table->string('Payment_Method');
            $table->decimal('Amount_Paid', 15, 2);
            $table->string('Payment_Status')->default('UNPAID');
            $table->string('Transaction_ID')->nullable();
            $table->timestamp('Payment_Date')->nullable();
            $table->unsignedBigInteger('Payment_System_ID')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
