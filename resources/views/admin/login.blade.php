<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>{{ __('Administrator sign in') }} | {{ __('Visit Jordan') }}</title>
<link rel="stylesheet" href="{{ asset('css/visit-identity.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin-login.css') }}?v=19n5">
@include('public.partials.password-visibility-assets')
</head>
<body class="vj-admin-login-page">
<div class="vj-admin-login-shell">
    <aside class="vj-admin-login-visual">
        <img src="{{ \App\Support\SiteImage::url('images/petra.webp') }}" alt="" fetchpriority="high">
        <div class="vj-admin-login-brand">
            <span>{{ __('visit') }} <strong>{{ __('JORDAN') }}</strong></span>
            <span class="vj-admin-login-tag">{{ __('Administration') }}</span>
        </div>
    </aside>
    <main class="vj-admin-login">
        <header class="vj-admin-login-top">
            <a href="{{ route('home') }}" class="vj-admin-login-back"><span aria-hidden="true">{{ app()->getLocale() === 'ar' ? '→' : '←' }}</span> {{ __('Return to Visit Jordan') }}</a>
            @include('public.partials.language-switcher')
        </header>
        <div class="vj-admin-login-content">
            <div class="vj-admin-login-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg></div>
            <h1>{{ __('Administrator sign in') }}</h1>
            <p class="vj-admin-login-description">{{ __('Authorized staff only.') }}</p>
            @if($errors->any())
                <div class="vj-admin-login-error" role="alert">{{ $errors->first() }}</div>
            @endif
            <form class="vj-admin-login-form" method="POST" action="{{ route('admin.login.store') }}">
                @csrf
                <div class="vj-admin-login-field">
                    <label for="email">{{ __('Email address') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required @error('email') aria-invalid="true" @enderror>
                </div>
                <div class="vj-admin-login-field">
                    <label for="password">{{ __('Password') }}</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required @error('password') aria-invalid="true" @enderror>
                </div>
                <label class="vj-admin-login-remember"><input name="remember" type="checkbox" value="1" @checked(old('remember'))> {{ __('Remember me') }}</label>
                <button class="vj-admin-login-submit" type="submit">{{ __('Log in') }} <span aria-hidden="true">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</span></button>
            </form>
        </div>
    </main>
</div>
</body>
</html>
