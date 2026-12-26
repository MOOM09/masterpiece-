<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tradition extends Model
{
    use HasFactory;

    protected $table = 'traditions';

    protected $fillable = [
        0 => 'name',
        1 => 'description',
        2 => 'occasion',
        3 => 'images',
        4 => 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'occasion' => 'array',
            'images' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
