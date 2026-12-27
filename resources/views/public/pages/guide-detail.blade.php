@extends('public.layout')
@section('title', __('Guide details').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'guides']" />
<style>
.guide-profile-head{display:flex;align-items:flex-start;gap:20px;margin:20px 0}.guide-profile-head .guide-avatar{float:none;margin:0;width:120px;height:120px;object-fit:cover;border-radius:12px;flex:none}.guide-profile-head h2{margin:0 0 10px}.guide-profile-head p{margin:6px 0}.guide-info-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin:20px 0}.guide-info-group{background:#f6f5f2;border:1px solid #e5e2de;border-radius:10px;padding:14px;min-width:0}.guide-info-group h3{font-size:16px;margin:0 0 10px;color:#782336}.guide-tags{display:flex;flex-wrap:wrap;gap:7px}.guide-tags span{background:white;border:1px solid #e5e2de;border-radius:6px;padding:5px 10px;font-size:14px}.guide-profile-head>div{min-width:0;flex:1}@media(max-width:600px){.guide-info-grid{grid-template-columns:1fr}.guide-profile-head .guide-avatar{width:80px;height:80px}}
</style>
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __('VISIT JORDAN · TOUR GUIDES') }}</x-slot>
    {{ $guide ? $guide->first_name.' '.$guide->last_name : 'Tour guides' }}
    <x-slot name="description">{{ __('Private and group tours · Request your preferred date.') }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="error" :error-bag="$errors" />
<x-public.service-notice type="status" />

<p class="program-back"><a class="vj-hotel-link" href="{{ route('public.plan-tour-guides') }}">{{ __('← All guides') }}</a></p>
@if(!$guide)<section class="vj-hotel-panel"><p>{{ __('Select a guide from the directory.') }}</p></section>@else
<section class="vj-hotel-panel">
@if($guide->demo_key)<p class="vj-hotel-alert">{{ __('Fictional educational guide. An administrator handles demo requests. No real guide or tour is booked.') }}</p>@else<p class="vj-hotel-meta">{{ __('Professional license reviewed by the administrator.') }}</p>@endif
<div class="guide-profile-head">
@if(!empty($guide->images))<img class="guide-avatar" src="{{ \App\Support\PublicContent::image($guide->images) }}" alt="">@endif
<div><h2>{{ __('About the guide') }}</h2><p>{{ \App\Support\PublicContent::text($guide->bio) }}</p><p>{{ __('Qualifications:') }} {{ \App\Support\PublicContent::text($guide->qualification) }}</p><p>{{ $guide->years_of_experience }} {{ __('years') }} · {{ __('Up to') }} {{ $guide->max_guests }} {{ __('guests') }}</p></div></div>
<div class="guide-info-grid">
@foreach([
__('Languages:') => collect($guide->languages ?? [])->map(fn($value) => __(ucfirst($value))),
__('Specialties:') => collect($guide->specialties ?? [])->map(fn($value) => __(ucfirst($value))),
__('Governorates:') => $governorates->map(fn($g) => \App\Support\PublicContent::text($g->name)),
__('Places:') => $guide->places->map(fn($p) => \App\Support\PublicContent::text($p->name))
] as $heading => $entries)
<section class="guide-info-group"><h3>{{ $heading }}</h3><div class="guide-tags">@forelse($entries as $entry)<span>{{ $entry }}</span>@empty<span>{{ __('No records found.') }}</span>@endforelse</div></section>
@endforeach
</div>
@auth @if(!auth()->user()->isAdmin()&&auth()->user()->is_active&&auth()->user()->isFullyVerified())
<form method="POST" action="{{ route('guides.favorite',$guide->id) }}">@csrf @if($favorite)<input type="hidden" name="remove" value="1">@endif<button class="vj-hotel-btn">{{ $favorite?__('Remove saved guide'):__('Save guide') }}</button></form>@endif @endauth
</section>
<section class="vj-hotel-panel"><h2>{{ __('Request a tour') }}</h2><p>{{ __('Full day (8 hours):') }} JOD {{ $guide->daily_price }}. {{ __('Rate covers the entire group.') }}</p><p>{{ __('Jordan time. Your guide must approve the date before payment. Full test refund for confirmed bookings cancelled at least 48 hours before the start.') }}</p>
@auth @if(!auth()->user()->isAdmin()&&auth()->user()->is_active&&auth()->user()->isFullyVerified())
<form method="POST" action="{{ route('guides.request',$guide->id) }}" id="guideRequest" data-day="{{ $guide->daily_price }}">@csrf
<input type="hidden" name="checkout_key" value="{{ \Illuminate\Support\Str::uuid() }}">
<div class="vj-hotel-fields"><label>{{ __('Start (Jordan time)') }}<input type="datetime-local" name="starts_at" required value="{{ old('starts_at') }}"></label>
<input type="hidden" name="unit" value="day">

<label>{{ __('Guests') }}<input type="number" name="party_size" min="1" max="{{ $guide->max_guests }}" value="1" required></label>
<label>{{ __('Governorate') }}<select name="governorate_id" required>@foreach($governorates as $gov)<option value="{{ $gov->id }}">{{ \App\Support\PublicContent::text($gov->name) }}</option>@endforeach</select></label>
<label>{{ __('Language') }}<select name="language" required>@foreach($guide->languages as $lang)<option value="{{ $lang }}">{{ __(ucfirst($lang)) }}</option>@endforeach</select></label>
<label style="grid-column:1/-1">{{ __('Meeting point / notes') }}<textarea name="notes" maxlength="1000" rows="3">{{ old('notes') }}</textarea></label></div>
<p>{{ __('Total estimate:') }} <strong id="guideTotal">JOD {{ number_format((float)$guide->daily_price,2) }}</strong></p>
<label><input type="checkbox" name="accept" value="1" required> {{ __('I accept the test booking and cancellation policy.') }}</label><p><button class="vj-hotel-btn">{{ __('Send request (no payment yet)') }}</button></p></form>
@else<p>{{ __('Use a verified traveler account to request a tour.') }}</p>@endif
@else<a class="vj-hotel-btn" href="{{ route('login') }}">{{ __('Log in to request') }}</a>@endauth
</section>
<section class="vj-hotel-panel"><h2>{{ __('Verified reviews') }}</h2>@forelse($reviews as $review)<article class="program-day">
@include('public.partials.translated-review',['review'=>$review])
</article>@empty<p>{{ __('No verified reviews yet.') }}</p>@endforelse
<x-public.service-pagination :paginator="$reviews" :translated="true" /></section>@endif

</div></main>
@endsection
