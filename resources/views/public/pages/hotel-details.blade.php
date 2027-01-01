@extends('public.layout')
@section('title',$offer['hotel']['name'].' | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=26a6e">
@endsection
@section('content')
@php
$h=$offer['hotel'];
$s=$offer['stay'];
$present=\App\Support\HotelPresentation::class;
$external=$h['source']==='external';
$description=$external ? $present::localized($h['description'] ?? null) : ($h['description'] ?? null);
$address=$external ? $present::localized($h['address'] ?? null) : ($h['address'] ?? null);
$facilityGroups=$present::facilityGroups($h['facilities'] ?? []);
foreach ($facilityGroups as &$facilityItems) {
    foreach ($facilityItems as &$facilityItem) {
        $key = collect(['Cloakroom', 'Local and international calls', 'Entertainment Area', 'City centre', 'Connecting rooms', 'Minimum check-in age', 'Identification card at arrival', 'Only Adults', 'Photocopier', 'Towels and bed linen'])->first(fn($label) => mb_strtolower($label) === mb_strtolower($facilityItem['original']));
        if ($key !== null) $facilityItem['label'] = __($key);
    }
    unset($facilityItem);
}
unset($facilityItems);
$rateCurrencies=collect($h['rates'])->pluck('currency')->unique()->values();
$category=$present::localized($h['category'] ?? null) ?: ($external ? null : ($h['category'] ?? null));
$location=$external ? ($present::localized($h['location'] ?? null) ?: __($h['city']==='maan' ? "Ma'an / Petra" : ucfirst($h['city']))) : $h['location'];
@endphp
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ $h['source']==='external'?__('HOTELBEDS · TEST'):__('LOCAL PARTNER') }}</x-slot>
    {{ $h['name'] }}
    <x-slot name="description"><bdi>{{ $location }}</bdi>@if($category) · {{ $category }}@endif</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<p style="margin-top:20px"><a class="vj-navigation-link vj-hotel-link" href="{{ route('public.catalog.hotels',array_intersect_key($s,array_flip(['city','check_in','check_out','adults']))) }}">{{ __("← Back to hotels") }}</a></p>
@if(count($h['images'])>0)<div class="vj-hotel-gallery">@foreach(array_slice($h['images'],0,5) as $image)<img decoding="async" src="{{ $image }}" alt="{{ $h['name'] }}" loading="lazy" referrerpolicy="no-referrer">@endforeach</div>@endif
<section class="vj-hotel-panel vj-hotel-about">
    <h2>{{ __('About the hotel') }}</h2>
    @if($description)<p class="vj-hotel-description" dir="auto">{{ $description }}</p>
    @elseif(!empty($h['description']))<p class="vj-hotel-meta">{{ __('Supplier translation is being prepared.') }}</p><details class="vj-hotel-original"><summary>{{ __('Original supplier text') }}</summary><p dir="auto">{{ $h['description'] }}</p></details>
    @else<p>{{ __('Hotel description is not available.') }}</p>@endif
    <div class="vj-hotel-location-row"><div>
    @if($address)<p class="vj-hotel-address" dir="auto">{{ $address }}</p>
    @elseif(!empty($h['address']))<details class="vj-hotel-original"><summary>{{ __('Original address') }}</summary><p dir="auto">{{ $h['address'] }}</p></details>@endif
    </div>
    @if($h['latitude']!==null && $h['longitude']!==null)<p><a class="vj-hotel-link" target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($h['latitude'].','.$h['longitude']) }}">{{ __('View location on map ↗') }}</a></p>@endif
    </div>
    @if($facilityGroups)
    <div class="vj-hotel-facilities">
        <div class="vj-hotel-facilities-heading">
            <h3>{{ __('Facilities') }}</h3>
            @if($external)<span>{{ __('Reported by Hotelbeds') }}</span>@endif
        </div>
        <div class="vj-hotel-facility-groups" style="--facility-count: {{ max(1, collect($facilityGroups)->filter(fn($items) => collect($items)->whereNotNull('label')->isNotEmpty())->count()) }}">
            @foreach($facilityGroups as $heading=>$items)
                @php
                    $translated=collect($items)->whereNotNull('label');
                @endphp
                @if($translated->isNotEmpty())
                    <details class="vj-hotel-facility-group" name="hotel-facilities">
                        <summary><span>{{ __($heading) }}</span></summary>
                        <ul>
                            @foreach($translated as $facility)
                                <li><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m5 10 3 3 7-7" stroke-linecap="round" stroke-linejoin="round"/></svg><span>{{ $facility['label'] }}</span></li>
                            @endforeach
                        </ul>
                    </details>
                @endif
            @endforeach
        </div>
        @php
            $pendingFacilities=collect($facilityGroups)->flatten(1)->whereNull('label');
        @endphp
        @if($pendingFacilities->isNotEmpty())
            <details class="vj-hotel-original vj-hotel-facility-pending">
                <summary>{{ __('Other facilities') }} ({{ $pendingFacilities->count() }})</summary>
                <ul class="vj-hotel-other-facilities">@foreach($pendingFacilities as $facility)<li dir="auto">{{ $facility['original'] }}</li>@endforeach</ul>
            </details>
        @endif
    </div>
    @endif
