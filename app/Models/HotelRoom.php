<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelRoom extends Model
{
    protected $fillable = ['hotel_id','name','max_adults','stock','nightly_price','currency','board','is_active'];
    protected function casts(): array
    {
        return ['nightly_price'=>'decimal:3','stock'=>'integer','max_adults'=>'integer','is_active'=>'boolean'];
    }
    public function hotel() { return $this->belongsTo(Hotel::class); }
    public function available(string $from, string $to): int
    {
        $count = Booking::where('hotel_room_id',$this->id)->whereIn('status',['pending','confirmed'])
            ->where('starts_at','<',$to)->where('ends_at','>',$from)->count();
        return max(0,$this->stock-$count);
    }
}
