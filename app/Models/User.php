<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Tambahan penting
use App\Models\Review;
use App\Models\Wishlist;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi: User punya banyak Review
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Relasi: User punya banyak Wishlist
   public function wishlists()
    {
        // belongsToMany artinya: Satu user punya banyak kos di tabel 'wishlists'
        return $this->belongsToMany(BoardingHouse::class, 'wishlists', 'user_id', 'boarding_house_id')
                    ->withTimestamps();
    }
}
