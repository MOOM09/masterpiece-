@extends('public.layout')
@section('title', 'Getting Here | Visit Jordan')
@section('page_head')
<link href="{{ asset('visit-jordan/pages/plan/planCss/gettingHere.css') }}?v=2" rel="stylesheet"/>
<script defer src="{{ asset('visit-jordan/pages/plan/planJs/gettingHere.js') }}?v=2"></script>
@endsection
@section('content')
<div class="flightHero"><div aria-label="Queen Alia International Airport" class="flightHeroBackdrop" role="img"></div><div class="flightHeroShade"></div></div>
<main id="pageContent">
<section class="pageIntro pageContainer" id="introduction">
    <h1>Getting to Jordan</h1>
    <p>Your journey starts here. Compare flights to Amman or Aqaba and explore your travel options in one place.</p>
</section>
<section aria-labelledby="searchTitle" class="bookingSection" id="flightSearch">
    <div class="pageContainer">
        <div class="flightHeading"><div><h2 id="searchTitle">Find your flight to Jordan</h2><p>Compare flight offers, airlines and fares.</p></div><span class="flightTestLabel">TEST MODE</span></div>
        <form class="flightSearchForm" id="flightSearchForm" data-search-url="{{ url('/api/flights/search') }}" data-offer-url="{{ url('/api/flights/offers') }}">
            <div class="flightTabs">
                <label class="flightTab"><input type="radio" name="trip_type" value="one_way" checked><span>One way</span></label>
                <label class="flightTab"><input type="radio" name="trip_type" value="round_trip"><span>Round trip</span></label>
            </div>
            <div class="flightFields">
                <div class="flightField"><label for="flightOrigin">FROM</label><input id="flightOrigin" name="origin" list="flightOrigins" placeholder="Airport code (e.g. LHR)" maxlength="3" pattern="[A-Za-z]{3}" autocomplete="off" required><datalist id="flightOrigins"><option value="LHR">London Heathrow</option><option value="DXB">Dubai</option><option value="DOH">Doha</option><option value="CAI">Cairo</option><option value="IST">Istanbul</option><option value="JED">Jeddah</option><option value="FRA">Frankfurt</option><option value="CDG">Paris</option><option value="JFK">New York</option></datalist></div>
                <div class="flightField"><label for="flightDestination">TO</label><select id="flightDestination" name="destination"><option value="AMM">Amman (AMM)</option><option value="AQJ">Aqaba (AQJ)</option></select></div>
                <div class="flightField"><label for="flightDeparture">DEPARTURE</label><input id="flightDeparture" name="departure_date" type="date" required min="{{ today()->toDateString() }}"></div>
                <div class="flightField" id="flightReturnField" hidden><label for="flightReturn">RETURN</label><input id="flightReturn" name="return_date" type="date" disabled></div>
                <div class="flightField"><label for="flightAdults">ADULTS</label><select id="flightAdults" name="adults">@for($i = 1; $i <= 9; $i++)<option value="{{ $i }}">{{ $i }}</option>@endfor</select></div>
                <div class="flightField"><label for="flightCabin">CABIN CLASS</label><select id="flightCabin" name="cabin_class"><option value="economy">Economy</option><option value="premium_economy">Premium economy</option><option value="business">Business</option><option value="first">First</option></select></div>
            </div>
            <div class="cleanBookingBottom"><p>Simulated offers only. No real tickets or payments.</p><button class="darkButton" id="flightSubmit" type="submit">Search flights</button></div>
        </form>
        <p class="formFeedback" id="flightStatus" role="status" aria-live="polite" hidden></p>
        <section id="flightResults" aria-label="Flight results" hidden>
            <div class="resultsToolbar"><p><strong id="flightCount">0</strong> offers found</p><div class="flightResultFilters"><div class="sortBox"><label for="flightAirline">Airline</label><select id="flightAirline"><option value="">All airlines</option></select></div><div class="sortBox"><label for="flightStops">Stops</label><select id="flightStops"><option value="">All</option><option value="direct">Nonstop only</option></select></div><div class="sortBox"><label for="flightSort">Sort</label><select id="flightSort"><option value="price">Price</option><option value="duration">Duration</option></select></div></div></div>
            <div id="flightCards" class="flightCards"></div>
        </section>
    </div>
</section>
<section aria-labelledby="airportsTitle" class="airportsSection" id="jordanAirports">
<div class="pageContainer">

<div class="sectionHeading"><div><h2 id="airportsTitle">Jordan's Airports</h2><p>Three airports connecting Jordan with the region and the world.</p></div></div>
<div class="airportList">
<article class="airportRow" id="queenAliaAirport">
<div class="airportCopy"><h3>Queen Alia International Airport</h3><p>Located south of Amman, Queen Alia International Airport is Jordan’s main international airport. It welcomes travellers from around the world and provides convenient access to the capital and central Jordan.</p></div>
<div class="airportImageBox"><img alt="Queen Alia International Airport exterior" class="airportImage" loading="lazy" src="/visit-jordan/pages/plan/planImage/gettingHere/aliaairport2.png"/></div>
</article>
<article class="airportRow reverseAirport" id="ammanCivilAirport">
<div class="airportCopy"><h3>Amman Civil Airport (Marka)</h3><p>Marka Airport is located in eastern Amman. It serves general aviation and specialised operations. Passenger services may vary, so travellers should check flight availability in advance.</p></div>
<div class="airportImageBox"><img alt="Amman Civil Airport in Marka" class="airportImage" loading="lazy" src="/visit-jordan/pages/plan/planImage/gettingHere/markaairport.png"/></div>
</article>
<article class="airportRow" id="kingHusseinAirport">
<div class="airportCopy"><h3>King Hussein International Airport</h3><p>King Hussein International Airport serves the southern city of Aqaba. It is a convenient starting point for exploring the Red Sea, Wadi Rum and Petra.</p></div>
<div class="airportImageBox"><img alt="King Hussein International Airport in Aqaba" class="airportImage" loading="lazy" src="/visit-jordan/pages/plan/planImage/gettingHere/hussienairport.png"/></div>
</article>
</div>
</div>
</section></main>
@endsection
