@extends('auth.layout')
@section('title', __("Welcome back"))
@section('auth_page', 'login')
@section('content')

<div class="form-header"><h2>{{ $partner ? __("Partner portal") : __("Log in") }}</h2><p>{{ $partner ? __("Manage your business on Visit Jordan.") : __("Sign in to continue your journey through Jordan.") }}</p></div>
@if (session('status')) <div role="status" class="notice success">{{ session('status') }}</div> @endif
@if ($errors->any()) <div role="alert" class="notice error">{{ __("Please check your details and try again.") }}</div> @endif
<form action="{{ route($partner ? 'owner.login.store' : 'login') }}" method="POST" class="auth-form">@csrf

<label for="email">{{ __('Email address') }}</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" placeholder="you@example.com" required autofocus>@error('email') <small class="field-error">{{ $message }}</small> @enderror
<div class="label-row"><label for="password">{{ __('Password') }}</label>@if (Route::has('password.request')) <a href="{{ route('password.request') }}">{{ __("Forgot password?") }}</a>@endif</div><input id="password" name="password" type="password" autocomplete="current-password" placeholder="{{ __('Enter your password') }}" required>@error('password') <small class="field-error">{{ $message }}</small> @enderror
<label class="check"><input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}><span>{{ __("Remember me") }}</span></label>
<button class="primary" type="submit">{{ __('Log in') }} <span aria-hidden="true">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</span></button>
</form><div class="form-divider"><span>{{ $partner ? __("New partner account") : __("NEW TO VISIT JORDAN?") }}</span></div><p class="auth-switch">{{ __("Don't have an account?") }} <a href="{{ route($partner ? 'owner.register' : 'register') }}">{{ __('Create an account') }}</a></p>
@endsection
