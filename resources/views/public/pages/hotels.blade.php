@extends('public.layout')
@section('title', __('Hotels').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking']" />
@endsection
@section('content')
<main class="vj-hotel-page">
<x-public.service-hero>
    <x-slot name="eyebrow">{{ __("STAY IN JORDAN") }}</x-slot>
    {{ __('Find your perfect stay') }}
    <x-slot name="description">{{ __("Discover local hotels and Hotelbeds test offers in Amman, Aqaba and Ma'an / Petra.") }}</x-slot>
</x-public.service-hero>
<div class="vj-hotel-wrap">
<form method="GET" action="{{ route('public.catalog.hotels') }}" class="vj-hotel-panel">
<h2>{{ __('Search hotels') }}</h2>
@if($errors->any())<div class="vj-hotel-alert">{{ $errors->first() }}</div>@endif
<div class="vj-hotel-fields">
<label>{{ __('Destination') }}<select name="city">@foreach($cities as $slug=>$city)<option value="{{ $slug }}" @selected($input['city']===$slug)>{{ $city['name'] }}</option>@endforeach</select></label>
<label>{{ __('Check-in') }}<input type="date" name="check_in" min="{{ today()->toDateString() }}" value="{{ $input['check_in'] }}" required></label>
<label>{{ __('Check-out') }}<input type="date" name="check_out" min="{{ today()->addDay()->toDateString() }}" value="{{ $input['check_out'] }}" required></label>
<label>{{ __('Adults (1 room)') }}<select name="adults">@for($i=1;$i<=4;$i++)<option value="{{ $i }}" @selected((int)$input['adults']===$i)>{{ $i }}</option>@endfor</select></label>
<button class="vj-hotel-btn" type="submit">{{ __('Search stays') }}</button>
</div>
<p class="vj-hotel-meta">{{ __("Test mode only. Prices are total for the selected stay, not per person. External offers depend on the provider's test inventory.") }}</p>
</form>
@if($searched)
@if($warning)<p class="vj-hotel-alert">{{ $warning }}</p>@endif
<h2>{{ $items->total() }} {{ $searched ?__('matching hotels'):__('local listings') }}</h2>
@if(!$searched)<p class="vj-hotel-meta">{{ __("Select dates and search to see room availability and Hotelbeds results.") }}</p>@endif
<div class="vj-hotel-results">
@forelse($items as $h)
<article class="vj-hotel-card">
@if(!empty($h['images'][0]))<img decoding="async" class="vj-hotel-card-photo" src="{{ $h['images'][0] }}" alt="{{ $h['name'] }}" loading="lazy" referrerpolicy="no-referrer">@else<div class="vj-hotel-card-photo">{{ __("Hotel photo unavailable") }}</div>@endif
<div class="vj-hotel-card-body"><span class="vj-hotel-source">{{ $h['source']==='local'?__('Local partner'):__('Hotelbeds · Test') }}</span><h3>{{ $h['name'] }}</h3><p>{{ $h['source']==='external' ? (\App\Support\HotelPresentation::localized($h['location'], false) ?: __($h['city']==='maan' ? "Ma'an / Petra" : ucfirst($h['city']))) : $h['location'] }} · {{ \App\Support\HotelPresentation::localized($h['category'], false) ?: __('Hotel') }}</p><p>{{ \Illuminate\Support\Str::limit($h['source']==='external' ? (\App\Support\HotelPresentation::localized($h['description'], false) ?: __('Description available in hotel details')) : $h['description'],160) }}</p></div>
<div class="vj-hotel-card-price">@if($h['amount']!==null)<span class="vj-hotel-meta">{{ __('From') }} · {{ $nights }} {{ __('nights') }}</span><strong>{{ $h['currency'] }} {{ $h['amount'] }}</strong>@else<span class="vj-hotel-meta">{{ $searched ? __('No available local rooms') : __('Search dates for prices') }}</span>@endif<a class="vj-hotel-btn" href="{{ route('hotels.details',$h['token']) }}">{{ __('View rooms →') }}</a></div>
</article>
@empty
<div class="vj-hotel-panel">{{ __("No matching hotels. Try another date or destination.") }}</div>
@endforelse
</div>
@if($items->hasPages())@include('public.partials.pagination',['paginator'=>$items])@endif
@else
<p class="vj-hotel-meta">{{ __("Select dates and search to see room availability and Hotelbeds results.") }}</p>
@endif
<p class="vj-service-actions"><a class="vj-hotel-btn" href="{{ route('hotels.mine') }}">{{ __("My hotel bookings") }}</a> <a class="vj-hotel-link" href="{{ route(auth()->user()?->isOwner() ? 'owner.hotels' : 'owner.login') }}">{{ __("List your hotel") }}</a></p>
</div></main>
@endsection
