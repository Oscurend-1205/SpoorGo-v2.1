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
        Schema::create('schedules', function (Blueprint $table) {
            $table->bigIncrements('Schedule_ID');
            $table->string('Train_Number');
            $table->string('Departure_Station');
            $table->string('Arrival_Station');
            $table->string('Departure_Time');
            $table->string('Arrival_Time');
            $table->decimal('Price_Per_Seat', 15, 2);
            $table->integer('Total_Seats');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
