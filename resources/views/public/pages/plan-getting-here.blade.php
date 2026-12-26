@extends('public.layout')
@section('title', 'Getting Here | Visit Jordan')
@section('page_head')
<link href="{{ asset('visit-jordan/pages/plan/planCss/gettingHere.css') }}?v=6" rel="stylesheet"/>
<script defer src="{{ asset('visit-jordan/pages/plan/planJs/gettingHere.js') }}?v=6"></script>
@endsection
@section('content')
<div class="flightHero"><div aria-label="Queen Alia International Airport" class="flightHeroBackdrop" role="img"></div><div class="flightHeroShade"></div></div>
<main id="pageContent">
<section class="pageIntro pageContainer" id="introduction">
    <h1>{{ __('Getting to Jordan') }}</h1>
    <p>Getting to Jordan is easy, whether you are arriving in Amman or heading straight to Aqaba. Explore your flight options and discover the airports that connect visitors to the heart of the Kingdom.</p>
</section>
<p class="pageContainer"><a href="{{ route('local-flights.index') }}">Browse local partner flight offers (test bookings) →</a></p>
<section class="royalSection" id="featuredAirline" aria-labelledby="royalTitle">
    <div class="pageContainer royalLayout">
        <div class="royalCopy">
            <h2 id="royalTitle">Fly with <em>Royal Jordanian</em></h2>
            <p>Discover Jordan's national airline and its international network. Explore available destinations and book directly through Royal Jordanian's official website.</p>
            <div class="royalLinks"><a class="solidLightLink" href="https://www.rj.com/" target="_blank" rel="noopener noreferrer">Book on Royal Jordanian <span>↗</span></a></div>
        </div>
        <div class="royalVisual"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingHere/royalAirline.png') }}" alt="Royal Jordanian aircraft and cabin crew at an airport" loading="lazy"></div>
    </div>
