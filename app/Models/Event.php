<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        0 => 'governorate_id',
        1 => 'name',
        2 => 'slug',
        3 => 'description',
        4 => 'start_date',
        5 => 'end_date',
        6 => 'start_time',
        7 => 'end_time',
        8 => 'location',
        9 => 'google_maps_url',
        10 => 'event_url',
        11 => 'is_free',
        12 => 'ticket_price',
        13 => 'is_trending',
        14 => 'images',
        15 => 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'start_date' => 'date',
            'end_date' => 'date',
            'location' => 'array',
            'is_free' => 'boolean',
            'ticket_price' => 'decimal:3',
            'is_trending' => 'boolean',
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
        return $this->belongsToMany(EventCategory::class, 'event_event_category');
    }
}
