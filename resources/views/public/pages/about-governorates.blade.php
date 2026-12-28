@extends('public.layout')
@section('title', __('Governorates').' | '.__('Visit Jordan'))
@section('page_head')
<link href="/visit-jordan/pages/about/aboutCss/governorates.css" rel="stylesheet"/>
<link rel="stylesheet" href="{{ asset('css/governorate-carousel.css') }}?v=1">
@endsection
@section('content')
@php
$content = \App\Support\PublicContent::class;
@endphp
@php
    $provinceOrder = ['irbid','ajloun','jerash','mafraq','zarqa','balqa','amman','madaba','karak','tafilah','maan','aqaba'];
    $governorates = $governorates->sortBy(fn ($g) => ($pos = array_search($g->slug,$provinceOrder,true)) === false ? 999 : $pos)->values();
@endphp
<main class="cityPage" id="cityTop">
   <!-- Hero behind the shared navbar -->
   <section aria-labelledby="cityHeroTitle" class="cityHero">
    <img alt="Historic Jordanian architecture" class="cityHeroImage" decoding="async" src="{{ asset('visit-jordan/pages/about/aboutImage/governoratesImage/romani.png') }}"/>
    <div class="cityHeroContent cityContainer">
     <span class="cityEyebrow cityEyebrow--light">
      {{ __('VISIT JORDAN · DISCOVER THE COUNTRY') }}
     </span>
     <h1 id="cityHeroTitle">
      {{ __('A Country of') }}
      <em>
       {{ __('Many Stories') }}
      </em>
     </h1>
     <p>
      {{ __('From historic northern towns and forested mountains to rose-red deserts and the Red Sea, explore the character of Jordan’s twelve governorates.') }}
     </p>
     <a class="cityHeroButton" href="#cityDirectory">
      {{ __('Explore the governorates') }}
      <span aria-hidden="true">
       &darr;
      </span>
     </a>
    </div>
    <span aria-hidden="true" class="cityHeroSide">
     {{ __('12 GOVERNORATES · ONE UNFORGETTABLE JOURNEY') }}
    </span>
   </section>
   <nav aria-label="Breadcrumb" class="cityBreadcrumb cityContainer">
    <a href="/">
     {{ __('Home') }}
    </a>
    <span aria-hidden="true">
     /
    </span>
    <span>
     {{ __('About') }}
    </span>
    <span aria-hidden="true">
     /
    </span>
    <strong>
     {{ __('Governorates') }}
    </strong>
   </nav>
   <section aria-labelledby="cityDirectoryTitle" class="cityDirectory" id="cityDirectory">
    <div class="citySectionIntro cityContainer">
     <span class="cityEyebrow">
      {{ __('FROM THE NORTH TO THE RED SEA') }}
     </span>
     <h2 id="cityDirectoryTitle">
      {{ __('Discover Jordan’s 12 Governorates') }}
     </h2>
     <p>
      {{ __('Swipe or scroll through all 12 governorates, then select one to explore its landscapes, heritage and local highlights below.') }}
     </p>
    </div>
    <div aria-label="Explore the twelve governorates of Jordan" class="cityCarousel">
     <div aria-label="Scroll horizontally through governorate cards" class="cityCarouselStage" tabindex="0">
@foreach($governorates as $g)
@php
    $region = $content::text($g->carousel_region);
    $summary = $content::text($g->carousel_summary);
    $landmark = $content::text($g->carousel_landmark);
    $landmarkDescription = $content::text($g->carousel_landmark_description);
    $originalCardImages = [
        'irbid' => 'irbidMuseum.png',
        'aqaba' => 'aylaRuins.png',
        'maan' => 'shobakCastle.png',
        'tafilah' => 'afraHotSprings.png',
        'karak' => 'lotCave.png',
        'madaba' => 'mukawir.png',
        'ajloun' => 'marElias.png',
        'jerash' => 'kingTalalDam.png',
        'mafraq' => 'burquCastle.png',
        'zarqa' => 'shaumariReserve.png',
    ];
    $cardImage = isset($originalCardImages[$g->slug])
        ? asset('visit-jordan/pages/about/aboutImage/governoratesImage/'.$originalCardImages[$g->slug])
        : ($g->carousel_image ? $content::image([$g->carousel_image]) : $content::image($g->images));
@endphp
<a class="cityCarouselCard" href="#city-{{ $g->slug }}" aria-label="Explore {{ $content::text($g->name) }}">
    <img src="{{ $cardImage }}" alt="{{ $landmark ?: $content::text($g->name) }}" loading="lazy" decoding="async">
    <div class="cityCarouselCardTint"></div>
    <div class="cityCarouselCardText">
        <span class="cityCarouselCardNumber">{{ str_pad($loop->iteration,2,'0',STR_PAD_LEFT) }} / {{ $governorates->count() }}@if($region) · {{ $region }}@endif</span>
        <h3>{{ $content::text($g->name) }}</h3>
        <p class="cityCarouselDescription">{{ $summary ?: \Illuminate\Support\Str::limit($content::text($g->description),150) }}</p>
        @if($landmark || $landmarkDescription)
        <div class="cityCarouselLandmark">
            @if($landmark)<span class="cityCarouselLandmarkLabel">{{ __('IN THE PHOTO') }} · {{ $landmark }}</span>@endif
            @if($landmarkDescription)<p>{{ $landmarkDescription }}</p>@endif
        </div>
        @endif
        <span class="cityCarouselExplore">{{ __('Explore Governorate') }} <span aria-hidden="true">↗</span></span>
    </div>
