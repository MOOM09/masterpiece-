@extends('public.layout')
@section('title','Guide details | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/guides.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · TOUR GUIDES</span><h1>{{ $guide ? $guide->first_name.' '.$guide->last_name : 'Tour guides' }}</h1><p>Private and group tours · Request your preferred date.</p></div></section><div class="vj-hotel-wrap">
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif

<p class="program-back"><a class="vj-hotel-link" href="{{ route('public.plan-tour-guides') }}">← All guides</a></p>
@if(!$guide)<section class="vj-hotel-panel"><p>Select a guide from the directory.</p></section>@else
<section class="vj-hotel-panel">
@if($guide->demo_key)<p class="vj-hotel-alert">Fictional educational guide. An administrator handles demo requests. No real guide or tour is booked.</p>@else<p class="vj-hotel-meta">Professional license reviewed by the administrator.</p>@endif
@if(!empty($guide->images))<img class="guide-avatar" src="{{ \App\Support\PublicContent::image($guide->images) }}" alt="">@endif
<h2>{{ __('About the guide') }}</h2><p>{{ \App\Support\PublicContent::text($guide->bio) }}</p><p>Qualifications: {{ \App\Support\PublicContent::text($guide->qualification) }}</p>
<p>{{ $guide->years_of_experience }} years · Up to {{ $guide->max_guests }} guests</p><p>Languages: {{ implode(', ',$guide->languages??[]) }}</p><p>Specialties: {{ implode(', ',$guide->specialties??[]) }}</p>
<p>Governorates: {{ $governorates->map(fn($g)=>\App\Support\PublicContent::text($g->name))->implode(' · ') }}</p><p>Places: {{ $guide->places->map(fn($p)=>\App\Support\PublicContent::text($p->name))->implode(' · ') }}</p>
@auth @if(!auth()->user()->isAdmin()&&auth()->user()->is_active&&auth()->user()->isFullyVerified())
<form method="POST" action="{{ route('guides.favorite',$guide->id) }}">@csrf @if($favorite)<input type="hidden" name="remove" value="1">@endif<button class="vj-hotel-btn">{{ $favorite?'Remove saved guide':'Save guide' }}</button></form>@endif @endauth
</section>
<section class="vj-hotel-panel"><h2>{{ __('Request a tour') }}</h2><p>Hourly: JOD {{ $guide->hourly_price }} · Full day (8 hours): JOD {{ $guide->daily_price }}. Rate covers the entire group.</p><p>Jordan time. Your guide must approve the date before payment. Full test refund for confirmed bookings cancelled at least 48 hours before the start.</p>
@auth @if(!auth()->user()->isAdmin()&&auth()->user()->is_active&&auth()->user()->isFullyVerified())
<form method="POST" action="{{ route('guides.request',$guide->id) }}" id="guideRequest" data-hour="{{ $guide->hourly_price }}" data-day="{{ $guide->daily_price }}">@csrf
<input type="hidden" name="checkout_key" value="{{ \Illuminate\Support\Str::uuid() }}">
<div class="vj-hotel-fields"><label>Start (Jordan time)<input type="datetime-local" name="starts_at" required value="{{ old('starts_at') }}"></label>
<label>{{ __('Booking type') }}<select name="unit"><option value="hour">{{ __('Hourly') }}</option><option value="day">Full day (8 hours)</option></select></label>
<label id="guideHours">{{ __('Hours') }}<input type="number" name="hours" min="1" max="8" value="2"></label>
<label>{{ __('Guests') }}<input type="number" name="party_size" min="1" max="{{ $guide->max_guests }}" value="1" required></label>
<label>{{ __('Governorate') }}<select name="governorate_id" required>@foreach($governorates as $gov)<option value="{{ $gov->id }}">{{ \App\Support\PublicContent::text($gov->name) }}</option>@endforeach</select></label>
<label>{{ __('Language') }}<select name="language" required>@foreach($guide->languages as $lang)<option>{{ $lang }}</option>@endforeach</select></label>
<label style="grid-column:1/-1">{{ __('Meeting point / notes') }}<textarea name="notes" maxlength="1000" rows="3">{{ old('notes') }}</textarea></label></div>
<p>Total estimate: <strong id="guideTotal">JOD {{ number_format((float)$guide->hourly_price*2,2) }}</strong></p>
<label><input type="checkbox" name="accept" value="1" required> I accept the test booking and cancellation policy.</label><p><button class="vj-hotel-btn">{{ __('Send request (no payment yet)') }}</button></p></form>
@else<p>Use a verified traveler account to request a tour.</p>@endif
@else<a class="vj-hotel-btn" href="{{ route('login') }}">Log in to request</a>@endauth
</section>
<section class="vj-hotel-panel"><h2>{{ __('Verified reviews') }}</h2>@forelse($reviews as $review)<article class="program-day"><strong>{{ $review->rating }}/5</strong><p dir="auto">{{ \App\Support\TranslationFields::localized($review,'comment') }}</p>@if($review->comment && \App\Support\TranslationFields::localized($review,'comment')!==$review->comment)<details><summary>{{ __('Original text') }}</summary><p dir="auto">{{ $review->comment }}</p></details>@endif@if($review->owner_reply!==null)<p><strong>{{ __('Partner reply:') }}</strong> {{ \App\Support\TranslationFields::localized($review,'owner_reply') }}@if(\App\Support\TranslationFields::localized($review,'owner_reply')!==$review->owner_reply)<details><summary>{{ __('Original text') }}</summary><p dir="auto">{{ $review->owner_reply }}</p></details>@endif</p>@endif</article>@empty<p>No verified reviews yet.</p>@endforelse
<nav class="vj-hotel-pages">@if($reviews->previousPageUrl())<a href="{{ $reviews->previousPageUrl() }}">{{ __('Previous') }}</a>@endif<span>Page {{ $reviews->currentPage() }} of {{ $reviews->lastPage() }}</span>@if($reviews->nextPageUrl())<a href="{{ $reviews->nextPageUrl() }}">{{ __('Next') }}</a>@endif</nav></section>@endif
<script src="{{ asset('js/guides.js') }}?v=1" defer></script>
</div></main>
@endsection
