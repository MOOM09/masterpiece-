@extends('auth.layout')
@section('title','Forgot password')
@section('content')
<div class="form-header"><h2>Forgot your password?</h2><p>Enter your email to receive a reset link.</p></div>
@if(session('status'))<p class="notice success">{{ session('status') }}</p>@endif
@foreach($errors->all() as $error)<p class="notice error">{{ $error }}</p>@endforeach
<form method="POST" action="{{ route('password.email') }}" class="auth-form">@csrf
<label for="email">Email address</label><input type="email" name="email" id="email" value="{{ old('email') }}" required><button class="primary">Send reset link</button></form>
<p class="auth-switch"><a href="{{ route('login') }}">Back to login</a></p>
@endsection