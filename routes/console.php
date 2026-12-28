<?php

use App\Http\Controllers\GuideBookingController;
use App\Http\Controllers\LocalFlightController;
use App\Http\Controllers\ProgramBookingController;
use App\Models\Booking;
use App\Services\DynamicTranslation;
use App\Services\PartnerNotifications;
use App\Services\StripeTestCheckout;
use App\Support\BookingPolicy;
use App\Support\TranslationFields;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('programs:reconcile', function () {
    $stripe = app(StripeTestCheckout::class);
    $controller = app(ProgramBookingController::class);
    Booking::where('booking_type', 'tourism_program')->whereNotNull('program_departure_id')
        ->where('status', 'pending')->where('created_at', '<', now()->subMinutes(5))->with('payments')
        ->chunkById(50, function ($bookings) use ($stripe, $controller) {
            foreach ($bookings as $b) {
                $p = $b->payments->firstWhere('provider', 'stripe');
                if (! $p) {
                    continue;
                } // Unknown checkout creation outcome requires manual review.
                try {
                    $controller->reconcile($b->id, $stripe->retrieve($p->provider_payment_id), $stripe);
                } catch (Throwable $e) {
                    $this->warn('Could not reconcile program booking #'.$b->id);
                }
            }
        });
    Booking::where('booking_type', 'tourism_program')->whereNotNull('program_departure_id')
        ->where('status', 'confirmed')->where('ends_at', '<=', now())->whereNull('booking_details->refund_state')
        ->update(['status' => 'completed']);
    $this->info('Program booking reconciliation finished.');
})->purpose('Verify outstanding program payments and complete ended programs');

Schedule::command('programs:reconcile')->everyTenMinutes()->withoutOverlapping();

Artisan::command('guides:reconcile', function () {
    $stripe = app(StripeTestCheckout::class);
    $ctl = app(GuideBookingController::class);
    // Release only requests that never started Checkout. Unknown payment outcomes are not released blindly.
    Booking::where('booking_type', 'tour_guide')->where('status', 'pending')
        ->where('guide_request_status', 'requested')->where('starts_at', '<=', now()->addHours(2))
        ->update(['status' => 'failed', 'guide_request_status' => 'expired']);
    Booking::where('booking_type', 'tour_guide')->where('status', 'pending')
        ->where('guide_request_status', 'approved')->where('guide_payment_deadline', '<=', now())
        ->whereNull('guide_checkout_started_at')->whereDoesntHave('payments')
        ->update(['status' => 'failed', 'guide_request_status' => 'expired']);
    Booking::where('booking_type', 'tour_guide')->where('status', 'pending')
        ->where('guide_request_status', 'approved')->with('payments')
        ->chunkById(50, function ($rows) use ($stripe, $ctl) {
            foreach ($rows as $b) {
                $p = $b->payments->firstWhere('provider', 'stripe');
                if (! $p) {
                    continue;
                }
                try {
                    $s = $stripe->retrieve($p->provider_payment_id);
                    if ($b->guide_payment_deadline?->isPast() && ($s['status'] ?? '') === 'open') {
                        $s = $stripe->expire($p->provider_payment_id);
                    }
                    $ctl->reconcile($b->id, $s, $stripe);
                } catch (Throwable $e) {
                    $this->warn('Guide payment needs review #'.$b->id);
                }
            }
        });
    Booking::where('booking_type', 'tour_guide')->where('guide_request_status', 'approved')
        ->where('status', 'confirmed')->where('ends_at', '<=', now())
        ->whereNull('booking_details->refund_state')->update(['status' => 'completed']);
    $this->info('Guide reconciliation finished.');
})->purpose('Reconcile guide requests and payments');
Schedule::command('guides:reconcile')->everyTenMinutes()->withoutOverlapping();

Artisan::command('partners:notify', function () {
    PartnerNotifications::scan();
    PartnerNotifications::deliver();
    $this->info('Partner notifications processed.');
})->purpose('Process booking status updates and selected notification channel');
Schedule::command('partners:notify')->everyFiveMinutes()->withoutOverlapping();

Artisan::command('local-flights:reconcile', function () {
    $stripe = app(StripeTestCheckout::class);
    $ctl = app(LocalFlightController::class);
    Booking::whereNotNull('local_flight_id')->where('status', 'pending')->whereNull('local_checkout_started_at')
        ->where('created_at', '<', now()->subMinutes(15))->whereDoesntHave('payments')->update(['status' => 'failed']);
    Booking::whereNotNull('local_flight_id')->where('status', 'pending')->with('payments')->chunkById(50, function ($rows) use ($stripe, $ctl) {
        foreach ($rows as $b) {
            $p = $b->payments->firstWhere('provider', 'stripe');
            if (! $p) {
                continue;
            }
            try {
                $ctl->reconcile($b->id, $stripe->retrieve($p->provider_payment_id), $stripe);
            } catch (Throwable $e) {
                $this->warn('Local flight payment needs review #'.$b->id);
            }
        }
    });
    $this->info('Local flight reconciliation finished.');
})->purpose('Verify local flight payment sessions');
Schedule::command('local-flights:reconcile')->everyFiveMinutes()->withoutOverlapping();

