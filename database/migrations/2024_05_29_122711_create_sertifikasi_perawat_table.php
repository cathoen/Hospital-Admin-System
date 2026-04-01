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
        Schema::create('sertifikasi_perawat', function (Blueprint $table) {
            $table->uuid('perawat_id');
            $table->uuid('sertifikasi_id');

            $table->foreign('perawat_id')->references('id')->on('perawats')->onDelete('cascade');
            $table->foreign('sertifikasi_id')->references('id')->on('sertifikasis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sertifikasi_perawat');
    }
};
