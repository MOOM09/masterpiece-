@extends('public.layout')
@section('title', 'Getting Here | Visit Jordan')
@section('page_head')
<link href="/visit-jordan/pages/plan/planCss/gettingHere.css" rel="stylesheet"/>
<script defer="" src="/visit-jordan/pages/plan/planJs/gettingHere.js"></script>
@endsection
@section('content')
<div class="flightHero"><div aria-label="Queen Alia International Airport" class="flightHeroBackdrop" role="img"></div><div class="flightHeroShade"></div></div><main id="pageContent">
 <section class="pageIntro pageContainer" id="introduction">
    <h1>Getting to Jordan</h1>
    <p>
        Getting to Jordan is easy, whether you are arriving in Amman
        or heading straight to Aqaba. Explore your flight options and
        discover the airports that connect visitors to the heart of the Kingdom.
    </p>
</section>

<section class="royalSection" id="featuredAirline" aria-labelledby="royalTitle">
    <div class="pageContainer royalLayout">

        <div class="royalCopy">
            <h2 id="royalTitle">
                Fly with <em>Royal Jordanian</em>
            </h2>

            <p>
                Discover Jordan's national airline and its international network.
                Explore available destinations and book directly through
                Royal Jordanian's official website.
            </p>

            <div class="royalLinks">
                <a
                    class="solidLightLink"
                    href="https://www.rj.com/"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Book on Royal Jordanian
                    <span>↗</span>
                </a>
            </div>
        </div>

        <div class="royalVisual">
            <img
                src="/visit-jordan/pages/plan/planImage/gettingHere/royalAirline.png"
                alt="Royal Jordanian aircraft and cabin crew at an airport"
                loading="lazy"
            >
        </div>

    </div>
</section>
<section aria-labelledby="searchTitle" class="bookingSection" id="flightSearch">
<div class="pageContainer"><h2 class="visuallyHidden">Search flights to and from Jordan</h2>



</div>
</section>@include('public.partials.company-directory',['directoryId'=>'airlineDirectory','directoryTitle'=>'Airline companies'])<section aria-labelledby="airportsTitle" class="airportsSection" id="jordanAirports">
<div class="pageContainer">

<div class="sectionHeading"><div><h2>Jordan's Airports</h2><p>Three airports connecting Jordan with the region and the world.</p></div></div>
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
