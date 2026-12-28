<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\LocalFlight;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use App\Services\StripeTestCheckout;
use App\Support\PublicContent;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LocalFlightController extends Controller
{
    public function index(Request $r)
    {
        $d = $r->validate(['origin' => 'nullable|regex:/^[A-Z]{3}$/', 'destination' => 'nullable|regex:/^[A-Z]{3}$/', 'date' => 'nullable|date_format:Y-m-d', 'adults' => 'nullable|integer|min:1|max:9', 'flight' => 'nullable|integer|min:1']);
        $q = LocalFlight::published()->where('starts_at', '>', now()->addHours(2))->with('company');
        foreach (['origin', 'destination'] as $k) {
            if (! empty($d[$k])) {
                $q->where($k, $d[$k]);
            }
        }
        if (! empty($d['date'])) {
            $day = Carbon::parse($d['date'], 'Asia/Amman')->startOfDay();
            $q->where('starts_at', '>=', $day->copy()->setTimezone(config('app.timezone')))->where('starts_at', '<', $day->copy()->addDay()->setTimezone(config('app.timezone')));
        }
        if (! empty($d['adults'])) {
            $q->whereRaw('capacity - COALESCE((SELECT SUM(party_size) FROM bookings WHERE bookings.local_flight_id = local_flights.id AND bookings.status IN (?, ?, ?)), 0) >= ?', ['pending', 'confirmed', 'completed', $d['adults']]);
        }
        if (! empty($d['flight'])) {
            $q->whereKey($d['flight']);
        }
        $flights = $q->orderBy('starts_at')->paginate(10)->withQueryString();

        return view('public.pages.local-flights', compact('flights', 'd'));
    }

    public function checkout(Request $r, LocalFlight $flight, StripeTestCheckout $stripe)
    {
        $d = $r->validate(['party_size' => 'required|integer|min:1|max:9', 'checkout_key' => 'required|uuid', 'price' => 'required|numeric|min:1', 'accept' => 'accepted']);
        $stripe->ensureConfigured();
        $b = DB::transaction(function () use ($r, $flight, $d, $stripe) {
            User::lockForUpdate()->findOrFail($r->user()->id);
            $old = Booking::where('user_id', $r->user()->id)->whereNotNull('local_flight_id')->where('booking_details->checkout_key', $d['checkout_key'])->first();
            if ($old) {
                abort_unless($old->local_flight_id == $flight->id && $old->party_size == (int) $d['party_size'] && $old->status === 'pending', 409);

                return $old;
            }
            $f = LocalFlight::published()->lockForUpdate()->findOrFail($flight->id);
            abort_unless($f->starts_at->gt(now()->addHours(2)), 409);
            abort_unless($stripe->minorUnits((string) $d['price'], 'JOD') === $stripe->minorUnits((string) $f->price_per_person, 'JOD'), 409, 'Fare changed. Search again.');
            abort_unless($f->remaining(true) >= (int) $d['party_size'], 409, 'Not enough seats.');
            $total = number_format((float) $f->price_per_person * (int) $d['party_size'], 3, '.', '');
            $stripe->minorUnits($total, 'JOD');
            $b = new Booking;
            $b->forceFill(['user_id' => $r->user()->id, 'booking_type' => 'flight', 'booking_source' => 'local', 'local_flight_id' => $f->id,
                'starts_at' => $f->starts_at, 'ends_at' => $f->ends_at, 'party_size' => $d['party_size'], 'currency' => 'JOD', 'total_amount' => $total, 'status' => 'pending',
                'booking_details' => ['test_mode' => true, 'checkout_key' => $d['checkout_key'], 'flight_number' => $f->flight_number, 'origin' => $f->origin,
                    'destination' => $f->destination, 'airline' => PublicContent::text($f->company->name), 'refund_state' => null]])->save();

            return $b;
        });

        return $this->open($b, $stripe);
    }

    private function own(Request $r, Booking $b): void
    {
        abort_unless($b->user_id == $r->user()->id && $b->booking_type === 'flight' && $b->local_flight_id && ($b->booking_details['test_mode'] ?? false) === true, 404);
    }

    private function open(Booking $b, StripeTestCheckout $stripe)
    {
        $stripe->ensureConfigured();
        $b = DB::transaction(function () use ($b) {
            $b = Booking::lockForUpdate()->findOrFail($b->id);
            abort_unless($b->status === 'pending' && $b->starts_at->gt(now()->addHour()), 409);
            if (! $b->local_checkout_started_at) {
                $b->forceFill(['local_checkout_started_at' => now()])->save();
            }

            return $b;
        });
        $p = $b->payments()->where('provider', 'stripe')->first();
        if ($p) {
            $s = $stripe->retrieve($p->provider_payment_id);
        } else {
            $expires = $b->local_checkout_started_at->copy()->addHour()->timestamp;
            abort_if($expires < now()->addMinutes(31)->timestamp, 409, 'Checkout setup expired. Contact support if payment outcome is unknown.');
            $s = $stripe->create(['mode' => 'payment', 'payment_method_types' => ['card'], 'expires_at' => $expires,
                'client_reference_id' => (string) $b->id, 'customer_email' => $b->user->email,
                'metadata' => ['booking_id' => (string) $b->id, 'visit_jordan_local_flight_test' => '1'],
                'line_items' => [['price_data' => ['currency' => 'jod', 'unit_amount' => $stripe->minorUnits((string) $b->total_amount, 'JOD'),
                    'product_data' => ['name' => 'Visit Jordan — local flight test booking']], 'quantity' => 1]],
                'success_url' => route('local-flights.success').'?session_id={CHECKOUT_SESSION_ID}', 'cancel_url' => route('local-flights.booking', $b->id)],
                'vj-local-flight-'.$b->id.'-'.$b->booking_details['checkout_key']);
            abort_unless(is_string($s['id'] ?? null) && str_starts_with($s['id'], 'cs_test_'), 502);
            DB::transaction(function () use ($b, $s) {
                $b = Booking::lockForUpdate()->findOrFail($b->id);
                $p = $b->payments()->where('provider', 'stripe')->first();
                if ($p) {
                    abort_unless($p->provider_payment_id === $s['id'], 409);

                    return;
                }
                (new Payment)->forceFill(['booking_id' => $b->id, 'provider' => 'stripe', 'provider_payment_id' => $s['id'], 'amount' => $b->total_amount, 'currency' => 'JOD', 'status' => 'pending'])->save();
            });
        }
        if (($s['status'] ?? '') !== 'open') {
            $this->reconcile($b->id, $s, $stripe);

            return redirect()->route('local-flights.booking', $b->id);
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

        return redirect()->route('local-flights.booking', $b->id);
    }

    public function reconcile(int $id, array $s, StripeTestCheckout $stripe): void
    {
        DB::transaction(function () use ($id, $s, $stripe) {
            $b = Booking::lockForUpdate()->findOrFail($id);
            abort_unless($b->booking_type === 'flight' && $b->local_flight_id && ($b->booking_details['test_mode'] ?? false) === true
                && data_get($s, 'metadata.visit_jordan_local_flight_test') === '1' && (string) ($s['client_reference_id'] ?? '') === (string) $id
                && ($s['mode'] ?? '') === 'payment' && ($s['livemode'] ?? null) === false, 409);
            $p = $b->payments()->where('provider', 'stripe')->where('provider_payment_id', $s['id'])->lockForUpdate()->firstOrFail();
            abort_unless((int) ($s['amount_total'] ?? -1) === $stripe->minorUnits((string) $b->total_amount, 'JOD') && strtoupper($s['currency'] ?? '') === 'JOD', 409);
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
            abort_unless(is_string($intent) && str_starts_with($intent, 'pi_'), 409);
            $d = $b->booking_details;
            $d['stripe_payment_intent'] = $intent;
            $p->forceFill(['status' => 'paid', 'paid_at' => now()])->save();
            $b->forceFill(['status' => 'confirmed', 'external_booking_reference' => 'VJ-LOCAL-FLIGHT-'.$id, 'booking_details' => $d])->save();
        });
    }

    public function refresh(Request $r, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->own($r, $booking);
        $p = $booking->payments()->where('provider', 'stripe')->first();
        if ($p && $booking->status === 'pending') {
            $this->reconcile($booking->id, $stripe->retrieve($p->provider_payment_id), $stripe);
        }

        return redirect()->route('local-flights.booking', $booking->id);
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

        return redirect()->route('local-flights.booking', $booking->id);
    }

    public function webhook(Request $r, StripeTestCheckout $stripe)
    {
        abort_unless($stripe->validWebhook($r->getContent(), (string) $r->header('Stripe-Signature'), false, false, false, true), 400);

        return $this->handleVerifiedWebhook($r, $stripe);
    }

    public function handleVerifiedWebhook(Request $r, StripeTestCheckout $stripe)
    {
        $e = $r->json()->all();
        if (($e['livemode'] ?? null) === false && in_array($e['type'] ?? '', ['checkout.session.completed', 'checkout.session.expired'], true)
            && data_get($e, 'data.object.metadata.visit_jordan_local_flight_test') === '1') {
            $s = $stripe->retrieve((string) data_get($e, 'data.object.id'));
            $this->reconcile((int) data_get($s, 'metadata.booking_id'), $s, $stripe);
        }

        return response()->json(['received' => true]);
    }

    public function mine(Request $r)
    {
        $bookings = Booking::where('user_id', $r->user()->id)->whereNotNull('local_flight_id')->latest()->paginate(15);

        return view('public.pages.local-flight-bookings', compact('bookings'));
    }

    public function show(Request $r, Booking $booking)
    {
        $this->own($r, $booking);

        return view('public.pages.local-flight-booking', ['b' => $booking->load(['payments', 'review'])]);
    }

    public function cancel(Request $r, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->own($r, $booking);
        $r->validate(['accept' => 'accepted']);
        $stripe->ensureConfigured();
        $claim = DB::transaction(function () use ($booking) {
            $b = Booking::lockForUpdate()->findOrFail($booking->id);
            abort_unless($b->status === 'confirmed' && $b->starts_at->gte(now()->addHours(48)), 409, 'Full refund requires at least 48 hours notice.');
            $p = $b->payments()->where('provider', 'stripe')->lockForUpdate()->firstOrFail();
            abort_unless($p->status === 'paid' && empty($b->booking_details['refund_state']), 409);
            $d = $b->booking_details;
            $d['refund_state'] = 'submitting';
            $b->forceFill(['booking_details' => $d])->save();

            return $b;
        });
        try {
            $intent = $claim->booking_details['stripe_payment_intent'];
            $units = $stripe->minorUnits((string) $claim->total_amount, 'JOD');
            $result = $stripe->refund($intent, $units, 'vj-local-flight-refund-'.$claim->id);
            DB::transaction(function () use ($claim, $result, $units, $intent) {
                $b = Booking::lockForUpdate()->findOrFail($claim->id);
                $d = $b->booking_details;
                $d['refund_id'] = $result['id'] ?? null;
                if (($result['status'] ?? '') === 'succeeded' && (int) ($result['amount'] ?? 0) === $units && strtoupper($result['currency'] ?? '') === 'JOD' && ($result['payment_intent'] ?? null) === $intent) {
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

        return redirect()->route('local-flights.booking', $booking->id);
    }

    public function review(Request $r, Booking $booking)
    {
        $this->own($r, $booking);
        abort_unless($booking->status === 'completed', 409);
        $d = $r->validate(['rating' => 'required|integer|min:1|max:5', 'comment' => 'nullable|string|max:2000']);
        DB::transaction(function () use ($booking,$d) {
            $b = Booking::lockForUpdate()->findOrFail($booking->id);
            abort_unless($b->status === 'completed' && ! $b->review()->exists(),409);
            Review::firstOrCreate(['booking_id' => $b->id],$d + ['is_active' => true]);
        });

        return back()->with('status','Review submitted.');
    }
}
