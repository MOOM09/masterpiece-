<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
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
        $user = User::create($data);
        $request->session()->regenerate();
        $request->session()->put('pending_verification', $user->id);

        return redirect()->route('traveler.verify');
    }
}
