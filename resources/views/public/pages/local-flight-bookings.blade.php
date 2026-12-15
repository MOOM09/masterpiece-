@extends('public.layout')
@section('title','My local flight bookings | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/owner-dashboard.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · PARTNER SERVICES</span><h1>My local flight bookings</h1></div></section><div class="vj-hotel-wrap">
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
<section class="vj-hotel-panel">@forelse($bookings as $b)<article class="program-day"><h3>{{ $b->booking_details['flight_number']??'' }} · {{ $b->booking_details['origin']??'' }} → {{ $b->booking_details['destination']??'' }}</h3><p>{{ $b->status }} · {{ $b->currency }} {{ $b->total_amount }}</p><a href="{{ route('local-flights.booking',$b->id) }}">View booking #{{ $b->id }}</a></article>@empty<p>No bookings yet.</p>@endforelse<nav class="vj-hotel-pages">@if($bookings->previousPageUrl())<a href="{{ $bookings->previousPageUrl() }}">Previous</a>@endif<span>Page {{ $bookings->currentPage() }} of {{ $bookings->lastPage() }}</span>@if($bookings->nextPageUrl())<a href="{{ $bookings->nextPageUrl() }}">Next</a>@endif</nav></section>
</div></main>
@endsection
