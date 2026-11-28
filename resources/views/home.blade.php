@extends('public.layout')
@section('title', 'Home | Visit Jordan')
@section('content')
<main>
<!-- Hero Slider -->
<section aria-label="Discover Jordan" class="heroSection">
<div class="heroSlider">
<!-- Slide 1: Aqaba -->
<article class="heroSlide activeSlide">
<img alt="Underwater tank in Aqaba" class="heroImage" src="{{ asset('images/aqba.webp') }}"/>
<div class="heroContent">
<h1>
        Discover the Wonders of Aqaba
       </h1>
<p>
        Dive into the crystal-clear waters of the Red Sea
            and explore a world beneath the surface.
       </p>
</div>
</article>
<!-- Slide 2: Downtown Amman -->
<article class="heroSlide">
<img alt="Downtown Amman" class="heroImage" src="{{ asset('images/downtown.webp') }}"/>
<div class="heroContent">
<h2>
        Feel the Heartbeat of Amman
       </h2>
<p>
        Wander through vibrant streets, discover local treasures,
            and experience the soul of Jordan's capital.
       </p>
<a class="heroBtn" href="/about/governorates#city-amman">
        Explore Amman
       </a>
</div>
</article>
<!-- Slide 3: Dead Sea -->
<article class="heroSlide">
<img alt="The Dead Sea in Jordan" class="heroImage" src="{{ asset('images/dead.webp') }}"/>
<div class="heroContent">
<h2>
        Float Beyond the Ordinary
       </h2>
<p>
        Experience the magic of the Dead Sea,
            where breathtaking landscapes meet peaceful waters.
       </p>
<a class="heroBtn" href="/about/governorates#city-balqa">
        Discover the Dead Sea
       </a>
</div>
</article>
<!-- Slide 4: Petra -->
<article class="heroSlide">
<img alt="The Treasury in Petra" class="heroImage" src="{{ asset('images/petra.webp') }}"/>
<div class="heroContent">
<h2>
        Step Into the Wonders of Petra
       </h2>
<p>
        Journey through ancient sandstone canyons
            and discover Jordan's legendary rose-red city.
       </p>
