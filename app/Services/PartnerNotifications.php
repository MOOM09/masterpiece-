<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class PartnerNotifications
{
    public static function add(int $userId,string $key,string $message): void
    {
        $u=User::find($userId);
        if(!$u || !$u->is_active || str_ends_with($u->email,'@example.invalid'))return;
        $channel=$u->booking_notification_channel;
        if(!in_array($channel,['email','sms'],true))$channel='none';
        DB::table('visit_notifications')->insertOrIgnore([
            'user_id'=>$userId,'event_key'=>$key,'message'=>$message,'channel'=>$channel,
            'delivery_status'=>$channel==='none'?'not_requested':'pending','created_at'=>now(),'updated_at'=>now(),
        ]);
    }

    public static function scan(): void
    {
        Booking::whereNotNull('partner_owner_id')->where(function($q){
            $q->whereNull('partner_event_state')->orWhere('updated_at','>=',now()->subDays(7));
        })->chunkById(100,function($rows){
            foreach($rows as $row) DB::transaction(function()use($row){
                $b=Booking::lockForUpdate()->find($row->id);
                if(!$b)return;
                $state=$b->status.'|'.($b->guide_request_status??'');
                if($b->partner_event_state===$state)return;
                $label=ucfirst(str_replace('_',' ',$b->booking_type));
                $message=$label.' booking #'.$b->id.': '.str_replace('_',' ',$b->guide_request_status??$b->status).' / '.$b->status.'.';
                $key='booking-'.$b->id.'-'.$state;
                $owner=\App\Models\Owner::find($b->partner_owner_id);
                if($owner && $owner->approval_status==='approved')self::add($owner->user_id,$key,$message);
                self::add($b->user_id,$key,$message);
                DB::table('bookings')->where('id',$b->id)->update(['partner_event_state'=>$state]);
            });
        });
    }

    public static function deliver(): void
    {
        DB::table('visit_notifications')->where('delivery_status','pending')->orderBy('id')->limit(100)->get()->each(function($n){
            // A durable claim avoids duplicate SMS charges on an ambiguous network response.
            if(DB::table('visit_notifications')->where('id',$n->id)->where('delivery_status','pending')->update(['delivery_status'=>'sending','updated_at'=>now()])!==1)return;
            $status='failed';
            try{
                $u=User::find($n->user_id);
                if(!$u || !$u->is_active || !$u->isFullyVerified() || $u->booking_notification_channel!==$n->channel || str_ends_with($u->email,'@example.invalid'))$status='skipped';
                elseif($n->channel==='email'){
                    if(!in_array(config('mail.default'),['log','array'],true)){
                        Mail::raw($n->message,fn($m)=>$m->to($u->email)->subject('Visit Jordan booking update'));
                        $status='submitted';
                    }else $status='not_configured';
                }elseif($n->channel==='sms'){
                    $sid=config('visit_jordan.twilio.sid');$token=config('visit_jordan.twilio.token');$from=config('visit_jordan.twilio.from');
                    if(!$sid||!$token||!$from)$status='not_configured';
                    else{
                        Http::asForm()->withBasicAuth($sid,$token)->connectTimeout(5)->timeout(15)->post('https://api.twilio.com/2010-04-01/Accounts/'.$sid.'/Messages.json',['From'=>$from,'To'=>$u->phone,'Body'=>$n->message])->throw();
                        $status='submitted';
                    }
                }
            }catch(\Throwable $e){$status='review_required';}
            DB::table('visit_notifications')->where('id',$n->id)->update(['delivery_status'=>$status,'updated_at'=>now()]);
        });
    }
}
