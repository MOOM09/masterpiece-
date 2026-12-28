<?php

namespace App\Http\Controllers;

use App\Models\OwnerWebsite;
use App\Services\AI\OwnerSiteCatalog;
use App\Services\StripeTestCheckout;
use App\Support\PartnerAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class WebsitePaymentController extends Controller
{
    public function checkout(Request $r, StripeTestCheckout $stripe)
    {
        $owner = PartnerAccess::owner($r);
        abort_unless($owner->portalCapabilities()['studio'], 403);
        $d = $r->validate(['months' => 'required|integer|in:1,3,6,12', 'checkout_key' => 'required|uuid']);
        $stripe->ensureConfigured();
        $plan = config('site_studio.plans.'.$d['months']);
        abort_unless(is_array($plan), 422);
        $amount = number_format((float) $plan['price'], 2, '.', '');
        $currency = strtoupper(config('site_studio.currency'));
        $stripe->minorUnits($amount, $currency);
        $payment = DB::transaction(function () use ($owner, $d, $amount, $currency) {
            $site = app(OwnerSiteCatalog::class)->workspaceSites($owner)->lockForUpdate()->firstOrFail();
            abort_unless($site->is_active && $site->trial_started_at, 409);
            $old = DB::table('website_checkout_payments')->where('checkout_key', $d['checkout_key'])->first();
            if ($old) {
                abort_unless($old->website_id == $site->id && $old->months == $d['months'], 409);

                return $old;
            }
            $pending = DB::table('website_checkout_payments')->where('website_id', $site->id)
                ->where('months', $d['months'])->where('status', 'pending')->latest('id')->first();
            if ($pending) {
                return $pending;
            }
            $id = DB::table('website_checkout_payments')->insertGetId([
                'website_id' => $site->id, 'checkout_key' => $d['checkout_key'], 'months' => $d['months'],
                'amount' => $amount, 'currency' => $currency, 'created_at' => now(), 'updated_at' => now(),
            ]);

            return DB::table('website_checkout_payments')->find($id);
        });
        if ($payment->status === 'paid') {
            return redirect()->route('owner.site-studio.index');
        }
        abort_unless($payment->status === 'pending', 409);
        if ($payment->session_id) {
            $s = $stripe->retrieve($payment->session_id);
        } else {
            $expires = Carbon::parse($payment->created_at)->addHour()->timestamp;
            abort_if($expires < now()->addMinutes(31)->timestamp, 409);
            $s = $stripe->create([
                'mode' => 'payment', 'payment_method_types' => ['card'], 'expires_at' => $expires,
                'customer_email' => $r->user()->email, 'client_reference_id' => (string) $payment->id,
                'metadata' => ['visit_jordan_website_test' => '1', 'website_payment_id' => (string) $payment->id],
                'line_items' => [['price_data' => ['currency' => strtolower($payment->currency),
                    'unit_amount' => $stripe->minorUnits((string) $payment->amount, $payment->currency),
                    'product_data' => ['name' => 'Visit Jordan Website Studio — '.$payment->months.' month(s)']], 'quantity' => 1]],
                'success_url' => route('owner.site-studio.payment.success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('owner.site-studio.index'),
            ], 'vj-website-'.$payment->id.'-'.$payment->checkout_key);
            abort_unless(is_string($s['id'] ?? null) && str_starts_with($s['id'], 'cs_test_'), 502);
            DB::transaction(function () use ($payment, $s) {
                $row = DB::table('website_checkout_payments')->where('id', $payment->id)->lockForUpdate()->first();
                abort_unless($row && (! $row->session_id || $row->session_id === $s['id']), 409);
                DB::table('website_checkout_payments')->where('id', $row->id)->update(['session_id' => $s['id'], 'updated_at' => now()]);
            });
        }
        if (($s['status'] ?? '') !== 'open') {
            $this->reconcile($s, $stripe);

            return redirect()->route('owner.site-studio.index');
        }
        abort_unless(is_string($s['url'] ?? null) && str_starts_with($s['url'], 'https://checkout.stripe.com/'), 502);

        return redirect()->away($s['url']);
    }

    public function success(Request $r, StripeTestCheckout $stripe)
    {
        $owner = PartnerAccess::owner($r);
        $s = $stripe->retrieve((string) $r->query('session_id', ''));
        $payment = DB::table('website_checkout_payments')->find((int) data_get($s, 'metadata.website_payment_id'));
        abort_unless($payment && OwnerWebsite::where('owner_id', $owner->id)->whereKey($payment->website_id)->exists(), 404);
        $this->reconcile($s, $stripe);

        return redirect()->route('owner.site-studio.index');
    }

    public function handleVerifiedWebhook(Request $r, StripeTestCheckout $stripe)
    {
        $event = $r->json()->all();
        if (($event['livemode'] ?? null) === false && in_array($event['type'] ?? '', ['checkout.session.completed', 'checkout.session.expired'], true)
            && data_get($event, 'data.object.metadata.visit_jordan_website_test') === '1') {
            $this->reconcile($stripe->retrieve((string) data_get($event, 'data.object.id')), $stripe);
        }

        return response()->json(['received' => true]);
    }

    public function reconcile(array $s, StripeTestCheckout $stripe): void
    {
        DB::transaction(function () use ($s, $stripe) {
            $payment = DB::table('website_checkout_payments')->where('id', (int) data_get($s, 'metadata.website_payment_id'))->lockForUpdate()->first();
            abort_unless($payment && $payment->session_id && $payment->session_id === ($s['id'] ?? null)
                && (string) $payment->id === (string) ($s['client_reference_id'] ?? '')
                && data_get($s, 'metadata.visit_jordan_website_test') === '1'
                && ($s['livemode'] ?? null) === false && ($s['mode'] ?? '') === 'payment'
                && strtoupper($s['currency'] ?? '') === $payment->currency
                && (int) ($s['amount_total'] ?? -1) === $stripe->minorUnits((string) $payment->amount, $payment->currency), 409);
            if ($payment->status !== 'pending') {
                return;
            }
            if (($s['status'] ?? '') === 'expired' && ($s['payment_status'] ?? '') === 'unpaid') {
                DB::table('website_checkout_payments')->where('id', $payment->id)->update(['status' => 'failed', 'updated_at' => now()]);

                return;
            }
            if (($s['status'] ?? '') !== 'complete' || ($s['payment_status'] ?? '') !== 'paid') {
                return;
            }
            $intent = $s['payment_intent'] ?? null;
            abort_unless(is_string($intent) && preg_match('/^pi_[A-Za-z0-9_]+$/D', $intent), 409);
            $site = OwnerWebsite::lockForUpdate()->findOrFail($payment->website_id);
            $base = now();
            foreach ([$site->trial_ends_at, $site->paid_until] as $date) {
                if ($date && $date->gt($base)) {
                    $base = $date->copy();
                }
            }
            $site->forceFill(['paid_until' => $base->addMonthsNoOverflow((int) $payment->months)])->save();
            DB::table('website_checkout_payments')->where('id', $payment->id)->update([
                'status' => 'paid', 'payment_intent' => $intent, 'paid_at' => now(), 'updated_at' => now(),
            ]);
        });
    }
}
