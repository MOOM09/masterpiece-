<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Services\HotelbedsService;
use App\Support\PublicContent as Content;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class HotelSearchController extends Controller
{
    public function page(Request $request, HotelbedsService $hotelbeds)
    {
        $cities = HotelbedsService::LOCATIONS;
        $input = $request->validate([
            'city' => 'nullable|in:amman,aqaba,maan',
            'hotel_id' => 'nullable|integer|min:1',
            'check_in' => 'nullable|required_with:check_out|date_format:Y-m-d|after_or_equal:today|before_or_equal:'.today()->addYear()->toDateString(),
            'check_out' => 'nullable|required_with:check_in|date_format:Y-m-d|after:check_in|before_or_equal:'.today()->addYear()->addDays(30)->toDateString(),
            'adults' => 'nullable|integer|min:1|max:4',
            'q' => 'nullable|string|max:100', 'source' => 'nullable|in:local,external',
            'stars' => 'nullable|integer|min:1|max:5', 'currency' => 'nullable|in:EUR,JOD,USD,GBP',
            'min_price' => 'nullable|numeric|min:0', 'max_price' => 'nullable|numeric|min:0'.($request->filled('min_price') ? '|gte:min_price' : ''),
            'board' => 'nullable|in:breakfast,room_only', 'sort' => 'nullable|in:price,price_desc,stars,name',
            'page' => 'nullable|integer|min:1',
        ]);
        if (! empty($input['hotel_id'])) {
            $input['source'] = 'local';
        }
        $searched = filled($input['check_in'] ?? null) && filled($input['check_out'] ?? null);
        if (($request->filled('min_price') || $request->filled('max_price')) && ! $request->filled('currency')) {
            return redirect()->route('public.catalog.hotels', $request->except(['min_price', 'max_price', 'page']))->withErrors(['currency' => 'Select a currency before filtering by price.']);
        }
        $input = array_replace(['city' => 'amman', 'check_in' => today()->addDay()->toDateString(),
            'check_out' => today()->addDays(3)->toDateString(), 'adults' => 2, 'q' => '', 'source' => '', 'stars' => '',
            'currency' => '', 'min_price' => '', 'max_price' => '', 'board' => '', 'sort' => 'price'], array_filter($input, fn ($v) => $v !== null));
        $nights = (int) Carbon::parse($input['check_in'])->diffInDays(Carbon::parse($input['check_out']));
        abort_unless($nights >= 1 && $nights <= 30, 422, 'Please choose a stay of 1 to 30 nights.');
        $warning = null;
        $local = $searched ? Content::approved(Hotel::query())->with(['governorate', 'rooms'])
            ->when(! empty($input['hotel_id']), fn ($q) => $q->whereKey($input['hotel_id']))
            ->whereHas('governorate', fn ($q) => $q->where('is_active', true)->where('slug', $input['city']))
            ->get()->map(fn (Hotel $h) => $this->localCard($h, $input, $nights, $searched))->filter(fn ($h) => count($h['rates']) > 0)->values()->all() : [];
        $external = [];
        if ($searched && $input['source'] !== 'local') {
            try {
                $external = collect($hotelbeds->availability($input))->map(fn ($h) => $hotelbeds->normalize($h, $input))
                    ->filter()->unique('id')->values()->all();
            } catch (HttpExceptionInterface $e) {
                $warning = 'Hotelbeds test search is currently unavailable. Local listings remain available.';
            }
        }
        // Prefer the local bookable listing for a linked Hotelbeds ID or exact normalized name in this destination.
        $keys = collect($local)->filter(fn ($h) => count($h['rates']) > 0);
        if ($input['source'] === '') {
            $external = array_values(array_filter($external, fn ($h) => ! $keys->contains(fn ($l) => ($l['linked_id'] && (string) $l['linked_id'] === (string) $h['id'])
                || $this->nameKey($l['name']) === $this->nameKey($h['name']))));
            $externalNames = collect($external)->map(fn ($h) => $this->nameKey($h['name']));
            $local = array_values(array_filter($local, fn ($h) => count($h['rates']) > 0 || ! $externalNames->contains($this->nameKey($h['name']))));
        }
        $all = collect(array_merge($local, $external))->filter(function ($h) use ($input) {
            return (! $input['source'] || $h['source'] === $input['source'])
                && (! $input['q'] || Str::contains(Str::lower($h['name']), Str::lower($input['q'])))
                && (! $input['stars'] || $h['stars'] == (int) $input['stars'])
                && (! $input['currency'] || $h['currency'] === $input['currency']);
        })->map(function ($h) use ($input) {
            if ($input['board'] || ($input['currency'] && ($input['min_price'] !== '' || $input['max_price'] !== ''))) {
                $h['rates'] = array_values(array_filter($h['rates'], function ($r) use ($input) {
                    if ($input['board'] === 'room_only' && strtoupper($r['board']) !== 'ROOM ONLY') {
                        return false;
                    }
                    if ($input['board'] === 'breakfast' && ! str_contains(strtoupper($r['board']), 'BREAKFAST')) {
                        return false;
                    }
                    if ($input['currency'] && $input['min_price'] !== '' && (float) $r['amount'] < (float) $input['min_price']) {
                        return false;
                    }
                    if ($input['currency'] && $input['max_price'] !== '' && (float) $r['amount'] > (float) $input['max_price']) {
                        return false;
                    }

                    return true;
                }));
                $h['amount'] = $h['rates'][0]['amount'] ?? null;
            }

            return $h;
        })->filter(function ($h) use ($input) {
            if ($input['board'] && ! $h['rates']) {
                return false;
            }
            // A budget is meaningful only in a single selected currency.
            if ($input['currency'] && ($input['min_price'] !== '' || $input['max_price'] !== '')) {
                if ($h['amount'] === null) {
                    return false;
                }
                if ($input['min_price'] !== '' && (float) $h['amount'] < (float) $input['min_price']) {
                    return false;
                }
                if ($input['max_price'] !== '' && (float) $h['amount'] > (float) $input['max_price']) {
                    return false;
                }
            }

            return true;
        })->sort(function ($a, $b) use ($input) {
            if ($input['sort'] === 'stars') {
                return ($b['stars'] ?? 0) <=> ($a['stars'] ?? 0);
            }
            if ($input['sort'] === 'name') {
                return strcasecmp($a['name'], $b['name']);
            }
            if ($a['amount'] === null || $b['amount'] === null) {
                return ($a['amount'] === null) <=> ($b['amount'] === null);
            }

            return strcmp($a['currency'], $b['currency']) ?: (($input['sort'] === 'price_desc' ? -1 : 1) * ((float) $a['amount'] <=> (float) $b['amount']));
        })->values();
        $page = min(max(1, (int) ($input['page'] ?? 1)), max(1, (int) ceil($all->count() / 5)));
        $cards = $all->forPage($page, 5)->map(function ($h) use ($request, $input, $nights, $searched, $hotelbeds) {
            if ($h['source'] === 'external') {
                try {
                    $h = $this->enrich($h, $hotelbeds);
                } catch (HttpExceptionInterface $e) { /* Availability remains usable. */
                }
            }
            $token = (string) Str::uuid();
            Cache::put('hotel-offer:'.$token, ['session' => $request->session()->getId(), 'hotel' => $h, 'stay' => $input, 'nights' => $nights, 'searched' => $searched], now()->addMinutes(15));
            $h['token'] = $token;
            unset($h['rates']);

            return $h;
        })->values();
        $items = new LengthAwarePaginator($cards, $all->count(), 5, $page, ['path' => $request->url(), 'query' => $request->except('page')]);

        return view('public.pages.hotels', compact('cities', 'input', 'items', 'searched', 'nights', 'warning'));
    }

    public function details(Request $request, string $token)
    {
        $offer = $this->offer($request, $token);

        return view('public.pages.hotel-details', ['offer' => $offer, 'token' => $token]);
    }

    public function offer(Request $request, string $token): array
    {
        $offer = Cache::get('hotel-offer:'.$token);
        abort_unless(is_array($offer) && hash_equals($offer['session'], $request->session()->getId()), 410, 'This hotel offer expired. Return to hotel search.');

        return $offer;
    }

    private function nameKey(string $name): string
    {
        return preg_replace('/[^a-z0-9]+/', '', Str::lower(Str::ascii($name)));
    }

    private function enrich(array $h, HotelbedsService $hotelbeds): array
    {
        $c = $hotelbeds->content($h['id']);
        $h['description'] = (string) data_get($c, 'description.content', '');
        $h['address'] = trim((string) data_get($c, 'address.content', '').' '.(string) data_get($c, 'city.content', ''));
        $h['images'] = $hotelbeds->images($c);
        // Facility codes are not human-readable; show labels only if provided.
        $h['facilities'] = $hotelbeds->facilities($c);

        return $h;
    }

    private function localCard(Hotel $h, array $input, int $nights, bool $searched): array
    {
        $rates = [];
        if ($searched) {
            foreach ($h->rooms as $r) {
                if (! $r->is_active || $r->max_adults < (int) $input['adults']) {
                    continue;
                }

                $available = $r->available($input['check_in'], $input['check_out']);

                if ($available <= 0) {
                    continue;
                }

                $rates[] = ['key' => (string) $r->id, 'room' => $r->name, 'board' => $r->board, 'type' => 'LOCAL', 'class' => 'NOR',
                    'amount' => number_format((float) $r->nightly_price * $nights, 3, '.', ''), 'currency' => $r->currency,
                    'available' => $available, 'policies' => [], 'offers' => []];
            }
        }
        // A single local currency per hotel is enforced by owner management.
        $rates = collect($rates)->sortBy(fn ($r) => (float) $r['amount'])->values()->all();

        return ['source' => 'local', 'id' => $h->id, 'linked_id' => $h->external_provider === 'hotelbeds' ? $h->external_id : null,
            'name' => Content::text($h->name), 'stars' => $h->stars, 'category' => $h->stars ? $h->stars.' stars' : 'Hotel',
            'city' => $input['city'], 'location' => Content::text($h->governorate?->name), 'description' => Content::text($h->description),
            'address' => Content::text($h->address), 'images' => collect($h->images ?? [])->map(fn ($p) => Content::image([$p]))->unique()->values()->all(),
            'latitude' => $h->latitude, 'longitude' => $h->longitude, 'rates' => $rates, 'amount' => $rates[0]['amount'] ?? null, 'currency' => $rates[0]['currency'] ?? null];
    }
}
