<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'membership_type')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('membership_type')->default('Basic')->after('role');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'membership_type')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('membership_type');
            });
        }
    }
};
