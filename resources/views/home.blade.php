@extends('public.layout')
@section('title', 'Home | Visit Jordan')
@section('content')
<main>
<!-- Hero Slider -->
<section aria-label="Discover Jordan" class="heroSection">
<div class="heroSlider">
<!-- Slide 1: Aqaba -->
<article class="heroSlide activeSlide">
<img fetchpriority="high" decoding="async" alt="Underwater tank in Aqaba" class="heroImage" src="{{ \App\Support\SiteImage::url('images/aqba.webp') }}"/>
<div class="heroContent">
<h1>
        {{ __('Discover the Wonders of Aqaba') }}
       </h1>
<p>
        {{ __('Dive into the crystal-clear waters of the Red Sea and explore a world beneath the surface.') }}
       </p>
</div>
</article>
<!-- Slide 2: Downtown Amman -->
<article class="heroSlide">
<img fetchpriority="low" decoding="async" alt="Downtown Amman" class="heroImage" src="{{ \App\Support\SiteImage::url('images/downtown.webp') }}"/>
<div class="heroContent">
<h2>
        {{ __('Feel the Heartbeat of Amman') }}
       </h2>
<p>
        {{ __('Wander through vibrant streets, discover local treasures, and experience the soul of Jordan\'s capital.') }}
       </p>
<a class="heroBtn" href="/about/governorates#city-amman">
        {{ __('Explore Amman') }}
       </a>
</div>
</article>
<!-- Slide 3: Dead Sea -->
<article class="heroSlide">
<img fetchpriority="low" decoding="async" alt="The Dead Sea in Jordan" class="heroImage" src="{{ \App\Support\SiteImage::url('images/dead.webp') }}"/>
<div class="heroContent">
<h2>
        {{ __('Float Beyond the Ordinary') }}
       </h2>
<p>
        {{ __('Experience the magic of the Dead Sea, where breathtaking landscapes meet peaceful waters.') }}
       </p>
<a class="heroBtn" href="/about/governorates#city-balqa">
        {{ __('Discover the Dead Sea') }}
       </a>
</div>
</article>
<!-- Slide 4: Petra -->
<article class="heroSlide">
<img fetchpriority="low" decoding="async" alt="The Treasury in Petra" class="heroImage" src="{{ \App\Support\SiteImage::url('images/petra.webp') }}"/>
<div class="heroContent">
<h2>
        {{ __('Step Into the Wonders of Petra') }}
       </h2>
<p>
        {{ __('Journey through ancient sandstone canyons and discover Jordan\'s legendary rose-red city.') }}
       </p>
<a class="heroBtn" href="/about/governorates#city-maan">
        {{ __('Explore Petra') }}
       </a>
</div>
</article>
</div>
<!-- Slider Arrows -->
<div class="heroControls">
<button aria-label="Previous slide" class="prevSlideBtn" type="button">
      ←
     </button>
<button aria-label="Next slide" class="nextSlideBtn" type="button">
      →
     </button>
</div>
</section>
<!-- ================= TRENDING NOW / GLASSY CAROUSEL ================= -->
<section class="trendingSection" id="trendingNow" aria-labelledby="trendingTitle">
@php($content = \App\Support\PublicContent::class)
<div class="trendingHeader"><div class="trendingHeading"><span class="sectionEyebrow">DISCOVER WHAT'S HAPPENING</span><h2 id="trendingTitle">Trending Now <span>in Jordan</span></h2><p>{{ __('Discover featured and upcoming events.') }}</p></div></div>
@if($trending->isNotEmpty())
<div class="glassCarousel" id="trendingCarousel" tabindex="0" aria-label="Trending events">
<div class="glassCarouselStage" id="trendingSlider">
@foreach($trending as $event)
<a class="glassCard" href="{{ route('public.events-details',['id'=>$event->id]) }}"><img class="glassCardImage" src="{{ $content::image($event->images) }}" alt="" loading="lazy"><div class="glassCardShade"></div><div class="glassCardDetails">
<span class="glassCategory">{{ $content::text($event->categories->first()?->name) }}</span><span class="glassLocation">{{ $content::text($event->governorate?->name) }}</span>
<h3>{{ $content::text($event->name) }}</h3><p class="glassDate">{{ $content::dateRange($event) }}</p><p class="glassDescription">{{ \Illuminate\Support\Str::limit($content::text($event->description),140) }}</p><span class="glassExplore">Explore Event →</span>
</div></a>
@endforeach
</div>
<div class="glassCarouselControls"><button class="glassArrow" id="trendingPrevBtn" type="button" aria-label="Previous event">←</button><div class="glassCarouselCounter" id="trendingCounter"></div><button class="glassArrow" id="trendingNextBtn" type="button" aria-label="Next event">→</button></div><p class="glassCarouselHint">Use the arrows or swipe to explore more events</p></div>
@else<div class="vj-catalog vj-empty">No upcoming events at the moment. Check back soon.</div>@endif
</section>
<!-- ================= EXPLORE EVENTS ================= -->
<section class="eventsSection" id="jordanEvents">
<div class="eventsHeading"><span class="sectionEyebrow">WHAT'S ON IN JORDAN</span><h2>Explore Events <span>in Jordan</span></h2><p>{{ __('Discover exciting experiences across Jordan.') }}</p></div>
@if($events->isEmpty())<div class="vj-catalog vj-empty">No upcoming events listed yet.</div>@else
<div class="eventsGrid">@foreach($events as $event) <a class="eventCard" href="{{ route('public.events-details',['id'=>$event->id]) }}">
<div class="eventImage"><img alt="{{ $content::text($event->name) }}" loading="lazy" decoding="async" src="{{ $content::image($event->images) }}">
<div class="eventDateBadge"><span>{{ $event->start_date?->format('d') }}</span><small>{{ $event->start_date?->format('M') }}</small>
@if($event->end_date && $event->end_date->ne($event->start_date))<em>to</em><span>{{ $event->end_date->format('d') }}</span><small>{{ $event->end_date->format('M') }}</small>@endif
</div></div><div class="eventContent"><p class="eventLocation">⌖ {{ $content::text($event->location) ?: $content::text($event->governorate?->name) }}</p><h3>{{ $content::text($event->name) }}</h3><p class="eventDescription">{{ \Illuminate\Support\Str::limit($content::text($event->description),150) }}</p><div class="eventTags">@foreach($event->categories as $category)<span>{{ $content::text($category->name) }}</span>@endforeach</div></div></a> @endforeach</div>@endif
<div class="vj-pages"><a href="{{ route('public.events') }}">View all events →</a></div>
</section>

</main>
@endsection
@push('scripts')
<script defer src="{{ asset('js/landing.js') }}"></script>
@endpush
