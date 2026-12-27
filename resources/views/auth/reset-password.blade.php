@extends('auth.layout')
@section('title',__("Reset password"))
@section('content')
<div class="form-header"><h2>{{ __("Choose a new password") }}</h2></div>
@foreach($errors->all() as $error)<p class="notice error">{{ $error }}</p>@endforeach
<form method="POST" action="{{ route('password.store') }}" class="auth-form">@csrf
<input type="hidden" name="token" value="{{ $request->route('token') }}">
<label for="email">{{ __("Email") }}</label><input id="email" name="email" type="email" value="{{ old('email',$request->email) }}" required>
<label for="password">{{ __("New password") }}</label><input id="password" name="password" type="password" minlength="8" required>
<label for="password_confirmation">Confirm password</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required>
<button class="primary">{{ __("Reset password") }}</button></form>
@endsection