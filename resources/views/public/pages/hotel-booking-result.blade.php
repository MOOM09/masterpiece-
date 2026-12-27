@extends('public.layout')
@section('title', __('Hotel booking').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking']" />
@endsection
@section('content')
@php
$d=$booking->booking_details??[];
$p=$booking->payments->first();
@endphp
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __('TEST BOOKING · NO REAL RESERVATION') }}</x-slot>
    {{ ucfirst($booking->status) }}
    <x-slot name="description">{{ $d['hotel_name']??'Hotel' }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<section class="vj-hotel-panel">
<x-public.service-notice type="error" :error-bag="$errors" />
<h2>{{ __('Booking #') }}{{ $booking->id }}</h2>
<p>{{ __('Source:') }} {{ $booking->booking_source==='external'?__('Hotelbeds test'):__('Local simulation') }}</p>
<p>{{ __('Room:') }} {{ $d['room']??'' }} · {{ $d['board']??'' }}</p>
<p>{{ __('Stay:') }} {{ $d['check_in']??'' }} → {{ $d['check_out']??'' }} · {{ $booking->party_size }} {{ __('adults') }}</p>
<p>{{ __('Total:') }} <strong>{{ $booking->currency }} {{ $booking->total_amount }}</strong></p>
<p>{{ __('Stripe payment:') }} {{ $p?->status??'Not started' }}</p>
@if($booking->external_booking_reference)<p>{{ __('Reference:') }} <strong>{{ $booking->external_booking_reference }}</strong></p>@endif
@if(in_array($d['provider_state']??'',['submitting','review_required','cancelling','cancellation_review'],true))<p class="vj-hotel-alert">{{ __('Provider operation is being processed or requires manual review. Do not pay or submit another reservation for this booking.') }}</p>@endif
@if($booking->status==='pending' && !in_array($d['provider_state']??'',['submitting','review_required'],true))
<form method="POST" action="{{ route('hotels.refresh',$booking->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Refresh payment status') }}</button></form>
<form method="POST" action="{{ route('hotels.resume',$booking->id) }}" style="margin-top:10px">@csrf<button class="vj-hotel-btn">{{ __('Resume test checkout') }}</button></form>
@if($p)<form method="POST" action="{{ route('hotels.abandon',$booking->id) }}" style="margin-top:10px">@csrf<button class="vj-hotel-link" type="submit">{{ __('Abandon unpaid checkout') }}</button></form>@endif
@endif
@if($booking->status==='confirmed' && ($d['provider_state']??'')==='confirmed' && \App\Support\BookingPolicy::canCancel($booking))
@if($quote)
<p class="vj-hotel-alert">{{ __('Full test refund after confirmed supplier cancellation. Any supplier cancellation fee is recorded separately.') }}</p>
<form method="POST" action="{{ route('hotels.cancel',$booking->id) }}">@csrf<input type="hidden" name="token" value="{{ $quote['token'] }}"><label><input type="checkbox" name="accept" value="1" required> {{ __('Accept cancellation and full refund') }}</label><p><button class="vj-hotel-btn">{{ __('Confirm test cancellation') }}</button></p></form>
@else
<form method="POST" action="{{ route('hotels.cancel.preview',$booking->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Preview cancellation and refund') }}</button></form>
@endif
@endif
@if($booking->status==='cancelled')
<p>{{ __('Cancellation fee:') }} {{ $booking->currency }} {{ $d['cancellation_fee']??'Not verified' }}</p><p>{{ __('Refunded:') }} {{ $booking->currency }} {{ $p?->refunded_amount??'0' }}</p>
@if(($d['refund_state']??'')!=='done')<p class="vj-hotel-alert">{{ __('Refund has not been verified. Contact support before attempting another refund.') }}</p>@endif
@endif
<p style="margin-top:25px"><a class="vj-hotel-link" href="{{ route('hotels.mine') }}">{{ __('My bookings') }}</a> · <a class="vj-navigation-link vj-hotel-link" href="{{ route('public.catalog.hotels') }}">{{ __('Back to hotels') }}</a></p>
</section></div></main>
@endsection
