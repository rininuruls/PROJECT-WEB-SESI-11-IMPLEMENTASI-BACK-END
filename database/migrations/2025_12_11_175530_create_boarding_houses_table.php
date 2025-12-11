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
    Schema::create('boarding_houses', function (Blueprint $table) {
        $table->id();
        // --- TAMBAHKAN BARIS INI ---
        // Menghubungkan Kos dengan Pemiliknya (User)
        $table->foreignId('user_id')
              ->constrained('users')
              ->onDelete('cascade');
        $table->string('name');
        $table->string('slug')->unique(); // Tambahan: Agar URL cantik
        
        $table->integer('price'); // Harga per bulan
        $table->string('address');
        $table->string('city');
        $table->string('district');
        
        $table->enum('type', ['putra', 'putri', 'campur']);
        $table->enum('status', ['tersedia', 'penuh'])->default('tersedia');
        
        $table->text('description')->nullable();
        
        // Manajemen Kamar
        $table->integer('total_rooms')->default(0);
        $table->integer('available_rooms')->default(0);

        // Lokasi Peta
        $table->decimal('latitude', 10, 7)->nullable();
        $table->decimal('longitude', 10, 7)->nullable();

        // Cache Rating (Biar loading cepat)
        $table->float('average_rating')->default(0);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boarding_houses');
    }
};
