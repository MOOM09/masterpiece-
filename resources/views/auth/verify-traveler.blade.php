@extends('auth.layout')
@section('title',__("Verify your account"))
@section('content')
<div class="form-header"><span class="pill">{{ __("ACCOUNT SECURITY") }}</span><h2>{{ __("Verify your email and phone") }}</h2><p>{{ __("Both contacts must be verified before you can sign in.") }}</p></div>
@if(session('status'))<p class="notice success">{{ session('status') }}</p>@endif
@foreach($errors->all() as $error)<p class="notice error">{{ $error }}</p>@endforeach
@foreach(['email','phone'] as $channel)
<section style="margin-bottom:24px">
<h3>{{ __(ucfirst($channel)) }}</h3><p>{{ $user->$channel }}</p>
@if($user->{$channel.'_verified_at'})
<p class="notice success">{{ __("Verified") }}</p>
@else
<form method="POST" action="{{ route('traveler.verify.send',$channel) }}" class="auth-form">@csrf<button class="primary">{{ __('Send '.$channel.' code') }}</button></form>
<form method="POST" action="{{ route('traveler.verify.check',$channel) }}" class="auth-form">@csrf
<label for="code-{{ $channel }}">{{ __("Six-digit code") }}</label><input name="code" id="code-{{ $channel }}" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required>
<button class="primary">{{ __('Verify '.$channel) }}</button></form>
@endif
</section>
@endforeach
<p class="auth-switch"><a href="{{ route('login') }}">{{ __("Return to login") }}</a></p>
@endsection