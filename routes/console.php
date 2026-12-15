<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('programs:reconcile', function () {
    $stripe=app(\App\Services\StripeTestCheckout::class);
    $controller=app(\App\Http\Controllers\ProgramBookingController::class);
    \App\Models\Booking::where('booking_type','tourism_program')->whereNotNull('program_departure_id')
        ->where('status','pending')->where('created_at','<',now()->subMinutes(5))->with('payments')
        ->chunkById(50,function($bookings)use($stripe,$controller){
            foreach($bookings as $b){
                $p=$b->payments->firstWhere('provider','stripe');
                if (!$p) continue; // Unknown checkout creation outcome requires manual review.
                try{$controller->reconcile($b->id,$stripe->retrieve($p->provider_payment_id),$stripe);}
                catch(\Throwable $e){$this->warn('Could not reconcile program booking #'.$b->id);}
            }
        });
    \App\Models\Booking::where('booking_type','tourism_program')->whereNotNull('program_departure_id')
        ->where('status','confirmed')->where('ends_at','<=',now())->whereNull('booking_details->refund_state')
        ->update(['status'=>'completed']);
    $this->info('Program booking reconciliation finished.');
})->purpose('Verify outstanding program payments and complete ended programs');

\Illuminate\Support\Facades\Schedule::command('programs:reconcile')->everyTenMinutes()->withoutOverlapping();
