@extends('auth.layout')
@section('title', 'Welcome back')
@section('content')
<div class="form-header"><span class="pill">WELCOME BACK</span><h2>Ready to explore again?</h2><p>Sign in to continue your journey through Jordan.</p></div>
@if (session('status')) <div role="status" class="notice success">{{ session('status') }}</div> @endif
@if ($errors->any()) <div role="alert" class="notice error">Please check your details and try again.</div> @endif
<form action="{{ route('login') }}" method="POST" class="auth-form">@csrf
<label for="email">{{ __('Email address') }}</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" placeholder="you@example.com" required autofocus>@error('email') <small class="field-error">{{ $message }}</small> @enderror
<div class="label-row"><label for="password">{{ __('Password') }}</label>@if (Route::has('password.request')) <a href="{{ route('password.request') }}">Forgot password?</a>@endif</div><div class="password-wrap"><input id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required><button class="reveal" type="button" aria-label="Show password" data-toggle-password="password">{{ __('Show') }}</button></div>@error('password') <small class="field-error">{{ $message }}</small> @enderror
<label class="check"><input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}><span>Remember me</span></label>
<button class="primary" type="submit">{{ __('Log in') }} <span aria-hidden="true">→</span></button>
</form><div class="form-divider"><span>NEW TO VISIT JORDAN?</span></div><p class="auth-switch">Don't have an account? <a href="{{ route('register') }}">{{ __('Create an account') }}</a></p>
@endsection