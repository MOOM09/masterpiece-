@extends('public.layout')
@section('title', 'Tour Guides | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/plan/planCss/guides.css">
<script defer src="/visit-jordan/pages/plan/planJs/guides.js"></script>
@endsection
@section('content')
<div class="vj-demo-notice" role="note">Preview data · Listings are not verified or bookable yet.</div>
<a class="tgSkip" href="#tgMain">Skip to main content</a>

<main id="tgMain">
  <section class="tgHero" aria-labelledby="tgHeroTitle">
    <div class="tgHeroInner tgWrap">
      <p class="tgHeroOverline"><span class="tgHeroLine"></span> YOUR JOURNEY, OUR PEOPLE</p>
      <h1 id="tgHeroTitle">Explore Jordan.<br><em>Know it deeper.</em></h1>
      <p class="tgHeroSubtitle">Meet the local guides who bring Jordan's stories, heritage and hidden corners to life.</p>
      <a href="#tgDiscover" class="tgHeroExplore">Discover your guide <span aria-hidden="true">↓</span></a>
    </div>
    <span class="tgHeroSide" aria-hidden="true">LOCAL PERSPECTIVES &nbsp; / &nbsp; TIMELESS STORIES</span>
  </section>

  <div class="tgBreadcrumb"><div class="tgWrap"><a href="/">Home</a><span aria-hidden="true">/</span><span>Plan Your Trip</span><span aria-hidden="true">/</span><strong>Tour Guides</strong></div></div>

  <section class="tgIntro tgWrap" aria-labelledby="tgIntroTitle">
    <p class="tgEyebrow">OUR LOCAL EXPERTS</p>
    <h2 id="tgIntroTitle">A better journey starts <em>with a local.</em></h2>
    <p>From the rose-red city of Petra to the desert skies of Wadi Rum, find someone who knows the places, understands the culture and speaks your language.</p>
    <div class="tgIntroDetails"><span><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5.5-8 12-8 12S4 15.5 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg> Explore by destination</span><span><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c-6 6-6 12 0 18M12 3c6 6 6 12 0 18"/></svg> Find your language</span><span><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg> Discover local stories</span></div>
  </section>

  <section class="tgDiscover" id="tgDiscover" aria-labelledby="tgDiscoverTitle">
    <div class="tgWrap">
      <div class="tgSectionHeading">
        <div><p class="tgEyebrow">FIND YOUR PERFECT GUIDE</p><h2 id="tgDiscoverTitle">Meet our <em>tour guides.</em></h2></div>
        <p>Filter by governorate, tourist place or language — or search for a guide by name.</p>
      </div>
      <div class="tgResultsLayout">
        <aside class="tgFilterSidebar" aria-label="Filter tour guides">
          <div class="tgSidebarHeading">
            <div><span class="tgSidebarEyebrow">REFINE YOUR SEARCH</span><h3>Filters <span id="tgActiveCount" class="tgActiveCount" hidden>0</span></h3></div>
            <button class="tgSidebarClear" id="tgResetFilters" type="button">Clear all</button>
          </div>
          <div class="tgFilterGroups" id="tgFilterGroups">
            <details class="tgFilterGroup" open>
              <summary>Governorate <span class="tgAccordionArrow" aria-hidden="true"></span></summary>
              <div class="tgFilterChoices">
                <label class="tgFilterChip"><input type="checkbox" name="governorate" value="Amman"><span>Amman</span></label>
                <label class="tgFilterChip"><input type="checkbox" name="governorate" value="Aqaba"><span>Aqaba</span></label>
                <label class="tgFilterChip"><input type="checkbox" name="governorate" value="Ma'an"><span>Ma'an</span></label>
              </div>
            </details>
            <details class="tgFilterGroup" open>
              <summary>Tourist Places <span class="tgAccordionArrow" aria-hidden="true"></span></summary>
              <div class="tgFilterChoices">
                <label class="tgFilterChip"><input type="checkbox" name="place" value="Petra"><span>Petra</span></label>
                <label class="tgFilterChip"><input type="checkbox" name="place" value="Wadi Rum"><span>Wadi Rum</span></label>
                <label class="tgFilterChip"><input type="checkbox" name="place" value="Amman Citadel"><span>Amman Citadel</span></label>
                <label class="tgFilterChip"><input type="checkbox" name="place" value="Roman Theatre"><span>Roman Theatre</span></label>
                <label class="tgFilterChip"><input type="checkbox" name="place" value="Downtown Amman"><span>Downtown Amman</span></label>
                <label class="tgFilterChip"><input type="checkbox" name="place" value="Aqaba"><span>Aqaba City</span></label>
              </div>
            </details>
            <details class="tgFilterGroup" open>
              <summary>Languages <span class="tgAccordionArrow" aria-hidden="true"></span></summary>
              <div class="tgFilterChoices">
                <label class="tgFilterChip"><input type="checkbox" name="language" value="Arabic"><span>Arabic</span></label>
                <label class="tgFilterChip"><input type="checkbox" name="language" value="English"><span>English</span></label>
                <label class="tgFilterChip"><input type="checkbox" name="language" value="French"><span>French</span></label>
                <label class="tgFilterChip"><input type="checkbox" name="language" value="German"><span>German</span></label>
                <label class="tgFilterChip"><input type="checkbox" name="language" value="Spanish"><span>Spanish</span></label>
              </div>
            </details>
          </div>
          <div class="tgSidebarNote"><span aria-hidden="true">✧</span> Discover guides across Amman, Aqaba and Ma'an.</div>
        </aside>
        <div class="tgResultsPanel">
          <div class="tgResultsToolbar">
            <div class="tgSearchField"><label for="tgGuideSearch">Search by guide name</label><div class="tgFieldInput"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="10.7" cy="10.7" r="6.4"/><path d="m15.4 15.4 5 5"/></svg><input type="search" id="tgGuideSearch" placeholder="Search for a guide..." autocomplete="off"></div></div>
            <div class="tgResultsTotal"><strong id="tgResultsCount">5</strong> <span id="tgResultsText">guides to explore</span></div>
          </div>
          <div id="tgGuideGrid" class="tgGuideGrid" aria-live="polite"></div>
          <div id="tgNoResults" class="tgNoResults" hidden><div class="tgNoResultsSymbol" aria-hidden="true">◎</div><h3>No guides found</h3><p>Try a different place, language or guide name.</p><button id="tgResetEmpty" type="button">Clear all filters</button></div>
        </div>
      </div>
      <p class="tgDemoNotice"><span aria-hidden="true">ⓘ</span> Demo preview — the five guide profiles and their qualifications are sample data for testing the website. They are not real, verified tour guides.</p>
    </div>
  </section>


<section class="travelInfoSection" id="travelInformation">

  <h2 class="travelInfoTitle">
    Things to Know Before Traveling
  </h2>

  <div class="travelInfoGrid">

    <article class="travelInfoItem">
      <div class="travelInfoIcon">
        <svg viewBox="0 0 64 64" fill="none"
             stroke="currentColor" stroke-width="1.6"
             stroke-linecap="round" stroke-linejoin="round">
          <path d="M32 5c-2 0-3 3-3 6v19L9 42v8l20-7v10l-7 5v4l10-4 10 4v-4l-7-5V43l20 7v-8L35 30V11c0-3-1-6-3-6Z"/>
        </svg>
      </div>

      <h3>Getting Here</h3>
      <p>
        Planning your trip to Jordan?
        Discover how to reach our beautiful country.
      </p>

      <a href="/plan/getting-here" class="travelInfoLink">
        Read More →
      </a>
    </article>

    <article class="travelInfoItem">
      <div class="travelInfoIcon">
        <svg viewBox="0 0 64 64" fill="none"
             stroke="currentColor" stroke-width="1.6"
             stroke-linecap="round" stroke-linejoin="round">
          <path d="M7 16 24 9l16 7 17-7v39l-17 7-16-7-17 7V16Z"/>
          <path d="M24 9v39M40 16v39"/>
          <circle cx="40" cy="25" r="5"/>
          <path d="M40 30v9"/>
        </svg>
      </div>

      <h3>Travel Tips</h3>
      <p>
        Make the most of your visit with helpful
        travel advice and essential information.
      </p>

      <span class="travelInfoLink">Coming Soon</span>
    </article>

    <article class="travelInfoItem">
      <div class="travelInfoIcon">
        <svg viewBox="0 0 64 64" fill="none"
             stroke="currentColor" stroke-width="1.6"
             stroke-linecap="round" stroke-linejoin="round">
          <path d="M9 55V21l15-7v41M24 55V7l17 6v42M41 55V27l14-6v34"/>
          <path d="M15 29v3m0 7v3m15-25v3m6-3v3m-6 8v3m6-3v3m-6 8v3m6-3v3m11-10v3m0 7v3"/>
        </svg>
      </div>

      <h3>Getting Around</h3>
      <p>
        Explore Jordan with ease using
        transportation options across the country.
      </p>

      <a href="/plan/getting-around" class="travelInfoLink">
        Read More →
      </a>
    </article>

  </div>
</section>
</main>
@endsection
