<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login', ['partner' => false]);
    }

    public function ownerLogin(Request $request)
    {
        if ($request->user()?->isOwner()) {
            return redirect()->route('owner.dashboard');
        }
        if ($request->user()) {
            return view('auth.owner-switch', ['partner' => true]);
        }

        return view('auth.login', ['partner' => true]);
    }

    public function switchToOwner(Request $request): RedirectResponse
    {
        abort_if($request->user()?->isAdmin(), 403);
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('owner.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        if (! Auth::check()) {
            return redirect()->route('traveler.verify');
        }

        $request->session()->forget('pending_verification');
        $request->session()->regenerate();

        $request->session()->forget('url.intended');

        return redirect()->route($request->user()->isOwner() ? 'owner.dashboard' : 'home');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        abort_if($request->user()?->isAdmin(), 403);
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
