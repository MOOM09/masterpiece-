<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PartnerNotificationController extends Controller
{
    public function index(Request $r)
    {
        $items = DB::table('visit_notifications')->where('user_id', $r->user()->id)->latest('id')->paginate(20);

        return view('public.pages.visit-notifications', compact('items'));
    }

    public function preferences(Request $r)
    {
        $d = $r->validate(['channel' => 'required|in:none,email,sms']);
        $r->user()->forceFill(['booking_notification_channel' => ($r->user()->isOwner() ? 'sms' : $d['channel'])])->save();

        return back()->with('status', 'Notification preference saved.');
    }

    public function read(Request $r)
    {
        DB::table('visit_notifications')->where('user_id', $r->user()->id)->whereNull('read_at')->update(['read_at' => now()]);

        return back();
    }
}
