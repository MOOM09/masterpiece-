<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramActivity extends Model
{
    use HasFactory;

    protected $table = 'program_activities';

    protected $fillable = [
        0 => 'tourism_program_id',
        1 => 'place_id',
        2 => 'day_number',
        3 => 'activity_order',
        4 => 'name',
        5 => 'description',
        6 => 'destination',
    ];

    protected function casts(): array
    {
        return [
            'day_number' => 'integer',
            'activity_order' => 'integer',
            'name' => 'array',
            'description' => 'array',
        ];
    }

    public function tourismProgram()
    {
        return $this->belongsTo(TourismProgram::class);
    }

    public function place()
    {
        return $this->belongsTo(Place::class);
    }
}