</section>
<section class="vj-hotel-panel vj-hotel-room-panel"><h2>{{ __('Rooms and rates') }}</h2>
@if($offer['searched'])
<div class="vj-hotel-stay-summary">
    <div><span>{{ __('Check-in') }}</span><strong>{{ $present::date($s['check_in']) }}</strong></div>
    <div><span>{{ __('Check-out') }}</span><strong>{{ $present::date($s['check_out']) }}</strong></div>
    <div><span>{{ __('Nights') }}</span><strong>{{ $offer['nights'] }}</strong></div>
    <div><span>{{ __('Adults') }}</span><strong>{{ $s['adults'] }}</strong></div>
    <div><span>{{ __('Rooms') }}</span><strong>1</strong></div>
</div>
@endif
@if($errors->any())<div class="vj-hotel-alert">{{ $errors->first() }}</div>@endif
@if(!$h['rates'])<p>{{ __("No rooms available for this search. Please choose dates again.") }}</p>
@else
<div class="vj-hotel-price-filter" id="hotelRateFilter" hidden>
    <div class="vj-hotel-price-filter-fields">
        @if($rateCurrencies->count()>1)
            <label for="hotelRateCurrency">{{ __('Currency') }}</label>
            <select id="hotelRateCurrency"><option value="">{{ __('All currencies') }}</option>@foreach($rateCurrencies as $currency)<option value="{{ $currency }}">{{ $currency }}</option>@endforeach</select>
        @else
            <span class="vj-hotel-price-filter-currency" aria-hidden="true">{{ $rateCurrencies->first() }}</span>
        @endif
        <label for="hotelRateMax">{{ __('Maximum total price') }}</label>
        <input id="hotelRateMax" type="number" min="0" step="any" inputmode="decimal" placeholder="{{ __('Any price') }}" @if($rateCurrencies->count()>1) disabled @endif>
        <button type="button" id="hotelRateReset">{{ __('Reset') }}</button>
    </div>
    <output id="hotelRateCount" aria-live="polite"></output>
