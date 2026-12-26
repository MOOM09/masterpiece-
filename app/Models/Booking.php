<?php

namespace App\Models;

use App\Support\PartnerAccess;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        0 => 'user_id',
        1 => 'booking_type',
        2 => 'booking_source',
        3 => 'hotel_id',
        4 => 'restaurant_id',
        5 => 'tour_guide_id',
        6 => 'tourism_program_id',
        7 => 'external_provider',
        8 => 'external_item_id',
        9 => 'starts_at',
        10 => 'ends_at',
        11 => 'party_size',
        12 => 'currency',
        13 => 'booking_details',
        14 => 'notes',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'local_checkout_started_at' => 'datetime',
            'guide_payment_deadline' => 'datetime',
            'guide_checkout_started_at' => 'datetime',
            'ends_at' => 'datetime',
            'party_size' => 'integer',
            'total_amount' => 'decimal:3',
            'booking_details' => 'array',
            'cancelled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $b) {
            $b->partner_owner_id = PartnerAccess::bookingOwner($b);
            $b->commission_bps = $b->partner_owner_id ? 500 : 0;
        });
    }

    public function localFlight()
    {
        return $this->belongsTo(LocalFlight::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function tourGuide()
    {
        return $this->belongsTo(TourGuide::class);
    }

    public function tourismProgram()
    {
        return $this->belongsTo(TourismProgram::class);
    }

    public function programDeparture()
    {
        return $this->belongsTo(ProgramDeparture::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
