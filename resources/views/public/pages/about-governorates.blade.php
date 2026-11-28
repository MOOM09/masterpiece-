@extends('public.layout')
@section('title','Governorates | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/about/aboutCss/governorates.css">
@endsection
@section('content')
@php($content = \App\Support\PublicContent::class)
<main class="cityPage">
<section aria-labelledby="cityHeroTitle" class="cityHero">
    <img alt="Historic Jordanian architecture" class="cityHeroImage" decoding="async" src="/visit-jordan/pages/about/aboutImage/governoratesImage/romani.png"/>
    <div class="cityHeroContent cityContainer">
     <span class="cityEyebrow cityEyebrow--light">
      VISIT JORDAN &middot; DISCOVER THE COUNTRY
     </span>
     <h1 id="cityHeroTitle">
      A Country of
      <em>
       Many Stories
      </em>
     </h1>
     <p>
      From historic northern towns and forested mountains to rose-red deserts and the Red Sea, explore the character of Jordan&rsquo;s twelve governorates.
     </p>
     <a class="cityHeroButton" href="#cityDirectory">
      Explore the governorates
      <span aria-hidden="true">
       &darr;
      </span>
     </a>
    </div>
    <span aria-hidden="true" class="cityHeroSide">
     12 GOVERNORATES &middot; ONE UNFORGETTABLE JOURNEY
    </span>
   </section>
<section class="vj-catalog" id="cityDirectory">
<h2>Discover Jordan's governorates</h2>
<div class="vj-catalog-grid">
@forelse($governorates as $g)
<article class="vj-catalog-card"><img src="{{ $content::image($g->images) }}" alt="" loading="lazy"><div class="vj-catalog-card-body"><h3>{{ $content::text($g->name) }}</h3><p>{{ \Illuminate\Support\Str::limit($content::text($g->description),140) }}</p><a href="#city-{{ $g->slug }}">Explore →</a></div></article>
@empty<div class="vj-empty">No governorates published yet.</div>@endforelse
</div>
</section>
@foreach($governorates as $g)
<section class="vj-catalog vj-governorate" id="city-{{ $g->slug }}"><h2>{{ $content::text($g->name) }}</h2><p class="vj-detail-copy">{{ $content::text($g->description) }}</p>
<h3>Places to explore</h3><div class="vj-catalog-grid">
@forelse($g->places as $place)
<article class="vj-catalog-card"><img src="{{ $content::image($place->images) }}" alt="" loading="lazy"><div class="vj-catalog-card-body"><h3>{{ $content::text($place->name) }}</h3><p>{{ \Illuminate\Support\Str::limit($content::text($place->description),220) }}</p>
@if($place->entrance_fee !== null)<p>{{ $place->entrance_fee }} JOD entry</p>@endif
<a href="{{ route('public.catalog-detail',['kind'=>'place','id'=>$place->id]) }}">Explore place →</a>
@if($link=$content::url($place->google_maps_url))<a href="{{ $link }}" target="_blank" rel="noopener noreferrer">View map ↗</a>@endif
</div></article>
@empty<div class="vj-empty">No places published for this governorate yet.</div>@endforelse
</div></section>
@endforeach
</main>
@endsection
