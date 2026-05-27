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
        Schema::create('chats', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id'); // Using integer to match User model's User_ID
            $table->text('message');
            $table->timestamps();
            
            // Foreign key constraint (optional but recommended)
            // Assuming users table uses 'User_ID' as primary key based on previous context
            // $table->foreign('user_id')->references('User_ID')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};
