<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
        protected $fillable = [
        'transaction_id',
        'payment_date',
        'amount_paid',
        'payment_method',
        'payment_status'
    ];

    // RELASI
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
    use HasFactory;
}
