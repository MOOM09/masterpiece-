@extends('public.layout')
@section('title','Hotels | Visit Jordan')
@section('page_head')
<x-public.service-styles :styles="['hotel-booking']" />
@endsection
@section('content')
<main class="vj-hotel-page">
<x-public.service-hero>
    <x-slot name="eyebrow">STAY IN JORDAN</x-slot>
    {{ __('Find your perfect stay') }}
    <x-slot name="description">Discover local hotels and Hotelbeds test offers in Amman, Aqaba and Ma'an / Petra.</x-slot>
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
<p class="vj-hotel-meta">Test mode only. Prices are total for the selected stay, not per person. External offers depend on the provider's test inventory.</p>
<hr style="border:0;border-top:1px solid #eee;margin:20px 0">
<h3>{{ __('Filter results') }}</h3>
<div class="vj-hotel-fields">
<label>{{ __('Hotel name') }}<input name="q" value="{{ $input['q'] }}" maxlength="100" placeholder="Search by name"></label>
<label>{{ __('Source') }}<select name="source"><option value="">{{ __('All sources') }}</option><option value="local" @selected($input['source']==='local')>{{ __('Local partners') }}</option><option value="external" @selected($input['source']==='external')>Hotelbeds</option></select></label>
<label>{{ __('Hotel category') }}<select name="stars"><option value="">{{ __('All categories') }}</option>@for($i=1;$i<=5;$i++)<option value="{{ $i }}" @selected((string)$input['stars']===(string)$i)>{{ $i }} stars</option>@endfor</select></label>
<label>{{ __('Currency') }}<select name="currency"><option value="">{{ __('All currencies') }}</option>@foreach(['EUR','JOD','USD','GBP'] as $c)<option value="{{ $c }}" @selected($input['currency']===$c)>{{ $c }}</option>@endforeach</select></label>
<label>{{ __('Minimum total price') }}<input type="number" step="0.001" min="0" name="min_price" value="{{ $input['min_price'] }}"></label>
<label>{{ __('Maximum total price') }}<input type="number" step="0.001" min="0" name="max_price" value="{{ $input['max_price'] }}"></label>
<label>{{ __('Meal plan') }}<select name="board"><option value="">{{ __('All plans') }}</option><option value="room_only" @selected($input['board']==='room_only')>{{ __('Room only') }}</option><option value="breakfast" @selected($input['board']==='breakfast')>{{ __('Breakfast included') }}</option></select></label>
<label>{{ __('Sort') }}<select name="sort">@foreach(['price'=>'Lowest price (by currency)','price_desc'=>'Highest price (by currency)','stars'=>'Stars','name'=>'Hotel name'] as $v=>$label)<option value="{{ $v }}" @selected($input['sort']===$v)>{{ $label }}</option>@endforeach</select></label>
<button type="submit" class="vj-hotel-btn">{{ __('Apply filters') }}</button>
<a class="vj-hotel-link" href="{{ route('public.catalog.hotels',array_intersect_key($input,array_flip(['city','check_in','check_out','adults']))) }}">{{ __('Reset filters') }}</a>
</div>
<p class="vj-hotel-meta">Choose a single currency to apply the budget range. Prices in different currencies are not compared directly.</p>
</form>
@if($warning)<p class="vj-hotel-alert">{{ $warning }}</p>@endif
<h2>{{ $items->total() }} {{ $searched ? 'matching hotels' : 'local listings' }}</h2>
@if(!$searched)<p class="vj-hotel-meta">Select dates and search to see room availability and Hotelbeds results.</p>@endif
<div class="vj-hotel-results">
@forelse($items as $h)
<article class="vj-hotel-card">
@if(!empty($h['images'][0]))<img decoding="async" class="vj-hotel-card-photo" src="{{ $h['images'][0] }}" alt="{{ $h['name'] }}" loading="lazy" referrerpolicy="no-referrer">@else<div class="vj-hotel-card-photo">Hotel photo unavailable</div>@endif
<div class="vj-hotel-card-body"><span class="vj-hotel-source">{{ $h['source']==='local'?'Local partner':'Hotelbeds · Test' }}</span><h3>{{ $h['name'] }}</h3><p>{{ $h['location'] }} · {{ $h['category'] }}</p><p>{{ \Illuminate\Support\Str::limit($h['description'],160) }}</p></div>
<div class="vj-hotel-card-price">@if($h['amount']!==null)<span class="vj-hotel-meta">From · {{ $nights }} nights</span><strong>{{ $h['currency'] }} {{ $h['amount'] }}</strong>@else<span class="vj-hotel-meta">{{ $searched?'No available local rooms':'Search dates for prices' }}</span>@endif<a class="vj-hotel-btn" href="{{ route('hotels.details',$h['token']) }}">{{ __('View rooms →') }}</a></div>
</article>
@empty
<div class="vj-hotel-panel">No matching hotels. Try another date or destination.</div>
@endforelse
</div>
@if($items->hasPages())<nav class="vj-hotel-pages" aria-label="Hotel pagination">@if($items->previousPageUrl())<a class="vj-hotel-btn" href="{{ $items->previousPageUrl() }}">{{ __('Previous') }}</a>@endif<span>Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>@if($items->nextPageUrl())<a class="vj-hotel-btn" href="{{ $items->nextPageUrl() }}">{{ __('Next') }}</a>@endif</nav>@endif
<p><a class="vj-hotel-link" href="{{ route('hotels.mine') }}">My hotel bookings</a> · <a class="vj-hotel-link" href="{{ route('owner.hotels') }}">List your hotel</a></p>
</div></main>
@endsection
