@extends('public.layout')
@section('title','Local partner flights | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/owner-dashboard.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · PARTNER SERVICES</span><h1>{{ __('Local partner flights') }}</h1></div></section><div class="vj-hotel-wrap">
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif

<p><a href="{{ route('public.plan-getting-here') }}">← Duffel flight search</a> · <a href="{{ route('local-flights.mine') }}">{{ __('My local flight bookings') }}</a></p>
<section class="vj-hotel-panel"><p>One-way test offers. No real airline ticket is issued. All dates/times are in Jordan time.</p><form method="GET"><div class="vj-hotel-fields">
<label>{{ __('Origin') }}<input name="origin" maxlength="3" pattern="[A-Z]{3}" value="{{ $d['origin']??'' }}"></label><label>{{ __('Destination') }}<input name="destination" maxlength="3" pattern="[A-Z]{3}" value="{{ $d['destination']??'' }}"></label><label>{{ __('Departure date') }}<input type="date" name="date" value="{{ $d['date']??'' }}"></label><label>{{ __('Travelers') }}<input type="number" name="adults" min="1" max="9" value="{{ $d['adults']??1 }}"></label><button class="vj-hotel-btn">{{ __('Search') }}</button></div></form></section>
@forelse($flights as $f)<section class="vj-hotel-panel"><h2>{{ $f->flight_number }} · {{ $f->origin }} → {{ $f->destination }}</h2><p>{{ \App\Support\PublicContent::text($f->company->name) }} · {{ $f->starts_at->timezone('Asia/Amman')->format('d M Y H:i') }} – {{ $f->ends_at->timezone('Asia/Amman')->format('d M Y H:i') }}</p><p>JOD {{ $f->price_per_person }} per traveler · {{ $f->remaining() }} seats remaining</p>
@if($f->remaining()>0) @auth @if(!auth()->user()->isAdmin()&&auth()->user()->isFullyVerified())
<form method="POST" action="{{ route('local-flights.checkout',$f->id) }}">@csrf<input type="hidden" name="checkout_key" value="{{ \Illuminate\Support\Str::uuid() }}"><input type="hidden" name="price" value="{{ $f->price_per_person }}"><div class="vj-hotel-fields"><label>{{ __('Travelers') }}<input type="number" min="1" max="{{ min(9,$f->remaining()) }}" name="party_size" value="{{ min($d['adults']??1,$f->remaining()) }}" required></label><label><input type="checkbox" name="accept" value="1" required> Test booking only; no ticket issued.</label><button class="vj-hotel-btn">Book &amp; pay (test)</button></div></form>@endif @else<a href="{{ route('login') }}">Log in to book</a>@endauth @else<p>Sold out.</p>@endif</section>@empty<section class="vj-hotel-panel">{{ __('No local flights found.') }}</section>@endforelse
<nav class="vj-hotel-pages">@if($flights->previousPageUrl())<a href="{{ $flights->previousPageUrl() }}">{{ __('Previous') }}</a>@endif<span>Page {{ $flights->currentPage() }} of {{ $flights->lastPage() }}</span>@if($flights->nextPageUrl())<a href="{{ $flights->nextPageUrl() }}">{{ __('Next') }}</a>@endif</nav>
</div></main>
@endsection