</a>
@endforeach
</div>
      <div class="cityCarouselControls" aria-label="Governorates carousel controls">
       <button type="button" id="cityPrevBtn" class="cityCarouselArrow" aria-label="{{ __('Previous governorate') }}">{{ app()->getLocale() === 'ar' ? '→' : '←' }}</button>
       <span class="cityCarouselCounter" id="cityCarouselCounter" dir="ltr" aria-live="polite">{{ $governorates->isEmpty() ? '00' : '01' }} / {{ str_pad($governorates->count(),2,'0',STR_PAD_LEFT) }}</span>
       <button type="button" id="cityNextBtn" class="cityCarouselArrow" aria-label="{{ __('Next governorate') }}">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</button>
      </div>
      <p class="cityCarouselHint">{{ __('Use the arrows or swipe to explore more governorates') }}</p>
    </div>
   </section>
   <div class="cityChaptersIntro cityContainer">
    <span class="cityEyebrow">
     {{ __('BEYOND THE POSTCARD') }}
    </span>
    <h2>
     {{ __('Discover the places, people and landscapes') }}
    </h2>
    <p>
     {{ __('Every chapter combines the governorate’s story with places worth discovering. Hover over each photograph to learn what makes the location special.') }}
    </p>
   </div>
   @forelse($governorates as $g)
@php
    $paragraphs = preg_split('/\r?\n\s*\r?\n/', $content::text($g->description), -1, PREG_SPLIT_NO_EMPTY);
    $banner = $loop->even;