<a class="heroBtn" href="/about/governorates#city-maan">
        Explore Petra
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
<section aria-labelledby="trendingTitle" class="trendingSection" id="trendingNow">
<div class="trendingHeader">
<div class="trendingHeading">
<span class="sectionEyebrow">DISCOVER WHAT'S HAPPENING</span>
<h2 id="trendingTitle">Trending Now <span>in Jordan</span></h2>
<p>Explore the most exciting upcoming experiences across Jordan.</p>
</div>
</div>
<div aria-label="Trending events in Jordan" aria-roledescription="carousel" class="glassCarousel" id="trendingCarousel" tabindex="0">
<div class="glassCarouselStage" id="trendingSlider">
<a aria-label="Explore Andrea Bocelli in Petra" class="glassCard" href="/events">
<img alt="Andrea Bocelli in Petra" class="glassCardImage" decoding="async" loading="lazy" src="{{ asset('images/Andrea Bocelli1.webp') }}"/>
<div class="glassCardShade"></div>
<div class="glassCardDetails">
<span class="glassCategory">Music</span>
<span class="glassLocation">Petra, Jordan</span>
<h3>Andrea Bocelli in Petra</h3>
<p class="glassDate">27 November 2026</p>
<p class="glassDescription">Experience an extraordinary concert in the heart of Petra.</p>
<span class="glassExplore">Explore Event <span aria-hidden="true">→</span></span>
</div>
</a>
<a aria-label="Explore Amman Design Week 2026" class="glassCard" href="/events">
<img alt="Amman Design Week 2026" class="glassCardImage" decoding="async" loading="lazy" src="{{ asset('images/Amman Design2.webp') }}"/>
<div class="glassCardShade"></div>
<div class="glassCardDetails">
<span class="glassCategory">Art &amp; Culture</span>
<span class="glassLocation">Amman, Jordan</span>
<h3>Amman Design Week 2026</h3>
<p class="glassDate">15–17 October 2026</p>
<p class="glassDescription">Discover creativity, design exhibitions and inspiring ideas.</p>
<span class="glassExplore">Explore Event <span aria-hidden="true">→</span></span>
</div>
</a>
<a aria-label="Explore MDS 120 Jordan" class="glassCard" href="/events">
<img alt="MDS 120 Jordan" class="glassCardImage" decoding="async" loading="lazy" src="{{ asset('images/MDS 1201.webp') }}"/>
<div class="glassCardShade"></div>
<div class="glassCardDetails">
<span class="glassCategory">Sports</span>
<span class="glassLocation">Wadi Rum, Jordan</span>
<h3>MDS 120 Jordan</h3>
<p class="glassDate">31 October – 7 November 2026</p>
<p class="glassDescription">An unforgettable endurance challenge in the desert.</p>
<span class="glassExplore">Explore Event <span aria-hidden="true">→</span></span>
</div>
</a>
<a aria-label="Explore Amwaj Al Aqaba Festival" class="glassCard" href="/events">
<img alt="Amwaj Al Aqaba Festival" class="glassCardImage" decoding="async" loading="lazy" src="{{ asset('images/Amwaj2.webp') }}"/>
<div class="glassCardShade"></div>
<div class="glassCardDetails">
<span class="glassCategory">Festival</span>
<span class="glassLocation">Aqaba, Jordan</span>
<h3>Amwaj Al Aqaba Festival</h3>
<p class="glassDate">November 2026</p>
<p class="glassDescription">Celebrate music and entertainment beside the Red Sea.</p>
<span class="glassExplore">Explore Event <span aria-hidden="true">→</span></span>
</div>
</a>
<a aria-label="Explore Jordan Hybrid Race" class="glassCard" href="/events">
<img alt="Jordan Hybrid Race" class="glassCardImage" decoding="async" loading="lazy" src="{{ asset('images/Jordan Hybrid.webp') }}"/>
<div class="glassCardShade"></div>
<div class="glassCardDetails">
<span class="glassCategory">Sports</span>
<span class="glassLocation">Amman, Jordan</span>
<h3>Jordan Hybrid Race</h3>
<p class="glassDate">16 October 2026</p>
<p class="glassDescription">Test your limits in an exciting fitness and endurance race.</p>
<span class="glassExplore">Explore Event <span aria-hidden="true">→</span></span>
</div>
</a>
<a aria-label="Explore Global Real Estate Investment Expo" class="glassCard" href="/events">
<img alt="Global Real Estate Investment Expo" class="glassCardImage" decoding="async" loading="lazy" src="{{ asset('images/Expo.webp') }}"/>
<div class="glassCardShade"></div>
<div class="glassCardDetails">
<span class="glassCategory">Business</span>
<span class="glassLocation">Amman, Jordan</span>
<h3>Global Real Estate Investment Expo</h3>
<p class="glassDate">29–31 October 2026</p>
<p class="glassDescription">Meet industry professionals and explore property innovation.</p>
<span class="glassExplore">Explore Event <span aria-hidden="true">→</span></span>
</div>
</a>
<a aria-label="Explore Ayla Red Sea Half Marathon" class="glassCard" href="/events">
<img alt="Ayla Red Sea Half Marathon" class="glassCardImage" decoding="async" loading="lazy" src="{{ asset('images/Ayla.webp') }}"/>
<div class="glassCardShade"></div>
<div class="glassCardDetails">
<span class="glassCategory">Sports</span>
<span class="glassLocation">Aqaba, Jordan</span>
<h3>Ayla Red Sea Half Marathon</h3>
<p class="glassDate">4 December 2026</p>
<p class="glassDescription">Run alongside the beautiful Red Sea coastline in Aqaba.</p>
<span class="glassExplore">Explore Event <span aria-hidden="true">→</span></span>
</div>
</a>
</div>
<div class="glassCarouselControls">
<button aria-label="Previous trending event" class="glassArrow" id="trendingPrevBtn" type="button">←</button>
<div aria-live="polite" class="glassCarouselCounter" id="trendingCounter">01 / 07</div>
<button aria-label="Next trending event" class="glassArrow" id="trendingNextBtn" type="button">→</button>
</div>
<p class="glassCarouselHint">Use the arrows or swipe to explore more events</p>
</div>
</section>
<!-- ================= EXPLORE EVENTS ================= -->
<section class="eventsSection" id="jordanEvents">
<div class="eventsHeading">
<span class="sectionEyebrow">
      WHAT'S ON IN JORDAN
     </span>
