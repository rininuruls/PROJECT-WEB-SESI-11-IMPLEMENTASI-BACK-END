<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil data kos
        $boardingHouses = BoardingHouse::with(['images', 'facilities'])
                            ->latest()
                            ->get();

        // KIRIM KE VIEW 'dashboard' (Bukan 'home' lagi)
        return view('dashboard', compact('boardingHouses'));
    }

    public function listKost()
    {
        // Ambil semua data kost
        $kosts = BoardingHouse::with(['images', 'facilities'])
                            ->latest()
                            ->get();

        return view('kost.index', compact('kosts'));
    }

    /**
     * Menampilkan Detail Kost Spesifik
     */
    public function show($slug)
    {
        // Cari kos berdasarkan slug, muat juga data foto, fasilitas, pemilik, dan review
        $kost = BoardingHouse::where('slug', $slug)
                    ->with(['images', 'facilities', 'user', 'reviews.user'])
                    ->firstOrFail(); // Jika tidak ketemu, otomatis 404

        return view('kost.show', compact('kost'));
    }
}