Artisan::command('translations:backfill', function () {
    foreach (TranslationFields::MODELS as [$class,$fields]) {
        $class::query()->chunkById(100, function ($rows) {
            foreach ($rows as $row) {
                DB::transaction(function () use ($row) {
                    $m = $row->newQuery()->lockForUpdate()->find($row->id);
                    if (! $m) {
                        return;
                    }
                    TranslationFields::capture($m, true);
                    $m->saveQuietly();
                });
            }
        });
    }
    $this->info('Existing content queued for translation.');
})->purpose('Queue existing untranslated catalog content');
Artisan::command('translations:work {--limit=15}', function () {
    $this->info('Processed '.app(DynamicTranslation::class)->work(max(1, min(50, (int) $this->option('limit')))).' translation entries.');
})->purpose('Process cached or new translations with backoff');
Schedule::command('translations:work --limit=10')->everyMinute()->withoutOverlapping();

Artisan::command('bookings:backfill-flight-dates', function () {
    Booking::where('external_provider', 'duffel_test_simulation')->whereNull('starts_at')->chunkById(100, function ($rows) {
        foreach ($rows as $b) {
            [$start,$end] = BookingPolicy::flightDates($b->booking_details['offer'] ?? []);
            if ($start) {
                $b->forceFill(['starts_at' => $start, 'ends_at' => $end])->save();
            }
        }
    });
    $this->info('Known flight dates backfilled; uncertain timezones were not guessed.');
});

Artisan::command('bookings:complete-ended', function () {
    Booking::whereIn('booking_type', ['hotel', 'flight', 'restaurant'])->where('status', 'confirmed')
        ->where('booking_details->test_mode', true)->whereNull('booking_details->refund_state')
        ->whereHas('payments', fn ($q) => $q->where('status', 'paid'))->whereNotNull('ends_at')
        ->where('ends_at', '<=', now())->chunkById(100, function ($rows) {
            foreach ($rows as $row) {
                DB::transaction(function () use ($row) {
                    $b = Booking::lockForUpdate()->find($row->id);
                    if (! $b || $b->status !== 'confirmed' || ! empty($b->booking_details['refund_state']) || ! $b->payments()->where('status', 'paid')->exists()) {
                        return;
                    }
                    if ($b->booking_type === 'hotel' && ($b->booking_details['provider_state'] ?? '') !== 'confirmed') {
                        return;
                    }
                    if ($b->ends_at?->lte(now())) {
                        $b->forceFill(['status' => 'completed'])->save();
                    }
                });
            }
        });
})->purpose('Complete ended confirmed test bookings');
Schedule::command('bookings:complete-ended')->everyTenMinutes()->withoutOverlapping();

Artisan::command('restaurants:reconcile', function () {
    $stripe = app(StripeTestCheckout::class);
    $controller = app(\App\Http\Controllers\RestaurantBookingController::class);
    Booking::where('booking_type', 'restaurant')->where('booking_details->restaurant_checkout', true)
        ->where('status', 'pending')->where('created_at', '<', now()->subMinutes(5))->with('payments')
        ->chunkById(50, function ($bookings) use ($stripe, $controller) {
            foreach ($bookings as $booking) {
                $payment = $booking->payments->firstWhere('provider', 'stripe');
                if (! $payment) {
                    if ($booking->created_at->gt(now()->subMinutes(65))) {
                        continue;
                    }
                    try {
                        $sessions = $stripe->restaurantSessions($booking->id, $booking->created_at->timestamp, $booking->created_at->copy()->addHour()->timestamp);
                        if (count($sessions) !== 0) {
                            $this->warn('Restaurant checkout has remote session; review #'.$booking->id);
                            continue;
                        }
                        DB::transaction(function () use ($booking) {
                            $locked = Booking::lockForUpdate()->findOrFail($booking->id);
                            if ($locked->status === 'pending' && ! $locked->payments()->exists()) {
                                $locked->forceFill(['status' => 'failed'])->save();
                            }
                        });
                    } catch (Throwable $e) {
                        $this->warn('Restaurant checkout without local session needs review #'.$booking->id);
                    }
                    continue;
                }
                try {
                    $session = $stripe->retrieve($payment->provider_payment_id);
                    if (($session['status'] ?? '') === 'open' && ($session['payment_status'] ?? '') === 'unpaid'
                        && $booking->created_at->lte(now()->subHour())) {
                        $session = $stripe->expire($payment->provider_payment_id);
                    }
                    $controller->reconcile($booking->id, $session, $stripe);
                } catch (Throwable $e) {
                    $this->warn('Restaurant payment needs review #'.$booking->id);
                }
            }
        });
})->purpose('Verify pending restaurant payment sessions');
Schedule::command('restaurants:reconcile')->everyFiveMinutes()->withoutOverlapping();

Artisan::command('websites:reconcile-payments', function () {
    $stripe = app(StripeTestCheckout::class);
    $ctl = app(\App\Http\Controllers\WebsitePaymentController::class);
    DB::table('website_checkout_payments')->where('status', 'pending')->whereNotNull('session_id')
        ->where('created_at', '<', now()->subMinutes(5))->chunkById(50, function ($rows) use ($stripe, $ctl) {
            foreach ($rows as $row) {
                try {
                    $ctl->reconcile($stripe->retrieve($row->session_id), $stripe);
                } catch (Throwable $e) {
                    $this->warn('Website payment needs review #'.$row->id);
                }
            }
        });
})->purpose('Verify pending website renewal payments');
Schedule::command('websites:reconcile-payments')->everyFiveMinutes()->withoutOverlapping();

Artisan::command('hotels:translate {--limit=5}', function () {
    $count = \App\Support\HotelPresentation::work((int) $this->option('limit'));
    $this->info('Processed '.$count.' hotel translation entries.');
})->purpose('Translate queued hotel supplier descriptions and labels');
Schedule::command('hotels:translate')->everyFiveMinutes()->withoutOverlapping();
