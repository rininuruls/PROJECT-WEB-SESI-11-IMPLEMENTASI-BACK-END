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
        Schema::create('boarding_house_images', function (Blueprint $table) {
            $table->id();

            $table->foreignId('boarding_house_id')
                ->constrained('boarding_houses')
                ->onDelete('cascade'); 
            // kalau kos dihapus, fotonya ikut terhapus

            $table->string('image_path'); // contoh: images/kos/123/foto1.jpg
            $table->boolean('is_main')->default(false); // foto utama

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boarding_house_images');
    }
};
