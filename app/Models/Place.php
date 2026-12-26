<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    use HasFactory;

    protected $table = 'places';

    protected $fillable = [
        0 => 'governorate_id',
        1 => 'name',
        2 => 'slug',
        3 => 'description',
        4 => 'address',
        5 => 'google_maps_url',
        6 => 'latitude',
        7 => 'longitude',
        8 => 'entrance_fee',
        9 => 'images',
        10 => 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'address' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'entrance_fee' => 'decimal:3',
            'images' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }

    public function categories()
    {
        return $this->belongsToMany(PlaceCategory::class, 'place_place_category');
    }

    public function tourGuides()
    {
        return $this->belongsToMany(TourGuide::class, 'guide_place', 'place_id', 'guide_id');
    }

    public function programActivities()
    {
        return $this->hasMany(ProgramActivity::class);
    }
}
