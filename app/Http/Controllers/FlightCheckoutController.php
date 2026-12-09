<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Services\DuffelService;
use App\Services\StripeTestCheckout;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class FlightCheckoutController extends Controller
{
    public function store(Request $request, DuffelService $duffel, StripeTestCheckout $stripe)
    {
        $input = $request->validate([
            'offer_id' => ['required','string','regex:/^off_[A-Za-z0-9]+$/','max:191'],
            'checkout_key' => ['required','uuid'],
            'amount' => ['required','string','regex:/^[0-9]+(?:\.[0-9]{1,3})?$/','max:16'],
            'currency' => ['required','string','regex:/^[A-Z]{3}$/'],
            'passengers' => ['required','array','min:1','max:9'],
            'passengers.*' => ['array:given_name,family_name'],
            'passengers.*.given_name' => ['required','string','max:100'],
            'passengers.*.family_name' => ['required','string','max:100'],
        ]);
        $stripe->ensureConfigured();
        $user = $request->user();
        $offer = $duffel->offer($input['offer_id']);
        abort_unless($offer['expires_at'] && Carbon::parse($offer['expires_at'])->isFuture(),410,'This offer expired. Search again.');
        $first = $offer['slices'][0] ?? [];
        $jordan = ['AMM','ADJ','AQJ'];
        abort_unless(in_array($first['origin'] ?? '',$jordan,true) || in_array($first['destination'] ?? '',$jordan,true),422,'Only flights to or from Jordan are supported.');
        abort_unless($offer['passenger_count'] === count($input['passengers']),422,'Passenger count does not match the offer.');
        $units = $stripe->minorUnits($offer['total_amount'],$offer['total_currency']);
        abort_unless($input['currency'] === $offer['total_currency'] && $stripe->minorUnits($input['amount'],$input['currency']) === $units,409,'The price changed. Reopen the flight details before paying.');

        // Serialize repeat attempts for the same traveler; store only the demo data needed.
        $booking = DB::transaction(function () use ($user,$input,$offer) {
            User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $existing = Booking::where('user_id',$user->id)->where('booking_type','flight')
                ->where('booking_details->checkout_key',$input['checkout_key'])->first();
            if ($existing) {
                abort_unless($existing->status === 'pending' && $existing->external_item_id === $offer['id']
                    && $existing->booking_details['passengers'] == $input['passengers']
                    && $existing->currency === $offer['total_currency']
                    && (float)$existing->total_amount === (float)$offer['total_amount'],409,'Checkout changed. Reopen the flight details.');
                return $existing;
            }
            $booking = new Booking();
            $booking->forceFill([
                'user_id'=>$user->id,'booking_type'=>'flight','booking_source'=>'local',
                'external_provider'=>'duffel_test_simulation','external_item_id'=>$offer['id'],
                'party_size'=>$offer['passenger_count'],'total_amount'=>$offer['total_amount'],'currency'=>$offer['total_currency'],
                'status'=>'pending',
                'booking_details'=>['test_mode'=>true,'checkout_key'=>$input['checkout_key'],'passengers'=>$input['passengers'],'offer'=>$offer],
            ])->save();
            return $booking;
        });
        $session = $stripe->create([
            'mode'=>'payment','payment_method_types'=>['card'],
            'client_reference_id'=>(string)$booking->id,
            'customer_email'=>$user->email,
            'metadata'=>['booking_id'=>(string)$booking->id,'visit_jordan_test'=>'1'],
            'line_items'=>[[
                'price_data'=>['currency'=>strtolower($booking->currency),'unit_amount'=>$units,
                    'product_data'=>['name'=>'Visit Jordan — simulated flight booking']],
                'quantity'=>1,
            ]],
            'success_url'=>route('flights.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'=>route('flights.cancel'),
        ], 'visit-jordan-flight-'.$booking->id.'-'.$input['checkout_key']);
        abort_unless(is_string($session['id'] ?? null) && str_starts_with($session['id'],'cs_test_')
            && is_string($session['url'] ?? null) && str_starts_with($session['url'],'https://checkout.stripe.com/'),502,'Invalid Stripe checkout response.');
        DB::transaction(function () use ($booking,$session) {
            $locked = Booking::lockForUpdate()->findOrFail($booking->id);
            $payment = Payment::where('booking_id',$locked->id)->where('provider','stripe')->first();
            if ($payment) {
                abort_unless($payment->provider_payment_id === $session['id'],409,'Checkout already exists.');
                return;
            }
            (new Payment())->forceFill(['booking_id'=>$locked->id,'provider'=>'stripe','provider_payment_id'=>$session['id'],
                'amount'=>$locked->total_amount,'currency'=>$locked->currency,'status'=>'pending'])->save();
        });
        return response()->json(['data'=>['checkout_url'=>$session['url']]]);
    }

    public function success(Request $request, StripeTestCheckout $stripe)
    {
        $session = $stripe->retrieve((string)$request->query('session_id',''));
        $booking = Booking::where('user_id',$request->user()->id)->whereKey($session['metadata']['booking_id'] ?? 0)->firstOrFail();
        $booking = $this->reconcile($session,$stripe,$booking->id);
        return view('public.pages.flight-payment-result',['booking'=>$booking,'cancelled'=>false]);
    }

    public function cancel()
    {
        return view('public.pages.flight-payment-result',['booking'=>null,'cancelled'=>true]);
    }

    public function webhook(Request $request, StripeTestCheckout $stripe)
    {
        abort_unless($stripe->validWebhook($request->getContent(),(string)$request->header('Stripe-Signature')),400);
        $event = $request->json()->all();
        if (($event['livemode'] ?? null) === false && ($event['type'] ?? '') === 'checkout.session.completed'
            && data_get($event,'data.object.metadata.visit_jordan_test') === '1') {
            $session = $stripe->retrieve((string)data_get($event,'data.object.id'));
            $this->reconcile($session,$stripe,(int)data_get($session,'metadata.booking_id'));
        }
        return response()->json(['received'=>true]);
    }

    private function reconcile(array $session, StripeTestCheckout $stripe, int $id): Booking
    {
        return DB::transaction(function () use ($session,$stripe,$id) {
            $booking = Booking::lockForUpdate()->findOrFail($id);
            abort_unless($booking->booking_type === 'flight' && $booking->external_provider === 'duffel_test_simulation'
                && ($session['metadata']['visit_jordan_test'] ?? null) === '1'
                && (string)($session['client_reference_id'] ?? '') === (string)$booking->id
                && ($session['mode'] ?? '') === 'payment',404);
            $payment = Payment::where('booking_id',$booking->id)->where('provider','stripe')
                ->where('provider_payment_id',$session['id'])->lockForUpdate()->firstOrFail();
            abort_unless((int)($session['amount_total'] ?? -1) === $stripe->minorUnits((string)$booking->total_amount,$booking->currency)
                && strtoupper($session['currency'] ?? '') === $booking->currency,409,'Payment amount does not match the booking.');
            if (($session['payment_status'] ?? '') === 'paid' && ($session['status'] ?? '') === 'complete') {
                if ($payment->status === 'pending') $payment->forceFill(['status'=>'paid','paid_at'=>now()])->save();
                if ($booking->status === 'pending' && $payment->status === 'paid') {
                    $booking->forceFill(['status'=>'confirmed','external_booking_reference'=>'VJ-TEST-'.$booking->id])->save();
                }
            }
            return $booking;
        });
    }
}
