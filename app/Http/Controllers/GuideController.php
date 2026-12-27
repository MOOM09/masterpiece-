<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Favorite;
use App\Models\Governorate;
use App\Models\Owner;
use App\Models\Place;
use App\Models\Review;
use App\Models\TourGuide;
use App\Models\User;
use App\Support\GuideCatalog as Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class GuideController extends Controller
{
    public function index(Request $r)
    {
        $d = $r->validate(['q' => 'nullable|string|max:100', 'language' => ['nullable', Rule::in(Catalog::LANGUAGES)],
            'governorate' => 'nullable|integer|exists:governorates,id', 'max_price' => 'nullable|numeric|min:0',
            'unit' => 'nullable|in:hour,day', 'guests' => 'nullable|integer|min:1|max:30',
            'specialty' => ['nullable', Rule::in(Catalog::SPECIALTIES)], 'sort' => 'nullable|in:price,experience']);
        $q = Catalog::published();
        $column = 'daily_price';
        if (! empty($d['q'])) {
            $q->where(fn ($s) => $s->where('first_name', 'like', '%'.$d['q'].'%')->orWhere('last_name', 'like', '%'.$d['q'].'%'));
        }
        if (! empty($d['language'])) {
            $q->whereJsonContains('languages', $d['language']);
        }
        if (! empty($d['governorate'])) {
            $q->whereJsonContains('governorate_ids', (int) $d['governorate']);
        }
        if (! empty($d['specialty'])) {
            $q->whereJsonContains('specialties', $d['specialty']);
        }
        if (isset($d['max_price'])) {
            $q->where($column, '<=', $d['max_price']);
        }
        if (! empty($d['guests'])) {
            $q->where('max_guests', '>=', $d['guests']);
        }
        if (($d['sort'] ?? '') === 'experience') {
            $q->orderByDesc('years_of_experience');
        } else {
            $q->orderBy($column);
        }
        $guides = $q->orderBy('id')->paginate(5)->withQueryString();
        $governorates = Governorate::where('is_active', true)->orderBy('id')->get();

        return view('public.pages.guide-list', compact('guides', 'governorates', 'd', 'column'));
    }

    public function show(Request $r)
    {
        $guide = null;
        $reviews = null;
        $favorite = false;
        $governorates = collect();
        if ($r->filled('id')) {
            $r->validate(['id' => 'required|integer']);
            $guide = Catalog::published()->findOrFail($r->integer('id'));
            $governorates = Governorate::where('is_active', true)->whereIn('id', $guide->governorate_ids ?? [])->get();
            $reviews = Review::where('is_active', true)->whereHas('booking', fn ($q) => $q->where('tour_guide_id', $guide->id)->where('status', 'completed'))->latest()->paginate(10)->withQueryString();
            $favorite = $r->user()?->favorites()->where('target_type', 'tour_guide')->where('source', 'local')->where('target_id', (string) $guide->id)->exists() ?? false;
        }

        return view('public.pages.guide-detail', compact('guide', 'reviews', 'favorite', 'governorates'));
    }

    public function dashboard(Request $r)
    {
        if ($r->user()->isOwner()) {
            abort_unless($r->user()->owner?->tourGuides()->exists(), 403);
        }
        $guides = TourGuide::whereHas('owner', fn ($q) => $q->where('user_id', $r->user()->id))->with('places')->get();
        $guide = $guides->first();
        $governorates = Governorate::where('is_active', true)->orderBy('id')->get();
        $places = Place::where('is_active', true)->whereHas('governorate', fn ($q) => $q->where('is_active', true))->get();
        $bookings = Booking::whereIn('tour_guide_id', $guides->pluck('id'))->whereNotNull('guide_request_status')->latest()->paginate(15)->withQueryString();
        $reviews = Review::where('is_active', true)->whereHas('booking', fn ($q) => $q->whereIn('tour_guide_id', $guides->pluck('id'))->where('status', 'completed'))->latest()->paginate(10, ['*'], 'reviews_page')->withQueryString();
        $schedule = Booking::whereIn('tour_guide_id', $guides->pluck('id'))->where('guide_request_status', 'approved')
            ->whereIn('status', ['pending', 'confirmed'])->where('ends_at', '>', now())->orderBy('starts_at')->limit(100)->get()
            ->groupBy(fn ($b) => $b->starts_at->copy()->timezone('Asia/Amman')->format('D, d M Y'));

        return view('public.pages.guide-dashboard', compact('guide', 'governorates', 'places', 'bookings', 'schedule', 'reviews'));
    }

    public function apply(Request $r)
    {
        $d = $r->validate(['bio' => 'required|string|max:5000', 'qualification' => 'required|string|max:1000',
            'license_number' => 'required|string|max:255', 'license' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'years' => 'required|integer|min:0|max:70', 'languages' => 'required|array|min:1|max:10', 'languages.*' => ['distinct', Rule::in(Catalog::LANGUAGES)],
            'specialties' => 'required|array|min:1|max:7', 'specialties.*' => ['distinct', Rule::in(Catalog::SPECIALTIES)],
            'governorate_ids' => 'required|array|min:1|max:12', 'governorate_ids.*' => 'integer|distinct|exists:governorates,id',
            'place_ids' => 'nullable|array|max:100', 'place_ids.*' => 'integer|distinct|exists:places,id',
            'daily_price' => 'required|numeric|min:1|max:5000|decimal:0,2',
            'max_guests' => 'required|integer|min:1|max:30', 'photo' => 'nullable|url:http,https|max:2048', 'photo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', 'is_active' => 'required|boolean']);
        $ids = array_map('intval', $d['governorate_ids']);
        abort_unless(Governorate::whereIn('id', $ids)->where('is_active', true)->count() === count($ids), 422);
        $places = $d['place_ids'] ?? [];
        abort_unless(Place::whereIn('id', $places)->whereIn('governorate_id', $ids)->where('is_active', true)->count() === count($places), 422, 'Places must belong to selected governorates.');
        $path = $r->file('license')?->store('guide-licenses', 'guide_licenses');
        if ($r->hasFile('license')) {
            abort_unless(is_string($path), 503, 'License upload failed.');
        }
        $old = null;
        $photoPath = null;
        try {
            if ($r->hasFile('photo_file')) {
                $photoPath = $r->file('photo_file')->store('guide-photos', 'public');
                abort_unless(is_string($photoPath), 503);
                $d['photo'] = 'storage/'.$photoPath;
            }
            DB::transaction(function () use ($r, $d, $ids, $places, $path, &$old) {
                $u = User::lockForUpdate()->findOrFail($r->user()->id);
                $owner = $u->owner()->first();
                if (! $owner) {
                    $owner = new Owner(['user_id' => $u->id, 'business_name' => $u->name]);
                    $owner->save();
                }
                $g = TourGuide::where('owner_id', $owner->id)->lockForUpdate()->first() ?? new TourGuide;
                abort_if($g->demo_key, 403, 'Demo profiles cannot be edited by travelers.');
                abort_if($g->exists && $g->bookings()->whereIn('status', ['pending', 'confirmed'])->where('ends_at', '>', now())->exists(), 409, 'Resolve active requests before editing.');
                abort_unless($path || $g->license_path, 422, 'Upload your professional license.');
                abort_unless($u->isFullyVerified() && filled($u->email) && filled($u->phone), 422, 'Verified email and phone are required.');
                abort_unless(filled($d['photo'] ?? null) || ! empty($g->images), 422, 'A profile photo is required.');
                $old = $path ? $g->license_path : null;
                $g->forceFill(['owner_id' => $owner->id, 'first_name' => $u->first_name, 'last_name' => $u->last_name,
                    'bio' => array_replace($g->bio ?? [], ['en' => $d['bio']]), 'qualification' => ['en' => $d['qualification']],
                    'license_number' => $d['license_number'], 'license_path' => $path ?? $g->license_path, 'license_reviewed_at' => null,
                    'years_of_experience' => $d['years'], 'languages' => $d['languages'], 'specialties' => $d['specialties'], 'governorate_ids' => $ids,
                    'hourly_price' => $g->hourly_price ?? $d['daily_price'], 'daily_price' => $d['daily_price'], 'price' => $d['daily_price'], 'price_unit' => 'day',
                    'max_guests' => $d['max_guests'], 'images' => filled($d['photo'] ?? null) ? [$d['photo']] : ($g->images ?? []),
                    'approval_status' => 'pending', 'is_active' => $d['is_active']])->save();
                $g->places()->sync($places);
                $u->forceFill(['role' => 'owner'])->save();
            });
        } catch (\Throwable $e) {
            if ($path) {
                Storage::disk('guide_licenses')->delete($path);
            }
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            throw $e;
        }
        if ($old) {
            Storage::disk('guide_licenses')->delete($old);
        }

        return redirect()->route('guides.dashboard', ['tab' => 'settings'])->with('status', 'Application submitted for license review.');
    }

    public function admin(Request $r)
    {
        $guides = TourGuide::whereNotNull('hourly_price')->with('owner.user')->latest()->paginate(15);
        $bookings = Booking::whereNotNull('guide_request_status')->whereHas('tourGuide', fn ($q) => $q->whereNotNull('demo_key'))->latest()->limit(50)->get();

        return view('public.pages.guide-admin', compact('guides', 'bookings'));
    }

    public function license(TourGuide $guide)
    {
        abort_unless($guide->license_path && Storage::disk('guide_licenses')->exists($guide->license_path), 404);

        return Storage::disk('guide_licenses')->download($guide->license_path, null, ['X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store']);
    }

    public function approve(Request $r, TourGuide $guide)
    {
        $d = $r->validate(['decision' => 'required|in:approved,rejected']);
        DB::transaction(function () use ($guide, $d) {
            $g = TourGuide::lockForUpdate()->findOrFail($guide->id);
            abort_unless($g->hourly_price !== null && ! $g->demo_key && $g->license_path && Storage::disk('guide_licenses')->exists($g->license_path), 422);
            if ($d['decision'] === 'approved') {
                abort_unless($g->owner?->user?->is_active && $g->owner->user->isFullyVerified() && $g->owner->user->isOwner(), 409);
                $g->owner->forceFill(['approval_status' => 'approved', 'reviewed_by' => auth()->id(), 'reviewed_at' => now(), 'rejection_reason' => null])->save();
            }
            $g->forceFill(['approval_status' => $d['decision'], 'license_reviewed_at' => $d['decision'] === 'approved' ? now() : null])->save();
        });

        return back()->with('status', 'Guide review saved.');
    }

    public function favorite(Request $r, TourGuide $guide)
    {
        $keys = ['user_id' => $r->user()->id, 'target_type' => 'tour_guide', 'target_id' => (string) $guide->id, 'source' => 'local'];
        if ($r->boolean('remove')) {
            Favorite::where($keys)->delete();
        } else {
            Catalog::published()->findOrFail($guide->id);
            Favorite::firstOrCreate($keys, ['target_snapshot' => ['name' => $guide->first_name.' '.$guide->last_name]]);
        }

        return back();
    }

    public function favorites(Request $r)
    {
        $ids = $r->user()->favorites()->where('target_type', 'tour_guide')->where('source', 'local')->pluck('target_id');
        $guides = Catalog::published()->whereIn('id', $ids)->paginate(10);

        return view('public.pages.guide-favorites', compact('guides'));
    }

    public function review(Request $r, Booking $booking)
    {
        abort_unless(Catalog::managed($booking) && $booking->user_id == $r->user()->id && $booking->status === 'completed', 404);
        $d = $r->validate(['rating' => 'required|integer|min:1|max:5', 'comment' => 'nullable|string|max:2000']);
        abort_if($booking->review()->exists(),409);
        Review::firstOrCreate(['booking_id' => $booking->id],$d + ['is_active' => true]);

        return back()->with('status','Review submitted.');
    }
}
