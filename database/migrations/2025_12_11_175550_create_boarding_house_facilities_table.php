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
        Schema::create('boarding_house_facilities', function (Blueprint $table) {
            $table->id();
            
            // Kolom penghubung ke tabel kos
            $table->foreignId('boarding_house_id')
                  ->constrained('boarding_houses')
                  ->onDelete('cascade');

            // Kolom penghubung ke tabel fasilitas
            $table->foreignId('facility_id')
                  ->constrained('facilities')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boarding_house_facilities');
    }
};