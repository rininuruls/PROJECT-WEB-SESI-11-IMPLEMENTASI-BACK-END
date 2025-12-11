<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function boardingHouses()
    {
        return $this->belongsToMany(BoardingHouse::class, 'boarding_house_facilities');
    }
}
