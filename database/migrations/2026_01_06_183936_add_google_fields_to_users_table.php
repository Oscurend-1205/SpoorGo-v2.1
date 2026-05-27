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
        Schema::table('users', function (Blueprint $table) {
            // google_id is already in create_users_table
            // $table->string('google_id')->nullable()->unique()->after('Email');
            
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('Email');
            }
            if (!Schema::hasColumn('users', 'Email_Verified_At')) {
                $table->timestamp('Email_Verified_At')->nullable()->after('Email');
            }

            // password is already nullable in create_users_table
            // $table->string('password')->nullable()->change();
            
            // Username is string in create_users_table, making it nullable here if needed
            // But sqlite has poor support for ->change() without doctrine/dbal
            // We'll skip changing existing columns to avoid complications if they are already OK
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar', 'Email_Verified_At']);
            // $table->dropColumn('google_id'); // We didn't add it here
        });
    }
};
