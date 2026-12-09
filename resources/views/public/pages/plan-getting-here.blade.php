@extends('public.layout')
@section('title', 'Getting Here | Visit Jordan')
@section('page_head')
<link href="/visit-jordan/pages/plan/planCss/gettingHere.css" rel="stylesheet"/>
<script defer="" src="/visit-jordan/pages/plan/planJs/gettingHere.js"></script>
@endsection
@section('content')
@php
$content = \App\Support\PublicContent::class;
@endphp
@php
$airlineRows=$companies->map(fn($company)=>[
'name'=>$content::text($company->name),'image'=>$content::image($company->images),
'description'=>$content::text($company->description),'metadata'=>$company->description['en'] ?? '',
'url'=>$content::url($company->website_url),
])->values();
@endphp
<script>window.visitJordanAirlines = {{ \Illuminate\Support\Js::from($airlineRows) }};</script>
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
</section><section aria-labelledby="airlinesTitle" class="directorySection" id="airlineDirectory">
<div class="pageContainer">

<div class="directoryHeader"><div><h2 id="airlinesTitle">Explore <em>airlines</em></h2><p>Browse airline websites and filter by region or service type.</p></div><div class="directoryTotal"><b>{{ $companies->count() }}</b><span>AIRLINES</span></div></div>
<div class="directoryLayout">
<aside aria-label="Airline filters" class="filtersSidebar">
<div class="sidebarHeading"><span>FILTER AIRLINES</span><button class="resetFilters" id="clearFilters" type="button">Reset all ↺</button></div>
<div class="sidebarGroup"><label class="filterSearchLabel" for="airlineSearch">Airline name</label><div class="filterSearchField"><span aria-hidden="true">⌕</span><input id="airlineSearch" placeholder="Search by name..." type="search"/></div></div>
<details class="filterAccordion" open=""><summary>Region <span aria-hidden="true" class="accordionChevron">⌃</span></summary><div class="filterOptions" id="regionOptions">
<label class="filterChip"><input checked="" name="region" type="radio" value="all"/><span>All airlines</span></label>
<label class="filterChip"><input name="region" type="radio" value="jordanian"/><span>Jordanian</span></label>
<label class="filterChip"><input name="region" type="radio" value="arab"/><span>Arab &amp; Gulf</span></label>
<label class="filterChip"><input name="region" type="radio" value="european"/><span>European</span></label>
<label class="filterChip"><input name="region" type="radio" value="other"/><span>International</span></label>
</div></details>
<details class="filterAccordion" open=""><summary>Airline type <span aria-hidden="true" class="accordionChevron">⌃</span></summary><div class="filterOptions" id="typeOptions">
<label class="filterChip"><input checked="" name="airlineType" type="radio" value="all"/><span>All types</span></label>
<label class="filterChip"><input name="airlineType" type="radio" value="scheduled"/><span>Scheduled</span></label>
<label class="filterChip"><input name="airlineType" type="radio" value="charter"/><span>Charter</span></label>
<label class="filterChip"><input name="airlineType" type="radio" value="private"/><span>Private</span></label>
</div><p class="filterHint">Type indicates the carrier's general business model, not availability of a Jordan route.</p></details>
<details class="filterAccordion" open=""><summary>Duffel shortlist <span aria-hidden="true" class="accordionChevron">⌃</span></summary><div class="filterOptions"><label class="filterChip"><input checked="" name="apiFilter" type="radio" value="all"/><span>All airlines</span></label><label class="filterChip"><input name="apiFilter" type="radio" value="shortlist"/><span>Integration shortlist</span></label></div><p class="filterHint">A shortlist for API integration — not a guarantee of bookable flights.</p></details>

</aside>
<div class="directoryContent"><div class="resultsToolbar"><p><strong id="visibleCount">{{ $companies->count() }}</strong> airlines found</p><div class="sortBox"><label for="airlineSort">Sort by</label><select id="airlineSort"><option value="featured">Featured first</option><option value="az">Name A–Z</option><option value="za">Name Z–A</option></select></div></div>
<div aria-live="polite" class="airlineGrid" id="airlineGrid"></div>
<div class="emptyResults" hidden="" id="emptyResults"><span>✈</span><h3>No matching airlines</h3><p>Try adjusting your search or clearing the selected filters.</p><button id="emptyReset" type="button">Clear filters ↗</button></div>
<p class="directoryDisclaimer">Airlines are shown for reference. Available routes and booking options will be confirmed through Duffel when live flight search is connected.</p>
</div>
</div>
</div>
</section><section aria-labelledby="airportsTitle" class="airportsSection" id="jordanAirports">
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
