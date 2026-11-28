@extends('public.layout')
@section('title', 'Tour Guides | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/plan/planCss/guides.css">

@endsection
@section('content')

<a class="tgSkip" href="#tgMain">Skip to main content</a>

<main id="tgMain">
  <section class="tgHero" aria-labelledby="tgHeroTitle">
    <div class="tgHeroInner tgWrap">
      <p class="tgHeroOverline"><span class="tgHeroLine"></span> YOUR JOURNEY, OUR PEOPLE</p>
      <h1 id="tgHeroTitle">Explore Jordan.<br><em>Know it deeper.</em></h1>
      <p class="tgHeroSubtitle">Meet the local guides who bring Jordan's stories, heritage and hidden corners to life.</p>
      <a href="#tgDiscover" class="tgHeroExplore">Discover your guide <span aria-hidden="true">↓</span></a>
    </div>
    <span class="tgHeroSide" aria-hidden="true">LOCAL PERSPECTIVES &nbsp; / &nbsp; TIMELESS STORIES</span>
  </section>

  <div class="tgBreadcrumb"><div class="tgWrap"><a href="/">Home</a><span aria-hidden="true">/</span><span>Plan Your Trip</span><span aria-hidden="true">/</span><strong>Tour Guides</strong></div></div>

  <section class="tgIntro tgWrap" aria-labelledby="tgIntroTitle">
    <p class="tgEyebrow">OUR LOCAL EXPERTS</p>
    <h2 id="tgIntroTitle">A better journey starts <em>with a local.</em></h2>
    <p>From the rose-red city of Petra to the desert skies of Wadi Rum, find someone who knows the places, understands the culture and speaks your language.</p>
    <div class="tgIntroDetails"><span><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5.5-8 12-8 12S4 15.5 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg> Explore by destination</span><span><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c-6 6-6 12 0 18M12 3c6 6 6 12 0 18"/></svg> Find your language</span><span><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg> Discover local stories</span></div>
  </section>

  <section class="vj-catalog" id="tgDiscover">
@php($content = \App\Support\PublicContent::class)
<h2>Meet our tour guides</h2>
<form method="GET" class="vj-catalog-search vj-filters">
<label>Search<input name="q" type="search" value="{{ $q }}" placeholder="Guide name" maxlength="100"></label>
<label>Governorate<select name="governorate"><option value="">All</option>@foreach($governorates as $g)<option value="{{ $g->slug }}" @selected($governorate===$g->slug)>{{ $content::text($g->name) }}</option>@endforeach</select></label>
<label>Language<select name="language"><option value="">All</option>@foreach($languages as $lang)<option value="{{ $lang }}" @selected($language===$lang)>{{ $lang }}</option>@endforeach</select></label>
<button type="submit">Apply filters</button><a href="{{ route('public.plan-tour-guides') }}">Clear</a>
</form><p>{{ $guides->total() }} guides</p>
<div class="vj-catalog-grid">
@forelse($guides as $guide)
<article class="vj-catalog-card"><img src="{{ $content::image($guide->images,'images/profile.svg') }}" alt="" loading="lazy">
<div class="vj-catalog-card-body"><h3>{{ $guide->first_name }} {{ $guide->last_name }}</h3>
<p>{{ $guide->years_of_experience }} years of experience</p>
<p>{{ implode(', ',array_filter($guide->languages ?? [],'is_string')) }}</p>
<p>{{ $guide->price }} JOD / {{ $guide->price_unit }}</p>
<p>{{ \Illuminate\Support\Str::limit($content::text($guide->bio),160) }}</p>
<a href="{{ route('public.plan-tour-guides-details',['id'=>$guide->id]) }}">Discover profile →</a>
</div></article>
@empty<div class="vj-empty">No approved tour guides match your search.</div>@endforelse
</div>
@include('public.partials.pagination',['paginator'=>$guides])
</section>


<section class="travelInfoSection" id="travelInformation">

  <h2 class="travelInfoTitle">
    Things to Know Before Traveling
  </h2>

  <div class="travelInfoGrid">

    <article class="travelInfoItem">
      <div class="travelInfoIcon">
        <svg viewBox="0 0 64 64" fill="none"
             stroke="currentColor" stroke-width="1.6"
             stroke-linecap="round" stroke-linejoin="round">
          <path d="M32 5c-2 0-3 3-3 6v19L9 42v8l20-7v10l-7 5v4l10-4 10 4v-4l-7-5V43l20 7v-8L35 30V11c0-3-1-6-3-6Z"/>
        </svg>
      </div>

      <h3>Getting Here</h3>
      <p>
        Planning your trip to Jordan?
        Discover how to reach our beautiful country.
      </p>

      <a href="/plan/getting-here" class="travelInfoLink">
        Read More →
      </a>
    </article>

    <article class="travelInfoItem">
      <div class="travelInfoIcon">
        <svg viewBox="0 0 64 64" fill="none"
             stroke="currentColor" stroke-width="1.6"
             stroke-linecap="round" stroke-linejoin="round">
          <path d="M7 16 24 9l16 7 17-7v39l-17 7-16-7-17 7V16Z"/>
          <path d="M24 9v39M40 16v39"/>
          <circle cx="40" cy="25" r="5"/>
          <path d="M40 30v9"/>
        </svg>
      </div>

      <h3>Travel Tips</h3>
      <p>
        Make the most of your visit with helpful
        travel advice and essential information.
      </p>

      <span class="travelInfoLink">Coming Soon</span>
    </article>

    <article class="travelInfoItem">
      <div class="travelInfoIcon">
        <svg viewBox="0 0 64 64" fill="none"
             stroke="currentColor" stroke-width="1.6"
             stroke-linecap="round" stroke-linejoin="round">
          <path d="M9 55V21l15-7v41M24 55V7l17 6v42M41 55V27l14-6v34"/>
          <path d="M15 29v3m0 7v3m15-25v3m6-3v3m-6 8v3m6-3v3m-6 8v3m6-3v3m11-10v3m0 7v3"/>
        </svg>
      </div>

      <h3>Getting Around</h3>
      <p>
        Explore Jordan with ease using
        transportation options across the country.
      </p>

      <a href="/plan/getting-around" class="travelInfoLink">
        Read More →
      </a>
    </article>

  </div>
</section>
</main>
@endsection
