@extends('auth.layout')
@section('title','Your profile')
@section('content')
<div class="form-header"><span class="pill">MY ACCOUNT</span><h2>{{ auth()->user()->name }}</h2><p>Your Visit Jordan account.</p></div>
<p>Email: {{ auth()->user()->email }}</p><p>Phone: {{ auth()->user()->phone }}</p><p>Country: {{ auth()->user()->country }}</p>
@if(auth()->user()->isAdmin())<p><a href="{{ route('dashboard') }}">Admin Dashboard</a></p>@endif
<p><a href="{{ route('bookings.index') }}">{{ __('My bookings') }}</a> · <a href="{{ route('favorites.index') }}">{{ __('Favorites') }}</a></p>
<p><a href="{{ route('hotels.mine') }}">My hotel bookings</a></p><p><a href="{{ route('owner.hotels') }}">Manage or list a hotel</a></p>
<p><a href="{{ route('programs.mine') }}">My tourism programs</a></p><p><a href="{{ route('programs.favorites') }}">Saved programs</a></p>@if(auth()->user()->isOwner() && auth()->user()->owner?->approval_status==='approved')<p><a href="{{ route('programs.manage') }}">Manage tourism programs</a></p>@endif
<p><a href="{{ route('guides.mine') }}">My guide bookings</a></p><p><a href="{{ route('guides.favorites') }}">Saved guides</a></p><p><a href="{{ route('guides.dashboard') }}">Apply / manage guide profile</a></p>
<p><a href="{{ route('owner.dashboard') }}">Unified owner dashboard / partner application</a></p><p><a href="{{ route('visit.notifications') }}">Notifications & preferences</a></p><p><a href="{{ route('local-flights.mine') }}">My local flight bookings</a></p>
<form method="POST" action="{{ route('logout') }}" class="auth-form">@csrf<button class="primary">Log out</button></form>
@endsection