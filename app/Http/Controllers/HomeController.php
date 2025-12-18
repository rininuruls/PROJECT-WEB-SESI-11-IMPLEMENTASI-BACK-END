<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // 1. DASHBOARD (Halaman Utama)
    public function index()
    {
        // Dashboard cuma nampilin 6 kos terbaru, gak perlu logika search lagi
        $boardingHouses = BoardingHouse::with(['images', 'facilities'])->latest()->take(6)->get();
        return view('dashboard', compact('boardingHouses'));
    }

    // 2. HALAMAN MENU KOST (Semua Kos)
    public function listKost(Request $request)
    {
        // Mulai Query Dasar
        $query = BoardingHouse::with(['images', 'facilities'])->latest();

        // LOGIKA PENCARIAN (Sama seperti dashboard)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $kosts = $query->get();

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

    /**
     * Halaman Pencarian Lanjutan (Filter Harga, Tipe, Rating)
     */
    public function search(Request $request)
    {
        $query = BoardingHouse::with(['images', 'facilities', 'reviews']);

        // 1. Filter Kata Kunci (Nama, Kota, Kecamatan)
        if ($request->filled('keyword')) {
            $search = $request->keyword;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // 2. Filter Tipe (Putra/Putri)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // 3. Filter Harga Minimum
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        // 4. Filter Harga Maksimum
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // 5. Sorting (Urutan)
        if ($request->sort == 'termurah') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort == 'termahal') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest(); // Default terbaru
        }

        $kosts = $query->paginate(9); // Pakai pagination biar rapi

        return view('search.index', compact('kosts'));
    }

    // FITUR TOGGLE WISHLIST (AJAX VERSION)
    public function toggleWishlist($id)
    {
        $kost = BoardingHouse::findOrFail($id);
        $result = auth()->user()->wishlists()->toggle($id);

        // Logika Response JSON
        if (count($result['attached']) > 0) {
            return response()->json([
                'status' => 'added',
                'message' => 'Berhasil ditambahkan ke Wishlist! ❤️'
            ]);
        } else {
            return response()->json([
                'status' => 'removed',
                'message' => 'Berhasil dihapus dari Wishlist! 💔'
            ]);
        }
    }

    // HALAMAN FAVORIT SAYA
    public function wishlist()
    {
        // Ambil semua kos yang ada di relasi 'wishlists' milik user yang sedang login
        // with('images') biar gambarnya langsung muncul
        $wishlists = auth()->user()->wishlists()->with('images')->latest()->get();

        return view('wishlist', compact('wishlists'));
    }

    // FITUR KIRIM REVIEW
    public function storeReview(Request $request, $id)
    {
        // 1. Validasi Input
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        // 2. Cek apakah user sudah pernah review kost ini? (Opsional: Biar gak spam)
        $existingReview = \App\Models\Review::where('user_id', auth()->id())
                            ->where('boarding_house_id', $id)
                            ->first();

        if ($existingReview) {
            return back()->with('info', 'Anda sudah memberikan ulasan untuk kost ini sebelumnya.');
        }

        // 3. Simpan ke Database
        \App\Models\Review::create([
            'user_id' => auth()->id(),
            'boarding_house_id' => $id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    }

    // HAPUS REVIEW
    public function destroyReview($id)
    {
        // Cari review berdasarkan ID
        $review = \App\Models\Review::findOrFail($id);

        // Jika bukan pemilik & bukan admin, tolak aksesnya.
        if (auth()->id() !== $review->user_id && auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak berhak menghapus ulasan ini.');
        }

        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}