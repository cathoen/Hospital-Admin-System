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
        Schema::create('perawats', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_perawat');
            $table->string('username');
            $table->string('password');
            $table->integer('lama_kerja');
            $table->boolean('senioritas')->default(0);
            $table->boolean('sisa_cuti')->default(4);
            $table->timestamps();

            // $table->foreign('bangsal_id')->references('id')->on('bangsals');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perawats');
    }
};
