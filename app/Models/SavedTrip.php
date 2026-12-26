<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavedTrip extends Model
{
    use HasFactory;

    protected $table = 'saved_trips';

    protected $fillable = [
        0 => 'user_id',
        1 => 'title',
        2 => 'start_date',
        3 => 'end_date',
        4 => 'budget',
        5 => 'currency',
        6 => 'itinerary',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'budget' => 'decimal:3',
            'itinerary' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
