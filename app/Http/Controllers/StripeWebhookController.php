<?php

namespace App\Http\Controllers;

use App\Services\StripeTestCheckout;
use Illuminate\Http\Request;

class StripeWebhookController extends Controller
{
    public function __invoke(Request $request, StripeTestCheckout $stripe)
    {
        abort_unless($stripe->validWebhook($request->getContent(), (string) $request->header('Stripe-Signature')), 400);
        $event = $request->json()->all();
        if (($event['livemode'] ?? null) !== false || ! in_array($event['type'] ?? '', ['checkout.session.completed', 'checkout.session.expired'], true)) {
            return response()->json(['received' => true]);
        }
        $handlers = [
            'visit_jordan_test' => FlightCheckoutController::class,
            'visit_jordan_hotel_test' => HotelBookingController::class,
            'visit_jordan_guide_test' => GuideBookingController::class,
            'visit_jordan_program_test' => ProgramBookingController::class,
            'visit_jordan_local_flight_test' => LocalFlightController::class,
            'visit_jordan_restaurant_test' => RestaurantBookingController::class,
            'visit_jordan_website_test' => WebsitePaymentController::class,
        ];
        $matched = array_filter($handlers, fn ($class, $marker) => data_get($event, 'data.object.metadata.'.$marker) === '1', ARRAY_FILTER_USE_BOTH);
        abort_if(count($matched) > 1, 400);
        if ($matched) {
            $class = reset($matched);
            if ($class === HotelBookingController::class) {
                return app($class)->handleVerifiedWebhook($request, $stripe, app(\App\Services\HotelbedsService::class));
            }

            return app($class)->handleVerifiedWebhook($request, $stripe);
        }

        return response()->json(['received' => true]);
    }
}
