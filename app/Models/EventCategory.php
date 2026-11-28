<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventCategory extends Model
{
    use HasFactory;

    protected $table = 'event_categories';

    protected $fillable = array (
  0 => 'name',
  1 => 'slug',
  2 => 'is_active',
);

    protected function casts(): array
    {
        return array (
  'name' => 'array',
  'is_active' => 'boolean',
);
    }


    public function events()
    {
        return $this->belongsToMany(Event::class, "event_event_category");
    }

}
