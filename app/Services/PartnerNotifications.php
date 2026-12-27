<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Owner;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class PartnerNotifications
{
    public static function add(int $userId, string $key, string $message, ?int $invoiceId = null): void
    {
        $u = User::find($userId);
        if (! $u || ! $u->is_active || str_ends_with($u->email, '@example.invalid')) {
            return;
        }
        $channel = $u->isOwner() ? 'sms' : $u->booking_notification_channel;
        if (! in_array($channel, ['email', 'sms'], true)) {
            $channel = 'none';
        }
        DB::table('visit_notifications')->insertOrIgnore([
            'user_id' => $userId, 'event_key' => $key, 'message' => $message, 'channel' => $channel, 'invoice_booking_id' => $invoiceId,
            'delivery_status' => $channel === 'none' ? 'not_requested' : 'pending', 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public static function scan(): void
    {
        Booking::query()->chunkById(100, function ($rows) {
            foreach ($rows as $row) {
                if ($row->partner_event_state === $row->status.'|'.($row->guide_request_status ?? '')) {
                    continue;
                }
                DB::transaction(function () use ($row) {
                    $b = Booking::lockForUpdate()->find($row->id);
                    if (! $b) {
                        return;
                    }
                    $state = $b->status.'|'.($b->guide_request_status ?? '');
                    if ($b->partner_event_state === $state) {
                        return;
                    }
                    $label = ucfirst(str_replace('_', ' ', $b->booking_type));
                    $key = 'booking-'.$b->id.'-'.$state;
                    $owner = Owner::find($b->partner_owner_id);
                    foreach (array_unique(array_filter([$b->user_id, $owner && $owner->approval_status === 'approved' ? $owner->user_id : null])) as $uid) {
                        $u = User::find($uid);
                        if (! $u) {
                            continue;
                        }
                        $loc = in_array($u->preferred_language, ['en', 'ar', 'fr'], true) ? $u->preferred_language : 'en';
                        $message = __('Booking #:id (:type): :status.', ['id' => $b->id, 'type' => __($label, [], $loc), 'status' => __(ucfirst($b->status === 'pending' ? ($b->guide_request_status ?? $b->status) : $b->status), [], $loc)], $loc);
                        $invoice = $uid == $b->user_id && in_array($b->status, ['confirmed', 'cancelled'], true) && BookingInvoice::eligible($b) ? $b->id : null;
                        self::add($uid, $key, $message, $invoice);
                    }
                    DB::table('bookings')->where('id', $b->id)->update(['partner_event_state' => $state]);
                });
            }
        });
    }

    public static function deliver(): void
    {
        DB::table('visit_notifications')->where('delivery_status', 'pending')->orderBy('id')->limit(100)->get()->each(function ($n) {
            // A durable claim avoids duplicate SMS charges on an ambiguous network response.
            if (DB::table('visit_notifications')->where('id', $n->id)->where('delivery_status', 'pending')->update(['delivery_status' => 'sending', 'updated_at' => now()]) !== 1) {
                return;
            }
            $status = 'failed';
            try {
                $u = User::find($n->user_id);
                if (! $u || ! $u->is_active || ! $u->isFullyVerified() || ($u->isOwner() ? 'sms' : $u->booking_notification_channel) !== $n->channel || str_ends_with($u->email, '@example.invalid')) {
                    $status = 'skipped';
                } elseif ($n->channel === 'email') {
                    if (! in_array(config('mail.default'), ['log', 'array'], true)) {
                        Mail::raw($n->message, function ($m) use ($u, $n) {
                            $m->to($u->email)->subject(__('Visit Jordan booking update', [], $u->preferred_language));
                            if ($n->invoice_booking_id) {
                                $b = Booking::where('user_id', $u->id)->find($n->invoice_booking_id);
                                if ($b && BookingInvoice::eligible($b)) {
                                    $m->attachData(BookingInvoice::render($b), 'Visit-Jordan-Invoice-'.$b->id.'.pdf', ['mime' => 'application/pdf']);
                                }
                            }
                        });
                        $status = 'submitted';
                    } else {
                        $status = 'not_configured';
                    }
                } elseif ($n->channel === 'sms') {
                    $sid = config('visit_jordan.twilio.sid');
                    $token = config('visit_jordan.twilio.token');
                    $from = config('visit_jordan.twilio.from');
                    if (! $sid || ! $token || ! $from) {
                        $status = 'not_configured';
                    } else {
                        Http::asForm()->withBasicAuth($sid, $token)->connectTimeout(5)->timeout(15)->post('https://api.twilio.com/2010-04-01/Accounts/'.$sid.'/Messages.json', ['From' => $from, 'To' => $u->phone, 'Body' => $n->message.($n->invoice_booking_id ? ' '.route('bookings.invoice', $n->invoice_booking_id) : '')])->throw();
                        $status = 'submitted';
                    }
                }
            } catch (\Throwable $e) {
                $status = 'review_required';
            }
            DB::table('visit_notifications')->where('id',$n->id)->update(['delivery_status' => $status, 'updated_at' => now()]);
        });
    }
}