<h2>
      Explore Events
      <span>
       in Jordan
      </span>
</h2>
<p>
      Discover exciting experiences and events across Jordan.
     </p>
</div>
<div class="eventsGrid">
<!-- 1. Amman Design Week -->
<a class="eventCard" href="/events">
<div class="eventImage">
<img alt="Amman Design Week 2026" decoding="async" loading="lazy" src="{{ asset('images/Amman Design1.webp') }}">
<div class="eventDateBadge">
<span>
         15
        </span>
<small>
         Oct
        </small>
<em>
         to
        </em>
<span>
         17
        </span>
<small>
         Oct
        </small>
</div>
</img></div>
<div class="eventContent">
<p class="eventLocation">
        ⌖ Amman, Jordan
       </p>
<h3>
        Amman Design Week 2026
       </h3>
<p class="eventDescription">
        Discover creative exhibitions, innovative designs and artistic experiences.
       </p>
<div class="eventTags">
<span>
         Art &amp; Culture
        </span>
<span>
         Exhibition
        </span>
</div>
</div>
</a>
<!-- 2. Jordan Hybrid Race -->
<a class="eventCard" href="/events">
<div class="eventImage">
<img alt="Jordan Hybrid Race" loading="lazy" src="{{ asset('images/Jordan Hybrid.webp') }}">
<div class="eventDateBadge">
<span>
         16
        </span>
<small>
         Oct
        </small>
</div>
</img></div>
<div class="eventContent">
<p class="eventLocation">
        ⌖ Amman, Jordan
       </p>
<h3>
        Jordan Hybrid Race
       </h3>
<p class="eventDescription">
        Challenge yourself in an exciting fitness and endurance competition.
       </p>
<div class="eventTags">
<span>
         Sports
        </span>
<span>
         Fitness
        </span>
</div>
</div>
</a>
<!-- 3. SOFEX 2026 -->
<a class="eventCard" href="/events">
<div class="eventImage">
<img alt="SOFEX 2026 Exhibition" loading="lazy" src="{{ asset('images/JFEX.webp') }}">
<div class="eventDateBadge">
<span>
         26
        </span>
<small>
         Oct
        </small>
<em>
         to
        </em>
<span>
         29
        </span>
<small>
         Oct
        </small>
</div>
</img></div>
<div class="eventContent">
<p class="eventLocation">
        ⌖ Aqaba, Jordan
       </p>
<h3>
        SOFEX 2026
       </h3>
<p class="eventDescription">
        Explore an international exhibition focused on defence technology and innovation.
       </p>
<div class="eventTags">
<span>
         Business
        </span>
<span>
         Exhibition
        </span>
</div>
</div>
</a>
<!-- 4. Global Real Estate Investment Expo -->
<a class="eventCard" href="/events">
<div class="eventImage">
<img alt="Global Real Estate Investment Expo 2026" loading="lazy" src="{{ asset('images/Expo.webp') }}">
<div class="eventDateBadge">
<span>
         29
        </span>
<small>
         Oct
        </small>
<em>
         to
        </em>
<span>
         31
        </span>
<small>
         Oct
        </small>
</div>
</img></div>
<div class="eventContent">
<p class="eventLocation">
        ⌖ Amman, Jordan
       </p>
<h3>
        Global Real Estate Investment Expo
       </h3>
