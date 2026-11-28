@extends('auth.layout')
@section('title','Verify your account')
@section('content')
<div class="form-header"><span class="pill">ACCOUNT SECURITY</span><h2>Verify your email and phone</h2><p>Both contacts must be verified before you can sign in.</p></div>
@if(session('status'))<p class="notice success">{{ session('status') }}</p>@endif
@foreach($errors->all() as $error)<p class="notice error">{{ $error }}</p>@endforeach
@foreach(['email','phone'] as $channel)
<section style="margin-bottom:24px">
<h3>{{ ucfirst($channel) }}</h3><p>{{ $user->$channel }}</p>
@if($user->{$channel.'_verified_at'})
<p class="notice success">Verified</p>
@else
<form method="POST" action="{{ route('traveler.verify.send',$channel) }}" class="auth-form">@csrf<button class="primary">Send {{ $channel }} code</button></form>
<form method="POST" action="{{ route('traveler.verify.check',$channel) }}" class="auth-form">@csrf
<label for="code-{{ $channel }}">Six-digit code</label><input name="code" id="code-{{ $channel }}" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required>
<button class="primary">Verify {{ $channel }}</button></form>
@endif
</section>
@endforeach
<p class="auth-switch"><a href="{{ route('login') }}">Return to login</a></p>
@endsection