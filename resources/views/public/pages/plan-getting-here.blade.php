@extends('public.layout')
@section('title', __('Getting Here').' | '.__('Visit Jordan'))
@section('page_head')
<link href="{{ asset('visit-jordan/pages/plan/planCss/gettingHere.css') }}?v=7" rel="stylesheet"/>
<script defer src="{{ asset('visit-jordan/pages/plan/planJs/gettingHere.js') }}?v=26a8b"></script>
<style>
#flightSearchForm:not(:has(~ #flightResults:not([hidden]))) .flightFilterPanel { display:none !important; }
#flightDialog .flightDialogHead { position:sticky; top:0; z-index:2; background:white; display:flex; align-items:flex-start; justify-content:space-between; padding:20px 24px; }
#flightDialog #flightClose { flex:0 0 32px; width:32px; height:32px; min-width:0; min-height:0; padding:0; border:1px solid #e5e2de; border-radius:8px; background:white; color:#9b1b30; font:400 24px/1 Arial,sans-serif; display:grid; place-items:center; }
#flightDialog #flightClose:hover { background:#f5e8eb; }
#flightDialog {width:min(760px,calc(100% - 32px));max-height:88dvh;padding:0;border:0;border-radius:16px;}
#flightDialog .flightDialogHead {padding:14px 22px;align-items:center;}
#flightDialog .flightDialogHead h2 {margin:4px 0;font-size:24px;}
#flightDialog .flightDialogBody {padding:20px 24px;}
#flightDialogDetails {line-height:1.65;overflow-wrap:anywhere;}
#flightDialogDetails p {margin:6px 0;}
#flightDialogDetails h3 {margin:0 0 14px;}
#flightDialogDetails [dir="ltr"] {unicode-bidi:isolate;}
#flightCheckoutForm {margin-top:18px;padding-top:16px;}
#flightCheckoutForm h3 {margin:0 0 8px;}
#flightDialog .fdHeader {display:flex;justify-content:space-between;align-items:center;gap:16px;padding:16px;border:1px solid #e5dfd8;border-radius:12px;margin-bottom:16px;flex-wrap:wrap;}
#flightDialog .fdHeader .flightCarrier img {width:42px;height:42px;object-fit:contain;}
#flightDialog .fdHeader .flightCost {display:grid;gap:4px;color:#981b32;}
#flightDialog .fdSection {border:1px solid #e5dfd8;border-radius:12px;padding:16px;margin-bottom:16px;}
#flightDialog h4 {margin:0 0 12px;color:#71172a;font-size:17px;}
#flightDialog .fdRoute {display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.3fr) minmax(0,1fr);gap:8px;align-items:center;text-align:center;}
#flightDialog .fdAirport {display:grid;gap:3px;}
#flightDialog .fdAirport strong {font-size:clamp(19px,3vw,29px);line-height:1.2;}
#flightDialog .fdAirport small,#flightDialog .fdMiddle {color:#615b56;font-size:12px;}
#flightDialog .fdMiddle {text-align:center;}
#flightDialog .fdLine {color:#981b32;display:flex;align-items:center;gap:5px;direction:ltr;}
#flightDialog .fdLine:before,#flightDialog .fdLine:after {content:'';height:1px;background:#bda8a9;flex:1;}
#flightDialog .fdLeg {background:#f8f5ef;border-radius:8px;padding:12px;border-inline-start:3px solid #981b32;}
#flightDialog .fdLeg .fdRoute {margin:12px 0;}
#flightDialog .fdWait {padding:10px 12px;background:#fff;border:1px dashed #c9b7b7;border-radius:8px;color:#71172a;font-size:13px;}
#flightDialog .fdBags {display:flex;flex-wrap:wrap;gap:6px 12px;font-size:13px;border-top:1px solid #e5dfd8;padding-top:8px;}
#flightDialog #flightLoginNotice:not([hidden]) {position:sticky;bottom:0;background:#fff;padding:12px 0;border-top:1px solid #e5dfd8;}
#flightDialog #flightLoginNotice a {display:block;text-align:center;background:#981b32;color:white!important;border-radius:8px;padding:12px;}
@media(max-width:480px){#flightDialog .flightDialogBody{padding:12px;}#flightDialog .fdSection{padding:10px;}#flightDialog .fdLeg{padding:8px;}}

#flightWorldField {position:relative;min-width:0;}
#flightAirportOptions {position:absolute;inset-inline:0;top:100%;margin-top:6px;z-index:30;background:#fff;border:1px solid #e5dfd8;border-radius:12px;box-shadow:0 12px 30px #32121b22;max-height:280px;overflow:auto;padding:6px;}
#flightAirportOptions[hidden] {display:none!important;}
#flightAirportOptions button {display:flex;align-items:center;gap:12px;width:100%;padding:10px 12px;border:0;border-radius:7px;background:white;color:#272321;text-align:start;font:inherit;cursor:pointer;}
#flightAirportOptions button:hover,#flightAirportOptions button:focus-visible {background:#f8f1ed;outline:2px solid #981b32;outline-offset:-2px;}
#flightAirportOptions b {color:#981b32;background:#f8f1ed;border-radius:6px;padding:6px 9px;min-width:54px;text-align:center;}
#flightSearchForm {overflow:visible;}
#flightSearchForm .flightField input,#flightSearchForm .flightField select {border-radius:9px;}
#flightSearchForm .flightField input:focus,#flightSearchForm .flightField select:focus {outline:2px solid #981b32;outline-offset:2px;}
#flightSearchForm #flightSubmit {border-radius:9px;}
</style>
@endsection
@section('content')
@php
    $flightTranslations = collect(['Departure', 'Arrival', 'Flight itinerary', 'Connection at :airport', 'Checked baggage', 'Carry-on baggage', 'Other baggage', 'Ticket conditions', 'Some flight providers are temporarily unavailable.', ':count stop(s)', ':hours h :minutes m', 'Adult :count', 'All airlines', 'All currencies', 'Allowed (fees may apply)', 'Baggage (first passenger):', 'Changes:', 'Checking latest offer…', 'Duration unavailable', 'Enter a valid price range: minimum must not exceed maximum.', 'FROM', 'First name', 'Last name', 'Next ›', 'No matching flight offers. Try adjusting your filters.', 'No prices available.', 'Nonstop', 'Not allowed', 'Not specified', 'Offer expires:', 'Opening secure Stripe test checkout…', 'Outbound', 'Refunds:', 'Reset filters', 'Return', 'Search flights', 'Searching for flight offers. This may take a moment.', 'Searching…', 'Select one currency to filter by price.', 'Showing :start–:end of :total offers', 'TO', 'This offer expired. Search again.', 'Total fare for all travelers.', 'Total for :count adult(s)', 'Unable to load flights. Try again.', 'View flight details', 'Your session has expired. Refresh this page and search again.', '‹ Previous'])->mapWithKeys(fn ($key) => [$key => __($key)]);
@endphp
<script type="application/json" id="flightTranslations">@json($flightTranslations)</script>
<div class="flightHero"><div aria-label="{{ __('Queen Alia International Airport') }}" class="flightHeroBackdrop" role="img"></div><div class="flightHeroShade"></div></div>
<main id="pageContent">
<section class="pageIntro pageContainer" id="introduction">
    <h1>{{ __('Getting to Jordan') }}</h1>
    <p>{{ __('Getting to Jordan is easy, whether you are arriving in Amman or heading straight to Aqaba. Explore your flight options and discover the airports that connect visitors to the heart of the Kingdom.') }}</p>
</section>
<section class="royalSection" id="featuredAirline" aria-labelledby="royalTitle">
    <div class="pageContainer royalLayout">
        <div class="royalCopy">
            <h2 id="royalTitle">{{ __('Fly with') }} <em>{{ __('Royal Jordanian') }}</em></h2>
            <p>{{ __('Discover Jordan\'s national airline and its international network. Explore available destinations and book directly through Royal Jordanian\'s official website.') }}</p>
            <div class="royalLinks"><a class="solidLightLink" href="https://www.rj.com/" target="_blank" rel="noopener noreferrer">{{ __('Book on Royal Jordanian') }} <span>↗</span></a></div>
        </div>
        <div class="royalVisual"><img decoding="async" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingHere/royalAirline.png') }}" alt="{{ __('Royal Jordanian aircraft and cabin crew at an airport') }}" loading="lazy"></div>
    </div>
</section>
<section aria-labelledby="searchTitle" class="bookingSection" id="flightSearch">
    <div class="pageContainer">
        <div class="flightHeading"><div><h2 id="searchTitle">{{ __('Find your flight') }}</h2><p>{{ __('Compare flight offers, airlines and fares.') }}</p></div></div>
        <form class="flightSearchForm" id="flightSearchForm" data-search-url="/api/flights/search" data-offer-url="/api/flights/offers" data-checkout-url="/flights/checkout">
            <div class="flightTabs">
                <label class="flightTab"><input type="radio" name="trip_type" value="one_way" checked><span>{{ __('One way') }}</span></label>
                <label class="flightTab"><input type="radio" name="trip_type" value="round_trip"><span>{{ __('Round trip') }}</span></label>
            </div>
            <div class="flightFields">
                <input type="hidden" name="direction" value="inbound">
                <div class="flightRouteFields" id="flightRouteFields">
                    <div class="flightField" id="flightWorldField"><label for="flightWorld" id="flightWorldLabel">{{ __('FROM') }}</label><input id="flightWorld" name="world" aria-controls="flightAirportOptions" aria-expanded="false" placeholder="{{ __('Airport code (e.g. LHR)') }}" maxlength="3" pattern="[A-Za-z]{3}" autocomplete="off" required><datalist id="flightOrigins"><option value="LHR">{{ __('London Heathrow') }}</option><option value="DXB">{{ __('Dubai') }}</option><option value="DOH">{{ __('Doha') }}</option><option value="CAI">{{ __('Cairo') }}</option><option value="IST">{{ __('Istanbul') }}</option><option value="JED">{{ __('Jeddah') }}</option><option value="FRA">{{ __('Frankfurt') }}</option><option value="CDG">{{ __('Paris') }}</option><option value="JFK">{{ __('New York') }}</option></datalist><div id="flightAirportOptions" class="flightAirportOptions" hidden></div></div>
                    <button type="button" id="flightSwap" class="flightSwap" aria-label="{{ __('Swap origin and destination') }}" title="{{ __('Swap origin and destination') }}">⇄</button>
                    <div class="flightField" id="flightJordanField"><label for="flightJordan" id="flightJordanLabel">{{ __('TO') }}</label><select id="flightJordan" name="jordan"><option value="AMM">{{ __('Amman — Queen Alia (AMM)') }}</option><option value="ADJ">{{ __('Amman — Marka (ADJ)') }}</option><option value="AQJ">{{ __('Aqaba — King Hussein (AQJ)') }}</option></select></div>
                </div>
                <div class="flightField"><label for="flightDeparture">{{ __('DEPARTURE') }}</label><input id="flightDeparture" name="departure_date" type="date" required min="{{ today()->toDateString() }}"></div>
                <div class="flightField" id="flightReturnField" hidden><label for="flightReturn">{{ __('RETURN') }}</label><input id="flightReturn" name="return_date" type="date" disabled></div>
                <div class="flightField"><label for="flightAdults">{{ __('Passengers') }}</label><select id="flightAdults" name="adults">@for($i = 1; $i <= 9; $i++)<option value="{{ $i }}">{{ $i }}</option>@endfor</select></div>
                <div class="flightField"><label for="flightCabin">{{ __('CABIN CLASS') }}</label><select id="flightCabin" name="cabin_class"><option value="economy">{{ __('Economy') }}</option><option value="premium_economy">{{ __('Premium economy') }}</option><option value="business">{{ __('Business') }}</option><option value="first">{{ __('First') }}</option></select></div>
            </div>
            <div class="flightFilterPanel" hidden inert style="display:none!important" aria-labelledby="flightFilterTitle">
                <div class="flightFilterHeader">
                    <div><h3 id="flightFilterTitle">{{ __('Filter your flights') }}</h3><p>{{ __('Find the right flight for your budget and schedule.') }}</p></div>
                    <button type="button" id="flightResetFilters" class="flightResetFilters">{{ __('Reset filters ↺') }}</button>
                </div>
                <div class="flightFilterGrid">
                    <div class="flightFilterField"><label for="flightAirline">{{ __('Airline') }}</label><select id="flightAirline"><option value="">{{ __('All airlines') }}</option></select></div>
                    <div class="flightFilterField"><label for="flightStops">{{ __('Maximum stops per direction') }}</label><select id="flightStops"><option value="">{{ __('Any number') }}</option><option value="0">{{ __('Nonstop only') }}</option><option value="1">{{ __('Up to 1 stop') }}</option><option value="2">{{ __('Up to 2 stops') }}</option></select></div>
                    <div class="flightFilterField"><label for="flightMaxDuration">{{ __('Maximum total flight duration') }}</label><select id="flightMaxDuration"><option value="">{{ __('Any duration') }}</option><option value="3">{{ __('3 hours') }}</option><option value="6">{{ __('6 hours') }}</option><option value="12">{{ __('12 hours') }}</option><option value="18">{{ __('18 hours') }}</option><option value="24">{{ __('24 hours') }}</option><option value="36">{{ __('36 hours') }}</option><option value="48">{{ __('48 hours') }}</option></select></div>
                    <div class="flightFilterField"><label for="flightDepartureTime">{{ __('First departure (local time)') }}</label><select id="flightDepartureTime"><option value="">{{ __('Any time') }}</option><option value="early">00:00 – 05:59</option><option value="morning">06:00 – 11:59</option><option value="afternoon">12:00 – 17:59</option><option value="evening">18:00 – 23:59</option></select></div>
                    <div class="flightFilterField"><label for="flightRefund">{{ __('Refund eligibility') }}</label><select id="flightRefund"><option value="">{{ __('All fares') }}</option><option value="yes">{{ __('Refunds allowed') }}</option><option value="no">{{ __('Non-refundable') }}</option></select></div>
                    <div class="flightFilterField" id="flightCurrencyField" hidden><label for="flightCurrency">{{ __('Price currency') }}</label><select id="flightCurrency"><option value="">{{ __('All currencies') }}</option></select></div>
                    <div class="flightFilterField flightBudgetField">
                        <label for="flightMinPrice">{{ __('Total price range') }} <span id="flightPriceCurrency"></span></label>
                        <div class="flightBudgetInputs"><input type="number" id="flightMinPrice" min="0" step="any" placeholder="{{ __('Min') }}" aria-label="{{ __('Minimum total price') }}"><span>–</span><input type="number" id="flightMaxPrice" min="0" step="any" placeholder="{{ __('Max') }}" aria-label="{{ __('Maximum total price') }}"></div>
                        <small id="flightBudgetHint">{{ __('Total fare for all travelers.') }}</small>
                    </div>
                </div>
            </div>
            <div class="cleanBookingBottom"><span aria-hidden="true"></span><button class="darkButton" id="flightSubmit" type="submit">{{ __('Search flights') }}</button></div>
        </form>
        <p><a class="vj-navigation-link" href="{{ route('local-flights.mine') }}">{{ __('My local flight bookings') }}</a></p>
        <p class="formFeedback" id="flightStatus" role="status" aria-live="polite" hidden></p>
        <section id="flightResults" aria-label="{{ __('Flight results') }}" hidden>
            <div class="resultsToolbar"><p><strong id="flightCount">0</strong> {{ __('of') }} <strong id="flightTotalCount">0</strong> {{ __('offers') }}</p><div class="sortBox"><label for="flightSort">{{ __('Sort by') }}</label><select id="flightSort"><option value="price">{{ __('Lowest price') }}</option><option value="price_desc">{{ __('Highest price') }}</option><option value="duration">{{ __('Shortest duration') }}</option><option value="departure">{{ __('Earliest departure') }}</option><option value="departure_desc">{{ __('Latest departure') }}</option></select></div></div>
            <div id="flightCards" class="flightCards"></div>
            <nav id="flightPagination" class="flightPagination" aria-label="{{ __('Flight results pagination') }}" hidden>
                <p id="flightPageSummary" role="status" aria-live="polite"></p>
                <div id="flightPageButtons" class="flightPageButtons"></div>
            </nav>
        </section>
    </div>
</section>
<section aria-labelledby="airportsTitle" class="airportsSection" id="jordanAirports">
<div class="pageContainer">

<div class="sectionHeading"><div><h2 id="airportsTitle">{{ __('Jordan\'s Airports') }}</h2><p>{{ __('Three airports connecting Jordan with the region and the world.') }}</p></div></div>
<div class="airportList">
<article class="airportRow" id="queenAliaAirport">
<div class="airportCopy"><h3>{{ __('Queen Alia International Airport') }}</h3><p>{{ __('Located south of Amman, Queen Alia International Airport is Jordan’s main international airport. It welcomes travellers from around the world and provides convenient access to the capital and central Jordan.') }}</p></div>
<div class="airportImageBox"><img decoding="async" alt="{{ __('Queen Alia International Airport exterior') }}" class="airportImage" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingHere/aliaairport2.png') }}"/></div>
</article>
<article class="airportRow reverseAirport" id="ammanCivilAirport">
<div class="airportCopy"><h3>{{ __('Amman Civil Airport (Marka)') }}</h3><p>{{ __('Marka Airport is located in eastern Amman. It serves general aviation and specialised operations. Passenger services may vary, so travellers should check flight availability in advance.') }}</p></div>
<div class="airportImageBox"><img decoding="async" alt="{{ __('Amman Civil Airport in Marka') }}" class="airportImage" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingHere/markaairport.png') }}"/></div>
</article>
<article class="airportRow" id="kingHusseinAirport">
<div class="airportCopy"><h3>{{ __('King Hussein International Airport') }}</h3><p>{{ __('King Hussein International Airport serves the southern city of Aqaba. It is a convenient starting point for exploring the Red Sea, Wadi Rum and Petra.') }}</p></div>
<div class="airportImageBox"><img decoding="async" alt="{{ __('King Hussein International Airport in Aqaba') }}" class="airportImage" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/plan/planImage/gettingHere/hussienairport.png') }}"/></div>
</article>
</div>
</div>
</section></main>

<dialog id="flightDialog" class="flightDialog" aria-labelledby="flightDialogTitle">
    <div class="flightDialogHead"><div><span class="flightSmallLabel">{{ __('TEST BOOKING') }}</span><h2 id="flightDialogTitle">{{ __('Flight details') }}</h2></div><button type="button" id="flightClose" class="flightClose" aria-label="{{ __('Close flight details') }}"><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;flex-shrink:0;pointer-events:none"><path d="M6 6l12 12M18 6L6 18"/></svg></button></div>
    <div class="flightDialogBody">
        <div id="flightDialogDetails"></div>
        <p id="flightDialogStatus" class="formFeedback" role="status" hidden></p>
        @if(auth()->user()?->is_active && !auth()->user()->isAdmin() && auth()->user()->isFullyVerified())
        <form id="flightLocalCheckoutForm" method="POST" hidden>
            @csrf
            <input type="hidden" name="checkout_key">
            <input type="hidden" name="price">
            <input type="hidden" name="party_size">
            <p><label><input type="checkbox" name="accept" value="1" required> {{ __('Test booking only; no ticket issued.') }}</label></p>
            <button type="submit" class="darkButton">{{ __('Book & pay (test)') }}</button>
        </form>
        <form id="flightCheckoutForm" hidden>
            <h3>{{ __('Passenger information') }}</h3>
            <p>{{ __('Use fictional passenger names for this demonstration. No passport or card information is collected here.') }}</p>
            <div id="flightPassengers"></div>
            <button type="submit" class="darkButton" id="flightPay">{{ __('Confirm booking & pay with Stripe') }}</button>
            <p class="flightSmallLabel">{{ __('Stripe test payment confirms a simulated Visit Jordan booking, not an airline ticket.') }}</p>
        </form>
        @elseif(!auth()->check())
        <div id="flightLoginNotice" hidden><p>{{ __('Sign in to your verified traveler account to continue.') }}</p><a class="solidLightLink" href="{{ route('login') }}">{{ __('Sign in') }}</a></div>
        @else
        <div id="flightLoginNotice" hidden><p>{{ __('A verified, active traveler account is required to book.') }}</p></div>
        @endif
    </div>
</dialog>

@endsection
