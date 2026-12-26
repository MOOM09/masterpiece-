@extends('public.layout')
@section('title',$offer['hotel']['name'].' | Visit Jordan')
@section('page_head')
<x-public.service-styles :styles="['hotel-booking']" />
@endsection
@section('content')
@php
$h=$offer['hotel'];
$s=$offer['stay'];
@endphp
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ $h['source']==='external'?'HOTELBEDS · TEST':'LOCAL PARTNER' }}</x-slot>
    {{ $h['name'] }}
    <x-slot name="description">{{ $h['location'] }} · {{ $h['category'] }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<p style="margin-top:20px"><a class="vj-hotel-link" href="{{ route('public.catalog.hotels',array_intersect_key($s,array_flip(['city','check_in','check_out','adults']))) }}">← Back to hotels</a></p>
@if(count($h['images'])>0)<div class="vj-hotel-gallery">@foreach(array_slice($h['images'],0,5) as $image)<img decoding="async" src="{{ $image }}" alt="{{ $h['name'] }}" loading="lazy" referrerpolicy="no-referrer">@endforeach</div>@endif
<section class="vj-hotel-panel"><h2>{{ __('About the hotel') }}</h2><p>{{ $h['description'] ?: 'Hotel description is not available.' }}</p><p>{{ $h['address'] }}</p>
@if($h['latitude']!==null && $h['longitude']!==null)<p><a class="vj-hotel-link" target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($h['latitude'].','.$h['longitude']) }}">View location on map ↗</a></p>@endif
@if(!empty($h['facilities']))<h3>{{ __('Facilities') }}</h3><p>{{ implode(' · ',$h['facilities']) }}</p>@endif</section>
<section class="vj-hotel-panel"><h2>{{ __('Rooms and rates') }}</h2>
@if($offer['searched'])<p>{{ $s['check_in'] }} → {{ $s['check_out'] }} · {{ $offer['nights'] }} nights · {{ $s['adults'] }} adults · 1 room</p>@endif
@if($errors->any())<div class="vj-hotel-alert">{{ $errors->first() }}</div>@endif
@if(!$h['rates'])<p>No rooms available for this search. Please choose dates again.</p>
@else
<form method="POST" action="{{ route('hotels.checkout',$token) }}" id="hotelCheckout">
@csrf
<div class="vj-hotel-rates">
@foreach($h['rates'] as $i=>$rate)
<label class="vj-hotel-rate">
<input type="radio" name="rate" value="{{ $i }}" @checked((string)old('rate','0')===(string)$i) required>
<div><h4>{{ $rate['room'] }}</h4><p>{{ $rate['board'] }} @if($rate['available']!==null) · {{ $rate['available'] }} available @endif</p>
@if($rate['class']==='NRF')<p>Supplier rate has cancellation restrictions (test platform policy applies).</p>@endif
@if($rate['type']==='LOCAL')<p>Full test refund at least 48 hours before check-in.</p>@endif
@foreach($rate['policies'] as $policy)<p>Supplier cancellation fee: {{ $rate['currency'] }} {{ $policy['amount']??'Not specified' }} from {{ $policy['from']??'Not specified' }}</p>@endforeach
@foreach($rate['offers'] as $promotion)<p>{{ $promotion['name']??'' }} {{ $promotion['amount']??'' }}</p>@endforeach
@if($rate['type']==='RECHECK')<p>Requires price confirmation before payment.</p>@endif
</div><strong>{{ $rate['currency'] }} {{ $rate['amount'] }}</strong>
</label>
@endforeach
</div>
@auth
@if(auth()->user()->is_active && !auth()->user()->isAdmin() && auth()->user()->isFullyVerified())
<h3 style="margin-top:25px">{{ __('Guest information') }}</h3><p class="vj-hotel-meta">Use fictional guest names for the educational test booking.</p>
@for($i=0;$i<(int)$s['adults'];$i++)
<div class="vj-hotel-guest"><label>Guest {{ $i+1 }} first name<input name="guests[{{ $i }}][name]" value="{{ old('guests.'.$i.'.name') }}" maxlength="100" required></label><label>{{ __('Last name') }}<input name="guests[{{ $i }}][surname]" value="{{ old('guests.'.$i.'.surname') }}" maxlength="100" required></label></div>
@endfor
<label style="display:block;margin:15px 0"><input type="checkbox" name="accept" value="1" required> I accept the full test refund policy: cancel at least 48 hours before check-in.</label>
<button type="submit" class="vj-hotel-btn">Confirm &amp; pay with Stripe (test)</button>
@else<p>A verified traveler account is required.</p>@endif
@else<p><a class="vj-hotel-btn" href="{{ route('login') }}">{{ __('Sign in to book') }}</a> <span class="vj-hotel-meta">Search again after signing in.</span></p>@endauth
</form>
@endif
</section></div></main>
@endsection
