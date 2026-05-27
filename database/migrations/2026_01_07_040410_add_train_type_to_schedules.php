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
        Schema::table('schedules', function (Blueprint $table) {
            $table->string('train_type')->default('Local')->after('Train_Number'); // Local, Intercity
            $table->string('train_name')->nullable()->after('train_type'); // Nama kereta (e.g., CL Dhoho, Argo Bromo)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropColumn(['train_type', 'train_name']);
        });
    }
};
