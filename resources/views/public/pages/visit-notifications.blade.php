@extends('public.layout')
@section('title','Notifications | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/owner-dashboard.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · PARTNER SERVICES</span><h1>{{ __('Notifications') }}</h1></div></section><div class="vj-hotel-wrap">
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
<section class="vj-hotel-panel"><h2>{{ __('Preferences') }}</h2><form method="POST" action="{{ route('visit.notifications.preferences') }}">@csrf
<div class="vj-hotel-fields"><label>{{ __('Additional notification channel') }}<select name="channel"><option value="none" @selected(auth()->user()->booking_notification_channel==='none')>{{ __('In-app only') }}</option><option value="email" @selected(auth()->user()->booking_notification_channel==='email')>{{ __('In-app + Email') }}</option><option value="sms" @selected(auth()->user()->booking_notification_channel==='sms')>{{ __('In-app + SMS') }}</option></select></label><button class="vj-hotel-btn">{{ __('Save preference') }}</button></div>
<p>Only the selected external channel is used. SMS is subject to provider availability and charges.</p></form></section><section class="vj-hotel-panel"><h2>{{ __('In-app notifications') }}</h2><form method="POST" action="{{ route('visit.notifications.read') }}">@csrf<button class="vj-hotel-btn">{{ __('Mark all read') }}</button></form>@forelse($items as $n)<article class="program-day"><strong>{{ $n->read_at?'Read':'New' }}</strong><p>{{ $n->message }}</p>@if($n->invoice_booking_id)<p><a href="{{ route('bookings.invoice',$n->invoice_booking_id) }}">{{ __('Download PDF invoice') }}</a></p>@endif<small>{{ $n->created_at }} · {{ $n->channel==='none'?'In-app':strtoupper($n->channel).' · '.$n->delivery_status }}</small></article>@empty<p>{{ __('No notifications yet.') }}</p>@endforelse<nav class="vj-hotel-pages">@if($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">{{ __('Previous') }}</a>@endif<span>Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>@if($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">{{ __('Next') }}</a>@endif</nav></section>
</div></main>
@endsection
