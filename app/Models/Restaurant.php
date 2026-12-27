<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    use HasFactory;

    protected $table = 'restaurants';

    protected $fillable = [
        0 => 'owner_id',
        1 => 'governorate_id',
        2 => 'external_id',
        3 => 'external_provider',
        4 => 'name',
        5 => 'description',
        6 => 'cuisine_type',
        7 => 'address',
        8 => 'phone',
        9 => 'email',
        10 => 'website_url',
        11 => 'google_maps_url',
        12 => 'latitude',
        13 => 'longitude',
        14 => 'average_meal_price',
        15 => 'images',
        16 => 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'cuisine_type' => 'array',
            'address' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'average_meal_price' => 'decimal:3',
            'reservation_price' => 'decimal:3',
            'reservation_capacity' => 'integer',
            'reservation_slots' => 'array',
            'images' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public const RESERVATION_SLOTS = ['12:00', '14:00', '16:00', '18:00', '20:00'];

    public function acceptsReservations(): bool
    {
        return $this->owner_id && ! $this->external_provider && ! $this->external_id && $this->reservation_price > 0
            && $this->reservation_capacity > 0 && ! empty($this->reservation_slots);
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
