@extends('public.layout')
@section('title', __('About Jordan').' | '.__('Visit Jordan'))
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/about/aboutCss/aboutJordan.css">
@endsection
@section('content')
<!-- ================= HEADER ================= -->
    

    <main>
        <!-- ================= HERO ================= -->
        <section class="aboutHero" aria-label="Amman skyline">
            <img
                class="aboutHeroPhoto"
                src="{{ \App\Support\SiteImage::url('images/royal.webp') }}"
                alt="Amman illuminated at night"
            >
        </section>

        <!-- ================= WELCOME TO JORDAN ================= -->
        <section class="aboutIntroduction aboutContainer" aria-labelledby="welcomeTitle">
            <div class="aboutMeta">
                <span>{{ __('About Jordan') }}</span>
                <span>{{ __('Explore Jordan') }}</span>
            </div>

            <div class="aboutCenteredHeading">
                <h1 id="welcomeTitle">{{ __('Welcome to Jordan') }}</h1>
                <p>
                    {{ __('Jordan is full of beautiful places and friendly people. Visit Petra, enjoy the Red Sea in Aqaba, and explore our cities, mountains and deserts. There is so much to see and do here.') }}
                </p>
            </div>
        </section>

        <!-- ================= HISTORY AND NATURE ================= -->
        <section class="aboutHistory aboutContainer" aria-labelledby="historyTitle">
            <div class="aboutCenteredHeading">
                <h2 id="historyTitle">{{ __('Discover Jordan’s history') }}</h2>
                <p>
                    {{ __('Jordan has many stories to tell. You can visit ancient cities, old castles and famous places like Petra. Our green hills and wide deserts are also part of what makes Jordan special.') }}
                </p>
                <a class="aboutButton" href="/about/history">{{ __('Learn about our history') }}</a>
            </div>

            <div class="aboutHistoryPhotos">
                <img decoding="async"
                    src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/aboutJordanImage/nature1.png') }}"
                    alt="Green hills in northern Jordan"
                    loading="lazy"
                >
                <img decoding="async"
                    src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/aboutJordanImage/nature2.png') }}"
                    alt="Wadi Rum's desert landscape"
                    loading="lazy"
                >
            </div>
        </section>

        <!-- ================= FACTS ABOUT JORDAN ================= -->
        <section class="aboutGeography aboutContainer" aria-label="Facts about Jordan">
            <div class="aboutFacts">
                <article class="aboutFact">
                    <span class="aboutFactIcon" aria-hidden="true">◇</span>
                    <h3>{{ __('Size') }}</h3>
                    <p>{{ __('89,342 km²') }}</p>
                </article>

                <article class="aboutFact">
                    <span class="aboutFactIcon" aria-hidden="true">☀</span>
                    <h3>{{ __('Weather') }}</h3>
                    <p>
                        {{ __('Warm summers and cool winters. The weather changes from the hills to the desert.') }}
                    </p>
                    <a
                        class="weatherLink"
                        href="https://www.arabiaweather.com/en/weather-forecast/amman/1797/jo"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        {{ __('Check the Weather →') }}
                    </a>
                </article>

                <article class="aboutFact">
                    <span class="aboutFactIcon" aria-hidden="true">◷</span>
                    <h3>{{ __('Local time') }}</h3>
                    <p>GMT+3</p>
                </article>
            </div>

            <div class="aboutCenterAction">
                <a class="aboutButton" href="/about/geography">{{ __('Explore Jordan\'s Nature') }}</a>
            </div>
        </section>

        <!-- ================= CITIES AND TOWNS ================= -->
        <section class="aboutCities" aria-labelledby="citiesTitle">
            <img decoding="async"
                class="aboutCitiesPhoto"
                src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/aboutJordanImage/bole.png') }}"
                alt="Street in Amman, Jordan"
                loading="lazy"
            >
            <div class="aboutCitiesShade" aria-hidden="true"></div>
            <div class="aboutCitiesContent aboutContainer">
                <h2 id="citiesTitle">{{ __('Explore our cities and towns') }}</h2>
                <p>
                    {{ __('Walk through the busy streets of Amman, visit old places in Salt, see Petra, and relax in Aqaba. Every city has something special to share.') }}
                </p>
                <a class="aboutButton" href="/about/governorates">{{ __('Explore cities and towns') }}</a>
            </div>
        </section>

        <!-- ================= TRADITIONS ================= -->
        <section class="aboutTraditions aboutContainer" aria-labelledby="traditionsTitle">
            <div class="aboutTraditionsIntro">
                <h2 id="traditionsTitle">{{ __('Our traditions') }}</h2>
                <p>
                    {{ __('In Jordan, we love to welcome guests. Sharing Arabic coffee, spending time with family and making art are important parts of our culture.') }}
                </p>
                <a class="aboutButton" href="/about/traditions">{{ __('Discover our traditions') }}</a>
            </div>

            <div class="aboutTraditionCards">
                <a class="aboutTraditionCard" href="/about/traditions">
                    <img decoding="async"
                        src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/aboutJordanImage/coffe.png') }}"
                        alt="Traditional Arabic coffee in Jordan"
                        loading="lazy"
                    >
                    <span class="aboutCardShade" aria-hidden="true"></span>
                    <span class="aboutCardLabel">{{ __('Arabic coffee') }}</span>
                </a>

                <a class="aboutTraditionCard" href="/about/traditions">
                    <img decoding="async"
                        src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/aboutJordanImage/art.png') }}"
                        alt="{{ __('Jordanian street art') }}"
                        loading="lazy"
                    >
                    <span class="aboutCardShade" aria-hidden="true"></span>
                    <span class="aboutCardLabel">{{ __('Jordanian street art') }}</span>
                </a>
            </div>
        </section>

        <!-- ================= JORDANIAN FOOD ================= -->
        <section class="aboutCuisine aboutContainer" aria-labelledby="foodTitle">
            <img decoding="async"
                class="aboutCuisinePhoto"
                src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/aboutJordanImage/masnsaf.png') }}"
                alt="A serving of Jordanian mansaf"
                loading="lazy"
            >
            <div class="aboutCuisineText">
                <h2 id="foodTitle">{{ __('Taste Jordanian food') }}</h2>
                <p>
                    {{ __('Try mansaf, one of Jordan’s most loved dishes. It is made with rice, meat and a special yogurt sauce. We love to share good food with family and friends.') }}
                </p>
                <a class="aboutButton" href="/about/cuisine">{{ __('Discover our food') }}</a>
            </div>
        </section>

        <!-- ================= TRAVEL INFORMATION ================= -->
        <section class="travelInfoSection" id="travelInformation" aria-labelledby="travelInfoTitle">
            <h2 class="travelInfoTitle" id="travelInfoTitle">
                {{ __('Things to Know Before Traveling') }}
            </h2>

            <div class="travelInfoGrid">
                <article class="travelInfoItem">
                    <div class="travelInfoIcon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M32 5c-2 0-3 3-3 6v19L9 42v8l20-7v10l-7 5v4l10-4 10 4v-4l-7-5V43l20 7v-8L35 30V11c0-3-1-6-3-6Z"></path>
                        </svg>
                    </div>
                    <h3>{{ __('Getting Here') }}</h3>
                    <p>{{ __('Find out how to travel to Jordan and start your trip.') }}</p>
                    <a class="travelInfoLink" href="/plan/getting-here">{{ __('Read More →') }}</a>
                </article>

                <article class="travelInfoItem">
                    <div class="travelInfoIcon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 16 24 9l16 7 17-7v39l-17 7-16-7-17 7V16Z"></path>
                            <path d="M24 9v39M40 16v39"></path>
                            <circle cx="40" cy="25" r="5"></circle>
                            <path d="M40 30v9"></path>
                        </svg>
                    </div>
                    <h3>{{ __('Travel Tips') }}</h3>
                    <p>{{ __('Find helpful tips for your visit to Jordan.') }}</p>
                    <span class="travelInfoPending" title="Travel Tips page is coming soon">
                        {{ __('Read More →') }}
                    </span>
                </article>

                <article class="travelInfoItem">
                    <div class="travelInfoIcon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 55V21l15-7v41M24 55V7l17 6v42M41 55V27l14-6v34"></path>
                            <path d="M15 29v3m0 7v3m15-25v3m6-3v3m-6 8v3m6-3v3m-6 8v3m6-3v3m11-10v3m0 7v3"></path>
                        </svg>
                    </div>
                    <h3>{{ __('Getting Around') }}</h3>
                    <p>{{ __('Learn how to travel around Jordan by car, taxi or bus.') }}</p>
                    <a class="travelInfoLink" href="/plan/getting-around">{{ __('Read More →') }}</a>
                </article>
            </div>
        </section>
    </main>

    <!-- ================= FOOTER ================= -->
@endsection
