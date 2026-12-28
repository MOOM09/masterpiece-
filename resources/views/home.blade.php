@extends('public.layout')
@section('title', __('Home').' | '.__('Visit Jordan'))
@section('content')
<main>
<!-- Hero Slider -->
<section aria-label="{{ __('Discover Jordan') }}" class="heroSection" data-vj-cover>
<div class="heroSlider">
<!-- Slide 1: Aqaba -->
<article class="heroSlide activeSlide">
<img fetchpriority="high" decoding="async" alt="Underwater tank in Aqaba" class="heroImage" src="{{ asset('visit-jordan/landingPageImage/aqba.png') }}"/>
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
<div class="vj-hero-index" aria-label="{{ __('Discover Jordan') }}">
@foreach(['Aqaba','Amman','Dead Sea','Petra'] as $destination)
<button type="button" data-hero-slide="{{ $loop->index }}" @if($loop->first) aria-current="true" @endif>{{ __($destination) }}</button>
@endforeach
</div>
<!-- Slider Arrows -->
<div class="heroControls">
<button aria-label="{{ __('Previous slide') }}" class="prevSlideBtn" type="button">
      {{ app()->getLocale() === 'ar' ? '→' : '←' }}
     </button>
<button aria-label="{{ __('Next slide') }}" class="nextSlideBtn" type="button">
      {{ app()->getLocale() === 'ar' ? '←' : '→' }}
     </button>
</div>
</section>
<!-- ================= TRENDING NOW / GLASSY CAROUSEL ================= -->
<section class="trendingSection" id="trendingNow" aria-labelledby="trendingTitle">
@php($content = \App\Support\PublicContent::class)
<div class="trendingHeader"><div class="trendingHeading"><h2 id="trendingTitle">{{ __('Trending Now') }} <span>{{ __('in Jordan') }}</span></h2><p>{{ __('Discover featured and upcoming events.') }}</p></div></div>
@if($trending->isNotEmpty())
<div class="glassCarousel" id="trendingCarousel" tabindex="0" aria-label="{{ __('Trending events') }}">
<div class="glassCarouselStage" id="trendingSlider">
@foreach($trending as $event)
<a class="glassCard" href="{{ route('public.events-details',['id'=>$event->id]) }}"><img class="glassCardImage" src="{{ $content::image($event->images) }}" alt="" loading="lazy"><div class="glassCardShade"></div><div class="glassCardDetails">
<span class="glassCategory">{{ $content::text($event->categories->first()?->name) }}</span><span class="glassLocation">{{ $content::text($event->governorate?->name) }}</span>
<h3>{{ $content::text($event->name) }}</h3><p class="glassDate">{{ $content::dateRange($event) }}</p><p class="glassDescription">{{ \Illuminate\Support\Str::limit($content::text($event->description),140) }}</p><span class="glassExplore">{{ __('Explore Event') }} <span class="vj-direction-arrow" aria-hidden="true">→</span></span>
</div></a>
@endforeach
</div>
<div class="glassCarouselControls"><button class="glassArrow" id="trendingPrevBtn" type="button" aria-label="{{ __('Previous event') }}">{{ app()->getLocale() === 'ar' ? '→' : '←' }}</button><span id="trendingCounter" dir="ltr" class="glassCarouselCounter" aria-live="polite">1/{{ $trending->count() }}</span><button class="glassArrow" id="trendingNextBtn" type="button" aria-label="{{ __('Next event') }}">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</button></div><p class="glassCarouselHint">{{ __('Use the arrows or swipe to explore more events') }}</p></div>
@else<div class="vj-catalog vj-empty">{{ __('No upcoming events at the moment. Check back soon.') }}</div>@endif
</section>
<!-- ================= EXPLORE EVENTS ================= -->
<section class="eventsSection" id="jordanEvents">
<div class="eventsHeading"><h2>{{ __('Explore Events') }} <span>{{ __('in Jordan') }}</span></h2><p>{{ __('Discover exciting experiences across Jordan.') }}</p></div>
@if($events->isEmpty())<div class="vj-catalog vj-empty">{{ __('No upcoming events listed yet.') }}</div>@else
<div class="eventsGrid">@foreach($events as $event) <a class="eventCard" href="{{ route('public.events-details',['id'=>$event->id]) }}">
<div class="eventImage"><img alt="{{ $content::text($event->name) }}" loading="lazy" decoding="async" src="{{ $content::image($event->images) }}">
<div class="eventDateBadge"><span>{{ $event->start_date?->format('d') }}</span><small>{{ $event->start_date?->locale(app()->getLocale())->translatedFormat('M') }}</small>
@if($event->end_date && $event->end_date->ne($event->start_date))<em>{{ __('to') }}</em><span>{{ $event->end_date->format('d') }}</span><small>{{ $event->end_date->locale(app()->getLocale())->translatedFormat('M') }}</small>@endif
</div></div><div class="eventContent">@if(($event->end_date ?? $event->start_date)?->lt(today()))<span class="vj-home-event-past">{{ __('Past event') }}</span>@endif<p class="eventLocation">⌖ {{ $content::text($event->location) ?: $content::text($event->governorate?->name) }}</p><h3>{{ $content::text($event->name) }}</h3><p class="eventDescription">{{ \Illuminate\Support\Str::limit($content::text($event->description),150) }}</p><div class="eventTags">@foreach($event->categories as $category)<span>{{ $content::text($category->name) }}</span>@endforeach</div></div></a> @endforeach</div>@endif
<div class="vj-pages vj-event-all"><a class="vj-navigation-link" style="color: #fff !important;" href="{{ route('public.events') }}">{{ __('View all events →') }}</a></div>
</section>

@include('public.partials.home-booking-sections')
</main>
@endsection
@push('scripts')
<script defer src="{{ asset('js/landing.js') }}"></script>
@endpush
