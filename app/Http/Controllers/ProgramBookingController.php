<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\ProgramDeparture;
use App\Models\User;
use App\Services\StripeTestCheckout;
use App\Support\ProgramCatalog;
use App\Support\PublicContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProgramBookingController extends Controller
{
    public function checkout(Request $r, ProgramDeparture $departure, StripeTestCheckout $stripe)
    {
        $d = $r->validate(['party_size' => 'required|integer|min:1|max:20', 'price' => 'required|numeric|min:1', 'checkout_key' => 'required|uuid', 'accept' => 'accepted']);
        $stripe->ensureConfigured();
        $booking = DB::transaction(function () use ($r, $departure, $d, $stripe) {
            User::whereKey($r->user()->id)->lockForUpdate()->firstOrFail();
            $old = Booking::where('user_id', $r->user()->id)->where('booking_type', 'tourism_program')
                ->where('booking_details->checkout_key', $d['checkout_key'])->first();
            if ($old) {
                abort_unless($old->program_departure_id == $departure->id && $old->party_size == (int) $d['party_size'] && $old->status === 'pending', 409, 'Checkout already used.');

                return $old;
            }
            $p = ProgramCatalog::published()->lockForUpdate()->findOrFail($departure->tourism_program_id);
            $dep = ProgramDeparture::where('tourism_program_id', $p->id)->lockForUpdate()->findOrFail($departure->id);
            abort_unless($dep->is_active && $dep->starts_at->gt(now()->addHour()), 409, 'This departure is no longer bookable.');
            abort_unless($stripe->minorUnits((string) $d['price'], 'JOD') === $stripe->minorUnits((string) $dep->price_per_person, 'JOD'), 409, 'Price changed. Return to the program details.');
            abort_unless($dep->remaining(true) >= (int) $d['party_size'], 409, 'Not enough available seats.');
            $total = number_format((float) $dep->price_per_person * (int) $d['party_size'], 3, '.', '');
            $stripe->minorUnits($total, 'JOD');
            $b = new Booking;
            $b->forceFill(['user_id' => $r->user()->id, 'booking_type' => 'tourism_program', 'booking_source' => 'local',
                'tourism_program_id' => $p->id, 'program_departure_id' => $dep->id, 'starts_at' => $dep->starts_at, 'ends_at' => $dep->ends_at,
                'party_size' => $d['party_size'], 'total_amount' => $total, 'currency' => 'JOD', 'status' => 'pending',
                'booking_details' => ['test_mode' => true, 'checkout_key' => $d['checkout_key'], 'program_name' => PublicContent::text($p->name),
                    'price_per_person' => (string) $dep->price_per_person, 'company_id' => $p->company_id,
                    'destinations' => $p->destinations, 'inclusions' => $p->inclusions, 'refund_state' => null]])->save();

            return $b;
        });

        return $this->open($booking, $stripe);
    }

    private function own(Request $r, Booking $b): void
    {
        abort_unless($b->user_id == $r->user()->id && $b->booking_type === 'tourism_program'
            && $b->program_departure_id && ($b->booking_details['test_mode'] ?? false) === true, 404);
    }

    private function open(Booking $b, StripeTestCheckout $stripe)
    {
        abort_unless($b->status === 'pending' && $b->starts_at->gt(now()->addHour()), 409, 'Checkout is no longer available.');
        $p = $b->payments()->where('provider', 'stripe')->first();
        if ($p) {
            $session = $stripe->retrieve($p->provider_payment_id);
        } else {
            abort_if($b->created_at->lt(now()->subHours(23)), 409, 'This checkout requires manual review.');
            // Fixed expiry keeps the same request parameters on retries.
            $expires = $b->created_at->copy()->addHour()->timestamp;
            abort_if($expires < now()->addMinutes(31)->timestamp, 409, 'Checkout setup expired. Contact support to release this hold.');
            $session = $stripe->create(['mode' => 'payment', 'payment_method_types' => ['card'], 'expires_at' => $expires,
                'client_reference_id' => (string) $b->id, 'customer_email' => $b->user->email,
                'metadata' => ['booking_id' => (string) $b->id, 'visit_jordan_program_test' => '1'],
                'line_items' => [['price_data' => ['currency' => 'jod', 'unit_amount' => $stripe->minorUnits((string) $b->total_amount, 'JOD'),
                    'product_data' => ['name' => 'Visit Jordan — test tourism program']], 'quantity' => 1]],
                'success_url' => route('programs.success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('programs.booking', $b->id)], 'vj-program-'.$b->id.'-'.$b->booking_details['checkout_key']);
            abort_unless(is_string($session['id'] ?? null) && str_starts_with($session['id'], 'cs_test_'), 502);
            DB::transaction(function () use ($b, $session) {
                $locked = Booking::lockForUpdate()->findOrFail($b->id);
                $p = $locked->payments()->where('provider', 'stripe')->first();
                if ($p) {
                    abort_unless($p->provider_payment_id === $session['id'], 409);

                    return;
                }
                (new Payment)->forceFill(['booking_id' => $b->id, 'provider' => 'stripe', 'provider_payment_id' => $session['id'],
                    'amount' => $b->total_amount, 'currency' => 'JOD', 'status' => 'pending'])->save();
            });
        }
        if (($session['status'] ?? '') !== 'open') {
            $this->reconcile($b->id, $session, $stripe);

            return redirect()->route('programs.booking', $b->id);
        }
        abort_unless(is_string($session['url'] ?? null) && str_starts_with($session['url'], 'https://checkout.stripe.com/'), 502);

        return redirect()->away($session['url']);
    }

    public function resume(Request $r, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->own($r, $booking);

        return $this->open($booking, $stripe);
    }

    public function success(Request $r, StripeTestCheckout $stripe)
    {
        $session = $stripe->retrieve((string) $r->query('session_id', ''));
        $b = Booking::findOrFail(data_get($session, 'metadata.booking_id', 0));
        $this->own($r, $b);
        $this->reconcile($b->id, $session, $stripe);

        return redirect()->route('programs.booking', $b->id);
    }

    public function reconcile(int $id, array $s, StripeTestCheckout $stripe): void
    {
        DB::transaction(function () use ($id, $s, $stripe) {
            $b = Booking::lockForUpdate()->findOrFail($id);
            abort_unless($b->booking_type === 'tourism_program' && $b->program_departure_id && ($b->booking_details['test_mode'] ?? false) === true
                && data_get($s, 'metadata.visit_jordan_program_test') === '1' && (string) ($s['client_reference_id'] ?? '') === (string) $id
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
            $b->forceFill(['status' => 'confirmed', 'external_booking_reference' => 'VJ-PROGRAM-'.$id, 'booking_details' => $d])->save();
        });
    }

    public function refresh(Request $r, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->own($r, $booking);
        $p = $booking->payments()->where('provider', 'stripe')->first();
        if ($p && $booking->status === 'pending') {
            $this->reconcile($booking->id, $stripe->retrieve($p->provider_payment_id), $stripe);
        }

        return redirect()->route('programs.booking', $booking->id);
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

        return redirect()->route('programs.booking', $booking->id);
    }

    public function webhook(Request $r, StripeTestCheckout $stripe)
    {
        abort_unless($stripe->validWebhook($r->getContent(), (string) $r->header('Stripe-Signature'), false, true), 400);

        return $this->handleVerifiedWebhook($r, $stripe);
    }

    public function handleVerifiedWebhook(Request $r, StripeTestCheckout $stripe)
    {
        $e = $r->json()->all();
        if (($e['livemode'] ?? null) === false && in_array($e['type'] ?? '', ['checkout.session.completed', 'checkout.session.expired'], true)
            && data_get($e, 'data.object.metadata.visit_jordan_program_test') === '1') {
            $s = $stripe->retrieve((string) data_get($e, 'data.object.id'));
            $this->reconcile((int) data_get($s, 'metadata.booking_id'), $s, $stripe);
        }

        return response()->json(['received' => true]);
    }

    public function mine(Request $r)
    {
        $bookings = Booking::where('user_id', $r->user()->id)->where('booking_type', 'tourism_program')->whereNotNull('program_departure_id')
            ->with(['payments', 'tourismProgram'])->latest()->paginate(10);

        return view('public.pages.program-bookings', compact('bookings'));
    }

    public function show(Request $r, Booking $booking)
    {
        $this->own($r, $booking);

        return view('public.pages.program-booking', ['b' => $booking->load(['payments', 'review', 'tourismProgram'])]);
    }

    public function cancel(Request $r, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->own($r, $booking);
        $r->validate(['accept' => 'accepted']);
        $stripe->ensureConfigured();
        $claim = DB::transaction(function () use ($booking) {
            $b = Booking::lockForUpdate()->findOrFail($booking->id);
            abort_unless($b->status === 'confirmed' && $b->starts_at->gte(now()->addHours(48)), 409, 'Full-refund cancellation requires at least 48 hours before departure.');
            $p = $b->payments()->where('provider', 'stripe')->lockForUpdate()->firstOrFail();
            abort_unless($p->status === 'paid' && empty($b->booking_details['refund_state']), 409, 'Refund already submitted or requires review.');
            $d = $b->booking_details;
            $d['refund_state'] = 'submitting';
            $b->forceFill(['booking_details' => $d])->save();

            return $b;
        });
        try {
            $intent = $claim->booking_details['stripe_payment_intent'];
            $units = $stripe->minorUnits((string) $claim->total_amount, 'JOD');
            $result = $stripe->refund($intent, $units, 'vj-program-refund-'.$claim->id);
            DB::transaction(function () use ($claim, $result, $units, $intent) {
                $b = Booking::lockForUpdate()->findOrFail($claim->id);
                $d = $b->booking_details;
                $d['refund_id'] = $result['id'] ?? null;
                if (($result['status'] ?? '') === 'succeeded' && (int) ($result['amount'] ?? 0) === $units && strtoupper($result['currency'] ?? '') === 'JOD'
                    && ($result['payment_intent'] ?? null) === $intent) {
                    $b->payments()->where('provider', 'stripe')->where('status', 'paid')->update(['status' => 'refunded', 'refunded_amount' => $b->total_amount]);
                    $d['refund_state'] = 'done';
                    $b->forceFill(['status' => 'cancelled', 'cancelled_at' => now(), 'booking_details' => $d])->save();
                } else {
                    $d['refund_state'] = 'review_required';
                    $b->forceFill(['booking_details' => $d])->save();
                }
            });
        } catch (\Throwable $e) {
            $b = Booking::findOrFail($claim->id);
            $d = $b->booking_details;
            $d['refund_state'] = 'review_required';
            $b->forceFill(['booking_details' => $d])->save();
        }

        return redirect()->route('programs.booking',$booking->id);
    }
}