</div>
<p id="hotelRateEmpty" class="vj-hotel-price-empty" hidden>{{ __('No rooms match your price filter.') }}</p>
<form method="POST" action="{{ route('hotels.checkout',$token) }}" id="hotelCheckout">
@csrf
<div class="vj-hotel-rates">
@foreach($h['rates'] as $i=>$rate)
@php
$room=$present::localized($rate['room'] ?? null) ?: ($external ? null : ($rate['room'] ?? null));
$board=$present::localized($rate['board'] ?? null) ?: ($external ? null : ($rate['board'] ?? null));
$promotions=collect($rate['offers'])->map(fn($promotion)=>['original'=>$promotion['name']??'', 'label'=>$present::localized($promotion['name']??null), 'amount'=>$promotion['amount']??'']);
@endphp
<div class="vj-hotel-rate-option" data-rate-amount="{{ $rate['amount'] }}" data-rate-currency="{{ $rate['currency'] }}">
<label class="vj-hotel-rate">
<input type="radio" name="rate" value="{{ $i }}" @checked((string)old('rate','0')===(string)$i) required>
<div class="vj-hotel-rate-info">
<h4>{{ $room ?: __('Room option :number', ['number'=>$i+1]) }}</h4>
<div class="vj-hotel-rate-badges">@if($board)<span>{{ $board }}</span>@endif @if($rate['available']!==null)<span>{{ __('Available rooms: :count', ['count'=>$rate['available']]) }}</span>@endif</div>
@if($rate['class']==='NRF')<p>{{ __('Supplier rate has cancellation restrictions (test platform policy applies).') }}</p>@endif
@if($rate['type']==='LOCAL')<p>{{ __('Full test refund at least 48 hours before check-in.') }}</p>@endif
@foreach($rate['policies'] as $policy)<p>{{ __('Supplier cancellation fee:') }} <bdi dir="ltr">{{ $rate['currency'] }} {{ $policy['amount']??'—' }}</bdi> · {{ __('from') }} <bdi>{{ $present::date($policy['from']??null,true) }}</bdi></p>@endforeach
@foreach($promotions->whereNotNull('label') as $promotion)<p>{{ $promotion['label'] }} <bdi>{{ $promotion['amount'] }}</bdi></p>@endforeach
@if($rate['type']==='RECHECK')<p>{{ __('Requires price confirmation before payment.') }}</p>@endif
</div><div class="vj-hotel-rate-price"><small>{{ __('Total') }}</small><strong dir="ltr">{{ $rate['currency'] }} {{ $rate['amount'] }}</strong></div>
</label>
@if(!$room || (!$board && !empty($rate['board'])) || $promotions->whereNull('label')->isNotEmpty())
<details class="vj-hotel-original vj-hotel-rate-original"><summary>{{ __('Original supplier details') }}</summary>
@if(!$room)<p dir="auto">{{ $rate['room'] }}</p>@endif
@if(!$board)<p dir="auto">{{ $rate['board'] }}</p>@endif
@foreach($promotions->whereNull('label') as $promotion)<p dir="auto">{{ $promotion['original'] }} {{ $promotion['amount'] }}</p>@endforeach
</details>
@endif
</div>
@endforeach
</div>
@auth
@if(auth()->user()->is_active && !auth()->user()->isAdmin() && auth()->user()->isFullyVerified())
<h3 style="margin-top:25px">{{ __('Guest information') }}</h3><p class="vj-hotel-meta">{{ __("Use fictional guest names for the educational test booking.") }}</p>
@for($i=0;$i<(int)$s['adults'];$i++)
<div class="vj-hotel-guest"><label>{{ __('Guest :count first name', ['count' => $i+1]) }}<input name="guests[{{ $i }}][name]" value="{{ old('guests.'.$i.'.name') }}" maxlength="100" required></label><label>{{ __('Last name') }}<input name="guests[{{ $i }}][surname]" value="{{ old('guests.'.$i.'.surname') }}" maxlength="100" required></label></div>
@endfor
<label style="display:block;margin:15px 0"><input type="checkbox" name="accept" value="1" required> {{ __("I accept the full test refund policy: cancel at least 48 hours before check-in.") }}</label>
<button type="submit" class="vj-hotel-btn">{{ __('Confirm & pay with Stripe (test)') }}</button>
@else<p>{{ __("A verified traveler account is required.") }}</p>@endif
@else<p class="vj-hotel-signin-actions"><a class="vj-hotel-btn" href="{{ route('login') }}">{{ __('Sign in to book') }}</a> <span class="vj-hotel-meta">{{ __("Search again after signing in.") }}</span></p>@endauth
</form>
@endif
</section></div></main>
<script defer src="{{ asset('js/hotel-rate-filter.js') }}?v=19n5"></script>
@endsection
