@extends('public.layout')
@section('title', __('Things To Do').' | '.__('Visit Jordan'))
@section('content')
<main>
<section class="vj-catalog-hero vj-photo-cover" data-vj-cover><img class="vj-cover-image" src="{{ \App\Support\PageImages::current() }}" alt="" decoding="async" fetchpriority="high"><div><span>{{ __('DISCOVER JORDAN') }}</span><h1>{{ __('Things To Do') }}</h1><p>{{ __('Discover a country rich in culture, history and adventure.') }}</p></div></section>
<section class="vj-catalog">
<h2>{{ __('Choose your experience') }}</h2>
<div class="vj-catalog-grid">
@foreach([
    ['Art & Culture','art-culture'], ['Beaches','beaches'], ['Family','family'],
    ['Restaurants','restaurants'], ['Historical Sites','historical-sites'],
    ['Shopping','shopping'], ['Sports','sports']
] as [$label,$path])
<article class="vj-catalog-card"><div class="vj-catalog-card-body"><h3>{{ $label }}</h3><a href="{{ url('/things-to-do/'.$path) }}">{{ __('Explore') }}</a></div></article>
@endforeach
</div>
</section>
</main>
@endsection
