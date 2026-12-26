<?php

namespace App\Models;

use App\Support\PublicContent;
use Illuminate\Database\Eloquent\Model;

class LocalFlight extends Model
{
    protected $fillable = ['company_id', 'flight_number', 'origin', 'destination', 'starts_at', 'ends_at', 'capacity', 'price_per_person', 'is_active'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'capacity' => 'integer', 'price_per_person' => 'decimal:3', 'is_active' => 'boolean'];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function remaining(bool $lock = false): int
    {
        $q = Booking::where('local_flight_id', $this->id)->whereIn('status', ['pending', 'confirmed', 'completed']);
        if ($lock) {
            $q->lockForUpdate();
        }

        return max(0, $this->capacity - (int) $q->get(['party_size'])->sum('party_size'));
    }

    public static function published()
    {
        return static::query()->where('is_active', true)->whereHas('company', fn ($q) => PublicContent::approved($q)->where('type', 'airline'));
    }
}
