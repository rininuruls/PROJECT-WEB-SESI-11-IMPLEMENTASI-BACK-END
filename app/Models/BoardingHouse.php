<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoardingHouse extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'boarding_house_facilities');
    }

    public function images()
    {
        return $this->hasMany(BoardingHouseImage::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    // Relasi ke Pemilik Kos (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * AKSESOR AJAIB: average_rating
     * Cara panggil di View: $kost->average_rating
     * Fungsinya: Menghitung rata-rata bintang dari tabel reviews secara otomatis.
     */
    public function getAverageRatingAttribute()
    {
        // Ambil rata-rata dari kolom 'rating' di relasi reviews
        $avg = $this->reviews()->avg('rating');

        // Jika ada hasil, format 1 desimal (contoh: 4.5). Jika tidak, kembalikan 0.
        return $avg ? number_format($avg, 1) : 0;
    }

    /**
     * AKSESOR TAMBAHAN: total_reviews
     * Cara panggil: $kost->total_reviews
     * Fungsinya: Menghitung jumlah ulasan yang masuk.
     */
    public function getTotalReviewsAttribute()
    {
        return $this->reviews()->count();
    }
}
