<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $table = 'companies';

    protected $fillable = [
        0 => 'owner_id',
        1 => 'name',
        2 => 'type',
        3 => 'description',
        4 => 'email',
        5 => 'phone',
        6 => 'website_url',
        7 => 'images',
        8 => 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'images' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function tourismPrograms()
    {
        return $this->hasMany(TourismProgram::class);
    }
}
