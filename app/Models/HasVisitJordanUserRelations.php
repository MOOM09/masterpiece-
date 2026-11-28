<?php

namespace App\Models;

trait HasVisitJordanUserRelations
{

    public function owner()
    {
        return $this->hasOne(Owner::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function savedTrips()
    {
        return $this->hasMany(SavedTrip::class);
    }

    public function verificationCodes()
    {
        return $this->hasMany(VerificationCode::class);
    }

    public function reviewedOwners()
    {
        return $this->hasMany(Owner::class, "reviewed_by");
    }

}
