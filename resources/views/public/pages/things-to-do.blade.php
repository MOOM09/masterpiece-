@extends('public.layout')
@section('title','Things To Do | Visit Jordan')
@section('content')
<main>
<section class="vj-catalog-hero"><div><span>DISCOVER JORDAN</span><h1>Things To Do</h1><p>Discover a country rich in culture, history and adventure.</p></div></section>
<section class="vj-catalog">
<h2>Choose your experience</h2>
<div class="vj-catalog-grid">
@foreach([
    ['Art & Culture','art-culture'], ['Beaches','beaches'], ['Family','family'],
    ['Restaurants','restaurants'], ['Historical Sites','historical-sites'],
    ['Shopping','shopping'], ['Sports','sports']
] as [$label,$path])
<article class="vj-catalog-card"><div class="vj-catalog-card-body"><h3>{{ $label }}</h3><a href="{{ url('/things-to-do/'.$path) }}">Explore</a></div></article>
@endforeach
</div>
</section>
</main>
@endsection
