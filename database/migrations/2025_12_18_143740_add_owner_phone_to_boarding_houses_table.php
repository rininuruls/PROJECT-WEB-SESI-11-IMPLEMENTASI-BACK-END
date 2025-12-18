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
            Schema::table('boarding_houses', function (Blueprint $table) {
                // Menambah kolom nomor hp pemilik setelah kolom price
                $table->string('owner_phone')->after('price'); 
            });
        }

        public function down(): void
        {
            Schema::table('boarding_houses', function (Blueprint $table) {
                $table->dropColumn('owner_phone');
            });
        }
};
