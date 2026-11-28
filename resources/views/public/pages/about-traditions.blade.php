@extends('public.layout')
@section('title','Our Traditions | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/about/aboutCss/culture.css">
@endsection
@section('content')
@php($content = \App\Support\PublicContent::class)
<main class="culturePage">
<section class="cultureHero" aria-labelledby="cultureHeroTitle">
        <img class="cultureHeroImage" src="/visit-jordan/pages/about/aboutImage/cultureImage/socialTraditions.png" alt="Jordanian Bedouin hospitality and Arabic coffee in a traditional tent" loading="eager" decoding="async">
        <div class="cultureHeroOverlay"></div>
        <div class="cultureHeroInner cultureContainer">
            <span class="cultureEyebrow cultureEyebrowLight"><span class="cultureLine"></span> THE HEART OF JORDAN</span>
            <h1 id="cultureHeroTitle">More Than a Place.<br><em>A Way of Life.</em></h1>
            <p>From a warm cup of Arabic coffee to the rhythm of the dabke, discover the traditions, celebrations and everyday gestures that make Jordan feel like home.</p>
            <a class="cultureHeroLink" href="#ourCulture">Explore Our Culture <span aria-hidden="true">↘</span></a>
        </div>
        <div class="cultureHeroBottom" aria-hidden="true"><span>OUR CULTURE & TRADITIONS</span><span>SCROLL TO DISCOVER <b>↓</b></span></div>
    </section>
<section class="vj-catalog" id="ourCulture"><h2>Discover Jordanian traditions</h2>
<form class="vj-catalog-search" method="GET"><input type="search" name="q" value="{{ $q }}" maxlength="100" placeholder="Find a tradition" aria-label="Find a tradition"><button>Search</button><a href="{{ route('public.about-traditions') }}">Clear</a></form>
<div class="vj-catalog-grid">
@forelse($traditions as $tradition)<article class="vj-catalog-card"><img src="{{ $content::image($tradition->images,'visit-jordan/pages/about/aboutImage/cultureImage/socialTraditions.png') }}" alt="" loading="lazy"><div class="vj-catalog-card-body"><h3>{{ $content::text($tradition->name) }}</h3><p><strong>{{ $content::text($tradition->occasion) }}</strong></p><p class="vj-detail-copy">{{ $content::text($tradition->description) }}</p></div></article>
@empty<div class="vj-empty">No traditions published yet.</div>@endforelse
</div>
@include('public.partials.pagination',['paginator'=>$traditions])
</section>
</main>
@endsection
