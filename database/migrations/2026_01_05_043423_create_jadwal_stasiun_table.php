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
        Schema::create('jadwal_stasiun', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kereta');
            $table->string('stasiun_keberangkatan');
            $table->string('stasiun_tujuan');
            $table->string('jam_keberangkatan');
            $table->string('jam_tiba');
            $table->text('stasiun_disinggahi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_stasiun');
    }
};
