<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlaceCategory extends Model
{
    use HasFactory;

    protected $table = 'place_categories';

    protected $fillable = [
        0 => 'name',
        1 => 'slug',
        2 => 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function places()
    {
        return $this->belongsToMany(Place::class, 'place_place_category');
    }
}
