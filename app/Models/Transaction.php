<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
        protected $fillable = [
        'booking_id',
        'mekanik_id',
        'kasir_id',
        'total_sparepart',
        'total_service',
        'grand_total'
    ];

    // RELASI
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function spareparts()
    {
        return $this->belongsToMany(Sparepart::class, 'transaction_spareparts')
                    ->withPivot('price')
                    ->withTimestamps();
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
    use HasFactory;
}
