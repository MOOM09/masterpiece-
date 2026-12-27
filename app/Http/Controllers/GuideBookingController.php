<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Governorate;
use App\Models\Payment;
use App\Models\TourGuide;
use App\Models\User;
use App\Services\StripeTestCheckout;
use App\Support\GuideCatalog as Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class GuideBookingController extends Controller
{
    public function requestBooking(Request $r, TourGuide $guide, StripeTestCheckout $stripe)
    {
        $d = $r->validate(['starts_at' => 'required|date_format:Y-m-d\TH:i', 'unit' => 'required|in:day',
            'hours' => 'nullable|required_if:unit,hour|integer|min:1|max:8', 'party_size' => 'required|integer|min:1|max:30',
            'governorate_id' => 'required|integer|exists:governorates,id', 'language' => 'required|string|max:30',
            'notes' => 'nullable|string|max:1000', 'checkout_key' => 'required|uuid', 'accept' => 'accepted']);
        $start = Carbon::createFromFormat('Y-m-d\TH:i', $d['starts_at'], 'Asia/Amman')->setSecond(0)->setTimezone(config('app.timezone'));
        abort_unless($start->gt(now()->addHours(2)) && $start->lt(now()->addYear()), 422, 'Choose a date at least two hours in the future and within one year.');
        $hours = 8;
        $end = $start->copy()->addHours($hours);
        $b = DB::transaction(function () use ($r, $guide, $d, $start, $end, $hours, $stripe) {
            User::lockForUpdate()->findOrFail($r->user()->id);
            $old = Booking::where('user_id', $r->user()->id)->where('booking_type', 'tour_guide')->where('booking_details->checkout_key', $d['checkout_key'])->first();
            if ($old) {
                abort_unless($old->tour_guide_id == $guide->id, 409);

                return $old;
            }
            $g = Catalog::published()->lockForUpdate()->findOrFail($guide->id);
            abort_if($g->owner->user_id == $r->user()->id, 422, 'You cannot book your own guide profile.');
            abort_unless(in_array((int) $d['governorate_id'], $g->governorate_ids ?? [], true) && Governorate::whereKey($d['governorate_id'])->where('is_active', true)->exists()
                && in_array($d['language'], $g->languages ?? [], true) && $d['party_size'] <= $g->max_guests, 422, 'Choose a supported location, language and group size.');
            abort_if(Catalog::overlaps($g->id, $start, $end, null, true), 409, 'The guide already has an overlapping booking.');
            $price = $g->daily_price;
            $total = number_format((float) $price, 3, '.', '');
            $stripe->minorUnits($total, 'JOD');
            $b = new Booking;
            $b->forceFill(['user_id' => $r->user()->id, 'booking_type' => 'tour_guide', 'booking_source' => 'local', 'tour_guide_id' => $g->id,
                'starts_at' => $start, 'ends_at' => $end, 'party_size' => $d['party_size'], 'currency' => 'JOD', 'total_amount' => $total, 'status' => 'pending',
                'guide_request_status' => 'requested', 'notes' => $d['notes'] ?? null,
                'booking_details' => ['test_mode' => true, 'checkout_key' => $d['checkout_key'], 'guide_name' => $g->first_name.' '.$g->last_name,
                    'governorate_id' => (int) $d['governorate_id'], 'language' => $d['language'], 'unit' => $d['unit'], 'hours' => $hours, 'unit_price' => $price, 'refund_state' => null]])->save();

            return $b;
        });

        return redirect()->route('guides.booking', $b->id)->with('status', 'Request submitted. Wait for the guide to approve before paying.');
    }

    public function decision(Request $r, Booking $booking)
    {
        $d = $r->validate(['decision' => 'required|in:approved,rejected']);
        abort_unless(Catalog::managed($booking), 404);
        DB::transaction(function () use ($r, $booking, $d) {
            $g = TourGuide::lockForUpdate()->findOrFail($booking->tour_guide_id);
            $u = $r->user();
            abort_unless($u->is_active && (($u->isAdmin() && $g->demo_key) || ($u->isOwner() && $u->isFullyVerified() && $g->owner->user_id == $u->id)), 403);
            $b = Booking::lockForUpdate()->findOrFail($booking->id);
            abort_unless($b->status === 'pending' && $b->guide_request_status === 'requested', 409, 'Request already decided.');
            if ($d['decision'] === 'rejected') {
                $b->forceFill(['status' => 'cancelled', 'guide_request_status' => 'rejected', 'cancelled_at' => now()])->save();

                return;
            }
            abort_unless(Catalog::published()->whereKey($g->id)->exists() && $b->starts_at->gt(now()->addHours(2)), 409, 'Guide or date unavailable.');
            abort_if(Catalog::overlaps($g->id, $b->starts_at, $b->ends_at, $b->id, true), 409, 'Overlapping approved request or confirmed booking.');
            $deadline = now()->addHours(24);
            $latest = $b->starts_at->copy()->subHour();
            if ($deadline->gt($latest)) {
                $deadline = $latest;
            }
            $b->forceFill(['guide_request_status' => 'approved', 'guide_payment_deadline' => $deadline])->save();
        });

        return back()->with('status', 'Request decision saved.');
    }

    private function own(Request $r, Booking $b): void
    {
        abort_unless(Catalog::managed($b) && $b->user_id == $r->user()->id, 404);
    }

    public function withdraw(Request $r, Booking $booking)
    {
        $this->own($r, $booking);
        DB::transaction(function () use ($booking) {
            $b = Booking::lockForUpdate()->findOrFail($booking->id);
            abort_unless($b->status === 'pending' && in_array($b->guide_request_status, ['requested', 'approved'], true)
                && ! $b->guide_checkout_started_at && ! $b->payments()->exists(), 409, 'Resolve Stripe checkout first.');
            $b->forceFill(['status' => 'cancelled', 'guide_request_status' => 'withdrawn', 'cancelled_at' => now()])->save();
        });

        return redirect()->route('guides.booking', $booking->id);
    }

    private function open(Booking $b, StripeTestCheckout $stripe)
    {
        $stripe->ensureConfigured();
        $b = DB::transaction(function () use ($b) {
            $locked = Booking::lockForUpdate()->findOrFail($b->id);
            abort_unless($locked->status === 'pending' && $locked->guide_request_status === 'approved', 409, 'Guide approval is required before payment.');
            abort_unless($locked->guide_payment_deadline?->isFuture(), 409, 'Approval payment window expired.');
            if (! $locked->guide_checkout_started_at) {
                abort_if($locked->guide_payment_deadline->lt(now()->addMinutes(31)), 409, 'Not enough time remains to open checkout.');
                $locked->forceFill(['guide_checkout_started_at' => now()])->save();
            }

            return $locked;
        });
        $p = $b->payments()->where('provider', 'stripe')->first();
        if ($p) {
            $session = $stripe->retrieve($p->provider_payment_id);
        } else {
            // Persist the claim before the network call. Never release an uncertain payment hold blindly.
            $expires = min($b->guide_checkout_started_at->copy()->addHour()->timestamp, $b->guide_payment_deadline->timestamp);
            abort_if($expires < now()->addMinutes(31)->timestamp, 409, 'Checkout setup expired. Contact support to resolve this hold.');
            $session = $stripe->create(['mode' => 'payment', 'payment_method_types' => ['card'], 'expires_at' => $expires,
                'client_reference_id' => (string) $b->id, 'customer_email' => $b->user->email,
                'metadata' => ['booking_id' => (string) $b->id, 'visit_jordan_guide_test' => '1'],
                'line_items' => [['price_data' => ['currency' => 'jod', 'unit_amount' => $stripe->minorUnits((string) $b->total_amount, 'JOD'),
                    'product_data' => ['name' => 'Visit Jordan — test guide booking']], 'quantity' => 1]],
                'success_url' => route('guides.success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('guides.booking', $b->id)], 'vj-guide-'.$b->id.'-'.$b->booking_details['checkout_key']);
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

            return redirect()->route('guides.booking', $b->id);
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

        return redirect()->route('guides.booking', $b->id);
    }

    public function reconcile(int $id, array $s, StripeTestCheckout $stripe): void
    {
        DB::transaction(function () use ($id, $s, $stripe) {
            $b = Booking::lockForUpdate()->findOrFail($id);
            abort_unless($b->booking_type === 'tour_guide' && $b->guide_request_status !== null && ($b->booking_details['test_mode'] ?? false) === true
                && data_get($s, 'metadata.visit_jordan_guide_test') === '1' && (string) ($s['client_reference_id'] ?? '') === (string) $id
                && ($s['mode'] ?? '') === 'payment' && ($s['livemode'] ?? null) === false, 409);
            $p = $b->payments()->where('provider', 'stripe')->where('provider_payment_id', $s['id'])->lockForUpdate()->firstOrFail();
            abort_unless((int) ($s['amount_total'] ?? -1) === $stripe->minorUnits((string) $b->total_amount, 'JOD') && strtoupper($s['currency'] ?? '') === 'JOD', 409);
            if ($b->status !== 'pending' || $p->status !== 'pending') {
                return;
            }
            if (($s['status'] ?? '') === 'expired' && ($s['payment_status'] ?? '') === 'unpaid') {
                $p->forceFill(['status' => 'failed'])->save();
                $b->forceFill(['status' => 'failed', 'guide_request_status' => 'expired'])->save();

                return;
            }
            if (($s['status'] ?? '') !== 'complete' || ($s['payment_status'] ?? '') !== 'paid') {
                return;
            }
            abort_unless($b->guide_request_status === 'approved', 409);
            $intent = $s['payment_intent'] ?? null;
            abort_unless(is_string($intent) && str_starts_with($intent, 'pi_'), 409);
            $d = $b->booking_details;
            $d['stripe_payment_intent'] = $intent;
            $p->forceFill(['status' => 'paid', 'paid_at' => now()])->save();
            $b->forceFill(['status' => 'confirmed', 'external_booking_reference' => 'VJ-GUIDE-'.$id, 'booking_details' => $d])->save();
        });
    }

    public function refresh(Request $r, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->own($r, $booking);
        $p = $booking->payments()->where('provider', 'stripe')->first();
        if ($p && $booking->status === 'pending') {
            $this->reconcile($booking->id, $stripe->retrieve($p->provider_payment_id), $stripe);
        }

        return redirect()->route('guides.booking', $booking->id);
    }

    public function abandon(Request $r, Booking $booking, StripeTestCheckout $stripe)
    {
        $this->own($r, $booking);
        abort_unless($booking->status === 'pending' && $booking->guide_request_status === 'approved', 409);
        $p = $booking->payments()->where('provider', 'stripe')->firstOrFail();
        $s = $stripe->retrieve($p->provider_payment_id);
        if (($s['status'] ?? '') === 'open') {
            $s = $stripe->expire($p->provider_payment_id);
        }
        $this->reconcile($booking->id, $s, $stripe);

        return redirect()->route('guides.booking', $booking->id);
    }

    public function webhook(Request $r, StripeTestCheckout $stripe)
    {
        abort_unless($stripe->validWebhook($r->getContent(), (string) $r->header('Stripe-Signature'), false, false, true), 400);

        return $this->handleVerifiedWebhook($r, $stripe);
    }

    public function handleVerifiedWebhook(Request $r, StripeTestCheckout $stripe)
    {
        $e = $r->json()->all();
        if (($e['livemode'] ?? null) === false && in_array($e['type'] ?? '', ['checkout.session.completed', 'checkout.session.expired'], true)
            && data_get($e, 'data.object.metadata.visit_jordan_guide_test') === '1') {
            $s = $stripe->retrieve((string) data_get($e, 'data.object.id'));
            $this->reconcile((int) data_get($s, 'metadata.booking_id'), $s, $stripe);
        }

        return response()->json(['received' => true]);
    }

    public function mine(Request $r)
    {
        $bookings = Booking::where('user_id', $r->user()->id)->where('booking_type', 'tour_guide')->whereNotNull('guide_request_status')
            ->with(['payments', 'tourGuide'])->latest()->paginate(10);

        return view('public.pages.guide-bookings', compact('bookings'));
    }

    public function show(Request $r, Booking $booking)
    {
        $this->own($r, $booking);

        return view('public.pages.guide-booking', ['b' => $booking->load(['payments', 'review', 'tourGuide'])]);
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
            $result = $stripe->refund($intent, $units, 'vj-guide-refund-'.$claim->id);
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

        return redirect()->route('guides.booking',$booking->id);
    }
}
