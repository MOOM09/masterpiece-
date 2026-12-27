@extends('public.layout')
@section('title', __('Getting Around').' | '.__('Visit Jordan'))
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/plan/planCss/gettingAround.css">
@php
    $vjRentalTranslations = collect(['Amman', 'Aqaba', 'Ma\'an / Petra', 'Irbid', 'Car rental company', 'Business listing ↗', 'Official website ↗', 'Official site not verified', ':company logo'])->mapWithKeys(fn ($key) => [$key => __($key)]);
@endphp
<script>window.vjRentalTranslations = {{ \Illuminate\Support\Js::from($vjRentalTranslations) }};</script>
<script defer src="/visit-jordan/pages/plan/planJs/gettingAround.js?v=19f"></script>
@endsection
@section('content')
@php
$content = \App\Support\PublicContent::class;
@endphp
@php
$rentalRows=$companies->map(fn($company)=>[
'name'=>$content::text($company->name),'image'=>$content::image($company->images),
'metadata'=>$company->description['en'] ?? '', 'kind'=>$content::text($company->description),
'url'=>$content::url($company->website_url),
])->values();
@endphp
<script>window.visitJordanRentalProviders = {{ \Illuminate\Support\Js::from($rentalRows) }};</script>
<a class="gaSkip" href="#gaMain">{{ __('Skip to main content') }}</a>

