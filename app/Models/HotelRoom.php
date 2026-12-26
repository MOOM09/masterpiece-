<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class HotelRoom extends Model
{
    protected $fillable = ['hotel_id', 'name', 'max_adults', 'stock', 'nightly_price', 'currency', 'board', 'is_active'];

    protected function casts(): array
    {
        return ['nightly_price' => 'decimal:3', 'stock' => 'integer', 'max_adults' => 'integer', 'is_active' => 'boolean'];
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function available(string $from, string $to, bool $lock = false): int
    {
        $query = Booking::where('hotel_room_id', $this->id)->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('starts_at', '<', $to)->whereDate('ends_at', '>', $from);
        if ($lock) {
            $query->lockForUpdate();
        }
        $bookings = $query->get(['starts_at', 'ends_at']);
        $peak = 0;
        for ($day = Carbon::parse($from); $day->toDateString() < $to; $day->addDay()) {
            $date = $day->toDateString();
            $peak = max($peak, $bookings->filter(fn ($b) => $b->starts_at->toDateString() <= $date && $b->ends_at->toDateString() > $date)->count());
        }

        return max(0, $this->stock - $peak);
    }
}
