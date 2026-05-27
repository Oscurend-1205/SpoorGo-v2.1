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
        // Drop old table if exists to recreate with correct structure
        Schema::dropIfExists('tickets');

        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // Nullable for blocked seats
            $table->unsignedBigInteger('schedule_id');
            $table->date('booking_date');
            $table->string('seat_number'); // e.g. 1A, 2B
            $table->string('status')->default('booked'); // booked, blocked, cancelled
            $table->string('train_type')->nullable(); // intercity, local
            $table->decimal('price', 15, 2)->nullable();
            $table->string('payment_status')->default('pending'); // pending, paid, cancelled
            $table->timestamps();

            $table->foreign('user_id')->references('User_ID')->on('users')->onDelete('cascade');
            $table->foreign('schedule_id')->references('Schedule_ID')->on('schedules')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
