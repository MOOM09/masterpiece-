@extends('public.layout')
@section('title', 'About Jordan | Visit Jordan')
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
                src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/aboutJordanImage/royal.png') }}"
                alt="Amman illuminated at night"
            >
        </section>

        <!-- ================= WELCOME TO JORDAN ================= -->
        <section class="aboutIntroduction aboutContainer" aria-labelledby="welcomeTitle">
            <div class="aboutMeta">
                <span>About Jordan</span>
                <span>Explore Jordan</span>
            </div>

            <div class="aboutCenteredHeading">
                <h1 id="welcomeTitle">Welcome to Jordan</h1>
                <p>
                    Jordan is full of beautiful places and friendly people.
                    Visit Petra, enjoy the Red Sea in Aqaba, and explore our cities,
                    mountains and deserts. There is so much to see and do here.
                </p>
            </div>
        </section>

        <!-- ================= HISTORY AND NATURE ================= -->
        <section class="aboutHistory aboutContainer" aria-labelledby="historyTitle">
            <div class="aboutCenteredHeading">
                <h2 id="historyTitle">Discover Jordan’s history</h2>
                <p>
                    Jordan has many stories to tell. You can visit ancient cities,
                    old castles and famous places like Petra. Our green hills and
                    wide deserts are also part of what makes Jordan special.
                </p>
                <a class="aboutButton" href="/about/history">Learn about our history</a>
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
                    <h3>Size</h3>
                    <p>89,342 km²</p>
                </article>

                <article class="aboutFact">
                    <span class="aboutFactIcon" aria-hidden="true">☀</span>
                    <h3>Weather</h3>
                    <p>
                        Warm summers and cool winters. The weather changes
                        from the hills to the desert.
                    </p>
                    <a
                        class="weatherLink"
                        href="https://www.arabiaweather.com/en/weather-forecast/amman/1797/jo"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Check the Weather →
                    </a>
                </article>

                <article class="aboutFact">
                    <span class="aboutFactIcon" aria-hidden="true">◷</span>
                    <h3>Local time</h3>
                    <p>GMT+3</p>
                </article>
            </div>

            <div class="aboutCenterAction">
                <a class="aboutButton" href="/about/geography">Explore Jordan's Nature</a>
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
                <h2 id="citiesTitle">Explore our cities and towns</h2>
                <p>
                    Walk through the busy streets of Amman, visit old places in Salt,
                    see Petra, and relax in Aqaba. Every city has something special to share.
                </p>
                <a class="aboutButton" href="/about/governorates">Explore cities and towns</a>
            </div>
        </section>

        <!-- ================= TRADITIONS ================= -->
        <section class="aboutTraditions aboutContainer" aria-labelledby="traditionsTitle">
            <div class="aboutTraditionsIntro">
                <h2 id="traditionsTitle">Our traditions</h2>
                <p>
                    In Jordan, we love to welcome guests. Sharing Arabic coffee,
                    spending time with family and making art are important parts of our culture.
                </p>
                <a class="aboutButton" href="/about/traditions">Discover our traditions</a>
            </div>

            <div class="aboutTraditionCards">
                <a class="aboutTraditionCard" href="/about/traditions">
                    <img decoding="async"
                        src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/aboutJordanImage/coffe.png') }}"
                        alt="Traditional Arabic coffee in Jordan"
                        loading="lazy"
                    >
                    <span class="aboutCardShade" aria-hidden="true"></span>
                    <span class="aboutCardLabel">Arabic coffee</span>
                </a>

                <a class="aboutTraditionCard" href="/about/traditions">
                    <img decoding="async"
                        src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/aboutJordanImage/art.png') }}"
                        alt="Jordanian street art"
                        loading="lazy"
                    >
                    <span class="aboutCardShade" aria-hidden="true"></span>
                    <span class="aboutCardLabel">Jordanian street art</span>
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
                <h2 id="foodTitle">Taste Jordanian food</h2>
                <p>
                    Try mansaf, one of Jordan’s most loved dishes. It is made with rice,
                    meat and a special yogurt sauce. We love to share good food with
                    family and friends.
                </p>
                <a class="aboutButton" href="/about/cuisine">Discover our food</a>
            </div>
        </section>

        <!-- ================= TRAVEL INFORMATION ================= -->
        <section class="travelInfoSection" id="travelInformation" aria-labelledby="travelInfoTitle">
            <h2 class="travelInfoTitle" id="travelInfoTitle">
                Things to Know Before Traveling
            </h2>

            <div class="travelInfoGrid">
                <article class="travelInfoItem">
                    <div class="travelInfoIcon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M32 5c-2 0-3 3-3 6v19L9 42v8l20-7v10l-7 5v4l10-4 10 4v-4l-7-5V43l20 7v-8L35 30V11c0-3-1-6-3-6Z"></path>
                        </svg>
                    </div>
                    <h3>Getting Here</h3>
                    <p>Find out how to travel to Jordan and start your trip.</p>
                    <a class="travelInfoLink" href="/plan/getting-here">Read More →</a>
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
                    <h3>Travel Tips</h3>
                    <p>Find helpful tips for your visit to Jordan.</p>
                    <span class="travelInfoPending" title="Travel Tips page is coming soon">
                        Read More →
                    </span>
                </article>

                <article class="travelInfoItem">
                    <div class="travelInfoIcon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 55V21l15-7v41M24 55V7l17 6v42M41 55V27l14-6v34"></path>
                            <path d="M15 29v3m0 7v3m15-25v3m6-3v3m-6 8v3m6-3v3m-6 8v3m6-3v3m11-10v3m0 7v3"></path>
                        </svg>
                    </div>
                    <h3>Getting Around</h3>
                    <p>Learn how to travel around Jordan by car, taxi or bus.</p>
                    <a class="travelInfoLink" href="/plan/getting-around">Read More →</a>
                </article>
            </div>
        </section>
    </main>

    <!-- ================= FOOTER ================= -->
@endsection
