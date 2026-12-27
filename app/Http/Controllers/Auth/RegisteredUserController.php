<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\OwnerEstablishmentController;
use App\Models\Governorate;
use App\Models\Owner;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        $partner = request()->routeIs('owner.register');

        return view('auth.register', ['partner' => $partner, 'applicationGovernorates' => $partner ? Governorate::where('is_active', true)->orderBy('slug')->get() : collect()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'required|string|regex:/^\+[1-9][0-9]{7,14}$/|unique:users,phone',
            'country' => 'required|string|size:2|regex:/^[A-Z]{2}$/',
            'password' => 'required|string|min:8|confirmed',
            'preferred_language' => 'sometimes|in:en,ar,fr',
        ]);
        $data['preferred_language'] ??= app()->getLocale();
        $partner = $request->routeIs('owner.register.store');
        $business = $partner ? $request->validate(OwnerEstablishmentController::rules()) : [];
        if ($partner) {
            OwnerEstablishmentController::validateDestination($business);
        }
        $user = DB::transaction(function () use ($data, $business, $partner) {
            $user = User::create($data);
            if ($partner) {
                $user->forceFill(['role' => 'owner'])->save();
                $owner = new Owner(['user_id' => $user->id, 'business_name' => $business['name']]);
                $owner->forceFill(['approval_status' => 'pending'])->save();
                $owner->establishmentApplications()->create($business + ['locale' => app()->getLocale(), 'initial' => true]);
            }

            return $user;
        });
        $request->session()->regenerate();
        $request->session()->put('pending_verification', $user->id);

        return redirect()->route('traveler.verify');
    }
}
