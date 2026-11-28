<?php

namespace App\Models;

trait HasVisitJordanGovernorateRelations
{

    public function places()
    {
        return $this->hasMany(Place::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function hotels()
    {
        return $this->hasMany(Hotel::class);
    }

    public function restaurants()
    {
        return $this->hasMany(Restaurant::class);
    }

}
