<?php

namespace App\Support;

use App\Services\DynamicTranslation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HotelPresentation
{
    private const LABELS = [
        'Double Standard', 'Standard Double', 'Standard Twin', 'Twin Standard', 'Double Room', 'Twin Room',
        'Single Room', 'Standard Single', 'Deluxe King', 'Deluxe Double', 'Superior Double', 'Suite', 'Junior Suite',
        'Bed and breakfast', 'Room only', 'Half board', 'Full board', 'All inclusive', 'Breakfast included',
        'Total number of rooms', 'Twin rooms', 'Double rooms', 'Suites', 'Boutique hotel', 'Wheelchair-accessible',
        'Car park', 'Key Collection', '24-hour reception', 'Check-in hour', 'Check-out hour', 'Late Check-out',
        'Wi-fi', 'Transfer service', 'Airport Shuttle', 'Room service', 'Medical service', 'Multilingual staff',
        '24-hour security', 'Bellboy service', 'Air conditioning in public areas', 'Hotel safe', 'Lift access',
        'Luggage room', 'Restaurant', 'Café', 'Bar', 'Laundry service', 'Breakfast', 'Non-smoking establishment',
        'Terrace', 'Garden', 'Gym', 'Swimming pool', 'Concierge', 'Smoking area', 'Non-smoking area',
        'American Express', 'JCB', 'MasterCard', 'Visa', 'Maestro', 'Visa Electrón', 'EuroCard', 'Hotel', 'Not specified',
    ];

    private const FACILITY_GROUPS = [
        'Guest services' => [
            '24-hour reception', 'Concierge', 'Room service', 'Laundry service', 'Medical service',
            'Multilingual staff', 'Bellboy service', 'Luggage room', 'Luggage storage', 'Key Collection',
            'Early Check-in', 'Early departure', 'Late Check-out', 'Housekeeping', 'Daily housekeeping', 'Currency exchange facilities',
            'Laundry facilities', 'Clothes dryer', 'Check-in services',
        ],
        'Comfort and accessibility' => [
            'Wi-fi', 'Free Wi-Fi', 'Wired Internet', 'Wheelchair-accessible', 'Lift access', 'Elevator',
            'Air conditioning in public areas', 'Air conditioning', 'Central heating', 'Heating',
            'Non-smoking establishment', 'Non-smoking area', 'Smoking area', 'Terrace', 'Garden',
            'TV lounge', 'Electric kettle', 'Accessible parking',
        ],
        'Transport and parking' => [
            'Car park', 'Free parking', 'Garage', 'Transfer service', 'Airport Shuttle', 'Airport transfer',
            'Car hire', 'Bicycle hire service', 'Valet parking',
        ],
        'Dining and recreation' => [
            'Restaurant', 'Café', 'Cafe', 'Bar', 'Breakfast', 'Breakfast buffet', 'Buffet breakfast', 'Gym',
            'Dining area', 'Grill/BBQ', 'Library', 'Air conditioning in Restaurant', 'Steam bath', 'Turkish bath (hamam)', 'Beauty salon', 'Breakfast served to the table', 'Hot breakfast', 'Breakfast a la carte', 'Set menu lunch', 'À la carte dinner', 'Breakfast and dinner', 'Breakfast and lunch', 'No alcohol is served',
            'Fitness', 'Swimming pool', 'Outdoor freshwater pool', 'Indoor freshwater pool', 'Spa centre',
            'Sauna', 'Massage', 'Sun loungers', 'Children’s playground', 'Highchairs', 'Banquet hall',
        ],
        'Safety and security' => [
            '24-hour security', 'Hotel safe', 'Smoke detector', 'Smoke detectors', 'Fire extinguisher',
            'Fire extinguishers', 'Security alarm', 'CCTV in common areas', 'First aid kit',
        ],
        'Accepted payment methods' => [
            'American Express', 'JCB', 'MasterCard', 'Visa', 'Maestro', 'Visa Electrón', 'Visa Electron',
            'EuroCard', 'Diners Club', 'Discover',
        ],
    ];

    private const FACILITY_METADATA = [
        'total number of rooms', 'number of rooms', 'twin rooms', 'double rooms', 'single rooms',
        'suites', 'junior suites', 'hotel', 'boutique hotel', 'apartment hotel', 'hostel', 'resort',
        'number of floors (main building)', 'number of floors (annexe)', 'year of construction',
        'year of most recent renovation', 'check-in hour', 'check-out hour',
    ];

    public static function facilityGroups(array $facilities): array
    {
        $groups = [];
        $seen = [];
        foreach ($facilities as $facility) {
            if (! is_string($facility) || trim($facility) === '') {
                continue;
            }
            $source = trim($facility);
            $key = mb_strtolower($source);
            if (isset($seen[$key]) || in_array($key, self::FACILITY_METADATA, true)) {
                continue;
            }
            $seen[$key] = true;
            $group = 'Other facilities';
            $canonical = $source;
            foreach (self::FACILITY_GROUPS as $heading => $labels) {
                foreach ($labels as $label) {
                    if (mb_strtolower($label) === $key) {
                        $group = $heading;
                        $canonical = $label;
                        break 2;
                    }
                }
            }
            $label = $group === 'Accepted payment methods' && $canonical === 'Discover' ? __('Discover card') : self::localized($canonical);
            $groups[$group][] = ['label' => $label, 'original' => $source];
        }

        $ordered = [];
        foreach ([...array_keys(self::FACILITY_GROUPS), 'Other facilities'] as $group) {
            if (isset($groups[$group])) {
                $ordered[$group] = $groups[$group];
            }
        }

        return $ordered;
    }

    public static function localized(?string $source, bool $enqueue = true): ?string
    {
        $source = trim((string) $source);
        if ($source === '') {
            return null;
        }
        $locale = app()->getLocale();
        if ($locale === 'en') {
            return $source;
        }
        if ($locale === 'ar' && preg_match('/\p{Arabic}/u', $source) && ! preg_match('/[a-z]{3,}/i', $source)) {
            return $source;
        }
        $direct = __($source);
        if ($direct !== $source) {
            return $direct;
        }
        foreach (array_merge(self::LABELS, ...array_values(self::FACILITY_GROUPS)) as $label) {
            if (mb_strtolower($label) === mb_strtolower($source)) {
                $translated = __($label);
                if ($translated !== $label) {
                    return $translated;
                }
                break;
            }
        }
        if (in_array(strtolower($source), ['amman', 'aqaba', 'petra', "ma'an", "ma'an / petra"], true)) {
            return __(strtolower($source) === "ma'an / petra" ? "Ma'an / Petra" : ucfirst(strtolower($source)));
        }
        if (preg_match('/^(\d)\s*STARS?$/i', $source, $match)) {
            return __(':count stars', ['count' => $match[1]]);
        }

        $hash = TranslationFields::hash($source);
        $cached = DB::table('translation_memory')->where('source_hash', $hash)->value('translations');
        $translations = is_string($cached) ? json_decode($cached, true) : [];
        if (is_string($translations[$locale] ?? null) && trim($translations[$locale]) !== '') {
            return $translations[$locale];
        }
        if ($enqueue && mb_strlen($source) <= 6000) {
            DB::table('hotel_translation_requests')->insertOrIgnore([
                'source_hash' => $hash, 'source' => $source, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        return null;
    }

    public static function date(?string $value, bool $withTime = false): string
    {
        if (! $value) {
            return __('Not specified');
        }
        try {
            return Carbon::parse($value)->locale(app()->getLocale())->translatedFormat($withTime ? 'j F Y · H:i P' : 'j F Y');
        } catch (\Exception $e) {
            return __('Not specified');
        }
    }

    public static function work(int $limit): int
    {
        $rows = DB::table('hotel_translation_requests')
            ->where(fn ($q) => $q->whereNull('retry_at')->orWhere('retry_at', '<=', now()))
            ->orderBy('created_at')->orderBy('source_hash')->limit(max(1, min(30, $limit)))->get();
        foreach ($rows as $row) {
            try {
                $translations = [];
                foreach (TranslationFields::LOCALES as $locale) {
                    $label = __($row->source, [], $locale);
                    if ($locale === 'en' || $label !== $row->source) {
                        $translations[$locale] = $label;
                    }
                }
                if (count($translations) !== 3) {
                    $translations = app(DynamicTranslation::class)->translate($row->source);
                }
                if (count(TranslationFields::clean($translations)) !== 3) {
                    throw new \RuntimeException('Incomplete hotel translation.');
                }
                DB::table('hotel_translation_requests')->where('source_hash', $row->source_hash)->delete();
            } catch (\Throwable $e) {
                DB::table('hotel_translation_requests')->where('source_hash', $row->source_hash)->update([
                    'attempts' => $row->attempts + 1,
                    'retry_at' => now()->addMinutes(min(1440, 15 * (2 ** min(7, $row->attempts)))),
                    'updated_at' => now(),
                ]);
            }
        }

        return $rows->count();
    }
}