</section>
<section aria-labelledby="searchTitle" class="bookingSection" id="flightSearch">
    <div class="pageContainer">
        <div class="flightHeading"><div><h2 id="searchTitle">{{ __('Find your flight') }}</h2><p>Compare flight offers, airlines and fares.</p></div><span class="flightTestLabel">TEST MODE</span></div>
        <form class="flightSearchForm" id="flightSearchForm" data-search-url="/api/flights/search" data-offer-url="/api/flights/offers" data-checkout-url="/flights/checkout">
            <div class="flightTabs">
                <label class="flightTab"><input type="radio" name="trip_type" value="one_way" checked><span>{{ __('One way') }}</span></label>
                <label class="flightTab"><input type="radio" name="trip_type" value="round_trip"><span>{{ __('Round trip') }}</span></label>
            </div>
            <div class="flightFields">
                <input type="hidden" name="direction" value="inbound">
                <div class="flightRouteFields" id="flightRouteFields">
                    <div class="flightField" id="flightWorldField"><label for="flightWorld" id="flightWorldLabel">{{ __('FROM') }}</label><input id="flightWorld" name="world" list="flightOrigins" placeholder="Airport code (e.g. LHR)" maxlength="3" pattern="[A-Za-z]{3}" autocomplete="off" required><datalist id="flightOrigins"><option value="LHR">London Heathrow</option><option value="DXB">Dubai</option><option value="DOH">Doha</option><option value="CAI">Cairo</option><option value="IST">Istanbul</option><option value="JED">Jeddah</option><option value="FRA">Frankfurt</option><option value="CDG">Paris</option><option value="JFK">New York</option></datalist></div>
                    <button type="button" id="flightSwap" class="flightSwap" aria-label="Swap origin and destination" title="Swap origin and destination">⇄</button>
                    <div class="flightField" id="flightJordanField"><label for="flightJordan" id="flightJordanLabel">{{ __('TO') }}</label><select id="flightJordan" name="jordan"><option value="AMM">Amman — Queen Alia (AMM)</option><option value="ADJ">Amman — Marka (ADJ)</option><option value="AQJ">Aqaba — King Hussein (AQJ)</option></select></div>
                </div>
                <div class="flightField"><label for="flightDeparture">{{ __('DEPARTURE') }}</label><input id="flightDeparture" name="departure_date" type="date" required min="{{ today()->toDateString() }}"></div>
                <div class="flightField" id="flightReturnField" hidden><label for="flightReturn">{{ __('RETURN') }}</label><input id="flightReturn" name="return_date" type="date" disabled></div>
                <div class="flightField"><label for="flightAdults">{{ __('ADULTS') }}</label><select id="flightAdults" name="adults">@for($i = 1; $i <= 9; $i++)<option value="{{ $i }}">{{ $i }}</option>@endfor</select></div>
                <div class="flightField"><label for="flightCabin">{{ __('CABIN CLASS') }}</label><select id="flightCabin" name="cabin_class"><option value="economy">{{ __('Economy') }}</option><option value="premium_economy">{{ __('Premium economy') }}</option><option value="business">{{ __('Business') }}</option><option value="first">{{ __('First') }}</option></select></div>
            </div>
            <div class="cleanBookingBottom"><p>Test bookings and payments only. Marka flights depend on provider availability.</p><button class="darkButton" id="flightSubmit" type="submit">{{ __('Search flights') }}</button></div>
        </form>
        <p class="formFeedback" id="flightStatus" role="status" aria-live="polite" hidden></p>
        <section id="flightResults" aria-label="Flight results" hidden>
            <div class="flightFilterPanel" aria-labelledby="flightFilterTitle">
                <div class="flightFilterHeader">
                    <div><h3 id="flightFilterTitle">Filter your flights</h3><p>Find the right flight for your budget and schedule.</p></div>
                    <button type="button" id="flightResetFilters" class="flightResetFilters">Reset filters ↺</button>
                </div>
                <div class="flightFilterGrid">
                    <div class="flightFilterField"><label for="flightAirline">Airline</label><select id="flightAirline"><option value="">All airlines</option></select></div>
                    <div class="flightFilterField"><label for="flightStops">Maximum stops per direction</label><select id="flightStops"><option value="">Any number</option><option value="0">Nonstop only</option><option value="1">Up to 1 stop</option><option value="2">Up to 2 stops</option></select></div>
                    <div class="flightFilterField"><label for="flightMaxDuration">Maximum total flight duration</label><select id="flightMaxDuration"><option value="">Any duration</option><option value="3">3 hours</option><option value="6">6 hours</option><option value="12">12 hours</option><option value="18">18 hours</option><option value="24">24 hours</option><option value="36">36 hours</option><option value="48">48 hours</option></select></div>
                    <div class="flightFilterField"><label for="flightDepartureTime">First departure (local time)</label><select id="flightDepartureTime"><option value="">Any time</option><option value="early">00:00 – 05:59</option><option value="morning">06:00 – 11:59</option><option value="afternoon">12:00 – 17:59</option><option value="evening">18:00 – 23:59</option></select></div>
                    <div class="flightFilterField"><label for="flightRefund">Refund eligibility</label><select id="flightRefund"><option value="">All fares</option><option value="yes">Refunds allowed</option><option value="no">Non-refundable</option></select></div>
                    <div class="flightFilterField" id="flightCurrencyField" hidden><label for="flightCurrency">Price currency</label><select id="flightCurrency"><option value="">{{ __('All currencies') }}</option></select></div>
                    <div class="flightFilterField flightBudgetField">
                        <label for="flightMinPrice">Total price range <span id="flightPriceCurrency"></span></label>
                        <div class="flightBudgetInputs"><input type="number" id="flightMinPrice" min="0" step="any" placeholder="Min" aria-label="Minimum total price"><span>–</span><input type="number" id="flightMaxPrice" min="0" step="any" placeholder="Max" aria-label="Maximum total price"></div>
                        <small id="flightBudgetHint">Total fare for all travelers.</small>
                    </div>
                </div>
            </div>
            <div class="resultsToolbar"><p><strong id="flightCount">0</strong> of <strong id="flightTotalCount">0</strong> offers</p><div class="sortBox"><label for="flightSort">Sort by</label><select id="flightSort"><option value="price">Lowest price</option><option value="price_desc">Highest price</option><option value="duration">Shortest duration</option><option value="departure">Earliest departure</option><option value="departure_desc">Latest departure</option></select></div></div>
            <div id="flightCards" class="flightCards"></div>
            <nav id="flightPagination" class="flightPagination" aria-label="Flight results pagination" hidden>
                <p id="flightPageSummary" role="status" aria-live="polite"></p>
                <div id="flightPageButtons" class="flightPageButtons"></div>
            </nav>
        </section>
    </div>
