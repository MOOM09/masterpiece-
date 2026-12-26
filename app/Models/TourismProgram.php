<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourismProgram extends Model
{
    use HasFactory;

    protected $table = 'tourism_programs';

    protected $fillable = [
        0 => 'company_id',
        1 => 'name',
        2 => 'description',
        3 => 'duration_days',
        4 => 'price_per_person',
        5 => 'capacity',
        6 => 'images',
        7 => 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'destinations' => 'array',
            'inclusions' => 'array',
            'description' => 'array',
            'duration_days' => 'integer',
            'price_per_person' => 'decimal:3',
            'capacity' => 'integer',
            'images' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function activities()
    {
        return $this->hasMany(ProgramActivity::class);
    }

    public function departures()
    {
        return $this->hasMany(ProgramDeparture::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
