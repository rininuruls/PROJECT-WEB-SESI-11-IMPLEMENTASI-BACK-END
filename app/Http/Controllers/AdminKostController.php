<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use App\Models\BoardingHouseImage;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminKostController extends Controller
{
    // Halaman Tabel Daftar Kost
    public function index()
    {
        $kosts = BoardingHouse::latest()->paginate(5);
        return view('admin.kost.index', compact('kosts'));
    }

    // 1. FORM TAMBAH DATA (CREATE)
    public function create()
    {
        // Kita butuh data fasilitas untuk ditampilkan sebagai checkbox
        $facilities = Facility::all();
        return view('admin.kost.create', compact('facilities'));
    }

    // 2. PROSES SIMPAN DATA (STORE)
    public function store(Request $request)
    {
        // A. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'owner_phone' => 'required|string|max:20',
            'type' => 'required|in:putra,putri,campur',
            'city' => 'required|string',
            'district' => 'required|string',
            'address' => 'required|string',
            'description' => 'required|string',
            'total_rooms' => 'required|integer',
            'facilities' => 'array', // Array checkbox
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048' // Validasi gambar
        ]);

        // B. Simpan Data Kost
        $kost = BoardingHouse::create([
            'user_id' => Auth::id(), // Admin yang sedang login dianggap pemilik
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(), // Bikin slug unik
            'price' => $request->price,
            'owner_phone' => $request->owner_phone,
            'type' => $request->type,
            'city' => $request->city,
            'district' => $request->district,
            'address' => $request->address,
            'description' => $request->description,
            'total_rooms' => $request->total_rooms,
            'available_rooms' => $request->total_rooms, // Awal buat, sisa = total
            'status' => 'tersedia',
        ]);

        // C. Simpan Fasilitas (Relasi Many-to-Many)
        if ($request->has('facilities')) {
            $kost->facilities()->attach($request->facilities);
        }

        // D. Simpan Gambar (Upload Multiple)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                // Upload ke folder storage/app/public/kost-images
                $path = $image->store('kost-images', 'public');

                BoardingHouseImage::create([
                    'boarding_house_id' => $kost->id,
                    'image_path' => $path,
                    // Gambar pertama jadi gambar utama
                    'is_main' => $index === 0 ? true : false 
                ]);
            }
        }

        return redirect()->route('admin.kost.index')->with('success', 'Kost berhasil ditambahkan!');
    }

    // 3. HALAMAN EDIT (Tampilkan Form dengan Data Lama)
    public function edit(string $id)
    {
        $kost = BoardingHouse::findOrFail($id);
        $facilities = Facility::all();
        
        return view('admin.kost.edit', compact('kost', 'facilities'));
    }

    // 4. PROSES UPDATE (Simpan Perubahan)
    public function update(Request $request, string $id)
    {
        $kost = BoardingHouse::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'owner_phone' => 'required|string|max:20',
            'type' => 'required|in:putra,putri,campur',
            'city' => 'required|string',
            'district' => 'required|string',
            'address' => 'required|string',
            'description' => 'required|string',
            'total_rooms' => 'required|integer',
            'facilities' => 'array',
        ]);

        // Update Data Utama
        $kost->update([
            'name' => $request->name,
            // Slug kita biarkan tetap atau update (opsional). Di sini kita update jika nama berubah.
            'slug' => Str::slug($request->name) . '-' . $kost->id, 
            'price' => $request->price,
            'owner_phone' => $request->owner_phone,
            'type' => $request->type,
            'city' => $request->city,
            'district' => $request->district,
            'address' => $request->address,
            'description' => $request->description,
            'total_rooms' => $request->total_rooms,
            // Sisa kamar kita hitung ulang manual atau biarkan admin edit di fitur lain. 
            // Untuk sekarang biarkan sesuai logika sederhana.
        ]);

        // Update Fasilitas (Sync = Hapus yang lama, ganti yang baru terpilih)
        if ($request->has('facilities')) {
            $kost->facilities()->sync($request->facilities);
        } else {
            // Jika tidak ada yang dicentang, hapus semua fasilitas
            $kost->facilities()->detach();
        }

        // Tambah Gambar Baru (Jika ada upload baru)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('kost-images', 'public');
                BoardingHouseImage::create([
                    'boarding_house_id' => $kost->id,
                    'image_path' => $path,
                    'is_main' => false 
                ]);
            }
        }

        return redirect()->route('admin.kost.index')->with('success', 'Data Kost berhasil diperbarui!');
    }

    // 5. HAPUS DATA (DESTROY)
    public function destroy(string $id)
    {
        $kost = BoardingHouse::findOrFail($id);
        
        // Hapus data (Gambar & Fasilitas akan terhapus otomatis karena onDelete cascade di database)
        $kost->delete();

        return redirect()->route('admin.kost.index')->with('success', 'Kost berhasil dihapus!');
    }
}