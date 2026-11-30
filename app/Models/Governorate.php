<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Governorate extends Model
{
    use HasFactory;
    use HasVisitJordanGovernorateRelations;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'images',
        'carousel_image',
        'carousel_region',
        'carousel_summary',
        'carousel_landmark',
        'carousel_landmark_description',
        'latitude',
        'longitude',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'images' => 'array',
            'carousel_region' => 'array',
            'carousel_summary' => 'array',
            'carousel_landmark' => 'array',
            'carousel_landmark_description' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_active' => 'boolean',
        ];
    }
}