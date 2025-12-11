<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Facility;
use App\Models\BoardingHouse;
use App\Models\BoardingHouseImage;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // User Admin
        User::create([
            'name' => 'Admin Kosan',
            'email' => 'admin@kosan.com',
            'password' => 'password',
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        // User Biasa
        $user = User::create([
            'name' => 'Budi Pencari',
            'email' => 'user@kosan.com',
            'password' =>'password',
            'role' => 'user',
            'phone' => '089876543211',
        ]);

        // Fasilitas
        $facilityNames = [
            'WiFi', 'AC', 'Kamar Mandi Dalam', 'Kloset Duduk', 
            'Kasur', 'Lemari', 'Meja Belajar', 'Parkir Motor', 
            'Parkir Mobil', 'Dapur Bersama', 'CCTV', 'Security 24 Jam'
        ];

        foreach ($facilityNames as $name) {
            Facility::create(['name' => $name]);
        }

        // Ambil fasilitas berdasarkan nama (supaya aman)
        $wifi = Facility::where('name', 'WiFi')->value('id');
        $ac = Facility::where('name', 'AC')->value('id');
        $kmDalam = Facility::where('name', 'Kamar Mandi Dalam')->value('id');
        $kasur = Facility::where('name', 'Kasur')->value('id');
        $lemari = Facility::where('name', 'Lemari')->value('id');

        // Kos 1
        $kos1 = BoardingHouse::create([
            'user_id' => $user->id,
            'name' => 'Kos Melati Indah',
            'slug' => 'kos-melati-indah-jakarta',
            'price' => 1500000,
            'address' => 'Jl. Mawar No. 10, Kebayoran',
            'city' => 'Jakarta Selatan',
            'district' => 'Kebayoran Baru',
            'type' => 'putri',
            'status' => 'tersedia',
            'total_rooms' => 10,
            'available_rooms' => 3,
            'description' => 'Kos putri nyaman, aman, dekat halte busway.',
            'latitude' => -6.244227, 
            'longitude' => 106.801867,
            'average_rating' => 4.5
        ]);

        $kos1->facilities()->attach([
            $wifi, $ac, $kmDalam, $kasur, $lemari
        ]);

        BoardingHouseImage::create([
            'boarding_house_id' => $kos1->id,
            'image_path' => 'dummy-kos-1.jpg',
            'is_main' => true
        ]);

        // Review
        Review::create([
            'user_id' => $user->id,
            'boarding_house_id' => $kos1->id,
            'rating' => 5,
            'comment' => 'Tempatnya bersih banget, ibu kosnya ramah!'
        ]);

        // Kos 2
        $kos2 = BoardingHouse::create([
            'user_id' => $user->id,
            'name' => 'Wisma Garuda',
            'slug' => 'wisma-garuda-depok',
            'price' => 850000,
            'address' => 'Jl. Margonda Raya No. 55',
            'city' => 'Depok',
            'district' => 'Beji',
            'type' => 'putra',
            'status' => 'tersedia',
            'total_rooms' => 20,
            'available_rooms' => 5,
            'description' => 'Kos murah dekat UI.',
            'latitude' => -6.372562,
            'longitude' => 106.828232,
            'average_rating' => 4.0
        ]);

        $parkirMotor = Facility::where('name', 'Parkir Motor')->value('id');
        $dapur = Facility::where('name', 'Dapur Bersama')->value('id');

        $kos2->facilities()->attach([$wifi, $parkirMotor, $dapur]);

        BoardingHouseImage::create([
            'boarding_house_id' => $kos2->id,
            'image_path' => 'dummy-kos-2.jpg',
            'is_main' => true
        ]);
    }
}
