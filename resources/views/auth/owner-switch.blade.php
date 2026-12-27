@extends('auth.layout')
@section('title', __('Partner portal'))
@section('content')
<div class="form-header"><h2>{{ __('Partner portal') }}</h2><p>{{ __('Sign out of your current account to continue to the partner portal.') }}</p></div>
@if(auth()->user()->isAdmin())
<a href="{{ route('dashboard') }}">{{ __('Admin panel') }}</a>
@else
<form action="{{ route('owner.switch') }}" method="POST" class="auth-form">@csrf<button class="primary" type="submit">{{ __('Log out and continue') }}</button></form>
@endif
@endsection
