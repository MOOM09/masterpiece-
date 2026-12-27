<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Services\DuffelService;
use App\Services\StripeTestCheckout;
use App\Support\BookingPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class FlightCheckoutController extends Controller
{
    public function store(Request $request, DuffelService $duffel, StripeTestCheckout $stripe)
    {
        $input = $request->validate([
            'offer_id' => ['required', 'string', 'regex:/^off_[A-Za-z0-9]+$/', 'max:191'],
            'checkout_key' => ['required', 'uuid'],
            'amount' => ['required', 'string', 'regex:/^[0-9]+(?:\.[0-9]{1,3})?$/', 'max:16'],
            'currency' => ['required', 'string', 'regex:/^[A-Z]{3}$/'],
            'passengers' => ['required', 'array', 'min:1', 'max:9'],
            'passengers.*' => ['array:given_name,family_name'],
            'passengers.*.given_name' => ['required', 'string', 'max:100'],
            'passengers.*.family_name' => ['required', 'string', 'max:100'],
        ]);
        $stripe->ensureConfigured();
        $user = $request->user();
        $offer = $duffel->offer($input['offer_id']);
        abort_unless($offer['expires_at'] && Carbon::parse($offer['expires_at'])->isFuture(), 410, 'This offer expired. Search again.');
        $first = $offer['slices'][0] ?? [];
        $jordan = ['AMM', 'ADJ', 'AQJ'];
        abort_unless(in_array($first['origin'] ?? '', $jordan, true) || in_array($first['destination'] ?? '', $jordan, true), 422, 'Only flights to or from Jordan are supported.');
        abort_unless($offer['passenger_count'] === count($input['passengers']), 422, 'Passenger count does not match the offer.');
        $units = $stripe->minorUnits($offer['total_amount'], $offer['total_currency']);
        abort_unless($input['currency'] === $offer['total_currency'] && $stripe->minorUnits($input['amount'], $input['currency']) === $units, 409, 'The price changed. Reopen the flight details before paying.');

        // Serialize repeat attempts for the same traveler; store only the demo data needed.
        $booking = DB::transaction(function () use ($user, $input, $offer) {
            User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $existing = Booking::where('user_id', $user->id)->where('booking_type', 'flight')
                ->where('booking_details->checkout_key', $input['checkout_key'])->first();
            if ($existing) {
                abort_unless($existing->status === 'pending' && $existing->external_item_id === $offer['id']
                    && $existing->booking_details['passengers'] == $input['passengers']
                    && $existing->currency === $offer['total_currency']
                    && (float) $existing->total_amount === (float) $offer['total_amount'], 409, 'Checkout changed. Reopen the flight details.');

                return $existing;
            }
            [$start,$end] = BookingPolicy::flightDates($offer);
            $booking = new Booking;
            $booking->forceFill([
                'user_id' => $user->id, 'booking_type' => 'flight', 'booking_source' => 'local',
                'external_provider' => 'duffel_test_simulation', 'external_item_id' => $offer['id'],
                'starts_at' => $start, 'ends_at' => $end, 'party_size' => $offer['passenger_count'], 'total_amount' => $offer['total_amount'], 'currency' => $offer['total_currency'],
                'status' => 'pending',
                'booking_details' => ['test_mode' => true, 'checkout_key' => $input['checkout_key'], 'passengers' => $input['passengers'], 'offer' => $offer],
            ])->save();

            return $booking;
        });
        $session = $stripe->create([
            'mode' => 'payment', 'payment_method_types' => ['card'],
            'client_reference_id' => (string) $booking->id,
            'customer_email' => $user->email,
            'metadata' => ['booking_id' => (string) $booking->id, 'visit_jordan_test' => '1'],
            'line_items' => [[
                'price_data' => ['currency' => strtolower($booking->currency), 'unit_amount' => $units,
                    'product_data' => ['name' => 'Visit Jordan — simulated flight booking']],
                'quantity' => 1,
            ]],
            'success_url' => route('flights.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('flights.cancel'),
        ], 'visit-jordan-flight-'.$booking->id.'-'.$input['checkout_key']);
        abort_unless(is_string($session['id'] ?? null) && str_starts_with($session['id'], 'cs_test_')
            && is_string($session['url'] ?? null) && str_starts_with($session['url'], 'https://checkout.stripe.com/'), 502, 'Invalid Stripe checkout response.');
        DB::transaction(function () use ($booking, $session) {
            $locked = Booking::lockForUpdate()->findOrFail($booking->id);
            $payment = Payment::where('booking_id', $locked->id)->where('provider', 'stripe')->first();
            if ($payment) {
                abort_unless($payment->provider_payment_id === $session['id'], 409, 'Checkout already exists.');

                return;
            }
            (new Payment)->forceFill(['booking_id' => $locked->id, 'provider' => 'stripe', 'provider_payment_id' => $session['id'],
                'amount' => $locked->total_amount, 'currency' => $locked->currency, 'status' => 'pending'])->save();
        });

        return response()->json(['data' => ['checkout_url' => $session['url']]]);
    }

    public function success(Request $request, StripeTestCheckout $stripe)
    {
        $session = $stripe->retrieve((string) $request->query('session_id', ''));
        $booking = Booking::where('user_id', $request->user()->id)->whereKey($session['metadata']['booking_id'] ?? 0)->firstOrFail();
        $booking = $this->reconcile($session, $stripe, $booking->id);

        return view('public.pages.flight-payment-result', ['booking' => $booking, 'cancelled' => false]);
    }

    public function cancel()
    {
        return view('public.pages.flight-payment-result', ['booking' => null, 'cancelled' => true]);
    }

    public function webhook(Request $request, StripeTestCheckout $stripe)
    {
        abort_unless($stripe->validWebhook($request->getContent(), (string) $request->header('Stripe-Signature')), 400);

        return $this->handleVerifiedWebhook($request, $stripe);
    }

    public function handleVerifiedWebhook(Request $request, StripeTestCheckout $stripe)
    {
        $event = $request->json()->all();
        if (($event['livemode'] ?? null) === false && ($event['type'] ?? '') === 'checkout.session.completed'
            && data_get($event, 'data.object.metadata.visit_jordan_test') === '1') {
            $session = $stripe->retrieve((string) data_get($event, 'data.object.id'));
            $this->reconcile($session, $stripe, (int) data_get($session, 'metadata.booking_id'));
        }

        return response()->json(['received' => true]);
    }

    private function reconcile(array $session, StripeTestCheckout $stripe, int $id): Booking
    {
        return DB::transaction(function () use ($session, $stripe, $id) {
            $booking = Booking::lockForUpdate()->findOrFail($id);
            abort_unless($booking->booking_type === 'flight' && $booking->external_provider === 'duffel_test_simulation'
                && ($session['metadata']['visit_jordan_test'] ?? null) === '1'
                && (string) ($session['client_reference_id'] ?? '') === (string) $booking->id
                && ($session['mode'] ?? '') === 'payment' && ($session['livemode'] ?? null) === false, 404);
            $payment = Payment::where('booking_id', $booking->id)->where('provider', 'stripe')
                ->where('provider_payment_id', $session['id'])->lockForUpdate()->firstOrFail();
            abort_unless((int) ($session['amount_total'] ?? -1) === $stripe->minorUnits((string) $booking->total_amount, $booking->currency)
                && strtoupper($session['currency'] ?? '') === $booking->currency, 409, 'Payment amount does not match the booking.');
            if (($session['status'] ?? '') === 'expired' && ($session['payment_status'] ?? '') === 'unpaid' && $booking->status === 'pending' && $payment->status === 'pending') {
                $payment->forceFill(['status' => 'failed'])->save();
                $booking->forceFill(['status' => 'failed'])->save();

                return $booking;
            }
            if (($session['payment_status'] ?? '') === 'paid' && ($session['status'] ?? '') === 'complete') {
                if ($payment->status === 'pending') {
                    $payment->forceFill(['status' => 'paid', 'paid_at' => now()])->save();
                }
                if ($booking->status === 'pending' && $payment->status === 'paid') {
                    $booking->forceFill(['status' => 'confirmed', 'external_booking_reference' => 'VJ-TEST-'.$booking->id])->save();
                }
            }

            return $booking;
        });
    }

    public function refreshBooking(Request $r, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->ownFlight($r, $booking);
        $p = $booking->payments()->where('provider', 'stripe')->firstOrFail();
        $this->reconcile($stripe->retrieve($p->provider_payment_id), $stripe, $booking->id);

        return redirect()->route('bookings.show', $booking->id);
    }

    public function abandonBooking(Request $r, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->ownFlight($r, $booking);
        abort_unless($booking->status === 'pending', 409);
        $p = $booking->payments()->where('provider', 'stripe')->firstOrFail();
        $s = $stripe->retrieve($p->provider_payment_id);
        if (($s['status'] ?? '') === 'open') {
            $s = $stripe->expire($p->provider_payment_id);
        }
        $this->reconcile($s, $stripe, $booking->id);

        return redirect()->route('bookings.show', $booking->id);
    }

    private function ownFlight(Request $r, Booking $b): void
    {
        abort_unless($b->user_id == $r->user()->id && $b->booking_type === 'flight' && $b->external_provider === 'duffel_test_simulation' && ($b->booking_details['test_mode'] ?? false) === true, 404);
    }

    public function refundBooking(Request $r, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->ownFlight($r, $booking);
        $r->validate(['accept' => 'accepted']);
        $stripe->ensureConfigured();
        $p = $booking->payments()->where('provider', 'stripe')->where('status', 'paid')->firstOrFail();
        $s = $stripe->retrieve($p->provider_payment_id);
        $units = $stripe->minorUnits((string) $booking->total_amount, $booking->currency);
        abort_unless(($s['livemode'] ?? null) === false && ($s['payment_status'] ?? '') === 'paid' && ($s['status'] ?? '') === 'complete'
            && ($s['mode'] ?? '') === 'payment' && data_get($s, 'metadata.visit_jordan_test') === '1' && (string) ($s['client_reference_id'] ?? '') === (string) $booking->id
            && (int) ($s['amount_total'] ?? -1) === $units && strtoupper($s['currency'] ?? '') === $booking->currency, 409);
        $intent = $s['payment_intent'] ?? null;
        abort_unless(is_string($intent) && str_starts_with($intent, 'pi_'), 409);
        $claim = DB::transaction(function () use ($booking, $p, $intent) {
            $b = Booking::lockForUpdate()->findOrFail($booking->id);
            abort_unless(BookingPolicy::canCancel($b), 409);
            abort_unless($b->payments()->whereKey($p->id)->where('status', 'paid')->lockForUpdate()->first(), 409);
            $d = $b->booking_details;
            $d['refund_state'] = 'submitting';
            $d['stripe_payment_intent'] = $intent;
            $b->forceFill(['booking_details' => $d])->save();

            return $b;
        });
        try {
            $result = $stripe->refund($intent, $units, 'vj-duffel-test-refund-'.$claim->id);
            DB::transaction(function () use ($claim, $result, $units, $intent, $p) {
                $b = Booking::lockForUpdate()->findOrFail($claim->id);
                $d = $b->booking_details;
                $d['refund_id'] = $result['id'] ?? null;
                if (($result['status'] ?? '') === 'succeeded' && (int) ($result['amount'] ?? 0) === $units && strtoupper($result['currency'] ?? '') === $b->currency && ($result['payment_intent'] ?? null) === $intent) {
                    $b->payments()->whereKey($p->id)->where('status', 'paid')->update(['status' => 'refunded', 'refunded_amount' => $b->total_amount]);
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

        return redirect()->route('bookings.show',$booking->id);
    }
}
