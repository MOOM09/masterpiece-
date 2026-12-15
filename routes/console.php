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


Artisan::command('guides:reconcile',function(){
    $stripe=app(\App\Services\StripeTestCheckout::class);
    $ctl=app(\App\Http\Controllers\GuideBookingController::class);
    // Release only requests that never started Checkout. Unknown payment outcomes are not released blindly.
    \App\Models\Booking::where('booking_type','tour_guide')->where('status','pending')
        ->where('guide_request_status','requested')->where('starts_at','<=',now()->addHours(2))
        ->update(['status'=>'failed','guide_request_status'=>'expired']);
    \App\Models\Booking::where('booking_type','tour_guide')->where('status','pending')
        ->where('guide_request_status','approved')->where('guide_payment_deadline','<=',now())
        ->whereNull('guide_checkout_started_at')->whereDoesntHave('payments')
        ->update(['status'=>'failed','guide_request_status'=>'expired']);
    \App\Models\Booking::where('booking_type','tour_guide')->where('status','pending')
        ->where('guide_request_status','approved')->with('payments')
        ->chunkById(50,function($rows)use($stripe,$ctl){
            foreach($rows as $b){
                $p=$b->payments->firstWhere('provider','stripe');
                if(!$p)continue;
                try{
                    $s=$stripe->retrieve($p->provider_payment_id);
                    if($b->guide_payment_deadline?->isPast()&&($s['status']??'')==='open')$s=$stripe->expire($p->provider_payment_id);
                    $ctl->reconcile($b->id,$s,$stripe);
                }catch(\Throwable $e){$this->warn('Guide payment needs review #'.$b->id);}
            }
        });
    \App\Models\Booking::where('booking_type','tour_guide')->where('guide_request_status','approved')
        ->where('status','confirmed')->where('ends_at','<=',now())
        ->whereNull('booking_details->refund_state')->update(['status'=>'completed']);
    $this->info('Guide reconciliation finished.');
})->purpose('Reconcile guide requests and payments');
\Illuminate\Support\Facades\Schedule::command('guides:reconcile')->everyTenMinutes()->withoutOverlapping();


Artisan::command('partners:notify',function(){
    \App\Services\PartnerNotifications::scan();
    \App\Services\PartnerNotifications::deliver();
    $this->info('Partner notifications processed.');
})->purpose('Process booking status updates and selected notification channel');
\Illuminate\Support\Facades\Schedule::command('partners:notify')->everyFiveMinutes()->withoutOverlapping();


Artisan::command('local-flights:reconcile',function(){
    $stripe=app(\App\Services\StripeTestCheckout::class);
    $ctl=app(\App\Http\Controllers\LocalFlightController::class);
    \App\Models\Booking::whereNotNull('local_flight_id')->where('status','pending')->whereNull('local_checkout_started_at')
        ->where('created_at','<',now()->subMinutes(15))->whereDoesntHave('payments')->update(['status'=>'failed']);
    \App\Models\Booking::whereNotNull('local_flight_id')->where('status','pending')->with('payments')->chunkById(50,function($rows)use($stripe,$ctl){
        foreach($rows as $b){
            $p=$b->payments->firstWhere('provider','stripe');if(!$p)continue;
            try{$ctl->reconcile($b->id,$stripe->retrieve($p->provider_payment_id),$stripe);}
            catch(\Throwable $e){$this->warn('Local flight payment needs review #'.$b->id);}
        }
    });
    $this->info('Local flight reconciliation finished.');
})->purpose('Verify local flight payment sessions');
\Illuminate\Support\Facades\Schedule::command('local-flights:reconcile')->everyFiveMinutes()->withoutOverlapping();


Artisan::command('translations:backfill',function(){
    foreach(\App\Support\TranslationFields::MODELS as [$class,$fields]){
        $class::query()->chunkById(100,function($rows){
            foreach($rows as $row)\Illuminate\Support\Facades\DB::transaction(function()use($row){
                $m=$row->newQuery()->lockForUpdate()->find($row->id);
                if(!$m)return;
                \App\Support\TranslationFields::capture($m,true);$m->saveQuietly();
            });
        });
    }
    $this->info('Existing content queued for translation.');
})->purpose('Queue existing untranslated catalog content');
Artisan::command('translations:work {--limit=15}',function(){
    $this->info('Processed '.app(\App\Services\DynamicTranslation::class)->work(max(1,min(50,(int)$this->option('limit')))).' translation entries.');
})->purpose('Process cached or new translations with backoff');
\Illuminate\Support\Facades\Schedule::command('translations:work --limit=10')->everyMinute()->withoutOverlapping();


Artisan::command('bookings:backfill-flight-dates',function(){
    \App\Models\Booking::where('external_provider','duffel_test_simulation')->whereNull('starts_at')->chunkById(100,function($rows){
        foreach($rows as $b){
            [$start,$end]=\App\Support\BookingPolicy::flightDates($b->booking_details['offer']??[]);
            if($start)$b->forceFill(['starts_at'=>$start,'ends_at'=>$end])->save();
        }
    });
    $this->info('Known flight dates backfilled; uncertain timezones were not guessed.');
});


Artisan::command('bookings:complete-ended',function(){
    \App\Models\Booking::whereIn('booking_type',['hotel','flight'])->where('status','confirmed')
        ->where('booking_details->test_mode',true)->whereNull('booking_details->refund_state')
        ->whereHas('payments',fn($q)=>$q->where('status','paid'))->whereNotNull('ends_at')
        ->where('ends_at','<=',now())->chunkById(100,function($rows){
            foreach($rows as $row)\Illuminate\Support\Facades\DB::transaction(function()use($row){
                $b=\App\Models\Booking::lockForUpdate()->find($row->id);
                if(!$b||$b->status!=='confirmed'||!empty($b->booking_details['refund_state'])||!$b->payments()->where('status','paid')->exists())return;
                if($b->booking_type==='hotel'&&($b->booking_details['provider_state']??'')!=='confirmed')return;
                if($b->ends_at?->lte(now()))$b->forceFill(['status'=>'completed'])->save();
            });
        });
})->purpose('Complete ended confirmed test bookings');
\Illuminate\Support\Facades\Schedule::command('bookings:complete-ended')->everyTenMinutes()->withoutOverlapping();
