<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $table = 'favorites';

    protected $fillable = [
        0 => 'user_id',
        1 => 'target_type',
        2 => 'target_id',
        3 => 'source',
        4 => 'target_snapshot',
    ];

    protected function casts(): array
    {
        return [
            'target_snapshot' => 'array',
        ];
    }

    public function localTarget(): ?Model
    {
        if ($this->source !== 'local') {
            return null;
        }

        $model = match ($this->target_type) {
            'place' => Place::class,
            'hotel' => Hotel::class,
            'restaurant' => Restaurant::class,
            'tour_guide' => TourGuide::class,
            'tourism_program' => TourismProgram::class,
            default => null,
        };

        return $model ? $model::find($this->target_id) : null;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
