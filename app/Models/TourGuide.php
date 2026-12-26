<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourGuide extends Model
{
    use HasFactory;

    protected $table = 'tour_guides';

    protected $fillable = [
        0 => 'owner_id',
        1 => 'first_name',
        2 => 'last_name',
        3 => 'email',
        4 => 'phone',
        5 => 'bio',
        6 => 'qualification',
        7 => 'license_number',
        8 => 'years_of_experience',
        9 => 'languages',
        10 => 'price',
        11 => 'price_unit',
        12 => 'images',
        13 => 'is_active',
    ];

    protected $hidden = ['license_path', 'license_number', 'email', 'phone'];

    protected function casts(): array
    {
        return [
            'bio' => 'array',
            'governorate_ids' => 'array',
            'specialties' => 'array',
            'hourly_price' => 'decimal:3',
            'daily_price' => 'decimal:3',
            'max_guests' => 'integer',
            'license_reviewed_at' => 'datetime',
            'qualification' => 'array',
            'years_of_experience' => 'integer',
            'languages' => 'array',
            'price' => 'decimal:3',
            'images' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function places()
    {
        return $this->belongsToMany(Place::class, 'guide_place', 'guide_id', 'place_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
