<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $table = 'hotels';

    protected $fillable = [
        0 => 'owner_id',
        1 => 'governorate_id',
        2 => 'external_id',
        3 => 'external_provider',
        4 => 'name',
        5 => 'description',
        6 => 'address',
        7 => 'phone',
        8 => 'email',
        9 => 'website_url',
        10 => 'google_maps_url',
        11 => 'latitude',
        12 => 'longitude',
        13 => 'stars',
        14 => 'images',
        15 => 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'address' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'stars' => 'integer',
            'images' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }

    public function rooms()
    {
        return $this->hasMany(HotelRoom::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
