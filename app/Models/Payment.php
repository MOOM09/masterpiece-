<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        0 => 'booking_id',
        1 => 'provider',
        2 => 'amount',
        3 => 'currency',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:3',
            'refunded_amount' => 'decimal:3',
            'paid_at' => 'datetime',
        ];
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
