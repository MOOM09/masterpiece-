<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Company;
use App\Models\Governorate;
use App\Models\LocalFlight;
use App\Models\Payment;
use App\Models\Restaurant;
use App\Models\Review;
use App\Services\PartnerNotifications;
use App\Support\PartnerAccess as Access;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OwnerDashboardController extends Controller
{
    public function workspace(Request $r)
    {
        $owner = Access::owner($r);
        $key = $r->validate(['workspace' => 'required|string|max:80'])['workspace'];
        $options = \App\Support\OwnerWorkspace::options($owner);
        abort_unless(isset($options[$key]) || ($key === 'other' && ($owner->portalCapabilities()['companies'] || $owner->portalCapabilities()['guide'])), 403);
        $r->session()->put('owner_workspace.'.$owner->id, $key);

        return redirect()->route('owner.dashboard');
    }

    private function period(Request $r): array
    {
        $d = $r->validate(['period' => 'nullable|in:day,week,month', 'date' => 'nullable|date_format:Y-m-d']);
        $period = $d['period'] ?? 'month';
        $day = Carbon::parse($d['date'] ?? now('Asia/Amman')->toDateString(), 'Asia/Amman');
        $start = match ($period) {
            'day' => $day->startOfDay(),'week' => $day->startOfWeek(),default => $day->startOfMonth()
        };
        $end = match ($period) {
            'day' => $start->copy()->addDay(),'week' => $start->copy()->addWeek(),default => $start->copy()->addMonth()
        };

        return [$period, $start->copy()->setTimezone(config('app.timezone')), $end->setTimezone(config('app.timezone'))];
    }

    private function payments($owner, $start, $end)
    {
        return Payment::whereHas('booking', fn ($q) => $q->whereIn('id', Access::bookings($owner)->select('id')))
            ->whereIn('status', ['paid', 'refunded', 'partially_refunded'])->where('paid_at', '>=', $start)->where('paid_at', '<', $end)
            ->with('booking')->orderBy('id');
    }

    public function index(Request $r)
    {
        $owner = $r->user()->owner;
        $approved = $r->user()->isOwner() && $owner?->approval_status === 'approved';
        [$period,$start,$end] = $this->period($r);
        $totals = [];
        $financeRows = null;
        $financeSeries = [];
        $bookings = null;
        $activityReviews = null;
        $companies = collect();
        $restaurants = collect();
        $selectedRestaurant = null;
        $flights = collect();
        $counts = [];
        $analytics = [];
        $overview = [];
        $rating = null;
        $daily = [];
        $hotels = collect();
        $applications = $owner?->establishmentApplications()->with('governorate')->latest()->get() ?? collect();
        $applicationGovernorates = Governorate::where('is_active', true)->orderBy('slug')->get();
        $governorates = Governorate::where('is_active', true)->whereIn('slug', ['amman', 'maan', 'aqaba'])->get();
        if ($approved) {
            Access::owner($r);
            $capabilities = $owner->portalCapabilities();
            $options = \App\Support\OwnerWorkspace::options($owner);
            $other = $capabilities['companies'] || $capabilities['guide'];
            $selected = \App\Support\OwnerWorkspace::current($owner);
            if ($r->query('section') === 'workspace' && $options) {
                return view('public.partner.workspace', compact('options', 'other'));
            }
            if (!$selected && $options && !($other && $r->session()->get('owner_workspace.'.$owner->id) === 'other')) {
                if (count($options) === 1 && !$other) {
                    $r->session()->put('owner_workspace.'.$owner->id, array_key_first($options));
                    $selected = \App\Support\OwnerWorkspace::current($owner);
                } elseif (!in_array($r->query('section'), ['account', 'add', 'facilities'], true)) {
                    return view('public.partner.workspace', compact('options', 'other'));
                }
            }
            if ($selected) {
                $capabilities = array_replace($capabilities, ['hotels' => $selected['type'] === 'hotel', 'restaurants' => $selected['type'] === 'restaurant', 'companies' => false, 'flights' => false, 'programs' => false, 'guide' => false]);
            }
            $section = $r->query('section');
            if (is_string($section) && in_array($section, ['restaurants', 'companies', 'flights'], true)) {
                abort_unless($capabilities[$section], 403);
            }
            $q = Access::bookings($owner);
            $counts = ['Total' => (clone $q)->count(), 'Pending' => (clone $q)->where('status', 'pending')->count(), 'Confirmed' => (clone $q)->where('status', 'confirmed')->count(), 'Completed' => (clone $q)->where('status', 'completed')->count()];
            $hotels = $owner->hotels()->when($selected, fn ($q) => $q->whereKey($selected['type'] === 'hotel' ? $selected['id'] : 0))->get();
            for ($i = 13; $i >= 0; $i--) {
                $day = now('Asia/Amman')->startOfDay()->subDays($i);
                $daily[] = ['label' => $day->locale(app()->getLocale())->translatedFormat('d M'), 'count' => (clone $q)->where('created_at', '>=', $day->copy()->timezone(config('app.timezone')))->where('created_at', '<', $day->copy()->addDay()->timezone(config('app.timezone')))->count()];
            }
            if ($section === null || $section === 'overview') {
                $overview = app(\App\Services\AI\OwnerOverview::class)->build($owner, $r);
            }
            $analytics = app(\App\Services\AI\OwnerStatisticsService::class)->snapshot($owner);
            $rating = Review::where('is_active', true)->whereHas('booking', fn ($q) => $q->whereIn('id', Access::bookings($owner)->select('id'))->where('status', 'completed'))->avg('rating');
            $payments = $this->payments($owner, $start, $end)->lazyById(200);
            $totals = Access::money($payments);
            if ($section === 'finances') {
                $financeRows = $this->payments($owner, $start, $end)->reorder()->latest('paid_at')->orderByDesc('id')->paginate(15, ['*'], 'payment_page')->withQueryString();
                foreach ($this->payments($owner, $start, $end)->lazyById(200) as $payment) {
                    $date = $payment->paid_at->timezone('Asia/Amman')->toDateString();
                    $financeSeries[$payment->currency][$date] = ($financeSeries[$payment->currency][$date] ?? 0) + Access::money([$payment])[$payment->currency]['net'];
                }
            }
            if ($section === 'restaurants') {
                $restaurants = $owner->restaurants()->whereNull('external_provider')->when($selected, fn ($q) => $q->whereKey($selected['id']))->with('governorate')->get();
                $selectedRestaurant = $r->filled('restaurant')
                    ? $restaurants->firstWhere('id', $r->validate(['restaurant' => 'required|integer'])['restaurant']) ?? abort(404)
                    : $restaurants->first();
                $q->where('booking_type', 'restaurant')->where('restaurant_id', $selectedRestaurant?->id ?? 0);
            }
            $bookings = $q->with('payments')->latest()->paginate(15)->withQueryString();
            if ($section === 'restaurants' && $selectedRestaurant) {
                $activityReviews = Review::where('is_active', true)->whereHas('booking', fn ($q) => $q->whereIn('id', Access::bookings($owner)->select('id'))->where('booking_type', 'restaurant')->where('restaurant_id', $selectedRestaurant->id)->where('status', 'completed'))->latest()->paginate(10, ['*'], 'review_page')->withQueryString();
            }
            $companies = $selected ? collect() : $owner->companies()->get();
            if ($section !== 'restaurants') {
                $restaurants = $owner->restaurants()->when($selected, fn ($q) => $q->whereKey($selected['type'] === 'restaurant' ? $selected['id'] : 0))->with('governorate')->get();
            }
            $flightQuery = LocalFlight::whereIn('company_id', $companies->where('type', 'airline')->pluck('id'))->with('company');
            if ($section === 'flights') {
                $filters = $r->validate(['flight_search' => 'nullable|string|max:30', 'flight_status' => 'nullable|in:upcoming,past,closed']);
                if (! empty($filters['flight_search'])) {
                    $term = '%'.$filters['flight_search'].'%';
                    $flightQuery->where(fn ($q) => $q->where('flight_number', 'like', $term)->orWhere('origin', 'like', $term)->orWhere('destination', 'like', $term));
                }
                match ($filters['flight_status'] ?? '') {
                    'upcoming' => $flightQuery->where('starts_at', '>=', now())->where('is_active', true),
                    'past' => $flightQuery->where('starts_at', '<', now()),
                    'closed' => $flightQuery->where('is_active', false),
                    default => null,
                };
            }
            $flights = $flightQuery->latest('starts_at')->paginate(10, ['*'], 'flight_page')->withQueryString();
        }

        return view('public.pages.owner-dashboard', compact('owner', 'approved', 'period', 'start', 'end', 'totals', 'bookings', 'activityReviews', 'companies', 'restaurants', 'selectedRestaurant', 'flights', 'counts', 'governorates', 'analytics', 'rating', 'hotels', 'daily', 'applications', 'applicationGovernorates', 'overview', 'financeRows', 'financeSeries'));
    }

    public function report(Request $r)
    {
        $owner = Access::owner($r);
        [$period,$start,$end] = $this->period($r);

        $totals = Access::money($this->payments($owner, $start, $end)->lazyById(200));
        $rows = $this->payments($owner, $start, $end)->lazyById(200);

        $html = view('public.partner.finance-print', compact('owner', 'start', 'end', 'totals', 'rows'))->render();
        $pdf = new \Mpdf\Mpdf(['format' => 'A4-L', 'tempDir' => storage_path('app/mpdf'), 'autoScriptToLang' => true, 'autoLangToFont' => true]);
        $pdf->WriteHTML($html);

        return response($pdf->Output('', 'S'), 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="visit-jordan-earnings.pdf"', 'Cache-Control' => 'private, no-store']);
    }

    public function complete(Request $r, Booking $booking)
    {
        $owner = Access::owner($r);
        DB::transaction(function () use ($owner, $booking) {
            $b = Access::bookings($owner)->lockForUpdate()->findOrFail($booking->id);
            abort_unless($b->status === 'confirmed' && $b->ends_at && $b->ends_at->lte(now()) && empty($b->booking_details['refund_state'])
                && ! in_array($b->booking_details['provider_state'] ?? '', ['cancelling', 'cancelled', 'review_required'], true)
                && $b->payments()->where('status', 'paid')->exists(), 409, 'Only paid, ended, confirmed bookings may be completed.');
            $b->forceFill(['status' => 'completed'])->save();
        });

        return back()->with('status', 'Booking completed.');
    }

    public function reply(Request $r, Review $review)
    {
        $owner = Access::owner($r);
        $d = $r->validate(['reply' => 'required|string|max:2000']);
        DB::transaction(function () use ($owner, $review, $d) {
            $v = Review::whereHas('booking', fn ($q) => $q->whereIn('id', Access::bookings($owner)->select('id'))->where('status', 'completed'))->where('is_active', true)->lockForUpdate()->findOrFail($review->id);
            abort_if($v->owner_reply !== null, 409, 'A public reply already exists.');
            $v->forceFill(['owner_reply' => $d['reply'], 'owner_replied_at' => now()])->save();
            PartnerNotifications::add($v->booking->user_id, 'review-reply-'.$v->id, 'Your review for booking #'.$v->booking_id.' received a partner response.');
        });

        return back()->with('status', 'Public reply published.');
    }

    public function company(Request $r, ?Company $company = null)
    {
        $owner = Access::owner($r);
        abort_if(! $company?->exists && $owner->establishmentApplications()->exists(), 403);
        if ($company?->exists) {
            abort_unless($company->owner_id == $owner->id, 404);
            abort_if($company->approval_status === 'rejected', 409);
        }
        $d = $r->validate(['name' => 'required|string|max:255', 'type' => 'required|in:tourism,airline,transportation',
            'description' => 'nullable|string|max:5000', 'phone' => 'nullable|string|max:16', 'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', 'email' => 'nullable|email|max:255', 'website_url' => 'nullable|url:http,https|max:500', 'is_active' => 'required|boolean']);
        $company ??= new Company;
        abort_if($company->exists && $company->type !== $d['type'], 422, 'Existing company type is fixed.');
        $images = $company->images ?? [];
        if ($r->hasFile('photo')) {
            $images = ['storage/'.$r->file('photo')->store('facility-photos', 'public')];
        }
        $company->forceFill(['owner_id' => $owner->id, 'name' => array_replace($company->name ?? [], ['en' => $d['name']]), 'type' => $d['type'],
            'description' => array_replace($company->description ?? [], ['en' => $d['description'] ?? '']), 'email' => $d['email'] ?? null, 'website_url' => $d['website_url'] ?? null,
            'phone' => $d['phone'] ?? $company->phone, 'images' => $images, 'is_active' => $d['is_active'], 'approval_status' => $company->exists ? $company->approval_status : 'approved'])->save();

        return back()->with('status', 'Company saved.');
    }

    public function restaurant(Request $r, ?Restaurant $restaurant = null)
    {
        $owner = Access::owner($r);
        abort_if(! $restaurant?->exists && $owner->establishmentApplications()->exists(), 403);
        if ($restaurant?->exists) {
            abort_unless($restaurant->owner_id == $owner->id, 404);
            if ($workspace = \App\Support\OwnerWorkspace::current($owner)) {
                abort_unless($workspace['type'] === 'restaurant' && (int) $workspace['id'] === (int) $restaurant->id, 404);
            }
            abort_if($restaurant->approval_status === 'rejected', 409);
            abort_if($restaurant->external_provider, 409, 'External directory records cannot be edited here.');
        }
        $d = $r->validate(['name' => 'required|string|max:255', 'description' => 'nullable|string|max:5000', 'address' => 'required|string|max:500',
            'cuisine_type' => 'nullable|string|max:100', 'governorate_id' => 'required|integer|exists:governorates,id', 'phone' => 'nullable|string|max:16',
            'email' => 'nullable|email|max:255', 'website_url' => 'nullable|url:http,https|max:500', 'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', 'image' => 'nullable|url:http,https|max:2048',
            'average_meal_price' => 'nullable|numeric|min:0|max:10000|decimal:0,2', 'is_active' => 'required|boolean']);
        abort_unless(Governorate::whereKey($d['governorate_id'])->where('is_active', true)->whereIn('slug', ['amman', 'maan', 'aqaba'])->exists(), 422);
        if ($r->hasFile('photo')) {
            $d['image'] = 'storage/'.$r->file('photo')->store('facility-photos', 'public');
        }
        $restaurant ??= new Restaurant;
        $translations = [];
        foreach (['name', 'description', 'address', 'cuisine_type'] as $k) {
            $translations[$k] = array_replace($restaurant->$k ?? [], ['en' => $d[$k] ?? '']);
        }
        $restaurant->forceFill($translations + ['owner_id' => $owner->id, 'governorate_id' => $d['governorate_id'], 'phone' => $d['phone'] ?? null, 'email' => $d['email'] ?? null,
            'website_url' => $d['website_url'] ?? null, 'images' => filled($d['image'] ?? null) ? [$d['image']] : ($restaurant->images ?? []),
            'average_meal_price' => $d['average_meal_price'] ?? null, 'is_active' => $d['is_active'], 'approval_status' => $restaurant->exists ? $restaurant->approval_status : 'pending'])->save();

        return back()->with('status', 'Restaurant listing saved.');
    }

    public function flight(Request $r, ?LocalFlight $flight = null)
    {
        $owner = Access::owner($r);
        $d = $r->validate(['company_id' => 'required|integer|exists:companies,id', 'flight_number' => 'required|string|regex:/^[A-Za-z0-9 -]+$/|max:20',
            'origin' => 'required|regex:/^[A-Z]{3}$/', 'destination' => 'required|regex:/^[A-Z]{3}$/|different:origin',
            'starts_at' => 'required|date_format:Y-m-d\TH:i', 'ends_at' => 'required|date_format:Y-m-d\TH:i',
            'capacity' => 'required|integer|min:1|max:1000', 'price_per_person' => 'required|numeric|min:1|max:10000|decimal:0,2', 'is_active' => 'required|boolean']);
        abort_unless(in_array($d['origin'], ['AMM', 'ADJ', 'AQJ'], true) || in_array($d['destination'], ['AMM', 'ADJ', 'AQJ'], true), 422, 'Flight must arrive in or depart from Jordan.');
        $start = Carbon::createFromFormat('Y-m-d\TH:i', $d['starts_at'], 'Asia/Amman')->setSecond(0)->setTimezone(config('app.timezone'));
        $end = Carbon::createFromFormat('Y-m-d\TH:i', $d['ends_at'], 'Asia/Amman')->setSecond(0)->setTimezone(config('app.timezone'));
        abort_unless($start->gt(now()->addHours(2)) && $end->gt($start) && $end->lte($start->copy()->addHours(24)), 422, 'Invalid flight times.');
        DB::transaction(function () use ($owner, $flight, $d, $start, $end) {
            $c = $owner->companies()->where('type', 'airline')->where('approval_status', 'approved')->where('is_active', true)->lockForUpdate()->findOrFail($d['company_id']);
            $f = $flight?->exists ? LocalFlight::lockForUpdate()->findOrFail($flight->id) : new LocalFlight;
            if ($f->exists) {
                abort_unless($f->company_id == $c->id, 404);
                abort_if($f->starts_at->isPast(), 409);
                $used = (int) Booking::where('local_flight_id', $f->id)->whereIn('status', ['pending', 'confirmed', 'completed'])->lockForUpdate()->get(['party_size'])->sum('party_size');
                abort_if($used > $d['capacity'], 409, 'Existing reservations exceed capacity.');
                abort_if($used > 0 && ($f->origin !== $d['origin'] || $f->destination !== $d['destination'] || $f->flight_number !== strtoupper($d['flight_number']) || ! $f->starts_at->equalTo($start) || ! $f->ends_at->equalTo($end)), 409, 'Cannot change itinerary after reservations.');
            }
            abort_if(LocalFlight::where('company_id', $c->id)->where('flight_number', strtoupper($d['flight_number']))->where('starts_at', $start)->when($f->exists,fn ($q) => $q->where('id','!=',$f->id))->exists(), 409, 'Duplicate flight.');
            $f->fill(['company_id' => $c->id, 'flight_number' => strtoupper($d['flight_number']), 'origin' => $d['origin'], 'destination' => $d['destination'],
                'starts_at' => $start, 'ends_at' => $end, 'capacity' => $d['capacity'], 'price_per_person' => $d['price_per_person'], 'is_active' => $d['is_active']])->save();
        });

        return back()->with('status','Local flight saved.');
    }
}
