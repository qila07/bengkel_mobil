<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Vehicle extends Model
{
    protected $fillable = [
        'user_id', 
        'brand',
        'model',
        'year',
        'license_plate',
        'color'
    ];

    // RELASI KE USER (PEMILIK)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // RELASI KE BOOKING
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
