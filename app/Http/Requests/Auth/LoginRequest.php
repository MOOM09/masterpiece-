<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:1024'],
            'portal' => ['nullable', 'in:user,owner'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => __('Please enter your email address.'),
            'email.string' => __('Please enter a valid email address.'),
            'email.email' => __('Please enter a valid email address.'),
            'email.max' => __('Please enter a valid email address.'),
            'password.required' => __('Please enter your password.'),
            'password.string' => __('Please enter a valid password.'),
            'password.max' => __('Please enter a valid password.'),
            'portal.in' => __('Please check your details and try again.'),
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();
        $admin = $this->routeIs('admin.login.store');
        $this->session()->forget('pending_verification');
        $portal = $admin ? null : ($this->routeIs('owner.login.store') ? 'owner' : 'user');

        if (! $admin) {
            $user = User::where('email', $this->input('email'))->first();
            if ($user && ! $user->isAdmin() && $user->is_active &&
                (! $portal || $user->role === $portal) &&
                ! $user->isFullyVerified() &&
                Hash::check($this->input('password'), $user->password)) {
                RateLimiter::hit($this->throttleKey());
                $this->session()->regenerate();
                $this->session()->put('pending_verification', $user->id);

                return;
            }
        }

        if (! Auth::attemptWhen(
            $this->only('email', 'password'),
            fn (User $user) => $user->isAdmin() === $admin
                && (! $portal || $user->role === $portal)
                && $user->is_active && $user->isFullyVerified(),
            $this->boolean('remember')
        )) {
            RateLimiter::hit($this->throttleKey());
            throw ValidationException::withMessages(['email' => trans('auth.failed')]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }
        event(new Lockout($this));
        $seconds = RateLimiter::availableIn($this->throttleKey());
        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', ['seconds' => $seconds, 'minutes' => ceil($seconds / 60)]),
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
