@extends('public.layout')
@section('title', 'Getting Around | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/plan/planCss/gettingAround.css">
<script defer src="/visit-jordan/pages/plan/planJs/gettingAround.js"></script>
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
<a class="gaSkip" href="#gaMain">Skip to main content</a>

<main id="gaMain">
    <section class="gaHero" aria-labelledby="gaHeroTitle">
        <div class="gaHeroImage" role="img" aria-label="Visitors arriving in Jordan, with airport taxis outside the terminal"></div>
        <div class="gaHeroShade"></div>
        <div class="gaHeroContent">
            <p class="gaHeroKicker">WELCOME TO JORDAN</p>
            <h1 id="gaHeroTitle">Getting <span>Around</span></h1>
            <p>From the streets of Amman to Petra and the Red Sea, discover practical ways to explore Jordan at your own pace.</p>
        </div>
    </section>

    <nav class="gaBreadcrumb" aria-label="Breadcrumb">
        <div class="gaContainer"><a href="/">Home</a><span aria-hidden="true">/</span><span>Plan Your Trip</span><span aria-hidden="true">/</span><strong>Getting Around</strong></div>
    </nav>

    <section class="gaIntro gaContainer" aria-labelledby="gaIntroTitle">
        <span class="gaOverline">YOUR JOURNEY, YOUR WAY</span>
        <h2 id="gaIntroTitle">Explore Jordan, <em>one journey at a time.</em></h2>
        <p>Whether you're crossing Amman, heading to another city, or arriving at the airport, Jordan offers several ways to get you where you want to go. Choose a type of transport below to find out more.</p>
    </section>

    <section class="gaTransport" id="transportOptions" aria-labelledby="gaTransportTitle">
        <div class="gaContainer">
            <div class="gaSectionHead">
                <span class="gaOverline">TRANSPORTATION IN JORDAN</span>
                <h2 id="gaTransportTitle">Find your <em>way around</em></h2>
            </div>
            <div class="gaTabScroller">
                <div class="gaTabs" role="tablist" aria-label="Types of transportation">
                    <button type="button" role="tab" id="gaTabBuses" aria-controls="gaPanelBuses" class="gaTab isActive" aria-selected="true" tabindex="0" data-ga-tab="buses">Public Transport</button>
                    <button type="button" role="tab" id="gaTabTaxis" aria-controls="gaPanelTaxis" class="gaTab" aria-selected="false" tabindex="-1" data-ga-tab="taxis">Yellow Taxis</button>
                    <button type="button" role="tab" id="gaTabApps" aria-controls="gaPanelApps" class="gaTab" aria-selected="false" tabindex="-1" data-ga-tab="apps">Ride-Hailing Apps</button>
                    <button type="button" role="tab" id="gaTabCars" aria-controls="gaPanelCars" class="gaTab" aria-selected="false" tabindex="-1" data-ga-tab="cars">Car Rentals</button>
                    <button type="button" role="tab" id="gaTabAirport" aria-controls="gaPanelAirport" class="gaTab" aria-selected="false" tabindex="-1" data-ga-tab="airport">Airport Transfers</button>
                </div>
            </div>

            <!-- 1. PUBLIC TRANSPORT: BRT / AMMAN BUS / COASTER / SHARED TAXIS -->
            <section role="tabpanel" id="gaPanelBuses" aria-labelledby="gaTabBuses" data-ga-panel="buses" class="gaPanel isActive" tabindex="0">
                <div class="gaPanelIntro"><span class="gaEyebrow">01 — PUBLIC TRANSPORT</span><h3>Travel together. <em>Discover more.</em></h3><p>From modern city buses to local minibuses and shared taxis, public transport offers an affordable way to discover daily life in Jordan.</p></div>
                <div class="gaBusHighlights">
                    <article class="gaFeatureCard gaFeatureTall">
                        <div class="gaFeaturePhoto"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/speedBus.png') }}" alt="Amman Bus Rapid Transit at a station" loading="lazy"></div>
                        <div class="gaFeatureBody"><span class="gaCardIndex">CITY TRANSPORT · AMMAN</span><h4>Amman BRT</h4><p>The Bus Rapid Transit system serves major corridors in Amman, offering organized stations and dedicated routes. Check the official bus network for lines and payment details.</p><a class="gaTextLink" href="https://www.ammanbus.jo/" target="_blank" rel="noopener noreferrer">Routes &amp; fares <span aria-hidden="true">↗</span></a></div>
                    </article>
                    <article class="gaFeatureCard gaFeatureTall">
                        <div class="gaFeaturePhoto"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/busAmman.png') }}" alt="Blue and white Amman Bus on a city street" loading="lazy"></div>
                        <div class="gaFeatureBody"><span class="gaCardIndex">CITY TRANSPORT · AMMAN</span><h4>Amman Bus</h4><p>Amman Bus links residential areas, commercial districts and local destinations. Use the official network and app to check stops, routes and electronic payment options.</p><a class="gaTextLink" href="https://www.ammanbus.jo/" target="_blank" rel="noopener noreferrer">Explore Amman Bus <span aria-hidden="true">↗</span></a></div>
                    </article>
                </div>
                <div class="gaThreeGrid gaPublicSharedGrid">
                    <article class="gaSmallCard"><div class="gaSmallImage"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/coaster.png') }}" alt="Coaster minibuses used for local and regional transport" loading="lazy"></div><div class="gaSmallContent"><span class="gaCardIndex">LOCAL &amp; REGIONAL ROUTES</span><h4>Coaster Buses</h4><p>Small buses operate on local and regional routes. Stops, departures and payment can differ by area, so confirm the route before boarding.</p></div></article>
                    <article class="gaSmallCard"><div class="gaSmallImage"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/srvice.png') }}" alt="White service taxi used for shared public transport in Jordan" loading="lazy"></div><div class="gaSmallContent"><span class="gaCardIndex">SHARED TRANSPORT</span><h4>Shared Taxis</h4><p>Shared taxis follow established routes and carry several passengers along the way. Confirm the destination and fare before boarding.</p></div></article>
                </div>
                <div class="gaInfoStrip"><span aria-hidden="true">ⓘ</span><p><strong>Before boarding:</strong> Amman Bus and BRT use electronic fare options, while many smaller buses and service taxis accept cash. Always check the latest route and fare information.</p></div>
            </section>

            <!-- 2. YELLOW TAXIS -->
            <section role="tabpanel" id="gaPanelTaxis" aria-labelledby="gaTabTaxis" data-ga-panel="taxis" class="gaPanel" tabindex="0" hidden>
                <div class="gaPanelIntro"><span class="gaEyebrow">02 — CITY TAXIS</span><h3>The familiar <em>yellow taxi.</em></h3><p>For everyday journeys in Amman and other cities, yellow taxis are a recognizable way to travel directly to your destination.</p></div>
                <div class="gaEditorial">
                    <div class="gaEditorialPhoto"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/taxi.png') }}" alt="Yellow Jordanian taxi parked on a street" loading="lazy"><span class="gaImageLabel">CITY TAXI / JORDAN</span></div>
                    <div class="gaEditorialBody"><span class="gaEyebrow">A LOCAL WAY TO TRAVEL</span><h4>Explore the city on your schedule.</h4><p>Yellow taxis are useful for short city trips, especially when you prefer a direct ride. Tell the driver your destination and check that the fare meter is being used.</p><div class="gaFactList"><div><span>01</span><p><strong>Use the meter</strong> for your city journey and confirm it is running.</p></div><div><span>02</span><p><strong>Carry small JOD notes</strong> when paying in cash.</p></div><div><span>03</span><p><strong>Save your destination</strong> on your phone or show a map pin.</p></div></div></div>
                </div>
                <div class="gaInfoStrip"><span aria-hidden="true">ⓘ</span><p>Airport taxi services operate separately from ordinary city taxis. For arrivals at Queen Alia International Airport, open the <button class="gaInlineSwitch" type="button" data-switch-tab="airport">Airport Transfers</button> tab.</p></div>
            </section>

            <!-- 3. SMART APPS -->
            <section role="tabpanel" id="gaPanelApps" aria-labelledby="gaTabApps" data-ga-panel="apps" class="gaPanel" tabindex="0" hidden>
                <div class="gaPanelIntro"><span class="gaEyebrow">03 — SMART TRANSPORT</span><h3>Book a ride <em>in a few taps.</em></h3><p>Explore ride-hailing providers in Jordan. The selection below includes companies discussed by Jordan's transport regulator; check the app for coverage, prices and current availability in your city.</p></div>
                <div class="gaAppGrid">
                    <article class="gaAppCard"><div class="gaAppLogo"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/uber.png') }}" alt="Uber logo" loading="lazy"></div><h4>Uber</h4><span>Ride-hailing app</span><a href="https://www.uber.com/jo/en/" target="_blank" rel="noopener noreferrer">Explore Uber ↗</a></article>
                    <article class="gaAppCard"><div class="gaAppLogo"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/kareem.png') }}" alt="Careem logo" loading="lazy"></div><h4>Careem</h4><span>Ride-hailing app</span><a href="https://www.careem.com/" target="_blank" rel="noopener noreferrer">Explore Careem ↗</a></article>
                    <article class="gaAppCard"><div class="gaAppLogo"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/jeny.png') }}" alt="Jeeny logo" loading="lazy"></div><h4>Jeeny</h4><span>Ride-hailing app</span><a href="https://play.google.com/store/search?q=Jeeny&amp;c=apps" target="_blank" rel="noopener noreferrer">Find app ↗</a></article>
                    <article class="gaAppCard"><div class="gaAppLogo"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/GoJo.png') }}" alt="GoJo logo" loading="lazy"></div><h4>GoJo</h4><span>Ride-hailing app</span><a href="https://play.google.com/store/search?q=GoJo&amp;c=apps" target="_blank" rel="noopener noreferrer">Find app ↗</a></article>
                    <article class="gaAppCard"><div class="gaAppLogo"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/cab.png') }}" alt="CAB ride-hailing logo" loading="lazy"></div><h4>CAB</h4><span>Ride-hailing app</span><a href="https://play.google.com/store/search?q=CAB%20Jordan&amp;c=apps" target="_blank" rel="noopener noreferrer">Find app ↗</a></article>
                    <article class="gaAppCard"><div class="gaAppLogo"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/taxiF.png') }}" alt="Taxi F logo" loading="lazy"></div><h4>Taxi F</h4><span>Ride-hailing app</span><a href="https://play.google.com/store/search?q=Taxi%20F%20Jordan&amp;c=apps" target="_blank" rel="noopener noreferrer">Find app ↗</a></article>
                    <article class="gaAppCard"><div class="gaAppLogo"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/petraRide.png') }}" alt="Petra Ride logo" loading="lazy"></div><h4>Petra Ride</h4><span>Ride-hailing app</span><a href="https://play.google.com/store/search?q=Petra%20Ride&amp;c=apps" target="_blank" rel="noopener noreferrer">Find app ↗</a></article>
                </div>
                <div class="gaInfoStrip"><span aria-hidden="true">ⓘ</span><p>Confirm the car, driver and pickup point in the app before boarding. Coverage and available vehicles vary by location and time.</p></div>
            </section>

            <!-- 4. CAR RENTALS — 25 logos from the user's rental-logo ZIP -->
            <section role="tabpanel" id="gaPanelCars" aria-labelledby="gaTabCars" data-ga-panel="cars" class="gaPanel" tabindex="0" hidden>
                <div class="gaPanelIntro">
                    <span class="gaEyebrow">04 — CAR RENTALS IN JORDAN</span>
                    <h3>Your keys to <em>discovering Jordan.</em></h3>
                    <p>Explore Jordan at your own pace, from Amman's streets to the Red Sea and Petra's spectacular landscapes. Compare rental providers and choose the pickup location that suits your journey.</p>
                </div>
                <div class="gaEditorial gaCarsEditorial">
                    <div class="gaEditorialPhoto"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/petra.png') }}" alt="Petra's dramatic sandstone landscape, a highlight of a Jordan road trip" loading="lazy"><span class="gaImageLabel">THE FREEDOM TO EXPLORE</span></div>
                    <div class="gaEditorialBody">
                        <span class="gaEyebrow">PLAN YOUR ROAD TRIP</span>
                        <h4>Take the scenic route.</h4>
                        <p>Renting a car gives you flexibility to travel between cities, visit famous landmarks and discover quieter stops along the way. Compare companies, pickup cities, vehicle options and rental conditions before you book.</p>
                        <div class="gaFactList">
                            <div><span>01</span><p><strong>Driving licence.</strong> Bring your valid licence and passport. Ask the company whether you need an International Driving Permit.</p></div>
                            <div><span>02</span><p><strong>Rental terms.</strong> Confirm the minimum age, deposit, insurance, fuel and mileage policies.</p></div>
                            <div><span>03</span><p><strong>Pickup and return.</strong> Confirm the exact branch, airport collection arrangements and any one-way fees.</p></div>
                        </div>
                    </div>
                </div>
                <div class="gaRentalDirectory" id="rentalCompanies">
                    <div class="gaRentalTop">
                        <div><span class="gaEyebrow">EXPLORE YOUR OPTIONS</span><h4>Find your <em>rental company.</em></h4><p>Browse approved companies and services from our local directory.</p></div>
                        <span class="gaRentalTotal"><strong id="gaRentalCount">{{ $companies->count() }}</strong><small>PROVIDERS</small></span>
                    </div>
                    <div class="gaRentalControls" role="search" aria-label="Filter rental companies">
                        <div class="gaRentalControl"><label for="gaRentalSearch">SEARCH BY COMPANY</label><input id="gaRentalSearch" type="search" placeholder="e.g. SIXT, Avis, Layth" autocomplete="off"></div>
                        <div class="gaRentalControl"><label for="gaRentalCity">PICKUP AREA</label><select id="gaRentalCity"><option value="all">All locations</option><option value="amman">Amman</option><option value="aqaba">Aqaba</option><option value="maan">Ma'an / Petra</option><option value="irbid">Irbid</option></select></div>
                    </div>
                    <div class="gaRentalGrid" id="gaRentalGrid" aria-live="polite"></div>
                    <p class="gaRentalEmpty" id="gaRentalEmpty" hidden>No providers match your search. Try another company or area.</p>
                    <div class="gaRentalNote"><span aria-hidden="true">ⓘ</span><p>City labels reflect the supplied directory and locations identified on provider websites; confirm your exact pickup branch when booking. WePetra primarily offers private-driver transfers rather than self-drive rental. Some local providers may not have a verifiable official website.</p></div>
                </div>
            </section>

            <!-- 5. AIRPORT TRANSFERS -->
            <section role="tabpanel" id="gaPanelAirport" aria-labelledby="gaTabAirport" data-ga-panel="airport" class="gaPanel" tabindex="0" hidden>
                <div class="gaPanelIntro"><span class="gaEyebrow">05 — ARRIVING IN JORDAN</span><h3>From the airport <em>to your adventure.</em></h3><p>Make your arrival smoother by choosing an official taxi, an airport bus or another authorized service. Options depend on your arrival airport.</p></div>
                <div class="gaEditorial gaAirportEditorial"><div class="gaEditorialPhoto"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingAround/airportTaxi.png') }}" alt="Official airport taxis lined up in Jordan" loading="lazy"><span class="gaImageLabel">AIRPORT TAXI / AMM</span></div><div class="gaEditorialBody"><span class="gaEyebrow">QUEEN ALIA INTERNATIONAL AIRPORT</span><h4>Your first ride in Jordan.</h4><p>Queen Alia International Airport has a dedicated official airport taxi service, as well as airport bus connections to Amman. Check the relevant service for current pickup locations and fares.</p><div class="gaAirportActions"><a href="https://qataxi.com/" target="_blank" rel="noopener noreferrer" class="gaButtonLink">Official airport taxi <span aria-hidden="true">↗</span></a><a href="https://www.qaiairport.com/en/to-and-from/" target="_blank" rel="noopener noreferrer" class="gaSecondaryLink">Airport transport guide ↗</a></div></div></div>
                <div class="gaThreeGrid gaAirportCards"><article class="gaTextCard"><span class="gaCardIndex">AMM · AMMAN</span><h4>Queen Alia Airport Taxi</h4><p>A dedicated, licensed service at the airport. Check official pickup points, payment and approved fares.</p><a href="https://qataxi.com/" target="_blank" rel="noopener noreferrer" class="gaTextLink">Taxi service <span aria-hidden="true">↗</span></a></article><article class="gaTextCard"><span class="gaCardIndex">AMM · AMMAN</span><h4>Airport Express Bus</h4><p>The airport lists bus transport to and from Amman. Review the latest stops and timetable before travel.</p><a href="https://www.qaiairport.com/en/to-and-from/" target="_blank" rel="noopener noreferrer" class="gaTextLink">Bus information <span aria-hidden="true">↗</span></a></article><article class="gaTextCard"><span class="gaCardIndex">AQJ · AQABA / ADJ · AMMAN</span><h4>Other Jordan Airports</h4><p>For Aqaba or Amman City Airport, consult each airport's guidance for local taxi and transport arrangements.</p><div class="gaCardLinks"><a href="https://www.aac.jo/" target="_blank" rel="noopener noreferrer">Aqaba ↗</a><a href="https://ammancityairport.jo/en/before-you-fly/getting-here" target="_blank" rel="noopener noreferrer">Amman City ↗</a></div></article></div>
            </section>
        </div>
    </section>

    <section class="gaTips" aria-labelledby="gaTipsTitle" id="travelTips">
        <div class="gaContainer">
            <div class="gaTipsHeading"><span class="gaOverline">GOOD TO KNOW</span><h2 id="gaTipsTitle">A few tips for <em>the road.</em></h2><p>Small details that make exploring Jordan simpler and more comfortable.</p></div>
            <div class="gaTipsGrid"><article class="gaTip"><span>01</span><h3>Keep some cash</h3><p>Small Jordanian dinar notes are useful for local shared transport and some taxis.</p></article><article class="gaTip"><span>02</span><h3>Check your route</h3><p>Before heading out, confirm bus stops, departure times and your final destination.</p></article><article class="gaTip"><span>03</span><h3>Know the fare</h3><p>Use the city taxi meter, approved airport taxi rates or the fare shown in your app.</p></article><article class="gaTip"><span>04</span><h3>Travel comfortably</h3><p>Allow extra time during busy hours and plan remote journeys before setting out.</p></article></div>
        </div>
    </section>
    <section class="gaBottomPhoto" aria-label="Discover Jordan"><div class="gaBottomOverlay"><span>EVERY ROAD HAS A STORY</span><p>The journey is part of the experience.</p></div></section>
</main>
@endsection
