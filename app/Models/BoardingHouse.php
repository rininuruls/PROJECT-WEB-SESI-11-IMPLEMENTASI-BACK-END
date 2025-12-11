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
}
