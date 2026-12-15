@extends('public.layout')
@section('title','Hotel booking | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
@endsection
@section('content')
@php
$d=$booking->booking_details??[];
$p=$booking->payments->first();
@endphp
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>TEST BOOKING · NO REAL RESERVATION</span><h1>{{ ucfirst($booking->status) }}</h1><p>{{ $d['hotel_name']??'Hotel' }}</p></div></section><div class="vj-hotel-wrap">
<section class="vj-hotel-panel">
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
<h2>Booking #{{ $booking->id }}</h2>
<p>Source: {{ $booking->booking_source==='external'?'Hotelbeds test':'Local simulation' }}</p>
<p>Room: {{ $d['room']??'' }} · {{ $d['board']??'' }}</p>
<p>Stay: {{ $d['check_in']??'' }} → {{ $d['check_out']??'' }} · {{ $booking->party_size }} adults</p>
<p>Total: <strong>{{ $booking->currency }} {{ $booking->total_amount }}</strong></p>
<p>Stripe payment: {{ $p?->status??'Not started' }}</p>
@if($booking->external_booking_reference)<p>Reference: <strong>{{ $booking->external_booking_reference }}</strong></p>@endif
@if(in_array($d['provider_state']??'',['submitting','review_required','cancelling','cancellation_review'],true))<p class="vj-hotel-alert">Provider operation is being processed or requires manual review. Do not pay or submit another reservation for this booking.</p>@endif
@if($booking->status==='pending' && !in_array($d['provider_state']??'',['submitting','review_required'],true))
<form method="POST" action="{{ route('hotels.refresh',$booking->id) }}">@csrf<button class="vj-hotel-btn">Refresh payment status</button></form>
<form method="POST" action="{{ route('hotels.resume',$booking->id) }}" style="margin-top:10px">@csrf<button class="vj-hotel-btn">Resume test checkout</button></form>
@if($p)<form method="POST" action="{{ route('hotels.abandon',$booking->id) }}" style="margin-top:10px">@csrf<button class="vj-hotel-link" type="submit">{{ __('Abandon unpaid checkout') }}</button></form>@endif
@endif
@if($booking->status==='confirmed' && ($d['provider_state']??'')==='confirmed' && \App\Support\BookingPolicy::canCancel($booking))
@if($quote)
<p class="vj-hotel-alert">Full test refund after confirmed supplier cancellation. Any supplier cancellation fee is recorded separately.</p>
<form method="POST" action="{{ route('hotels.cancel',$booking->id) }}">@csrf<input type="hidden" name="token" value="{{ $quote['token'] }}"><label><input type="checkbox" name="accept" value="1" required> Accept cancellation and full refund</label><p><button class="vj-hotel-btn">Confirm test cancellation</button></p></form>
@else
<form method="POST" action="{{ route('hotels.cancel.preview',$booking->id) }}">@csrf<button class="vj-hotel-btn">Preview cancellation and refund</button></form>
@endif
@endif
@if($booking->status==='cancelled')
<p>Cancellation fee: {{ $booking->currency }} {{ $d['cancellation_fee']??'Not verified' }}</p><p>Refunded: {{ $booking->currency }} {{ $p?->refunded_amount??'0' }}</p>
@if(($d['refund_state']??'')!=='done')<p class="vj-hotel-alert">Refund has not been verified. Contact support before attempting another refund.</p>@endif
@endif
<p style="margin-top:25px"><a class="vj-hotel-link" href="{{ route('hotels.mine') }}">{{ __('My bookings') }}</a> · <a class="vj-hotel-link" href="{{ route('public.catalog.hotels') }}">Back to hotels</a></p>
</section></div></main>
@endsection
