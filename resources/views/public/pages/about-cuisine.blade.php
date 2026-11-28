@extends('public.layout')
@section('title','Our Cuisine | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/about/aboutCss/kitchen.css">
@endsection
@section('content')
@php($content = \App\Support\PublicContent::class)
<main class="kitchenPage">
<section class="kitchenHero" aria-labelledby="kitchenHeroTitle">
    <img class="kitchenHeroImage" src="/visit-jordan/pages/about/aboutImage/kitchenImage/mansaf.png" alt="Traditional Jordanian mansaf served on a platter" fetchpriority="high" decoding="async">
    <div class="kitchenHeroShade"></div>
    <div class="kitchenHeroInner kitchenContainer">
      <span class="kitchenEyebrow kitchenEyebrowLight">THE FLAVORS OF JORDAN</span>
      <h1 id="kitchenHeroTitle">A Taste of <em>Jordan.</em></h1>
      <p>From a generous plate of mansaf to the sweetness of warm kunafa, discover the dishes, family traditions and flavours that bring people together.</p>
      <a class="kitchenHeroButton" href="#discoverFood">Explore Our Cuisine <span aria-hidden="true">↘</span></a>
    </div>
    <div class="kitchenHeroBottom"><span>FOOD · PEOPLE · TRADITION</span><span>SCROLL TO DISCOVER ↓</span></div>
  </section>
<section class="vj-catalog" id="discoverFood"><h2>Every dish tells a story</h2>
<form class="vj-catalog-search" method="GET"><input type="search" name="q" value="{{ $q }}" maxlength="100" placeholder="Find a dish" aria-label="Find a dish"><button>Search</button><a href="{{ route('public.about-cuisine') }}">Clear</a></form>
<div class="foodCollection">
@forelse($foods as $food)
<section class="foodStory"><div class="foodVisual"><img class="vj-detail-image" src="{{ $content::image($food->images,'visit-jordan/pages/about/aboutImage/kitchenImage/mansaf.png') }}" alt="" loading="lazy"></div>
<div class="foodCopy"><p class="foodNumber">JORDANIAN CUISINE</p><h3>{{ $content::text($food->name) }}</h3><p class="foodIntro vj-detail-copy">{{ $content::text($food->description) }}</p>
@if($link=$content::url($food->youtube_url))<a class="foodVideoLink" href="{{ $link }}" target="_blank" rel="noopener noreferrer">Cooking video ↗</a>@endif
</div></section>
@empty<div class="vj-empty">No dishes published yet.</div>@endforelse
</div>
@include('public.partials.pagination',['paginator'=>$foods])
</section>
</main>
@endsection
