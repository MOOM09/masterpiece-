<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Restaurant;
use App\Models\User;
use App\Services\StripeTestCheckout;
use App\Support\BookingPolicy;
use App\Support\PartnerAccess;
use App\Support\PublicContent;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RestaurantBookingController extends Controller
{
    public function settings(Request $r, Restaurant $restaurant)
    {
        $owner = PartnerAccess::owner($r);
        abort_unless($restaurant->owner_id == $owner->id && ! $restaurant->external_provider && ! $restaurant->external_id, 404);
        $d = $r->validate([
            'enabled' => 'required|boolean',
            'price' => 'required_if:enabled,1|nullable|numeric|min:1|max:10000|decimal:0,2',
            'capacity' => 'required_if:enabled,1|nullable|integer|min:1|max:500',
            'slots' => 'required_if:enabled,1|nullable|array|min:1|max:5',
            'slots.*' => ['distinct', Rule::in(Restaurant::RESERVATION_SLOTS)],
        ]);
        DB::transaction(function () use ($restaurant, $d) {
            $rest = Restaurant::lockForUpdate()->findOrFail($restaurant->id);
            abort_unless($rest->owner_id == $restaurant->owner_id && ! $rest->external_provider && ! $rest->external_id && $rest->approval_status !== 'rejected', 409);
            $rest->forceFill([
                'reservation_price' => $d['enabled'] ? $d['price'] : null,
                'reservation_capacity' => $d['enabled'] ? $d['capacity'] : null,
                'reservation_slots' => $d['enabled'] ? $d['slots'] : null,
            ])->save();
        });

        return back()->with('status', __('Reservation settings saved.'));
    }

    public function checkout(Request $r, Restaurant $restaurant, StripeTestCheckout $stripe)
    {
        $d = $r->validate([
            'date' => 'required|date_format:Y-m-d',
            'slot' => ['required', Rule::in(Restaurant::RESERVATION_SLOTS)],
            'party_size' => 'required|integer|min:1|max:12',
            'price' => 'required|numeric|min:1',
            'checkout_key' => 'required|uuid',
            'accept' => 'accepted',
        ]);
        $start = Carbon::createFromFormat('Y-m-d H:i', $d['date'].' '.$d['slot'], 'Asia/Amman')->setTimezone(config('app.timezone'));
        abort_unless($start->gt(now()->addHours(2)) && $start->lte(now()->addDays(90)), 422, __('Choose a reservation within the next 90 days, at least two hours ahead.'));
        $stripe->ensureConfigured();
        $b = DB::transaction(function () use ($r, $restaurant, $d, $start, $stripe) {
            User::lockForUpdate()->findOrFail($r->user()->id);
            $old = Booking::where('user_id', $r->user()->id)->where('booking_type', 'restaurant')
                ->where('booking_details->checkout_key', $d['checkout_key'])->first();
            if ($old) {
                abort_unless($old->restaurant_id == $restaurant->id && $old->party_size == $d['party_size']
                    && $old->starts_at->eq($start) && $old->status === 'pending', 409);

                return $old;
            }
            $rest = PublicContent::approved(Restaurant::query())->whereHas('governorate', fn ($q) => $q->where('is_active', true))
                ->lockForUpdate()->findOrFail($restaurant->id);
            abort_unless($rest->acceptsReservations() && in_array($d['slot'], $rest->reservation_slots, true), 409);
            abort_unless($stripe->minorUnits((string) $d['price'], 'JOD') === $stripe->minorUnits((string) $rest->reservation_price, 'JOD'), 409, __('Reservation price changed. Please reload.'));
            // Serialize seat allocation per restaurant, including overlapping earlier reservations.
            $end = $start->copy()->addHours(2);
            $used = Booking::where('restaurant_id', $rest->id)->whereIn('status', ['pending', 'confirmed', 'completed'])
                ->where('starts_at', '<', $end)->where('ends_at', '>', $start)->lockForUpdate()->get(['party_size'])->sum('party_size');
            abort_unless($used + $d['party_size'] <= $rest->reservation_capacity, 409, __('Not enough seats for this reservation.'));
            $total = number_format((float) $rest->reservation_price * $d['party_size'], 3, '.', '');
            $stripe->minorUnits($total, 'JOD');
            $b = new Booking;
            $b->forceFill([
                'user_id' => $r->user()->id, 'booking_type' => 'restaurant', 'booking_source' => 'local',
                'restaurant_id' => $rest->id, 'starts_at' => $start, 'ends_at' => $end,
                'party_size' => $d['party_size'], 'currency' => 'JOD', 'total_amount' => $total, 'status' => 'pending',
                'booking_details' => ['restaurant_checkout' => true, 'test_mode' => true, 'checkout_key' => $d['checkout_key'],
                    'restaurant_name' => PublicContent::text($rest->name), 'unit_price' => $rest->reservation_price],
            ])->save();

            return $b;
        });

        return $this->open($b, $stripe);
    }

    private function own(Request $r, Booking $b): void
    {
        abort_unless($b->user_id == $r->user()->id && $b->booking_type === 'restaurant' && $b->restaurant_id
            && ($b->booking_details['restaurant_checkout'] ?? false) === true, 404);
    }

    private function open(Booking $b, StripeTestCheckout $stripe)
    {
        $stripe->ensureConfigured();
        $p = $b->payments()->where('provider', 'stripe')->first();
        abort_unless($b->status === 'pending', 409);
        if ($p) {
            $s = $stripe->retrieve($p->provider_payment_id);
        } else {
            // Fixed expiry and idempotency key make concurrent setup/retries safe.
            $expires = $b->created_at->copy()->addHour()->timestamp;
            abort_if($expires < now()->addMinutes(31)->timestamp, 409, __('Checkout setup expired. Contact support if payment outcome is unknown.'));
            $s = $stripe->create([
                'mode' => 'payment', 'payment_method_types' => ['card'], 'expires_at' => $expires,
                'client_reference_id' => (string) $b->id, 'customer_email' => $b->user->email,
                'metadata' => ['booking_id' => (string) $b->id, 'visit_jordan_restaurant_test' => '1'],
                'line_items' => [['price_data' => ['currency' => 'jod', 'unit_amount' => $stripe->minorUnits((string) $b->total_amount, 'JOD'),
                    'product_data' => ['name' => 'Visit Jordan — '.$b->booking_details['restaurant_name']]], 'quantity' => 1]],
                'success_url' => route('restaurants.success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('bookings.show', $b->id),
            ], 'vj-restaurant-'.$b->id.'-'.$b->booking_details['checkout_key']);
            abort_unless(is_string($s['id'] ?? null) && str_starts_with($s['id'], 'cs_test_'), 502);
            DB::transaction(function () use ($b, $s) {
                $b = Booking::lockForUpdate()->findOrFail($b->id);
                $p = $b->payments()->where('provider', 'stripe')->first();
                if ($p) {
                    abort_unless($p->provider_payment_id === $s['id'], 409);

                    return;
                }
                (new Payment)->forceFill(['booking_id' => $b->id, 'provider' => 'stripe', 'provider_payment_id' => $s['id'],
                    'amount' => $b->total_amount, 'currency' => 'JOD', 'status' => 'pending'])->save();
            });
        }
        if (($s['status'] ?? '') !== 'open') {
            $this->reconcile($b->id, $s, $stripe);

            return redirect()->route('bookings.show', $b->id);
        }
        abort_unless(is_string($s['url'] ?? null) && str_starts_with($s['url'], 'https://checkout.stripe.com/'), 502);

        return redirect()->away($s['url']);
    }

    public function resume(Request $r, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->own($r, $booking);

        return $this->open($booking, $stripe);
    }

    public function success(Request $r, StripeTestCheckout $stripe)
    {
        $s = $stripe->retrieve((string) $r->query('session_id', ''));
        $b = Booking::findOrFail(data_get($s, 'metadata.booking_id', 0));
        $this->own($r, $b);
        $this->reconcile($b->id, $s, $stripe);

        return redirect()->route('bookings.show', $b->id);
    }

    public function reconcile(int $id, array $s, StripeTestCheckout $stripe): void
    {
        DB::transaction(function () use ($id, $s, $stripe) {
            $b = Booking::lockForUpdate()->findOrFail($id);
            abort_unless($b->booking_type === 'restaurant' && ($b->booking_details['restaurant_checkout'] ?? false) === true
                && data_get($s, 'metadata.visit_jordan_restaurant_test') === '1' && (string) data_get($s, 'metadata.booking_id') === (string) $id
                && (string) ($s['client_reference_id'] ?? '') === (string) $id && ($s['mode'] ?? '') === 'payment'
                && ($s['livemode'] ?? null) === false, 409);
            $p = $b->payments()->where('provider', 'stripe')->where('provider_payment_id', $s['id'] ?? '')->lockForUpdate()->firstOrFail();
            abort_unless((int) ($s['amount_total'] ?? -1) === $stripe->minorUnits((string) $b->total_amount, 'JOD')
                && strtoupper($s['currency'] ?? '') === 'JOD', 409);
            if ($b->status !== 'pending' || $p->status !== 'pending') {
                return;
            }
            if (($s['status'] ?? '') === 'expired' && ($s['payment_status'] ?? '') === 'unpaid') {
                $p->forceFill(['status' => 'failed'])->save();
                $b->forceFill(['status' => 'failed'])->save();

                return;
            }
            if (($s['status'] ?? '') !== 'complete' || ($s['payment_status'] ?? '') !== 'paid') {
                return;
            }
            $intent = $s['payment_intent'] ?? null;
            abort_unless(is_string($intent) && preg_match('/^pi_[A-Za-z0-9_]+$/D', $intent), 409);
            $d = $b->booking_details;
            $d['stripe_payment_intent'] = $intent;
            $p->forceFill(['status' => 'paid', 'paid_at' => now()])->save();
            $b->forceFill(['status' => 'confirmed', 'external_booking_reference' => 'VJ-REST-'.$id, 'booking_details' => $d])->save();
        });
    }

    public function refresh(Request $r, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->own($r, $booking);
        $p = $booking->payments()->where('provider', 'stripe')->firstOrFail();
        $this->reconcile($booking->id, $stripe->retrieve($p->provider_payment_id), $stripe);

        return redirect()->route('bookings.show', $booking->id);
    }

    public function abandon(Request $r, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->own($r, $booking);
        abort_unless($booking->status === 'pending', 409);
        $p = $booking->payments()->where('provider', 'stripe')->firstOrFail();
        $s = $stripe->retrieve($p->provider_payment_id);
        if (($s['status'] ?? '') === 'open') {
            $s = $stripe->expire($p->provider_payment_id);
        }
        $this->reconcile($booking->id, $s, $stripe);

        return redirect()->route('bookings.show', $booking->id);
    }

    public function webhook(Request $r, StripeTestCheckout $stripe)
    {
        abort_unless($stripe->validWebhook($r->getContent(), (string) $r->header('Stripe-Signature'), restaurant: true), 400);

        return $this->handleVerifiedWebhook($r, $stripe);
    }

    public function handleVerifiedWebhook(Request $r, StripeTestCheckout $stripe)
    {
        $e = $r->json()->all();
        if (($e['livemode'] ?? null) === false && in_array($e['type'] ?? '', ['checkout.session.completed', 'checkout.session.expired'], true)
            && data_get($e, 'data.object.metadata.visit_jordan_restaurant_test') === '1') {
            $s = $stripe->retrieve((string) data_get($e, 'data.object.id'));
            $this->reconcile((int) data_get($s, 'metadata.booking_id'), $s, $stripe);
        }

        return response()->json(['received' => true]);
    }

    public function cancel(Request $r, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->own($r, $booking);
        $r->validate(['accept' => 'accepted']);
        $stripe->ensureConfigured();
        $claim = DB::transaction(function () use ($booking) {
            $b = Booking::lockForUpdate()->findOrFail($booking->id);
            abort_unless(BookingPolicy::canCancel($b), 409);
            $p = $b->payments()->where('provider', 'stripe')->lockForUpdate()->firstOrFail();
            abort_unless($p->status === 'paid', 409);
            $d = $b->booking_details;
            $d['refund_state'] = 'submitting';
            $b->forceFill(['booking_details' => $d])->save();

            return $b;
        });
        try {
            $intent = $claim->booking_details['stripe_payment_intent'];
            $units = $stripe->minorUnits((string) $claim->total_amount, 'JOD');
            $result = $stripe->refund($intent, $units, 'vj-restaurant-refund-'.$claim->id);
            DB::transaction(function () use ($claim, $result, $units, $intent) {
                $b = Booking::lockForUpdate()->findOrFail($claim->id);
                $d = $b->booking_details;
                $d['refund_id'] = $result['id'] ?? null;
                if (($result['status'] ?? '') === 'succeeded' && (int) ($result['amount'] ?? 0) === $units
                    && strtoupper($result['currency'] ?? '') === 'JOD' && ($result['payment_intent'] ?? null) === $intent) {
                    $b->payments()->where('provider', 'stripe')->where('status', 'paid')->update(['status' => 'refunded', 'refunded_amount' => $b->total_amount]);
                    $d['refund_state'] = 'done';
                    $b->forceFill(['status' => 'cancelled', 'cancelled_at' => now(), 'booking_details' => $d])->save();
                } else {
                    $d['refund_state'] = 'review_required';
                    $b->forceFill(['booking_details' => $d])->save();
                }
            });
        } catch (\Throwable $e) {
            DB::transaction(function () use ($claim) {
                $b = Booking::lockForUpdate()->findOrFail($claim->id);
                $d = $b->booking_details;
                $d['refund_state'] = 'review_required';
                $b->forceFill(['booking_details' => $d])->save();
            });
        }

        return redirect()->route('bookings.show', $booking->id);
    }
}
