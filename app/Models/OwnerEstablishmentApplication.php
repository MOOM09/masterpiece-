<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwnerEstablishmentApplication extends Model
{
    protected $fillable = ['governorate_id', 'type', 'name', 'address', 'description', 'license_reference', 'locale', 'initial'];

    protected function casts(): array
    {
        return ['initial' => 'boolean', 'reviewed_at' => 'datetime'];
    }

    public const TYPES = ['hotel' => 'Hotels', 'restaurant' => 'Restaurants', 'tourism' => 'Tourism Companies', 'transportation' => 'Transportation', 'airline' => 'Airlines'];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }
}
