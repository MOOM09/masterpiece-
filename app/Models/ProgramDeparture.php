<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramDeparture extends Model
{
    protected $fillable = ['starts_at', 'ends_at', 'capacity', 'price_per_person', 'is_active'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'price_per_person' => 'decimal:3', 'capacity' => 'integer', 'is_active' => 'boolean'];
    }

    public function tourismProgram()
    {
        return $this->belongsTo(TourismProgram::class);
    }

    public function remaining(bool $lock = false): int
    {
        $q = Booking::where('program_departure_id', $this->id)->whereIn('status', ['pending', 'confirmed', 'completed']);
        if ($lock) {
            $q->lockForUpdate();
        }

        return max(0, $this->capacity - (int) $q->get(['party_size'])->sum('party_size'));
    }
}