</section>
<section aria-labelledby="airportsTitle" class="airportsSection" id="jordanAirports">
<div class="pageContainer">

<div class="sectionHeading"><div><h2 id="airportsTitle">Jordan's Airports</h2><p>Three airports connecting Jordan with the region and the world.</p></div></div>
<div class="airportList">
<article class="airportRow" id="queenAliaAirport">
<div class="airportCopy"><h3>Queen Alia International Airport</h3><p>Located south of Amman, Queen Alia International Airport is Jordan’s main international airport. It welcomes travellers from around the world and provides convenient access to the capital and central Jordan.</p></div>
<div class="airportImageBox"><img decoding="async" alt="Queen Alia International Airport exterior" class="airportImage" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingHere/aliaairport2.png') }}"/></div>
</article>
<article class="airportRow reverseAirport" id="ammanCivilAirport">
<div class="airportCopy"><h3>Amman Civil Airport (Marka)</h3><p>Marka Airport is located in eastern Amman. It serves general aviation and specialised operations. Passenger services may vary, so travellers should check flight availability in advance.</p></div>
<div class="airportImageBox"><img decoding="async" alt="Amman Civil Airport in Marka" class="airportImage" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingHere/markaairport.png') }}"/></div>
</article>
<article class="airportRow" id="kingHusseinAirport">
<div class="airportCopy"><h3>King Hussein International Airport</h3><p>King Hussein International Airport serves the southern city of Aqaba. It is a convenient starting point for exploring the Red Sea, Wadi Rum and Petra.</p></div>
<div class="airportImageBox"><img decoding="async" alt="King Hussein International Airport in Aqaba" class="airportImage" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingHere/hussienairport.png') }}"/></div>
</article>
</div>
</div>
</section></main>

<dialog id="flightDialog" class="flightDialog" aria-labelledby="flightDialogTitle">
    <div class="flightDialogHead"><div><span class="flightSmallLabel">TEST BOOKING</span><h2 id="flightDialogTitle">Flight details</h2></div><button type="button" id="flightClose" class="flightClose" aria-label="Close flight details">×</button></div>
    <div class="flightDialogBody">
        <div id="flightDialogDetails"></div>
        <p id="flightDialogStatus" class="formFeedback" role="status" hidden></p>
        @if(auth()->user()?->is_active && !auth()->user()->isAdmin() && auth()->user()->isFullyVerified())
        <form id="flightCheckoutForm" hidden>
            <h3>Passenger information</h3>
            <p>Use fictional passenger names for this demonstration. No passport or card information is collected here.</p>
            <div id="flightPassengers"></div>
            <button type="submit" class="darkButton" id="flightPay">Confirm booking &amp; pay with Stripe</button>
            <p class="flightSmallLabel">Stripe test payment confirms a simulated Visit Jordan booking, not an airline ticket.</p>
        </form>
        @elseif(!auth()->check())
        <div id="flightLoginNotice" hidden><p>Sign in to your verified traveler account to continue.</p><a class="solidLightLink" href="{{ route('login') }}">Sign in</a></div>
        @else
        <div id="flightLoginNotice" hidden><p>A verified, active traveler account is required to book.</p></div>
        @endif
    </div>
</dialog>

@endsection