<main id="gaMain">
    <section class="gaHero" aria-labelledby="gaHeroTitle">
        <div class="gaHeroImage" role="img" aria-label="Visitors arriving in Jordan, with airport taxis outside the terminal"></div>
        <div class="gaHeroShade"></div>
        <div class="gaHeroContent">
            <p class="gaHeroKicker">{{ __('WELCOME TO JORDAN') }}</p>
            <h1 id="gaHeroTitle">{{ __('Getting') }} <span>{{ __('Around') }}</span></h1>
            <p>{{ __('From the streets of Amman to Petra and the Red Sea, discover practical ways to explore Jordan at your own pace.') }}</p>
        </div>
    </section>

    <nav class="gaBreadcrumb" aria-label="Breadcrumb">
        <div class="gaContainer"><a href="/">{{ __('Home') }}</a><span aria-hidden="true">/</span><span>{{ __('Plan Your Trip') }}</span><span aria-hidden="true">/</span><strong>{{ __('Getting Around') }}</strong></div>
    </nav>

    <section class="gaIntro gaContainer" aria-labelledby="gaIntroTitle">
        <span class="gaOverline">{{ __('YOUR JOURNEY, YOUR WAY') }}</span>
        <h2 id="gaIntroTitle">{{ __('Explore Jordan,') }} <em>{{ __('one journey at a time.') }}</em></h2>
        <p>{{ __('Whether you\'re crossing Amman, heading to another city, or arriving at the airport, Jordan offers several ways to get you where you want to go. Choose a type of transport below to find out more.') }}</p>
    </section>

    <section class="gaTransport" id="transportOptions" aria-labelledby="gaTransportTitle">
        <div class="gaContainer">
            <div class="gaSectionHead">
                <span class="gaOverline">{{ __('TRANSPORTATION IN JORDAN') }}</span>
                <h2 id="gaTransportTitle">{{ __('Find your') }} <em>{{ __('way around') }}</em></h2>
            </div>
            <div class="gaTabScroller">
                <div class="gaTabs" role="tablist" aria-label="Types of transportation">
                    <button type="button" role="tab" id="gaTabBuses" aria-controls="gaPanelBuses" class="gaTab isActive" aria-selected="true" tabindex="0" data-ga-tab="buses">{{ __('Public Transport') }}</button>
                    <button type="button" role="tab" id="gaTabTaxis" aria-controls="gaPanelTaxis" class="gaTab" aria-selected="false" tabindex="-1" data-ga-tab="taxis">{{ __('Yellow Taxis') }}</button>
                    <button type="button" role="tab" id="gaTabApps" aria-controls="gaPanelApps" class="gaTab" aria-selected="false" tabindex="-1" data-ga-tab="apps">{{ __('Ride-Hailing Apps') }}</button>
                    <button type="button" role="tab" id="gaTabCars" aria-controls="gaPanelCars" class="gaTab" aria-selected="false" tabindex="-1" data-ga-tab="cars">{{ __('Car Rentals') }}</button>
                    <button type="button" role="tab" id="gaTabAirport" aria-controls="gaPanelAirport" class="gaTab" aria-selected="false" tabindex="-1" data-ga-tab="airport">{{ __('Airport Transfers') }}</button>
                </div>
            </div>

            <!-- 1. PUBLIC TRANSPORT: BRT / AMMAN BUS / COASTER / SHARED TAXIS -->
            <section role="tabpanel" id="gaPanelBuses" aria-labelledby="gaTabBuses" data-ga-panel="buses" class="gaPanel isActive" tabindex="0">
                <div class="gaPanelIntro"><span class="gaEyebrow">{{ __('01 — PUBLIC TRANSPORT') }}</span><h3>{{ __('Travel together.') }} <em>{{ __('Discover more.') }}</em></h3><p>{{ __('From modern city buses to local minibuses and shared taxis, public transport offers an affordable way to discover daily life in Jordan.') }}</p></div>
                <div class="gaBusHighlights">
                    <article class="gaFeatureCard gaFeatureTall">
                        <div class="gaFeaturePhoto"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/speedBus.png') }}" alt="Amman Bus Rapid Transit at a station" loading="lazy"></div>
                        <div class="gaFeatureBody"><span class="gaCardIndex">{{ __('CITY TRANSPORT · AMMAN') }}</span><h4>{{ __('Amman BRT') }}</h4><p>{{ __('The Bus Rapid Transit system serves major corridors in Amman, offering organized stations and dedicated routes. Check the official bus network for lines and payment details.') }}</p><a class="gaTextLink" href="https://www.ammanbus.jo/" target="_blank" rel="noopener noreferrer">{{ __('Routes & fares') }} <span aria-hidden="true">↗</span></a></div>
                    </article>
                    <article class="gaFeatureCard gaFeatureTall">
                        <div class="gaFeaturePhoto"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/busAmman.png') }}" alt="Blue and white Amman Bus on a city street" loading="lazy"></div>
                        <div class="gaFeatureBody"><span class="gaCardIndex">{{ __('CITY TRANSPORT · AMMAN') }}</span><h4>{{ __('Amman Bus') }}</h4><p>{{ __('Amman Bus links residential areas, commercial districts and local destinations. Use the official network and app to check stops, routes and electronic payment options.') }}</p><a class="gaTextLink" href="https://www.ammanbus.jo/" target="_blank" rel="noopener noreferrer">{{ __('Explore Amman Bus') }} <span aria-hidden="true">↗</span></a></div>
                    </article>
                </div>
                <div class="gaThreeGrid gaPublicSharedGrid">
                    <article class="gaSmallCard"><div class="gaSmallImage"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/coaster.png') }}" alt="Coaster minibuses used for local and regional transport" loading="lazy"></div><div class="gaSmallContent"><span class="gaCardIndex">{{ __('LOCAL & REGIONAL ROUTES') }}</span><h4>{{ __('Coaster Buses') }}</h4><p>{{ __('Small buses operate on local and regional routes. Stops, departures and payment can differ by area, so confirm the route before boarding.') }}</p></div></article>
                    <article class="gaSmallCard"><div class="gaSmallImage"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/srvice.png') }}" alt="White service taxi used for shared public transport in Jordan" loading="lazy"></div><div class="gaSmallContent"><span class="gaCardIndex">{{ __('SHARED TRANSPORT') }}</span><h4>{{ __('Shared Taxis') }}</h4><p>{{ __('Shared taxis follow established routes and carry several passengers along the way. Confirm the destination and fare before boarding.') }}</p></div></article>
                </div>
                <div class="gaInfoStrip"><span aria-hidden="true">ⓘ</span><p><strong>{{ __('Before boarding:') }}</strong> {{ __('Amman Bus and BRT use electronic fare options, while many smaller buses and service taxis accept cash. Always check the latest route and fare information.') }}</p></div>
            </section>

            <!-- 2. YELLOW TAXIS -->
            <section role="tabpanel" id="gaPanelTaxis" aria-labelledby="gaTabTaxis" data-ga-panel="taxis" class="gaPanel" tabindex="0" hidden>
                <div class="gaPanelIntro"><span class="gaEyebrow">{{ __('02 — CITY TAXIS') }}</span><h3>{{ __('The familiar') }} <em>{{ __('yellow taxi.') }}</em></h3><p>{{ __('For everyday journeys in Amman and other cities, yellow taxis are a recognizable way to travel directly to your destination.') }}</p></div>
                <div class="gaEditorial">
                    <div class="gaEditorialPhoto"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/taxi.png') }}" alt="Yellow Jordanian taxi parked on a street" loading="lazy"><span class="gaImageLabel">{{ __('CITY TAXI / JORDAN') }}</span></div>
                    <div class="gaEditorialBody"><span class="gaEyebrow">{{ __('A LOCAL WAY TO TRAVEL') }}</span><h4>{{ __('Explore the city on your schedule.') }}</h4><p>{{ __('Yellow taxis are useful for short city trips, especially when you prefer a direct ride. Tell the driver your destination and check that the fare meter is being used.') }}</p><div class="gaFactList"><div><span>01</span><p><strong>{{ __('Use the meter') }}</strong> {{ __('for your city journey and confirm it is running.') }}</p></div><div><span>02</span><p><strong>{{ __('Carry small JOD notes') }}</strong> {{ __('when paying in cash.') }}</p></div><div><span>03</span><p><strong>{{ __('Save your destination') }}</strong> {{ __('on your phone or show a map pin.') }}</p></div></div></div>
                </div>
                <div class="gaInfoStrip"><span aria-hidden="true">ⓘ</span><p>{{ __('Airport taxi services operate separately from ordinary city taxis. For arrivals at Queen Alia International Airport, open the') }} <button class="gaInlineSwitch" type="button" data-switch-tab="airport">{{ __('Airport Transfers') }}</button> {{ __('tab.') }}</p></div>
            </section>

            <!-- 3. SMART APPS -->
            <section role="tabpanel" id="gaPanelApps" aria-labelledby="gaTabApps" data-ga-panel="apps" class="gaPanel" tabindex="0" hidden>
                <div class="gaPanelIntro"><span class="gaEyebrow">{{ __('03 — SMART TRANSPORT') }}</span><h3>{{ __('Book a ride') }} <em>{{ __('in a few taps.') }}</em></h3><p>{{ __('Explore ride-hailing providers in Jordan. The selection below includes companies discussed by Jordan\'s transport regulator; check the app for coverage, prices and current availability in your city.') }}</p></div>
                <div class="gaAppGrid">
                    <article class="gaAppCard"><div class="gaAppLogo"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/uber.png') }}" alt="Uber logo" loading="lazy"></div><h4>{{ __('Uber') }}</h4><span>{{ __('Ride-hailing app') }}</span><a href="https://www.uber.com/jo/en/" target="_blank" rel="noopener noreferrer">{{ __('Explore Uber ↗') }}</a></article>
                    <article class="gaAppCard"><div class="gaAppLogo"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/kareem.png') }}" alt="Careem logo" loading="lazy"></div><h4>{{ __('Careem') }}</h4><span>{{ __('Ride-hailing app') }}</span><a href="https://www.careem.com/" target="_blank" rel="noopener noreferrer">{{ __('Explore Careem ↗') }}</a></article>
                    <article class="gaAppCard"><div class="gaAppLogo"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/jeny.png') }}" alt="Jeeny logo" loading="lazy"></div><h4>{{ __('Jeeny') }}</h4><span>{{ __('Ride-hailing app') }}</span><a href="https://play.google.com/store/search?q=Jeeny&amp;c=apps" target="_blank" rel="noopener noreferrer">{{ __('Find app ↗') }}</a></article>
                    <article class="gaAppCard"><div class="gaAppLogo"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/GoJo.png') }}" alt="GoJo logo" loading="lazy"></div><h4>{{ __('GoJo') }}</h4><span>{{ __('Ride-hailing app') }}</span><a href="https://play.google.com/store/search?q=GoJo&amp;c=apps" target="_blank" rel="noopener noreferrer">{{ __('Find app ↗') }}</a></article>
                    <article class="gaAppCard"><div class="gaAppLogo"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/cab.png') }}" alt="CAB ride-hailing logo" loading="lazy"></div><h4>{{ __('CAB') }}</h4><span>{{ __('Ride-hailing app') }}</span><a href="https://play.google.com/store/search?q=CAB%20Jordan&amp;c=apps" target="_blank" rel="noopener noreferrer">{{ __('Find app ↗') }}</a></article>
                    <article class="gaAppCard"><div class="gaAppLogo"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/taxiF.png') }}" alt="Taxi F logo" loading="lazy"></div><h4>{{ __('Taxi F') }}</h4><span>{{ __('Ride-hailing app') }}</span><a href="https://play.google.com/store/search?q=Taxi%20F%20Jordan&amp;c=apps" target="_blank" rel="noopener noreferrer">{{ __('Find app ↗') }}</a></article>
                    <article class="gaAppCard"><div class="gaAppLogo"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/petraRide.png') }}" alt="Petra Ride logo" loading="lazy"></div><h4>{{ __('Petra Ride') }}</h4><span>{{ __('Ride-hailing app') }}</span><a href="https://play.google.com/store/search?q=Petra%20Ride&amp;c=apps" target="_blank" rel="noopener noreferrer">{{ __('Find app ↗') }}</a></article>
                </div>
                <div class="gaInfoStrip"><span aria-hidden="true">ⓘ</span><p>{{ __('Confirm the car, driver and pickup point in the app before boarding. Coverage and available vehicles vary by location and time.') }}</p></div>
            </section>

            <!-- 4. CAR RENTALS — 25 logos from the user's rental-logo ZIP -->
            <section role="tabpanel" id="gaPanelCars" aria-labelledby="gaTabCars" data-ga-panel="cars" class="gaPanel" tabindex="0" hidden>
                <div class="gaPanelIntro">
                    <span class="gaEyebrow">{{ __('04 — CAR RENTALS IN JORDAN') }}</span>
                    <h3>{{ __('Your keys to') }} <em>{{ __('discovering Jordan.') }}</em></h3>
                    <p>{{ __('Explore Jordan at your own pace, from Amman\'s streets to the Red Sea and Petra\'s spectacular landscapes. Compare rental providers and choose the pickup location that suits your journey.') }}</p>
                </div>
                <div class="gaEditorial gaCarsEditorial">
                    <div class="gaEditorialPhoto"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/petra.png') }}" alt="Petra's dramatic sandstone landscape, a highlight of a Jordan road trip" loading="lazy"><span class="gaImageLabel">{{ __('THE FREEDOM TO EXPLORE') }}</span></div>
                    <div class="gaEditorialBody">
                        <span class="gaEyebrow">{{ __('PLAN YOUR ROAD TRIP') }}</span>
                        <h4>{{ __('Take the scenic route.') }}</h4>
                        <p>{{ __('Renting a car gives you flexibility to travel between cities, visit famous landmarks and discover quieter stops along the way. Compare companies, pickup cities, vehicle options and rental conditions before you book.') }}</p>
                        <div class="gaFactList">
                            <div><span>01</span><p><strong>{{ __('Driving licence.') }}</strong> {{ __('Bring your valid licence and passport. Ask the company whether you need an International Driving Permit.') }}</p></div>
                            <div><span>02</span><p><strong>{{ __('Rental terms.') }}</strong> {{ __('Confirm the minimum age, deposit, insurance, fuel and mileage policies.') }}</p></div>
                            <div><span>03</span><p><strong>{{ __('Pickup and return.') }}</strong> {{ __('Confirm the exact branch, airport collection arrangements and any one-way fees.') }}</p></div>
                        </div>
                    </div>
                </div>
                <div class="gaRentalDirectory" id="rentalCompanies">
                    <div class="gaRentalTop">
                        <div><span class="gaEyebrow">{{ __('EXPLORE YOUR OPTIONS') }}</span><h4>{{ __('Find your') }} <em>{{ __('rental company.') }}</em></h4><p>{{ __('Browse approved companies and services from our local directory.') }}</p></div>
                        <span class="gaRentalTotal"><strong id="gaRentalCount">{{ $companies->count() }}</strong><small>{{ __('PROVIDERS') }}</small></span>
                    </div>
                    <div class="gaRentalControls" role="search" aria-label="Filter rental companies">
                        <div class="gaRentalControl"><label for="gaRentalSearch">{{ __('SEARCH BY COMPANY') }}</label><input id="gaRentalSearch" type="search" placeholder="e.g. SIXT, Avis, Layth" autocomplete="off"></div>
                        <div class="gaRentalControl"><label for="gaRentalCity">{{ __('PICKUP AREA') }}</label><select id="gaRentalCity"><option value="all">{{ __('All locations') }}</option><option value="amman">{{ __('Amman') }}</option><option value="aqaba">{{ __('Aqaba') }}</option><option value="maan">{{ __('Ma\'an / Petra') }}</option><option value="irbid">{{ __('Irbid') }}</option></select></div>
                    </div>
                    <div class="gaRentalGrid" id="gaRentalGrid" aria-live="polite"></div>
                    <p class="gaRentalEmpty" id="gaRentalEmpty" hidden>{{ __('No providers match your search. Try another company or area.') }}</p>
                    <div class="gaRentalNote"><span aria-hidden="true">ⓘ</span><p>{{ __('City labels reflect the supplied directory and locations identified on provider websites; confirm your exact pickup branch when booking. WePetra primarily offers private-driver transfers rather than self-drive rental. Some local providers may not have a verifiable official website.') }}</p></div>
                </div>
            </section>

            <!-- 5. AIRPORT TRANSFERS -->
            <section role="tabpanel" id="gaPanelAirport" aria-labelledby="gaTabAirport" data-ga-panel="airport" class="gaPanel" tabindex="0" hidden>
                <div class="gaPanelIntro"><span class="gaEyebrow">{{ __('05 — ARRIVING IN JORDAN') }}</span><h3>{{ __('From the airport') }} <em>{{ __('to your adventure.') }}</em></h3><p>{{ __('Make your arrival smoother by choosing an official taxi, an airport bus or another authorized service. Options depend on your arrival airport.') }}</p></div>
                <div class="gaEditorial gaAirportEditorial"><div class="gaEditorialPhoto"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/airportTaxi.png') }}" alt="Official airport taxis lined up in Jordan" loading="lazy"><span class="gaImageLabel">{{ __('AIRPORT TAXI / AMM') }}</span></div><div class="gaEditorialBody"><span class="gaEyebrow">{{ __('QUEEN ALIA INTERNATIONAL AIRPORT') }}</span><h4>{{ __('Your first ride in Jordan.') }}</h4><p>{{ __('Queen Alia International Airport has a dedicated official airport taxi service, as well as airport bus connections to Amman. Check the relevant service for current pickup locations and fares.') }}</p><div class="gaAirportActions"><a href="https://qataxi.com/" target="_blank" rel="noopener noreferrer" class="gaButtonLink">{{ __('Official airport taxi') }} <span aria-hidden="true">↗</span></a><a href="https://www.qaiairport.com/en/to-and-from/" target="_blank" rel="noopener noreferrer" class="gaSecondaryLink">{{ __('Airport transport guide ↗') }}</a></div></div></div>
                <div class="gaThreeGrid gaAirportCards"><article class="gaTextCard"><span class="gaCardIndex">{{ __('AMM · AMMAN') }}</span><h4>{{ __('Queen Alia Airport Taxi') }}</h4><p>{{ __('A dedicated, licensed service at the airport. Check official pickup points, payment and approved fares.') }}</p><a href="https://qataxi.com/" target="_blank" rel="noopener noreferrer" class="gaTextLink">{{ __('Taxi service') }} <span aria-hidden="true">↗</span></a></article><article class="gaTextCard"><span class="gaCardIndex">{{ __('AMM · AMMAN') }}</span><h4>{{ __('Airport Express Bus') }}</h4><p>{{ __('The airport lists bus transport to and from Amman. Review the latest stops and timetable before travel.') }}</p><a href="https://www.qaiairport.com/en/to-and-from/" target="_blank" rel="noopener noreferrer" class="gaTextLink">{{ __('Bus information') }} <span aria-hidden="true">↗</span></a></article><article class="gaTextCard"><span class="gaCardIndex">{{ __('AQJ · AQABA / ADJ · AMMAN') }}</span><h4>{{ __('Other Jordan Airports') }}</h4><p>{{ __('For Aqaba or Amman City Airport, consult each airport\'s guidance for local taxi and transport arrangements.') }}</p><div class="gaCardLinks"><a href="https://www.aac.jo/" target="_blank" rel="noopener noreferrer">{{ __('Aqaba ↗') }}</a><a href="https://ammancityairport.jo/en/before-you-fly/getting-here" target="_blank" rel="noopener noreferrer">{{ __('Amman City ↗') }}</a></div></article></div>
            </section>
        </div>
    </section>

    <section class="gaTips" aria-labelledby="gaTipsTitle" id="travelTips">
        <div class="gaContainer">
            <div class="gaTipsHeading"><span class="gaOverline">{{ __('GOOD TO KNOW') }}</span><h2 id="gaTipsTitle">{{ __('A few tips for') }} <em>{{ __('the road.') }}</em></h2><p>{{ __('Small details that make exploring Jordan simpler and more comfortable.') }}</p></div>
            <div class="gaTipsGrid"><article class="gaTip"><span>01</span><h3>{{ __('Keep some cash') }}</h3><p>{{ __('Small Jordanian dinar notes are useful for local shared transport and some taxis.') }}</p></article><article class="gaTip"><span>02</span><h3>{{ __('Check your route') }}</h3><p>{{ __('Before heading out, confirm bus stops, departure times and your final destination.') }}</p></article><article class="gaTip"><span>03</span><h3>{{ __('Know the fare') }}</h3><p>{{ __('Use the city taxi meter, approved airport taxi rates or the fare shown in your app.') }}</p></article><article class="gaTip"><span>04</span><h3>{{ __('Travel comfortably') }}</h3><p>{{ __('Allow extra time during busy hours and plan remote journeys before setting out.') }}</p></article></div>
        </div>
    </section>
    <section class="gaBottomPhoto" aria-label="{{ __('Discover Jordan') }}"><div class="gaBottomOverlay"><span>{{ __('EVERY ROAD HAS A STORY') }}</span><p>{{ __('The journey is part of the experience.') }}</p></div></section>
</main>
@endsection
