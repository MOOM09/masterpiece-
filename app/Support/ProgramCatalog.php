<?php

namespace App\Support;

use App\Models\TourismProgram;
use Illuminate\Database\Eloquent\Builder;

class ProgramCatalog
{
    const CITIES = ['amman' => 'Amman', 'maan' => "Ma'an / Petra / Wadi Rum", 'aqaba' => 'Aqaba'];

    const INCLUSIONS = ['transport' => 'Transport', 'hotel' => 'Accommodation', 'meals' => 'Meals', 'guide' => 'Tour guide', 'activities' => 'Activities'];

    public static function published(): Builder
    {
        return TourismProgram::query()->where('is_active', true)->where('approval_status', 'approved')
            ->whereNotNull('destinations')
            ->whereHas('company', fn ($q) => PublicContent::approved($q)->where('type', 'tourism'));
    }

    public static function upcoming($query)
    {
        return $query->where('is_active', true)->where('starts_at', '>', now()->addHour())->orderBy('starts_at');
    }
}
