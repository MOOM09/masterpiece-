@extends('public.layout')
@section('title', 'Jordan Events | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/jordanEvents/jordanEvents.css">
<script src="/visit-jordan/pages/jordanEvents/jordanEvents.js" defer></script>
@endsection
@section('content')
@php
$eventData = $eventDirectory->map(fn ($e) => [
'id'=>(string)$e->id,'title'=>\App\Support\PublicContent::text($e->name),
'start'=>$e->start_date?->format('Y-m-d'),'end'=>($e->end_date ?? $e->start_date)?->format('Y-m-d'),
'date'=>\App\Support\PublicContent::dateRange($e),'governorate'=>$e->governorate?->slug ?? '',
'governorateLabel'=>\App\Support\PublicContent::text($e->governorate?->name),
'place'=>\App\Support\PublicContent::text($e->location) ?: \App\Support\PublicContent::text($e->governorate?->name),
'category'=>\App\Support\PublicContent::text($e->categories->first()?->name),
'categories'=>$e->categories->map(fn($c)=>\App\Support\PublicContent::text($c->name))->values()->all(),
'categorySlugs'=>$e->categories->pluck('slug')->values()->all(),
'tag'=>'','image'=>\App\Support\PublicContent::image($e->images),
'summary'=>\Illuminate\Support\Str::limit(\App\Support\PublicContent::text($e->description),160),
'description'=>\App\Support\PublicContent::text($e->description),'officialUrl'=>\App\Support\PublicContent::url($e->event_url),
'notice'=>'','trending'=>(bool)$e->is_trending,'isUpcoming'=>($e->end_date ?? $e->start_date)?->gte(today()) ?? false
])->values();
@endphp
<script>window.visitJordanEvents = {{ \Illuminate\Support\Js::from($eventData) }};</script>
<div class="vj-demo-notice" role="note">Preview data · Listings are not verified or bookable yet.</div>
<main>
<section class="jeHero" aria-roledescription="carousel" aria-label="Featured Jordan events" id="featuredEvents">
<div class="jeHeroSlides" id="jeHeroSlides" aria-live="off"></div>
<div class="jeHeroInner">
 <div class="jeHeroCaption"><span class="jeEyebrow jeHeroEyebrow"><span class="jeRedLine"></span> THE HIGHLIGHTS · 2026 / 2027</span>
 <p class="jeHeroEdition" id="jeHeroEdition">FEATURED EVENT</p>
 <h1 id="jeHeroTitle">Discover Jordan's exceptional events.</h1>
 <p class="jeHeroText" id="jeHeroText">Your next unforgettable moment starts here.</p>
 <div class="jeHeroFacts"><span id="jeHeroDate"></span><span id="jeHeroLocation"></span></div>
 <a class="jeHeroLink" id="jeHeroLink" href="#exploreEvents">Discover event <span aria-hidden="true">↗</span></a></div>
 <div class="jeHeroBottom"><div class="jeHeroProgress" id="jeHeroProgress" aria-label="Featured slide selection"></div><div class="jeHeroArrows"><button type="button" id="jeHeroPrev" aria-label="Previous event">←</button><button type="button" id="jeHeroNext" aria-label="Next event">→</button></div></div>
</div>
</section>
<section class="jeDiscover" id="exploreEvents" aria-labelledby="jeDiscoverHeading">
<div class="jeSectionTitle"><span class="jeEyebrow"><span class="jeRedLine"></span> EXPLORE THE KINGDOM</span><h2 id="jeDiscoverHeading">Find your next <span>experience.</span></h2><p>From live concerts and desert races to world-class forums, discover what's happening across Jordan.</p></div>
<div class="jeMonthTabs" role="group" aria-label="Filter events by month"><button class="jeMonthTab isActive" type="button" data-month="all" aria-pressed="true">All events</button>@foreach($eventDirectory->map(fn($e)=>$e->start_date?->format('Y-m'))->filter()->unique()->sort() as $eventMonth)<button class="jeMonthTab" type="button" data-month="{{ $eventMonth }}" aria-pressed="false">{{ \Carbon\Carbon::createFromFormat('!Y-m',$eventMonth)->format('F Y') }}</button>@endforeach</div>
<div class="jeEventsLayout">
<aside class="jeSidebar" aria-label="Event filters"><div class="jeFilterTop"><span class="jeEyebrow">YOUR EXPERIENCE</span><h3>Filter events</h3><p>Discover the right event for your Jordan trip.</p></div>
<div class="jeFilterSearch"><label for="jeSearch">Search events</label><div class="jeSearchWrap"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg><input type="search" id="jeSearch" placeholder="Name, place or keyword..." autocomplete="off"></div></div>
<fieldset class="jeFilterGroup"><legend>Location <span>⌄</span></legend><div id="jeLocationFilters" class="jeCheckGroup"></div></fieldset>
<fieldset class="jeFilterGroup"><legend>Event type <span>⌄</span></legend><div id="jeCategoryFilters" class="jeCheckGroup"></div></fieldset>
<button type="button" id="jeClearFilters" class="jeResetFilters">↻ &nbsp; Clear filters</button><p class="jeFilterNote">Dates and availability can change. Always check the organiser before travelling.</p></aside>
<div class="jeResults"><div class="jeResultsTop"><div><span class="jeResultsEyebrow">EVENTS AROUND JORDAN</span><h3><span id="jeResultsCount">{{ $eventDirectory->count() }}</span> experiences to explore</h3></div><label class="jeSortControl">Sort by <select id="jeSort"><option value="soonest">Date: earliest first</option><option value="latest">Date: latest first</option><option value="az">Name: A to Z</option></select></label></div><div class="jeCardGrid" id="jeEventGrid"></div><noscript><p>Enable JavaScript for the interactive carousel and filters.</p><ul>@foreach($events as $event)<li><a href="{{ route('public.events-details',['id'=>$event->id]) }}">{{ \App\Support\PublicContent::text($event->name) }}</a></li>@endforeach</ul>@include('public.partials.pagination',['paginator'=>$events])</noscript><div id="jeEmptyState" class="jeEmptyState" hidden><div class="jeEmptyIcon">⌕</div><h3>No events found</h3><p>Try a different search or clear your filters.</p><button type="button" id="jeEmptyReset">Clear all filters</button></div><div class="jePagination" id="jePagination"></div></div>
</div></section>
<section class="jeFinalCTA"><span class="jeEyebrow">BEYOND THE CALENDAR</span><h2>Every event is another reason<br>to <span>visit Jordan.</span></h2><p>Explore Jordan's destinations, culture and experiences — and plan a journey around the moments you love.</p><a href="/">Explore Visit Jordan <span aria-hidden="true">↗</span></a></section>
</main>
@endsection
