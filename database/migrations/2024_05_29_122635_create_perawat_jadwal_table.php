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
        Schema::create('jadwal_perawat', function (Blueprint $table) {
            $table->uuid('jadwal_id');
            $table->uuid('perawat_id');
            $table->uuid('bangsal_id');
            $table->boolean('kepala');
            $table->boolean('cuti')->default(0);

            $table->foreign('jadwal_id')->references('id')->on('jadwals');
            $table->foreign('perawat_id')->references('id')->on('perawats')->onDelete('cascade');
            $table->foreign('bangsal_id')->references('id')->on('bangsals');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_perawat');
    }
};