@endphp
<section aria-labelledby="city-title-{{ $g->slug }}" class="cityProvince {{ $banner ? 'cityProvince--banner' : 'cityProvince--editorial' }}" id="city-{{ $g->slug }}">
@if($banner)
<div class="cityProvinceHero"><img src="{{ $g->slug === 'ajloun' ? asset('visit-jordan/pages/about/aboutImage/governoratesImage/two.png') : $content::image($g->images) }}" alt="{{ $content::text($g->name) }}" loading="lazy"><div class="cityProvinceHeroContent cityContainer"><span class="cityEyebrow cityEyebrow--light">{{ __('GOVERNORATE') }} {{ $loop->iteration }} / {{ $governorates->count() }}</span><h2 id="city-title-{{ $g->slug }}">{{ $content::text($g->name) }}</h2><p>{{ $paragraphs[0] ?? '' }}</p><a class="cityProvinceHeroLink" href="#city-gallery-{{ $g->slug }}">{{ __('Discover the places ↓') }}</a></div></div>
<div class="cityContainer cityProvinceBody"><div class="cityProvinceStory"><span class="cityEyebrow">{{ __('GET TO KNOW') }} {{ $content::text($g->name) }}</span>@foreach(array_slice($paragraphs,1) as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>
<div class="cityProvinceGalleryHeading" id="city-gallery-{{ $g->slug }}"><h3>{{ __('Places to discover in') }} {{ $content::text($g->name) }}</h3><span>{{ __('Hover over a photo to discover its story') }}</span></div>
<div class="cityPlaceGallery cityPlaceGallery--four">@php
$localPlaces = $g->places;
@endphp
@foreach($localPlaces as $place)
@include('public.partials.governorate-place-card', ['place' => $place, 'governorate' => $g])
@endforeach</div></div>
@else
<div class="cityContainer"><div class="cityProvinceEditorialGrid"><div class="cityProvinceEditorialText"><span class="cityEyebrow">{{ __('GOVERNORATE') }} {{ $loop->iteration }} / {{ $governorates->count() }}</span><h2 id="city-title-{{ $g->slug }}">{{ $content::text($g->name) }}</h2>@foreach($paragraphs as $paragraph)<p>{{ $paragraph }}</p>@endforeach<a class="cityTextLink" href="#city-gallery-{{ $g->slug }}">{{ __('Discover local highlights →') }}</a></div><div class="cityProvinceEditorialPhotos">@php
$localPlaces = $g->places->take(2);
@endphp
@foreach($localPlaces as $place)
@include('public.partials.governorate-place-card', ['place' => $place, 'governorate' => $g])
@endforeach</div></div>
<div class="cityProvinceGalleryHeading" id="city-gallery-{{ $g->slug }}"><h3>{{ __('More to explore in') }} {{ $content::text($g->name) }}</h3><span>{{ __('Hover over a photo to learn more') }}</span></div><div class="cityPlaceGallery cityPlaceGallery--extra">@php
$localPlaces = $g->places->skip(2);
@endphp
@foreach($localPlaces as $place)
@include('public.partials.governorate-place-card', ['place' => $place, 'governorate' => $g])
@endforeach</div></div>
@endif
</section>
@empty
<div class="cityContainer"><p>{{ __('No governorates published yet.') }}</p></div>
@endforelse
<section class="cityClosing cityContainer">
    <span class="cityEyebrow">
     {{ __('KEEP EXPLORING') }}
    </span>
    <h2>
     {{ __('Jordan has more stories waiting for you') }}
    </h2>
    <p>
     {{ __('Explore more heritage, nature, food and local traditions as you plan your journey across the Kingdom.') }}
    </p>
    <a class="vj-navigation-link cityReturnButton" href="#cityDirectory">
     {{ __('Back to the governorates') }}
     <span aria-hidden="true">
      &uarr;
     </span>
    </a>
    <div aria-label="Official reference links" class="citySourceLinks">
     <a href="https://moi.gov.jo/En/List/Governorates_and_Sectors" rel="noopener noreferrer" target="_blank">
      {{ __('Jordan Ministry of Interior — Governorates ↗') }}
     </a>
     <a href="https://jordan.gov.jo/EN/List/Where_to_go_in_Jordan2" rel="noopener noreferrer" target="_blank">
      {{ __('Jordan Government — Where to Go ↗') }}
     </a>
     <a href="https://international.visitjordan.com/where-to-go/" rel="noopener noreferrer" target="_blank">
      {{ __('Jordan Tourism Board — Destinations ↗') }}
     </a>
     <a href="https://jerash.visitjordan.com/en/Site/165" rel="noopener noreferrer" target="_blank">
      {{ __('Visit Jordan — King Talal Dam ↗') }}
     </a>
     <a href="https://biblical.visitjordan.com/en/BiblicalSite/83" rel="noopener noreferrer" target="_blank">
      {{ __('Visit Jordan — Mar Elias ↗') }}
     </a>
     <a href="https://international.visitjordan.com/wheretogo/madaba/" rel="noopener noreferrer" target="_blank">
      {{ __('Visit Jordan — Madaba & Mukawir ↗') }}
     </a>
     <a href="https://visitalkarak.com/en/Explore/8" rel="noopener noreferrer" target="_blank">
      {{ __('Visit Al Karak — Lot’s Cave ↗') }}
     </a>
    </div>
   </section>
  </main>
  <section class="travelInfoSection" id="travelInformation">
   <h2 class="travelInfoTitle">
    {{ __('Things to Know Before Traveling') }}
   </h2>
   <div class="travelInfoGrid">
    <!-- Getting Here -->
    <article class="travelInfoItem">
     <div class="travelInfoIcon">
      <svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewbox="0 0 64 64">
       <path d="M32 5c-2 0-3 3-3 6v19L9 42v8l20-7v10l-7 5v4l10-4 10 4v-4l-7-5V43l20 7v-8L35 30V11c0-3-1-6-3-6Z">
       </path>
      </svg>
     </div>
     <h3>
      {{ __('Getting Here') }}
     </h3>
     <p>
      {{ __('Planning your trip to Jordan? Discover how to reach our beautiful country.') }}
     </p>
     <a class="travelInfoLink" href="/plan/getting-here">
      {{ __('Read More →') }}
     </a>
    </article>
    <!-- Travel Tips -->
    <article class="travelInfoItem">
     <div class="travelInfoIcon">
      <svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewbox="0 0 64 64">
       <path d="M7 16 24 9l16 7 17-7v39l-17 7-16-7-17 7V16Z">
       </path>
       <path d="M24 9v39M40 16v39">
       </path>
       <circle cx="40" cy="25" r="5">
       </circle>
       <path d="M40 30v9">
       </path>
      </svg>
     </div>
     <h3>
      {{ __('Travel Tips') }}
     </h3>
     <p>
      {{ __('Make the most of your visit with helpful travel advice and essential information.') }}
     </p>
     <span aria-label="Travel tips coming soon" class="travelInfoPending">
      {{ __('Coming Soon') }}
     </span>
    </article>
    <!-- Getting Around -->
    <article class="travelInfoItem">
     <div class="travelInfoIcon">
      <svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewbox="0 0 64 64">
       <path d="M9 55V21l15-7v41M24 55V7l17 6v42M41 55V27l14-6v34">
       </path>
       <path d="M15 29v3m0 7v3m15-25v3m6-3v3m-6 8v3m6-3v3m-6 8v3m6-3v3m11-10v3m0 7v3">
       </path>
      </svg>
     </div>
     <h3>
      {{ __('Getting Around') }}
     </h3>
     <p>
      {{ __('Explore Jordan with ease using transportation options across the country.') }}
     </p>
     <a class="travelInfoLink" href="/plan/getting-around">
      {{ __('Read More →') }}
     </a>
    </article>
   </div>
  </section>
  
  <script src="/visit-jordan/pages/about/aboutJs/governorates.js?v=2"> </script>
@endsection
