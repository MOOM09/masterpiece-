<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Governorate;
use App\Models\Hotel;
use App\Models\HotelRoom;
use App\Models\Owner;
use App\Models\User;
use App\Services\HotelbedsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OwnerHotelController extends Controller
{
    public function index(Request $request)
    {
        $owner = $request->user()->owner;
        if ($request->user()->isOwner() && $owner?->approval_status === 'approved') {
            abort_unless($owner->portalCapabilities()['hotels'], 403);
        }
        $governorates = Governorate::where('is_active', true)->whereIn('slug', array_keys(HotelbedsService::LOCATIONS))->orderBy('slug')->get();
        $hotels = $owner && $owner->approval_status === 'approved' && $request->user()->isOwner()
            ? Hotel::where('owner_id', $owner->id)->with(['rooms', 'governorate'])->get() : collect();
        if ($owner && ($workspace = \App\Support\OwnerWorkspace::current($owner))) {
            abort_unless($workspace['type'] === 'hotel', 403);
            $hotels = $hotels->where('id', $workspace['id']);
        }
        $selectedHotel = $request->filled('hotel') ? $hotels->firstWhere('id', (int) $request->query('hotel')) : $hotels->first();
        abort_if($request->filled('hotel') && ! $selectedHotel, 404);
        $bookings = Booking::where('booking_type', 'hotel')->where('booking_source', 'local')
            ->whereIn('hotel_id', $selectedHotel ? [$selectedHotel->id] : [])->with('hotel')->latest()->paginate(15)->withQueryString();

        $activityReviews = \App\Models\Review::where('is_active', true)->whereHas('booking', fn ($q) => $q->where('partner_owner_id', $owner?->id ?? 0)->where('booking_source', 'local')->where('booking_type', 'hotel')->where('hotel_id', $selectedHotel?->id ?? 0)->where('status', 'completed'))->latest()->paginate(10, ['*'], 'review_page')->withQueryString();

        return view('public.pages.owner-hotels', compact('owner', 'hotels', 'governorates', 'bookings', 'selectedHotel', 'activityReviews'));
    }

    public function apply(Request $request)
    {
        $data = $request->validate(['business_name' => 'required|string|max:255']);
        DB::transaction(function () use ($request, $data) {
            $user = User::lockForUpdate()->findOrFail($request->user()->id);
            abort_unless(in_array($user->role, ['user', 'owner'], true), 403);
            $owner = Owner::where('user_id', $user->id)->lockForUpdate()->first();
            abort_if($owner && $owner->establishmentApplications()->exists(), 403);
            if ($owner && $owner->approval_status !== 'rejected') {
                return;
            }
            $owner ??= new Owner(['user_id' => $user->id]);
            $owner->forceFill(['business_name' => $data['business_name'], 'approval_status' => 'pending', 'rejection_reason' => null, 'reviewed_by' => null, 'reviewed_at' => null])->save();
            $user->forceFill(['role' => 'owner'])->save();
        });

        return back()->with('status', 'Application submitted for administrator approval.');
    }

    private function owner(Request $request): Owner
    {
        $owner = $request->user()->owner;
        abort_unless($request->user()->isOwner() && $owner?->approval_status === 'approved', 403);

        return $owner;
    }

    private function owned(Request $request, Hotel $hotel): Owner
    {
        $owner = $this->owner($request);
        abort_unless((int) $hotel->owner_id === (int) $owner->id, 404);
        if ($workspace = \App\Support\OwnerWorkspace::current($owner)) {
            abort_unless($workspace['type'] === 'hotel' && (int) $workspace['id'] === (int) $hotel->id, 404);
        }

        return $owner;
    }

    private function hotelData(Request $request): array
    {
        $d = $request->validate([
            'name' => 'required|string|max:255', 'description' => 'nullable|string|max:10000', 'address' => 'nullable|string|max:500',
            'governorate_id' => 'required|integer|exists:governorates,id', 'stars' => 'nullable|integer|min:1|max:5',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', 'image' => 'nullable|url:http,https|max:2048', 'website_url' => 'nullable|url:http,https|max:500',
            'is_active' => 'required|boolean',
        ]);
        abort_unless(Governorate::whereKey($d['governorate_id'])->where('is_active', true)
            ->whereIn('slug', array_keys(HotelbedsService::LOCATIONS))->exists(), 422, 'Unsupported destination.');

        if ($request->hasFile('photo')) {
            $d['image'] = 'storage/'.$request->file('photo')->store('facility-photos', 'public');
        }

        return ['name' => ['en' => $d['name']], 'description' => ['en' => $d['description'] ?? ''], 'address' => ['en' => $d['address'] ?? ''],
            'governorate_id' => $d['governorate_id'], 'stars' => $d['stars'] ?? null, 'images' => empty($d['image']) ? [] : [$d['image']],
            'website_url' => $d['website_url'] ?? null, 'is_active' => $d['is_active']];
    }

    public function store(Request $request)
    {
        $owner = $this->owner($request);
        abort_if($owner->establishmentApplications()->exists(), 403);
        $hotel = new Hotel($this->hotelData($request));
        $hotel->forceFill(['owner_id' => $owner->id, 'approval_status' => 'approved'])->save();

        return back()->with('status', 'Hotel published.');
    }

    public function update(Request $request, Hotel $hotel)
    {
        $this->owned($request, $hotel);
        $data = $this->hotelData($request);
        // Preserve existing translations while editing the English content.
        foreach (['name', 'description', 'address'] as $field) {
            $data[$field] = array_replace($hotel->$field ?? [], $data[$field]);
        }
        if (! $data['images'] && ! $request->filled('image')) {
            $data['images'] = $hotel->images;
        }
        abort_if($hotel->approval_status === 'rejected', 409, 'Contact admin before republishing a rejected listing.');
        $hotel->fill($data)->save();

        return back()->with('status', 'Hotel updated.');
    }

    private function roomData(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255', 'max_adults' => 'required|integer|min:1|max:4',
            'stock' => 'required|integer|min:1|max:500', 'nightly_price' => 'required|numeric|min:1|max:10000|decimal:0,2',
            'currency' => 'required|in:JOD,EUR,USD,GBP', 'board' => 'required|in:ROOM ONLY,BED AND BREAKFAST',
            'is_active' => 'required|boolean',
        ]);
    }

    public function storeRoom(Request $request, Hotel $hotel)
    {
        $this->owned($request, $hotel);
        $data = $this->roomData($request);
        DB::transaction(function () use ($hotel, $data) {
            Hotel::lockForUpdate()->findOrFail($hotel->id);
            abort_if($hotel->rooms()->where('currency', '!=', $data['currency'])->exists(), 422, 'All rooms at a local hotel must use the same currency.');
            $hotel->rooms()->create($data);
        });

        return back()->with('status', 'Room type added.');
    }

    public function updateRoom(Request $request, Hotel $hotel, HotelRoom $room)
    {
        $this->owned($request, $hotel);
        abort_unless((int) $room->hotel_id === (int) $hotel->id, 404);
        $data = $this->roomData($request);
        DB::transaction(function () use ($hotel, $room, $data) {
            Hotel::lockForUpdate()->findOrFail($hotel->id);
            $r = HotelRoom::lockForUpdate()->findOrFail($room->id);
            abort_if($hotel->rooms()->whereKeyNot($r->id)->where('currency', '!=', $data['currency'])->exists(), 422, 'All rooms at a local hotel must use the same currency.');
            $held = Booking::where('hotel_room_id', $r->id)->whereIn('status', ['pending', 'confirmed'])->where('ends_at', '>', now());
            // Conservative capacity check protects existing reservations when an owner changes stock.
            abort_if((clone $held)->count() > $data['stock'] || (clone $held)->where('party_size','>',$data['max_adults'])->exists(), 409, 'Existing reservations prevent this inventory change.');
            $r->update($data);
        });

        return back()->with('status','Room availability and price updated.');
    }
}
