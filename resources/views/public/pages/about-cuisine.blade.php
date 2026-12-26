@extends('public.layout')
@section('title', 'Our Cuisine | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/about/aboutCss/kitchen.css">
@endsection
@section('content')
@php
$content = \App\Support\PublicContent::class;
@endphp
@php
$sweetNames = ["Kunafa","Baklava","Awameh","Aish El Saraya","Maamoul","Hilbeh Cake","Harissa Semolina Cake","Muhallabia","Qatayef","Znoud El Sit"];
$sweetImages = ["/visit-jordan/pages/about/aboutImage/kitchenImage/kunafa.png","/visit-jordan/pages/about/aboutImage/kitchenImage/baklava.png","/visit-jordan/pages/about/aboutImage/kitchenImage/awameh.png","/visit-jordan/pages/about/aboutImage/kitchenImage/aishElSaraya.png","/visit-jordan/pages/about/aboutImage/kitchenImage/maamoul.png","/visit-jordan/pages/about/aboutImage/kitchenImage/hilbeh.png","/visit-jordan/pages/about/aboutImage/kitchenImage/harissa.png","/visit-jordan/pages/about/aboutImage/kitchenImage/muhallabia.png","/visit-jordan/pages/about/aboutImage/kitchenImage/qatayef.png","/visit-jordan/pages/about/aboutImage/kitchenImage/znoudElSit.png"];
$sweets=$foods->filter(fn($f)=>in_array($f->name['en'] ?? '',$sweetNames,true) || count(array_intersect($f->images ?? [],$sweetImages))>0)->values();
$savory=$foods->reject(fn($f)=>$sweets->contains('id',$f->id))->values();
@endphp
<main class="kitchenPage" id="top">
  <section class="kitchenHero" aria-labelledby="kitchenHeroTitle">
    <img class="kitchenHeroImage" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/kitchenImage/mansaf.png') }}" alt="Traditional Jordanian mansaf served on a platter" fetchpriority="high" decoding="async">
    <div class="kitchenHeroShade"></div>
    <div class="kitchenHeroInner kitchenContainer">
      <span class="kitchenEyebrow kitchenEyebrowLight">THE FLAVORS OF JORDAN</span>
      <h1 id="kitchenHeroTitle">A Taste of <em>Jordan.</em></h1>
      <p>From a generous plate of mansaf to the sweetness of warm kunafa, discover the dishes, family traditions and flavours that bring people together.</p>
      <a class="kitchenHeroButton" href="#discoverFood">Explore Our Cuisine <span aria-hidden="true">↘</span></a>
    </div>
    <div class="kitchenHeroBottom"><span>FOOD · PEOPLE · TRADITION</span><span>SCROLL TO DISCOVER ↓</span></div>
  </section>
  <nav class="kitchenBreadcrumb kitchenContainer" aria-label="Breadcrumb"><a href="/">Home</a><span>/</span><span>About</span><span>/</span><strong>Our Cuisine</strong></nav>
  <section class="kitchenWelcome kitchenContainer" aria-labelledby="kitchenWelcomeTitle" id="discoverFood">
    <span class="kitchenEyebrow">MORE THAN A MEAL</span>
    <h2 id="kitchenWelcomeTitle">Every dish tells <em>a story.</em></h2>
    <p>Jordanian food celebrates family, hospitality and recipes passed between generations. Choose a category to discover its flavours. Select any photo to find a cooking demonstration on YouTube.</p>
    <div class="kitchenMiniStats"><span><b>{{ $savory->count() }}</b> Savory favorites</span><i aria-hidden="true"></i><span><b>{{ $sweets->count() }}</b> Sweet treats</span><i aria-hidden="true"></i><span><b>{{ $foods->count() }}</b> Food stories</span></div>
  </section>
  <section class="kitchenDirectory kitchenContainer" aria-label="Explore savory dishes and sweets">
<form class="vj-catalog-search" method="GET" action="{{ route('public.about-cuisine') }}"><input type="search" name="q" value="{{ $q }}" maxlength="100" placeholder="Find a dish" aria-label="Find a dish"><button type="submit">Search</button><a href="{{ route('public.about-cuisine') }}">Clear</a></form>
    <input class="kitchenRadio" type="radio" name="kitchenCategory" id="showSavory" checked>
    <input class="kitchenRadio" type="radio" name="kitchenCategory" id="showSweet">
    <div class="kitchenTabs" role="group" aria-label="Cuisine category">
      <label for="showSavory"><span class="tabIcon" aria-hidden="true">♨</span><span>Savory Dishes</span><small>{{ $savory->count() }} recipes</small></label>
      <label for="showSweet"><span class="tabIcon" aria-hidden="true">✿</span><span>Traditional Sweets</span><small>{{ $sweets->count() }} recipes</small></label>
    </div>
    <div class="kitchenPanels">
      <div class="kitchenPanel savoryPanel" id="savoryDishes">
        <div class="kitchenPanelHeading"><span class="kitchenEyebrow">FROM THE FAMILY TABLE</span><h2>Savory <em>Favorites.</em></h2><p>Hearty classics, breakfast staples, grills, fresh sides and countryside recipes.</p></div>
        <div class="foodCollection">@forelse($savory as $food)
@php
$description=$content::text($food->description);
$parts=explode("\n\nKey ingredients: ",$description,2);
$video=$content::url($food->youtube_url);
@endphp
<section class="foodStory" aria-labelledby="food-{{ $food->id }}"><div class="foodVisual">@if($video)<a class="foodImageLink" href="{{ $video }}" target="_blank" rel="noopener noreferrer" aria-label="Watch the cooking video">@else<div class="foodImageLink">@endif<img src="{{ $content::image($food->images) }}" alt="{{ $content::text($food->name) }}" loading="lazy" decoding="async">@if($video)<span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span></a>@else</div>@endif</div><div class="foodCopy"><p class="foodNumber">{{ str_pad($loop->iteration,2,'0',STR_PAD_LEFT) }} / {{ $savory->count() }} · SAVORY</p><h3 id="food-{{ $food->id }}">{{ $content::text($food->name) }}</h3><p class="foodIntro" style="white-space:pre-line">{{ $parts[0] }}</p>@if(isset($parts[1]))<div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips">@foreach(explode(', ',$parts[1]) as $ingredient)<span>{{ $ingredient }}</span>@endforeach</div></div>@endif @if($video)<a class="foodVideoLink" href="{{ $video }}" target="_blank" rel="noopener noreferrer">Watch the cooking video <span aria-hidden="true">↗</span></a>@endif</div></section>
@empty<p>No dishes published in this category yet.</p>@endforelse</div>
      </div>
      <div class="kitchenPanel sweetPanel" id="traditionalSweets">
        <div class="kitchenPanelHeading"><span class="kitchenEyebrow">SOMETHING SWEET</span><h2>Sweet <em>Traditions.</em></h2><p>Festive desserts, golden pastries and beloved treats enjoyed across Jordan.</p></div>
        <div class="foodCollection">@forelse($sweets as $food)
@php
$description=$content::text($food->description);
$parts=explode("\n\nKey ingredients: ",$description,2);
$video=$content::url($food->youtube_url);
@endphp
<section class="foodStory" aria-labelledby="food-{{ $food->id }}"><div class="foodVisual">@if($video)<a class="foodImageLink" href="{{ $video }}" target="_blank" rel="noopener noreferrer" aria-label="Watch the cooking video">@else<div class="foodImageLink">@endif<img src="{{ $content::image($food->images) }}" alt="{{ $content::text($food->name) }}" loading="lazy" decoding="async">@if($video)<span class="foodPlay" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l10.5-6.5z"/></svg></span></a>@else</div>@endif</div><div class="foodCopy"><p class="foodNumber">{{ str_pad($loop->iteration,2,'0',STR_PAD_LEFT) }} / {{ $sweets->count() }} · SWEET</p><h3 id="food-{{ $food->id }}">{{ $content::text($food->name) }}</h3><p class="foodIntro" style="white-space:pre-line">{{ $parts[0] }}</p>@if(isset($parts[1]))<div class="foodIngredients"><h4>Key Ingredients</h4><div class="foodChips">@foreach(explode(', ',$parts[1]) as $ingredient)<span>{{ $ingredient }}</span>@endforeach</div></div>@endif @if($video)<a class="foodVideoLink" href="{{ $video }}" target="_blank" rel="noopener noreferrer">Watch the cooking video <span aria-hidden="true">↗</span></a>@endif</div></section>
@empty<p>No dishes published in this category yet.</p>@endforelse</div>
      </div>
    </div>
  </section>
  <section class="kitchenClosing" aria-labelledby="kitchenClosingTitle"><div class="kitchenClosingMedia"><img src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/kitchenImage/kunafa.png') }}" alt="Golden kunafa pastry" loading="lazy" decoding="async"></div><div class="kitchenClosingText"><span class="kitchenEyebrow kitchenEyebrowLight">DISCOVER MORE</span><h2 id="kitchenClosingTitle">A tradition worth <em>sharing.</em></h2><p>Jordan’s kitchen is one chapter in a much larger story. Explore our hospitality, celebrations and traditions.</p><a href="/about/traditions">Explore Our Culture <span aria-hidden="true">↗</span></a></div></section>
</main>
<section class="travelInfoSection" id="travelInformation">
<h2 class="travelInfoTitle">
    Things to Know Before Traveling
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
      Getting Here
     </h3>
<p>
      Planning your trip to Jordan?



                Discover how to reach our beautiful country.
     </p>
<a class="travelInfoLink" href="/plan/getting-here">
      Read More →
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
      Travel Tips
     </h3>
<p>
      Make the most of your visit with helpful



                travel advice and essential information.
     </p>
<span aria-label="Travel tips coming soon" class="travelInfoPending">
      Coming Soon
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
      Getting Around
     </h3>
<p>
      Explore Jordan with ease using



                transportation options across the country.
     </p>
<a class="travelInfoLink" href="/plan/getting-around">
      Read More →
     </a>
</article>
</div>
</section>
@endsection
