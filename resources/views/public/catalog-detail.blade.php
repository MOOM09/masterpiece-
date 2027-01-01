@extends('public.layout')
@section('title', $card['name'].' | Visit Jordan')
@section('content')
<main><section class="vj-catalog-hero vj-photo-cover" data-vj-cover><img class="vj-cover-image" src="{{ $card['image'] }}" alt="" decoding="async" fetchpriority="high"><div><span>{{ __('DISCOVER JORDAN') }}</span><h1>{{ $card['name'] }}</h1><p>{{ $card['location'] }}</p><a href="{{ route('home') }}" class="vj-back-light">{{ __('← Visit Jordan') }}</a></div></section>
<section class="vj-catalog vj-detail-grid">
<article><img class="vj-detail-image" src="{{ $card['image'] }}" alt=""><h2>{{ __('Discover') }} {{ $card['name'] }}</h2><p class="vj-detail-copy">{{ \App\Support\PublicContent::text($item->description) }}</p>
@if($historical)
<h2>{{ __('Historical Sites') }}</h2>
<p><a href="{{ route('public.catalog.historical') }}">{{ __('Explore') }} {{ __('Historical Sites') }}</a></p>
<h2>{{ __('Tour Guides') }}</h2>
@forelse($relatedGuides as $guide)
<p><a href="{{ route('public.plan-tour-guides-details', ['id' => $guide->id]) }}">{{ $guide->first_name }} {{ $guide->last_name }}</a></p>
@empty<p><a href="{{ route('public.plan-tour-guides') }}">{{ __('Tour Guides') }}</a></p>@endforelse
<h2>{{ __('Tourism Programs') }}</h2>
@forelse($relatedPrograms as $program)
<p><a href="{{ route('programs.show', ['id' => $program->id]) }}">{{ \App\Support\PublicContent::text($program->name) }}</a></p>
@empty<p><a href="{{ route('public.catalog.programs') }}">{{ __('Tourism Programs') }}</a></p>@endforelse
@endif
@if($kind === 'program')
<h2>{{ __('Program itinerary') }}</h2>
@forelse($activities as $activity)<article class="vj-review"><h3>{{ __('Day') }} {{ $activity->day_number }} · {{ \App\Support\PublicContent::text($activity->name) }}</h3><p class="vj-detail-copy">{{ \App\Support\PublicContent::text($activity->description) }}</p></article>@empty<p>{{ __('No itinerary published yet.') }}</p>@endforelse
@endif
</article>
<aside class="vj-catalog-card vj-catalog-card-body"><h2>{{ __('Information') }}</h2><p>{{ $card['detail'] }}</p><p>{{ \App\Support\PublicContent::text($item->address ?? null) }}</p>
@if($card['url'])<p><a href="{{ $card['url'] }}" target="_blank" rel="noopener noreferrer">{{ __('More information ↗') }}</a></p>@endif
@if($kind === 'restaurant' && $item->acceptsReservations())
    @include('public.partials.restaurant-reservation', ['restaurant' => $item])
@elseif($kind === 'hotel')
    <a class="vj-home-booking-cta" href="{{ route('public.catalog.hotels', ['city' => in_array($item->governorate?->slug, ['amman','aqaba','maan'], true) ? $item->governorate->slug : 'amman']) }}">{{ __('Find hotels') }} <span class="vj-direction-arrow" aria-hidden="true"><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;flex-shrink:0;pointer-events:none"><path d="M4 12h16m-6-6 6 6-6 6"/></svg></span></a>
@elseif($kind === 'restaurant')
    <p>{{ __('Online booking is not available yet.') }}</p>
@endif
</aside></section>
@auth
    @if(!auth()->user()->isAdmin() && auth()->user()->is_active && auth()->user()->isFullyVerified() && in_array($kind, ['hotel', 'restaurant', 'place'], true))
        @php
            $saved = auth()->user()->favorites()
                ->where('target_type', $kind)
                ->where('target_id', (string) $item->id)
                ->where('source', 'local')
                ->exists();
        @endphp
        <form class="vj-catalog vj-detail-favorite" method="POST" action="{{ route('favorites.toggle', [$kind, $item->id]) }}">
            @csrf
            @if($saved)
                <input type="hidden" name="remove" value="1">
            @endif
            <button class="vj-hotel-btn">{{ $saved ? __('Remove from favorites') : __('Save to favorites') }}</button>
        </form>
    @endif
@endauth

@if($reviews)<section class="vj-catalog"><h2>{{ __('Traveler reviews') }}</h2>@forelse($reviews as $review)<article class="vj-review">
@include('public.partials.translated-review',['review'=>$review])
</article>@empty<p>{{ __('No published reviews yet.') }}</p>@endforelse
@include('public.partials.pagination',['paginator'=>$reviews])</section>@endif
</main>
@endsection