<p class="eventDescription">
        Discover real estate opportunities and connect with industry professionals.
       </p>
<div class="eventTags">
<span>
         Business
        </span>
<span>
         Exhibition
        </span>
</div>
</div>
</a>
<!-- 5. MDS 120 Jordan -->
<a class="eventCard" href="/events">
<div class="eventImage">
<img alt="MDS 120 Jordan Desert Race" loading="lazy" src="{{ asset('images/MDS 1202.webp') }}">
<div class="eventDateBadge">
<span>
         31
        </span>
<small>
         Oct
        </small>
<em>
         to
        </em>
<span>
         07
        </span>
<small>
         Nov
        </small>
</div>
</img></div>
<div class="eventContent">
<p class="eventLocation">
        ⌖ Wadi Rum, Jordan
       </p>
<h3>
        MDS 120 Jordan
       </h3>
<p class="eventDescription">
        Experience a challenging desert endurance adventure surrounded by breathtaking landscapes.
       </p>
<div class="eventTags">
<span>
         Sports
        </span>
<span>
         Adventure
        </span>
</div>
</div>
</a>
<!-- 6. Amwaj Al Aqaba Festival -->
<a class="eventCard" href="/events">
<div class="eventImage">
<img alt="Amwaj Al Aqaba Festival" decoding="async" loading="lazy" src="{{ asset('images/AmwaJ.webp') }}">
<div class="eventDateBadge">
<span>
         05
        </span>
<small>
         Nov
        </small>
<em>
         to
        </em>
<span>
         06
        </span>
<small>
         Nov
        </small>
</div>
</img></div>
<div class="eventContent">
<p class="eventLocation">
        ⌖ Aqaba, Jordan
       </p>
<h3>
        Amwaj Al Aqaba Festival
       </h3>
<p class="eventDescription">
        Enjoy live entertainment and festival experiences along the Red Sea coast.
       </p>
<div class="eventTags">
<span>
         Festival
        </span>
<span>
         Music
        </span>
</div>
</div>
</a>
<!-- 7. Andrea Bocelli in Petra -->
<a class="eventCard" href="/events">
<div class="eventImage">
<img alt="Andrea Bocelli Concert in Petra" loading="lazy" src="{{ asset('images/Andrea Bocelli2.webp') }}">
<div class="eventDateBadge">
<span>
         27
        </span>
<small>
         Nov
        </small>
</div>
</img></div>
<div class="eventContent">
<p class="eventLocation">
        ⌖ Petra, Jordan
       </p>
<h3>
        Andrea Bocelli in Petra
       </h3>
<p class="eventDescription">
        Witness an exceptional live musical performance in one of Jordan's most iconic destinations.
       </p>
<div class="eventTags">
<span>
         Music
        </span>
<span>
         Show
        </span>
</div>
</div>
</a>
<!-- 8. Ayla Red Sea Half Marathon -->
<a class="eventCard" href="/events">
<div class="eventImage">
<img alt="Ayla Red Sea Half Marathon" loading="lazy" src="{{ asset('images/Ayla.webp') }}"/>
<div class="eventDateBadge">
<span>
         04
        </span>
<small>
         Dec
        </small>
</div>
</div>
<div class="eventContent">
<p class="eventLocation">
        ⌖ Aqaba, Jordan
       </p>
<h3>
        Ayla Red Sea Half Marathon
       </h3>
<p class="eventDescription">
        Join an unforgettable running experience beside Aqaba's beautiful Red Sea.
       </p>
<div class="eventTags">
<span>
         Sports
        </span>
<span>
         Running
        </span>
</div>
</div>
</a>
</div>
<div class="eventsFooter">
<a class="viewAllEventsBtn" href="/events">
      View All Events →
     </a>
</div>
</section>
<!-- ================= TRAVEL INFORMATION ================= -->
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
<span aria-disabled="true" class="travelInfoLink">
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
</main>
@endsection
@push('scripts')
<script defer src="{{ asset('js/landing.js') }}"></script>
@endpush
