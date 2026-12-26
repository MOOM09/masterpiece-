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
        return Payment::whereHas('booking', fn ($q) => $q->where('partner_owner_id', $owner->id)->where('booking_source', 'local'))
            ->whereIn('status', ['paid', 'refunded', 'partially_refunded'])->where('paid_at', '>=', $start)->where('paid_at', '<', $end)
            ->with('booking')->orderBy('id');
    }

    public function index(Request $r)
    {
        $owner = $r->user()->owner;
        $approved = $r->user()->isOwner() && $owner?->approval_status === 'approved';
        [$period,$start,$end] = $this->period($r);
        $totals = [];
        $bookings = null;
        $reviews = collect();
        $companies = collect();
        $restaurants = collect();
        $flights = collect();
        $counts = [];
        $governorates = Governorate::where('is_active', true)->whereIn('slug', ['amman', 'maan', 'aqaba'])->get();
        if ($approved) {
            Access::owner($r);
            $q = Access::bookings($owner);
            $counts = ['Total' => (clone $q)->count(), 'Pending' => (clone $q)->where('status', 'pending')->count(), 'Confirmed' => (clone $q)->where('status', 'confirmed')->count(), 'Completed' => (clone $q)->where('status', 'completed')->count()];
            $payments = $this->payments($owner, $start, $end)->lazyById(200);
            $totals = Access::money($payments);
            $bookings = $q->with('payments')->latest()->paginate(15)->withQueryString();
            $reviews = Review::where('is_active', true)->whereHas('booking', fn ($q) => $q->where('partner_owner_id', $owner->id)->where('status', 'completed'))->with('booking')->latest()->limit(50)->get();
            $companies = $owner->companies()->get();
            $restaurants = $owner->restaurants()->with('governorate')->get();
            $flights = LocalFlight::whereIn('company_id', $companies->where('type', 'airline')->pluck('id'))->with('company')->latest('starts_at')->paginate(10, ['*'], 'flight_page')->withQueryString();
        }

        return view('public.pages.owner-dashboard', compact('owner', 'approved', 'period', 'start', 'end', 'totals', 'bookings', 'reviews', 'companies', 'restaurants', 'flights', 'counts', 'governorates'));
    }

    public function report(Request $r)
    {
        $owner = Access::owner($r);
        [$period,$start,$end] = $this->period($r);

        return response()->streamDownload(function () use ($owner, $start, $end) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Booking ID', 'Type', 'Paid at (Jordan)', 'Currency', 'Gross', 'Refunded to date', 'Commission rate', 'Commission', 'Net'], ',', '"', '');
            $this->payments($owner, $start, $end)->chunkById(200, function ($rows) use ($out) {
                foreach ($rows as $p) {
                    $a = Access::money(collect([$p]))[$p->currency];
                    fputcsv($out, [$p->booking_id, $p->booking->booking_type, $p->paid_at?->timezone('Asia/Amman')->toDateTimeString(), $p->currency,
                        number_format($a['gross'] / 1000, 3, '.', ''), number_format($a['refunds'] / 1000, 3, '.', ''), ($p->booking->commission_bps / 100).'%',
                        number_format($a['commission'] / 1000, 3, '.', ''), number_format($a['net'] / 1000, 3, '.', '')], ',', '"', '');
                }
            });
            fclose($out);
        }, 'visit-jordan-'.$period.'-'.$start->copy()->timezone('Asia/Amman')->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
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
            $v = Review::whereHas('booking', fn ($q) => $q->where('partner_owner_id', $owner->id)->where('status', 'completed'))->where('is_active', true)->lockForUpdate()->findOrFail($review->id);
            abort_if($v->owner_reply !== null, 409, 'A public reply already exists.');
            $v->forceFill(['owner_reply' => $d['reply'], 'owner_replied_at' => now()])->save();
            PartnerNotifications::add($v->booking->user_id, 'review-reply-'.$v->id, 'Your review for booking #'.$v->booking_id.' received a partner response.');
        });

        return back()->with('status', 'Public reply published.');
    }

    public function company(Request $r, ?Company $company = null)
    {
        $owner = Access::owner($r);
        if ($company?->exists) {
            abort_unless($company->owner_id == $owner->id, 404);
            abort_if($company->approval_status === 'rejected', 409);
        }
        $d = $r->validate(['name' => 'required|string|max:255', 'type' => 'required|in:tourism,airline,transportation',
            'description' => 'nullable|string|max:5000', 'email' => 'nullable|email|max:255', 'website_url' => 'nullable|url:http,https|max:500', 'is_active' => 'required|boolean']);
        $company ??= new Company;
        abort_if($company->exists && $company->type !== $d['type'], 422, 'Existing company type is fixed.');
        $company->forceFill(['owner_id' => $owner->id, 'name' => array_replace($company->name ?? [], ['en' => $d['name']]), 'type' => $d['type'],
            'description' => array_replace($company->description ?? [], ['en' => $d['description'] ?? '']), 'email' => $d['email'] ?? null, 'website_url' => $d['website_url'] ?? null,
            'is_active' => $d['is_active'], 'approval_status' => 'approved'])->save();

        return back()->with('status', 'Company saved.');
    }

    public function restaurant(Request $r, ?Restaurant $restaurant = null)
    {
        $owner = Access::owner($r);
        if ($restaurant?->exists) {
            abort_unless($restaurant->owner_id == $owner->id, 404);
            abort_if($restaurant->approval_status === 'rejected', 409);
            abort_if($restaurant->external_provider, 409, 'External directory records cannot be edited here.');
        }
        $d = $r->validate(['name' => 'required|string|max:255', 'description' => 'nullable|string|max:5000', 'address' => 'required|string|max:500',
            'cuisine_type' => 'nullable|string|max:100', 'governorate_id' => 'required|integer|exists:governorates,id', 'phone' => 'nullable|string|max:16',
            'email' => 'nullable|email|max:255', 'website_url' => 'nullable|url:http,https|max:500', 'image' => 'nullable|url:http,https|max:2048',
            'average_meal_price' => 'nullable|numeric|min:0|max:10000|decimal:0,2', 'is_active' => 'required|boolean']);
        abort_unless(Governorate::whereKey($d['governorate_id'])->where('is_active', true)->whereIn('slug', ['amman', 'maan', 'aqaba'])->exists(), 422);
        $restaurant ??= new Restaurant;
        $translations = [];
        foreach (['name', 'description', 'address', 'cuisine_type'] as $k) {
            $translations[$k] = array_replace($restaurant->$k ?? [], ['en' => $d[$k] ?? '']);
        }
        $restaurant->forceFill($translations + ['owner_id' => $owner->id, 'governorate_id' => $d['governorate_id'], 'phone' => $d['phone'] ?? null, 'email' => $d['email'] ?? null,
            'website_url' => $d['website_url'] ?? null, 'images' => filled($d['image'] ?? null) ? [$d['image']] : ($restaurant->images ?? []),
            'average_meal_price' => $d['average_meal_price'] ?? null, 'is_active' => $d['is_active'], 'approval_status' => 'approved'])->save();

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
