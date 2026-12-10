@extends('auth.layout')
@section('title','Your profile')
@section('content')
<div class="form-header"><span class="pill">MY ACCOUNT</span><h2>{{ auth()->user()->name }}</h2><p>Your Visit Jordan account.</p></div>
<p>Email: {{ auth()->user()->email }}</p><p>Phone: {{ auth()->user()->phone }}</p><p>Country: {{ auth()->user()->country }}</p>
@if(auth()->user()->isAdmin())<p><a href="{{ route('dashboard') }}">Admin Dashboard</a></p>@endif
<p><a href="{{ route('hotels.mine') }}">My hotel bookings</a></p><p><a href="{{ route('owner.hotels') }}">Manage or list a hotel</a></p>
<form method="POST" action="{{ route('logout') }}" class="auth-form">@csrf<button class="primary">Log out</button></form>
@endsection