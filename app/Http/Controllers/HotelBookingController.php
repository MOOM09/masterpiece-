<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\HotelRoom;
use App\Models\Payment;
use App\Models\User;
use App\Services\HotelbedsService;
use App\Services\StripeTestCheckout;
use App\Support\BookingPolicy;
use App\Support\PublicContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HotelBookingController extends Controller
{
    public function checkout(Request $request, string $token, HotelSearchController $search, HotelbedsService $hotelbeds, StripeTestCheckout $stripe)
    {
        $offer = $search->offer($request, $token);
        $hotel = $offer['hotel'];
        $stay = $offer['stay'];
        $data = $request->validate([
            'rate' => 'required|integer|min:0',
            'guests' => 'required|array|size:'.(int) $stay['adults'],
            'guests.*' => 'required|array:name,surname',
            'guests.*.name' => 'required|string|max:100', 'guests.*.surname' => 'required|string|max:100',
            'accept' => 'accepted',
        ]);
        $stripe->ensureConfigured();
        $rate = $hotel['rates'][(int) $data['rate']] ?? null;
        abort_unless($offer['searched'] && $rate && $stay['check_in'] >= today()->toDateString(), 410, 'This offer is no longer valid.');
        $original = $rate;
        $key = hash('sha256', $token.':'.$data['rate']);
        $existing = Booking::where('user_id', $request->user()->id)->where('booking_type', 'hotel')->where('booking_details->checkout_key', $key)->first();
        if (! $existing && $hotel['source'] === 'external') {
            $rate = $hotelbeds->checkRate($rate, (int) $hotel['id']);
            if ($rate['currency'] !== $original['currency'] || (float) $rate['amount'] !== (float) $original['amount'] || $rate['policies'] != $original['policies']) {
                $offer['hotel']['rates'][(int) $data['rate']] = $rate;
                Cache::put('hotel-offer:'.$token, $offer, now()->addMinutes(10));

                return back()->withErrors(['rate' => 'The price or cancellation conditions changed. Review the updated offer and confirm again.'])->withInput();
            }
        }
        $user = $request->user();
        $stripe->minorUnits($rate['amount'], $rate['currency']);
        $booking = DB::transaction(function () use ($user, $hotel, $stay, $offer, $rate, $key, $data) {
            User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $old = Booking::where('user_id', $user->id)->where('booking_type', 'hotel')->where('booking_details->checkout_key', $key)->first();
            if ($old) {
                abort_unless($old->status === 'pending' && ($old->booking_details['guests'] ?? []) == $data['guests'], 409, 'This checkout has already been used. Open My hotel bookings.');

                return $old;
            }
            $room = null;
            if ($hotel['source'] === 'local') {
                $local = PublicContent::approved(Hotel::query())->whereHas('governorate', fn ($q) => $q->where('is_active', true))->findOrFail($hotel['id']);
                $room = HotelRoom::where('hotel_id', $local->id)->lockForUpdate()->findOrFail((int) $rate['key']);
                $actual = number_format((float) $room->nightly_price * $offer['nights'], 3, '.', '');
                abort_unless($room->is_active && $room->max_adults >= (int) $stay['adults']
                    && $room->available($stay['check_in'], $stay['check_out'], true) > 0, 409, 'This local room is no longer available.');
                abort_unless($actual === $rate['amount'] && $room->currency === $rate['currency'] && $room->board === $rate['board'], 409, 'The local room price or meal plan changed. Search again.');
            }
            $b = new Booking;
            $b->forceFill([
                'user_id' => $user->id, 'booking_type' => 'hotel', 'booking_source' => $hotel['source'],
                'hotel_id' => $room?->hotel_id, 'hotel_room_id' => $room?->id,
                'external_provider' => $hotel['source'] === 'external' ? 'hotelbeds_test' : null,
                'external_item_id' => $hotel['source'] === 'external' ? (string) $hotel['id'] : null,
                'starts_at' => $stay['check_in'].' 15:00:00', 'ends_at' => $stay['check_out'].' 12:00:00',
                'party_size' => (int) $stay['adults'], 'currency' => $rate['currency'], 'total_amount' => $rate['amount'], 'status' => 'pending',
                'booking_details' => ['test_mode' => true, 'checkout_key' => $key, 'hotel_name' => $hotel['name'], 'room' => $rate['room'],
                    'board' => $rate['board'], 'rate_key' => $room ? null : $rate['key'], 'policies' => $rate['policies'],
                    'guests' => $data['guests'], 'check_in' => $stay['check_in'], 'check_out' => $stay['check_out'], 'provider_state' => 'not_started'],
            ])->save();

            return $b;
        });

        return $this->openCheckout($booking, $stripe);
    }

    public function resume(Request $request, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->own($request, $booking);
        abort_unless($booking->status === 'pending' && ($booking->booking_details['provider_state'] ?? '') === 'not_started', 409, 'This checkout cannot be resumed.');
        abort_if($booking->starts_at?->isPast(), 409, 'The stay has already started.');

        return $this->openCheckout($booking, $stripe);
    }

    private function openCheckout(Booking $booking, StripeTestCheckout $stripe)
    {
        $payment = Payment::where('booking_id', $booking->id)->where('provider', 'stripe')->first();
        if ($payment) {
            $session = $stripe->retrieve($payment->provider_payment_id);
        } else {
            abort_if($booking->created_at->lt(now()->subHours(23)), 409, 'This checkout needs manual review before a new session can be created.');
            $session = $stripe->create([
                'mode' => 'payment', 'payment_method_types' => ['card'], 'client_reference_id' => (string) $booking->id,
                'customer_email' => $booking->user->email, 'metadata' => ['booking_id' => (string) $booking->id, 'visit_jordan_hotel_test' => '1'],
                'line_items' => [['price_data' => ['currency' => strtolower($booking->currency),
                    'unit_amount' => $stripe->minorUnits((string) $booking->total_amount, $booking->currency),
                    'product_data' => ['name' => 'Visit Jordan — test hotel booking']], 'quantity' => 1]],
                'success_url' => route('hotels.success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('hotels.payment.cancel', $booking->id),
            ], 'visit-jordan-hotel-'.$booking->id.'-'.$booking->booking_details['checkout_key']);
            abort_unless(is_string($session['id'] ?? null) && str_starts_with($session['id'], 'cs_test_'), 502, 'Invalid Stripe session.');
            DB::transaction(function () use ($booking, $session) {
                $b = Booking::lockForUpdate()->findOrFail($booking->id);
                $p = Payment::where('booking_id', $b->id)->where('provider', 'stripe')->first();
                if ($p) {
                    abort_unless($p->provider_payment_id === $session['id'], 409);

                    return;
                }
                (new Payment)->forceFill(['booking_id' => $b->id, 'provider' => 'stripe', 'provider_payment_id' => $session['id'],
                    'amount' => $b->total_amount, 'currency' => $b->currency, 'status' => 'pending'])->save();
            });
        }
        if (($session['status'] ?? '') !== 'open') {
            return redirect()->route('hotels.booking', $booking->id);
        }
        abort_unless(is_string($session['url'] ?? null) && str_starts_with($session['url'], 'https://checkout.stripe.com/'), 502, 'Invalid Stripe checkout URL.');

        return redirect()->away($session['url']);
    }

    private function own(Request $request, Booking $booking): Booking
    {
        abort_unless($booking->booking_type === 'hotel' && (int) $booking->user_id === (int) $request->user()->id
            && ($booking->booking_details['test_mode'] ?? false) === true, 404);

        return $booking;
    }

    public function mine(Request $request)
    {
        $bookings = Booking::where('user_id', $request->user()->id)->where('booking_type', 'hotel')
            ->where('booking_details->test_mode', true)->with('payments')->latest()->paginate(10);

        return view('public.pages.hotel-bookings', compact('bookings'));
    }

    public function show(Request $request, Booking $booking)
    {
        $this->own($request, $booking);

        return view('public.pages.hotel-booking-result', ['booking' => $booking->load('payments'), 'quote' => null]);
    }

    public function success(Request $request, StripeTestCheckout $stripe, HotelbedsService $hotelbeds)
    {
        $session = $stripe->retrieve((string) $request->query('session_id', ''));
        $booking = Booking::where('user_id', $request->user()->id)->whereKey(data_get($session, 'metadata.booking_id', 0))->firstOrFail();
        $this->own($request, $booking);
        $this->reconcile($booking->id, $session, $stripe, $hotelbeds);

        return redirect()->route('hotels.booking', $booking->id);
    }

    public function refresh(Request $request, Booking $booking, StripeTestCheckout $stripe, HotelbedsService $hotelbeds)
    {
        $this->own($request, $booking);
        $payment = $booking->payments()->where('provider', 'stripe')->first();
        if ($payment) {
            $this->reconcile($booking->id, $stripe->retrieve($payment->provider_payment_id), $stripe, $hotelbeds);
        }

        return redirect()->route('hotels.booking', $booking->id);
    }

    public function abandon(Request $request, Booking $booking, StripeTestCheckout $stripe, HotelbedsService $hotelbeds)
    {
        $this->own($request, $booking);
        abort_unless($booking->status === 'pending' && ($booking->booking_details['provider_state'] ?? '') === 'not_started', 409, 'This booking cannot be abandoned.');
        $payment = $booking->payments()->where('provider', 'stripe')->first();
        abort_unless($payment, 409, 'Resume checkout first so the Stripe session can be safely resolved.');
        $session = $stripe->retrieve($payment->provider_payment_id);
        if (($session['status'] ?? '') === 'open') {
            $session = $stripe->expire($payment->provider_payment_id);
        }
        $this->reconcile($booking->id, $session, $stripe, $hotelbeds);

        return redirect()->route('hotels.booking', $booking->id);
    }

    public function webhook(Request $request, StripeTestCheckout $stripe, HotelbedsService $hotelbeds)
    {
        abort_unless($stripe->validWebhook($request->getContent(), (string) $request->header('Stripe-Signature'), true), 400);

        return $this->handleVerifiedWebhook($request, $stripe, $hotelbeds);
    }

    public function handleVerifiedWebhook(Request $request, StripeTestCheckout $stripe, HotelbedsService $hotelbeds)
    {
        $event = $request->json()->all();
        if (($event['livemode'] ?? null) === false && in_array($event['type'] ?? '', ['checkout.session.completed', 'checkout.session.expired'], true)
            && data_get($event, 'data.object.metadata.visit_jordan_hotel_test') === '1') {
            $session = $stripe->retrieve((string) data_get($event, 'data.object.id'));
            $this->reconcile((int) data_get($session, 'metadata.booking_id'), $session, $stripe, $hotelbeds);
        }

        return response()->json(['received' => true]);
    }

    private function reconcile(int $id, array $session, StripeTestCheckout $stripe, HotelbedsService $hotelbeds): void
    {
        $claim = DB::transaction(function () use ($id, $session, $stripe) {
            $b = Booking::lockForUpdate()->findOrFail($id);
            abort_unless($b->booking_type === 'hotel' && ($b->booking_details['test_mode'] ?? false) === true
                && data_get($session, 'metadata.visit_jordan_hotel_test') === '1'
                && (string) ($session['client_reference_id'] ?? '') === (string) $b->id && ($session['mode'] ?? '') === 'payment', 404);
            $p = Payment::where('booking_id', $b->id)->where('provider', 'stripe')->where('provider_payment_id', $session['id'])->lockForUpdate()->firstOrFail();
            abort_unless((int) ($session['amount_total'] ?? -1) === $stripe->minorUnits((string) $b->total_amount, $b->currency)
                && strtoupper($session['currency'] ?? '') === $b->currency, 409, 'Payment amount does not match the booking.');
            if (($session['status'] ?? '') === 'expired' && ($session['payment_status'] ?? '') === 'unpaid' && $p->status === 'pending' && $b->status === 'pending') {
                $p->forceFill(['status' => 'failed'])->save();
                $b->forceFill(['status' => 'failed'])->save();

                return null;
            }
            if (($session['status'] ?? '') !== 'complete' || ($session['payment_status'] ?? '') !== 'paid') {
                return null;
            }
            if ($p->status === 'pending') {
                $p->forceFill(['status' => 'paid', 'paid_at' => now()])->save();
            }
            if ($b->status !== 'pending' || $p->status !== 'paid' || ($b->booking_details['provider_state'] ?? '') !== 'not_started') {
                return null;
            }
            $d = $b->booking_details;
            $d['stripe_payment_intent'] = $session['payment_intent'] ?? null;
            if ($b->booking_source === 'local') {
                $d['provider_state'] = 'confirmed';
                $b->forceFill(['booking_details' => $d, 'status' => 'confirmed', 'external_booking_reference' => 'VJ-HOTEL-'.$b->id])->save();

                return null;
            }
            abort_unless($b->external_provider === 'hotelbeds_test', 409);
            // Durable claim before the non-idempotent supplier call. An ambiguous outcome requires review, never an automatic second booking.
            $d['provider_state'] = 'submitting';
            $d['provider_client_reference'] = 'VJHOTEL'.$b->id;
            $b->forceFill(['booking_details' => $d])->save();

            return $b;
        });
        if (! $claim) {
            return;
        }
        try {
            $d = $claim->booking_details;
            $result = $hotelbeds->book($d['rate_key'], $d['guests'], $d['provider_client_reference']);
            $reference = $result['reference'] ?? null;
            $confirmed = ($result['status'] ?? '') === 'CONFIRMED' && is_string($reference) && $reference !== '';
            $amount = $result['totalNet'] ?? data_get($result, 'hotel.totalNet');
            $currency = $result['currency'] ?? data_get($result, 'hotel.currency');
            $priceMatches = is_numeric($amount) && is_string($currency)
                && strtoupper($currency) === $claim->currency
                && $stripe->minorUnits((string) $amount, $claim->currency) === $stripe->minorUnits((string) $claim->total_amount, $claim->currency);
            DB::transaction(function () use ($claim, $reference, $confirmed, $priceMatches, $result) {
                $b = Booking::lockForUpdate()->findOrFail($claim->id);
                $d = $b->booking_details;
                $d['provider_state'] = $confirmed && $priceMatches ? 'confirmed' : 'review_required';
                $d['provider_status'] = $result['status'] ?? null;
                if (is_string($reference) && $reference !== '') {
                    $b->external_booking_reference = $reference;
                }
                $b->forceFill(['booking_details' => $d, 'status' => $confirmed && $priceMatches ? 'confirmed' : 'pending'])->save();
            });
        } catch (\Throwable $e) {
            // A timeout may still have created a supplier reservation. Do not retry or refund blindly.
            DB::transaction(function () use ($claim) {
                $b = Booking::lockForUpdate()->findOrFail($claim->id);
                $d = $b->booking_details;
                $d['provider_state'] = 'review_required';
                $b->forceFill(['booking_details' => $d])->save();
            });
        }
    }

    private function cancellationFee(Booking $b, array $result, StripeTestCheckout $stripe): string
    {
        $amount = $result['cancellationAmount'] ?? data_get($result, 'hotel.cancellationAmount');
        $currency = $result['currency'] ?? data_get($result, 'hotel.currency');
        abort_unless(is_numeric($amount) && is_string($currency) && strtoupper($currency) === $b->currency
            && (float) $amount >= 0 && (float) $amount <= (float) $b->total_amount, 409, 'Supplier cancellation fee could not be verified. Contact support.');
        if ((float) $amount > 0) {
            $stripe->minorUnits((string) $amount, $b->currency);
        }

        return (string) $amount;
    }

    public function preview(Request $request, Booking $booking, HotelbedsService $hotelbeds, StripeTestCheckout $stripe)
    {
        $b = $this->own($request, $booking);
        abort_unless(BookingPolicy::canCancel($b), 409, 'This booking cannot be cancelled online.');
        abort_unless(($b->booking_details['provider_state'] ?? '') === 'confirmed', 409, 'This booking requires support.');
        $fee = $b->booking_source === 'local' ? '0.00' : $this->cancellationFee($b, $hotelbeds->cancel($b->external_booking_reference, true), $stripe);
        $quote = ['fee' => '0.00', 'supplier_fee' => $fee, 'currency' => $b->currency, 'token' => bin2hex(random_bytes(24))];
        $request->session()->put('hotel_cancel_'.$b->id, $quote + ['expires' => now()->addMinutes(5)->timestamp]);

        return view('public.pages.hotel-booking-result', ['booking' => $b->load('payments'), 'quote' => $quote]);
    }

    public function cancel(Request $request, Booking $booking, HotelbedsService $hotelbeds, StripeTestCheckout $stripe)
    {
        $b = $this->own($request, $booking);
        if ($b->status === 'cancelled') {
            return redirect()->route('hotels.booking', $b->id);
        }
        $request->validate(['token' => 'required|string', 'accept' => 'accepted']);
        $quote = $request->session()->pull('hotel_cancel_'.$b->id);
        abort_unless($quote && $quote['expires'] >= time() && hash_equals($quote['token'], $request->input('token')), 409, 'Cancellation quote expired. Preview again.');
        abort_unless(BookingPolicy::canCancel($b), 409, 'This booking cannot be cancelled online.');
        if ($b->booking_source === 'external') {
            $fee = $this->cancellationFee($b, $hotelbeds->cancel($b->external_booking_reference, true), $stripe);
            abort_unless((float) $fee === (float) ($quote['supplier_fee'] ?? $quote['fee']), 409, 'Cancellation fee changed. Preview again.');
        } else {
            $fee = '0.00';
        }
        $claim = DB::transaction(function () use ($b) {
            $locked = Booking::lockForUpdate()->findOrFail($b->id);
            abort_unless(BookingPolicy::canCancel($locked) && ($locked->booking_details['provider_state'] ?? '') === 'confirmed', 409, 'Cancellation is already being processed.');
            $d = $locked->booking_details;
            $d['provider_state'] = 'cancelling';
            $locked->forceFill(['booking_details' => $d])->save();

            return $locked;
        });
        try {
            if ($claim->booking_source === 'external') {
                $result = $hotelbeds->cancel($claim->external_booking_reference, false);
                abort_unless(($result['status'] ?? '') === 'CANCELLED', 409, 'Supplier cancellation is not confirmed.');
                $fee = $this->cancellationFee($claim, $result, $stripe);
            }
            DB::transaction(function () use ($claim, $fee) {
                $locked = Booking::lockForUpdate()->findOrFail($claim->id);
                $d = $locked->booking_details;
                $d['provider_state'] = 'cancelled';
                $d['supplier_cancellation_fee'] = $fee;
                $d['cancellation_fee'] = '0.00';
                $locked->forceFill(['status' => 'cancelled', 'cancelled_at' => now(), 'booking_details' => $d])->save();
            });
        } catch (\Throwable $e) {
            $locked = Booking::findOrFail($claim->id);
            $d = $locked->booking_details;
            $d['provider_state'] = 'cancellation_review';
            $locked->forceFill(['booking_details' => $d])->save();

            return redirect()->route('hotels.booking', $b->id)->withErrors(['cancel' => 'Cancellation needs manual verification. Do not submit it again.']);
        }
        $this->refund($b->id, $stripe);

        return redirect()->route('hotels.booking', $b->id);
    }

    private function refund(int $id, StripeTestCheckout $stripe): void
    {
        DB::transaction(function () use ($id, $stripe) {
            $b = Booking::lockForUpdate()->findOrFail($id);
            $d = $b->booking_details;
            if ($b->status !== 'cancelled' || ! isset($d['cancellation_fee']) || ($d['refund_state'] ?? null) === 'done') {
                return;
            }
            $p = Payment::where('booking_id', $id)->where('provider', 'stripe')->lockForUpdate()->firstOrFail();
            if ($p->status !== 'paid') {
                return;
            }
            $total = $stripe->minorUnits((string) $b->total_amount, $b->currency);
            $fee = (float) $d['cancellation_fee'] === 0.0 ? 0 : $stripe->minorUnits((string) $d['cancellation_fee'], $b->currency);
            $units = $total - $fee;
            if ($units === 0) {
                $d['refund_state'] = 'done';
                $b->forceFill(['booking_details' => $d])->save();

                return;
            }
            try {
                $intent = $d['stripe_payment_intent'] ?? null;
                abort_unless(is_string($intent) && str_starts_with($intent, 'pi_'), 409, 'Missing Stripe payment intent.');
                $result = $stripe->refund($intent,$units,'vj-hotel-refund-'.$id);
                $d['refund_id'] = $result['id'] ?? null;
                if (($result['status'] ?? '') === 'succeeded' && (int) ($result['amount'] ?? 0) === $units
                    && strtoupper($result['currency'] ?? '') === $b->currency) {
                    $p->forceFill(['status' => $units === $total ? 'refunded' : 'partially_refunded',
                        'refunded_amount' => number_format((float) $b->total_amount - (float) $d['cancellation_fee'],3,'.','')])->save();
                    $d['refund_state'] = 'done';
                } else {
                    $d['refund_state'] = 'review_required';
                }
            } catch (\Throwable $e) {
                $d['refund_state'] = 'review_required';
            }
            $b->forceFill(['booking_details' => $d])->save();
        });
    }
}
