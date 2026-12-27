<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class TravelerVerificationController extends Controller
{
    private function pending(Request $request): User
    {
        $id = $request->session()->get('pending_verification');
        abort_unless($id, 403);
        $user = User::findOrFail($id);
        abort_unless($user->is_active && ! $user->isAdmin(), 403);

        return $user;
    }

    public function show(Request $request)
    {
        return view('auth.verify-traveler', ['user' => $this->pending($request)]);
    }

    public function send(Request $request, string $channel)
    {
        $user = $this->pending($request);
        $field = $channel.'_verified_at';
        if ($user->$field) {
            return back();
        }
        $key = 'vj-otp-send:'.$user->id.':'.$channel;
        if (RateLimiter::tooManyAttempts($key, 1)) {
            return back()->withErrors(['code' => 'Please wait one minute before requesting another code.']);
        }
        RateLimiter::hit($key, 60);
        $daily = 'vj-otp-daily:'.$user->id.':'.$channel;
        if (RateLimiter::tooManyAttempts($daily, 10)) {
            return back()->withErrors(['code' => 'Daily verification limit reached.']);
        }
        RateLimiter::hit($daily, 86400);
        $code = (string) random_int(100000, 999999);
        $destination = $channel === 'email' ? $user->email : $user->phone;
        $id = DB::transaction(function () use ($user, $channel, $destination, $code) {
            User::whereKey($user->id)->lockForUpdate()->first();
            DB::table('verification_codes')->where('user_id', $user->id)->where('channel', $channel)->whereNull('consumed_at')->update(['consumed_at' => now()]);

            return DB::table('verification_codes')->insertGetId([
                'user_id' => $user->id, 'channel' => $channel, 'destination' => $destination,
                'code_hash' => Hash::make($code), 'expires_at' => now()->addMinutes(10), 'attempts' => 0,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        });
        try {
            if ($channel === 'email') {
                if (in_array(config('mail.default'), ['log', 'array'], true)) {
                    throw new \RuntimeException('Mail delivery not configured.');
                }
                Mail::raw('Your Visit Jordan code is '.$code.'. It expires in 10 minutes.', fn ($mail) => $mail->to($destination)->subject('Visit Jordan verification'));
            } else {
                $sid = config('visit_jordan.twilio.sid');
                $token = config('visit_jordan.twilio.token');
                $from = config('visit_jordan.twilio.from');
                if (! $sid || ! $token || ! $from) {
                    throw new \RuntimeException('SMS not configured.');
                }
                Http::asForm()->withBasicAuth($sid, $token)->timeout(15)->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                    'From' => $from, 'To' => $destination, 'Body' => "Visit Jordan code: {$code}. Valid for 10 minutes.",
                ])->throw();
            }
        } catch (\Throwable $e) {
            DB::table('verification_codes')->where('id', $id)->update(['consumed_at' => now()]);

            return back()->withErrors(['code' => 'Could not deliver the code. Please try again or contact support.']);
        }

        return back()->with('status', 'Verification code sent.');
    }

    public function verify(Request $request, string $channel)
    {
        $user = $this->pending($request);
        $request->validate(['code' => ['required', 'digits:6']]);
        $valid = DB::transaction(function () use ($request, $user, $channel) {
            $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $field = $channel.'_verified_at';
            if (! $locked->is_active || $locked->isAdmin()) {
                return false;
            }
            if ($locked->$field) {
                return true;
            }
            $destination = $channel === 'email' ? $locked->email : $locked->phone;
            $row = DB::table('verification_codes')->where('user_id', $locked->id)->where('channel', $channel)->where('destination', $destination)->whereNull('consumed_at')->where('expires_at', '>', now())->latest('id')->lockForUpdate()->first();
            if (! $row || $row->attempts >= 5) {
                return false;
            }
            DB::table('verification_codes')->where('id', $row->id)->increment('attempts');
            if (! Hash::check($request->input('code'), $row->code_hash)) {
                return false;
            }
            DB::table('verification_codes')->where('id', $row->id)->update(['consumed_at' => now()]);
            $locked->forceFill([$field => now()])->save();

            return true;
        });
        if (! $valid) {
            return back()->withErrors(['code' => 'Invalid or expired code. Request a new code if necessary.']);
        }
        if ($user->fresh()->isFullyVerified()) {
            $request->session()->forget('pending_verification');

            return redirect()->route($user->isOwner() ? 'owner.login' : 'login')->with('status', 'Email and phone verified. You can now log in.');
        }

        return back()->with('status', 'Contact verified successfully.');
    }
}
