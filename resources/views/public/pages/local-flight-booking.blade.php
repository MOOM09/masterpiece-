@extends('public.layout')
@section('title','Local flight booking | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/owner-dashboard.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · PARTNER SERVICES</span><h1>Local flight booking</h1></div></section><div class="vj-hotel-wrap">
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
<section class="vj-hotel-panel"><h2>{{ $b->booking_details['flight_number']??'' }} · {{ $b->booking_details['origin']??'' }} → {{ $b->booking_details['destination']??'' }}</h2><p>Reference {{ $b->external_booking_reference??('#'.$b->id) }} · {{ $b->status }}</p><p>{{ $b->starts_at?->timezone('Asia/Amman')->format('d M Y H:i') }} · {{ $b->party_size }} travelers · {{ $b->currency }} {{ $b->total_amount }}</p><p>Payment: {{ $b->payments->first()?->status??'Not started' }}</p><p>Educational simulation only. No real ticket is issued.</p>
@if($b->status==='pending')<div class="program-actions">@if($b->starts_at->gt(now()->addHour()))<form method="POST" action="{{ route('local-flights.resume',$b->id) }}">@csrf<button class="vj-hotel-btn">Resume payment</button></form>@endif @if($b->payments->isNotEmpty())<form method="POST" action="{{ route('local-flights.refresh',$b->id) }}">@csrf<button class="vj-hotel-btn">Refresh payment</button></form><form method="POST" action="{{ route('local-flights.abandon',$b->id) }}">@csrf<button class="vj-hotel-btn">Abandon unpaid checkout</button></form>@endif</div>@endif
<p><a href="{{ route('local-flights.mine') }}">My local flights</a></p></section>
</div></main>
@endsection
