<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Favorite;
use App\Models\Hotel;
use App\Models\Place;
use App\Models\Restaurant;
use App\Models\Review;
use App\Services\BookingInvoice;
use App\Services\HotelbedsService;
use App\Services\StripeTestCheckout;
use App\Support\BookingPolicy;
use App\Support\PublicContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UnifiedBookingController extends Controller
{
    private function own(Request $r, Booking $b): void
    {
        abort_unless($b->user_id == $r->user()->id, 404);
    }

    public function index(Request $r)
    {
        $d = $r->validate(['type' => 'nullable|in:hotel,restaurant,flight,tour_guide,tourism_program', 'status' => 'nullable|in:pending,confirmed,completed,cancelled,failed']);
        $q = $r->user()->bookings();
        $counts = (clone $q)->reorder()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        if (! empty($d['type'])) {
            $q->where('booking_type', $d['type']);
        }
        if (! empty($d['status'])) {
            $q->where('status', $d['status']);
        }
        $bookings = $q->with('payments')->latest()->paginate(15)->withQueryString();

        return view('public.pages.unified-bookings', compact('bookings', 'counts', 'd'));
    }

    public function show(Request $r, Booking $booking)
    {
        $this->own($r, $booking);

        return view('public.pages.unified-booking', ['b' => $booking->load(['payments', 'review'])]);
    }

    public function invoice(Request $r, Booking $booking)
    {
        $this->own($r, $booking);
        abort_unless(BookingInvoice::eligible($booking), 404);

        return response(BookingInvoice::render($booking), 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="Visit-Jordan-Invoice-'.$booking->id.'.pdf"', 'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function cancel(Request $r, Booking $booking, StripeTestCheckout $stripe, HotelbedsService $hotelbeds)
    {
        $this->own($r, $booking);
        $r->validate(['accept' => 'accepted']);
        abort_unless(BookingPolicy::canCancel($booking), 409, __('Full refund requires at least 48 hours before departure.'));
        if ($booking->booking_type === 'restaurant' && ($booking->booking_details['restaurant_checkout'] ?? false) === true) {
            return app(RestaurantBookingController::class)->cancel($r, $booking, $stripe);
        }
        if ($booking->booking_type === 'hotel') {
            return app(HotelBookingController::class)->preview($r, $booking, $hotelbeds, $stripe);
        }
        if ($booking->booking_type === 'tourism_program' && $booking->program_departure_id) {
            return app(ProgramBookingController::class)->cancel($r, $booking, $stripe);
        }
        if ($booking->booking_type === 'tour_guide' && $booking->guide_request_status !== null) {
            return app(GuideBookingController::class)->cancel($r, $booking, $stripe);
        }
        if ($booking->booking_type === 'flight' && $booking->local_flight_id) {
            return app(LocalFlightController::class)->cancel($r, $booking, $stripe);
        }
        if ($booking->booking_type === 'flight' && $booking->external_provider === 'duffel_test_simulation') {
            return app(FlightCheckoutController::class)->refundBooking($r, $booking, $stripe);
        }
        abort(409, __('This booking requires manual support.'));
    }

    public function favorites(Request $r)
    {
        $favorites = $r->user()->favorites()->latest()->paginate(15);

        return view('public.pages.unified-favorites', compact('favorites'));
    }

    public function favorite(Request $r, string $kind, int $id)
    {
        $class = match ($kind) {
            'place' => Place::class,'hotel' => Hotel::class,'restaurant' => Restaurant::class,default => abort(404)
        };
        $keys = ['user_id' => $r->user()->id, 'target_type' => $kind, 'target_id' => (string) $id, 'source' => 'local'];
        if ($r->boolean('remove')) {
            Favorite::where($keys)->delete();
        } else {
            $q = $kind === 'place' ? PublicContent::places() : PublicContent::approved($class::query())->whereHas('governorate', fn ($q) => $q->where('is_active', true));
            $m = $q->findOrFail($id);
            Favorite::firstOrCreate($keys, ['target_snapshot' => ['name' => PublicContent::text($m->name)]]);
        }

        return back();
    }

    public function removeFavorite(Request $r, Favorite $favorite)
    {
        abort_unless($favorite->user_id == $r->user()->id, 404);
        $favorite->delete();

        return back();
    }

    public function review(Request $r, Booking $booking)
    {
        $this->own($r, $booking);
        $d = $r->validate(['rating' => 'required|integer|min:1|max:5', 'comment' => 'nullable|string|max:2000']);
        DB::transaction(function () use ($booking, $d) {
            $b = Booking::lockForUpdate()->findOrFail($booking->id);
            abort_unless($b->status === 'completed' && BookingInvoice::eligible($b) && ! $b->review()->exists(), 409);
            Review::create($d + ['booking_id' => $b->id, 'is_active' => true]);
        });

        return back()->with('status',__('Review submitted.'));
    }
}
