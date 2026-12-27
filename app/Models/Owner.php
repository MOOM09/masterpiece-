<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    use HasFactory;

    protected $table = 'owners';

    protected $fillable = [
        0 => 'user_id',
        1 => 'business_name',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function portalCapabilities(): array
    {
        $approved = fn ($query) => $query->where('approval_status', 'approved');
        $hotels = $approved($this->hotels())->whereNull('external_provider')->whereNull('external_id')->exists();
        $restaurants = $approved($this->restaurants())->whereNull('external_provider')->whereNull('external_id')->exists();
        $companies = $approved($this->companies())->pluck('type');

        return [
            'hotels' => $hotels,
            'restaurants' => $restaurants,
            'companies' => $companies->isNotEmpty(),
            'programs' => $companies->contains('tourism'),
            'flights' => $companies->contains('airline'),
            'guide' => $this->tourGuides()->exists(),
            'studio' => $hotels || $restaurants,
        ];
    }

    public function isAirlineOnly(): bool
    {
        $caps = $this->portalCapabilities();

        return $caps['flights'] && ! $caps['hotels'] && ! $caps['restaurants'] && ! $caps['guide']
            && ! $this->companies()->where('approval_status', 'approved')->where('type', '!=', 'airline')->exists();
    }

    public function isTourismOnly(): bool
    {
        $caps = $this->portalCapabilities();

        return $caps['programs'] && ! $caps['hotels'] && ! $caps['restaurants'] && ! $caps['guide']
            && ! $this->companies()->where('approval_status', 'approved')->where('type', '!=', 'tourism')->exists();
    }

    public function establishmentApplications()
    {
        return $this->hasMany(OwnerEstablishmentApplication::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function hotels()
    {
        return $this->hasMany(Hotel::class);
    }

    public function restaurants()
    {
        return $this->hasMany(Restaurant::class);
    }

    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    public function tourGuides()
    {
        return $this->hasMany(TourGuide::class);
    }
}
