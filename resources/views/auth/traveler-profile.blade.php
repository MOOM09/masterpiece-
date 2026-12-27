@extends('public.layout')
@section('title', __('Your profile'))
@section('content')
<main class="vj-profile-page">
<header class="vj-profile-heading"><span class="vj-profile-avatar">@if(auth()->user()->avatar)<img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="">@else{{ mb_strtoupper(mb_substr(auth()->user()->first_name,0,1).mb_substr(auth()->user()->last_name,0,1)) }}@endif</span><div><h1>{{ auth()->user()->name }}</h1><p>{{ __('Your Visit Jordan account.') }}</p></div></header>
<form class="vj-avatar-form" method="POST" action="{{ route('traveler.avatar') }}" enctype="multipart/form-data">
@csrf
<label for="traveler-photo">{{ __('Profile photo') }}</label>
<input id="traveler-photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required>
<button type="submit">{{ __('Save') }}</button>
@error('photo')<p role="alert">{{ $message }}</p>@enderror
</form>
<div class="vj-profile-grid">
<section class="vj-profile-card"><h2>{{ __('Your profile') }}</h2><dl>
<dt>{{ __('Email') }}</dt><dd dir="ltr">{{ auth()->user()->email }}</dd>
<dt>{{ __('Phone') }}</dt><dd dir="ltr">{{ auth()->user()->phone }}</dd>
<dt>{{ __('Country') }}</dt><dd>{{ auth()->user()->country }}</dd>
</dl><a href="{{ route('visit.notifications') }}">{{ __('Notifications & preferences') }}</a></section>
<section class="vj-profile-card"><h2>{{ __('My bookings') }}</h2>
@foreach(['bookings.index'=>'My bookings','hotels.mine'=>'My hotel bookings','programs.mine'=>'My tourism programs','guides.mine'=>'My guide bookings','local-flights.mine'=>'My local flight bookings'] as $route=>$label)
<a href="{{ route($route) }}">{{ __($label) }}</a>
@endforeach
</section>
<section class="vj-profile-card"><h2>{{ __('Favorites') }}</h2>
<a href="{{ route('favorites.index') }}">{{ __('Favorites') }}</a>
<a href="{{ route('programs.favorites') }}">{{ __('Saved programs') }}</a>
<a href="{{ route('guides.favorites') }}">{{ __('Saved guides') }}</a>
</section>
</div>
<form class="vj-profile-logout" action="{{ route('logout') }}" method="POST">@csrf<button type="submit">{{ __('Log out') }}</button></form>
</main>
@endsection
