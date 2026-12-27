@extends('public.layout')
@section('title', __('Jordan Events').' | '.__('Visit Jordan'))
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/jordanEvents/jordanEvents.css?v=19f">
<script src="/visit-jordan/pages/jordanEvents/jordanEvents.js?v=19f" defer></script>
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
@include('public.partials.event-translations')
<script>window.visitJordanEvents = {{ \Illuminate\Support\Js::from($eventData) }};</script>

<main>
<section class="jeHero" aria-roledescription="carousel" aria-label="{{ __('Featured Jordan events') }}" id="featuredEvents">
<div class="jeHeroSlides" id="jeHeroSlides" aria-live="off"></div>
<div class="jeHeroInner">
 <div class="jeHeroCaption"><span class="jeEyebrow jeHeroEyebrow"><span class="jeRedLine"></span> {{ __("THE HIGHLIGHTS · 2026 / 2027") }}</span>
 <p class="jeHeroEdition" id="jeHeroEdition">{{ __('FEATURED EVENT') }}</p>
 <h1 id="jeHeroTitle">{{ __("Discover Jordan's exceptional events.") }}</h1>
 <p class="jeHeroText" id="jeHeroText">{{ __("Your next unforgettable moment starts here.") }}</p>
 <div class="jeHeroFacts"><span id="jeHeroDate"></span><span id="jeHeroLocation"></span></div>
 <a class="jeHeroLink" id="jeHeroLink" href="#exploreEvents">{{ __('Discover event') }} <span aria-hidden="true">↗</span></a></div>
 <div class="jeHeroBottom"><div class="jeHeroProgress" id="jeHeroProgress" aria-label="{{ __('Featured slide selection') }}"></div><div class="jeHeroArrows" hidden><button type="button" id="jeHeroPrev" aria-label="{{ __('Previous event') }}">{{ app()->getLocale() === 'ar' ? '→' : '←' }}</button><button type="button" id="jeHeroNext" aria-label="{{ __('Next event') }}">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</button></div></div>
</div>
</section>
<section class="jeDiscover" id="exploreEvents" aria-labelledby="jeDiscoverHeading">
<div class="jeSectionTitle"><span class="jeEyebrow"><span class="jeRedLine"></span> {{ __('EXPLORE THE KINGDOM') }}</span><h2 id="jeDiscoverHeading">{{ __("Find your next") }} <span>{{ __("experience.") }}</span></h2><p>{{ __("From live concerts and desert races to world-class forums, discover what's happening across Jordan.") }}</p></div>
<div class="jeMonthTabs" role="group" aria-label="{{ __('Filter events by month') }}"><button class="jeMonthTab isActive" type="button" data-month="all" aria-pressed="true">{{ __('All events') }}</button>@foreach($eventDirectory->map(fn($e)=>$e->start_date?->format('Y-m'))->filter()->unique()->sort() as $eventMonth)<button class="jeMonthTab" type="button" data-month="{{ $eventMonth }}" aria-pressed="false">{{ \Carbon\Carbon::createFromFormat('!Y-m',$eventMonth)->locale(app()->getLocale())->translatedFormat('F Y') }}</button>@endforeach</div>
<div class="jeEventsLayout">
<aside class="jeSidebar" aria-label="{{ __('Event filters') }}"><div class="jeFilterTop"><span class="jeEyebrow">{{ __('YOUR EXPERIENCE') }}</span><h3>{{ __('Filter events') }}</h3><p>{{ __("Discover the right event for your Jordan trip.") }}</p></div>
<div class="jeFilterScroll" tabindex="0" role="region" aria-label="{{ __('Event filters') }}"><div class="jeFilterSearch"><label for="jeSearch">{{ __('Search events') }}</label><div class="jeSearchWrap"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg><input type="search" id="jeSearch" placeholder="{{ __('Name, place or keyword...') }}" autocomplete="off"></div></div>
<fieldset class="jeFilterGroup"><legend>{{ __("Location") }} <span>⌄</span></legend><div id="jeLocationFilters" class="jeCheckGroup"></div></fieldset>
<fieldset class="jeFilterGroup"><legend>{{ __('Event type') }} <span>⌄</span></legend><div id="jeCategoryFilters" class="jeCheckGroup"></div></fieldset>
<button type="button" id="jeClearFilters" class="jeResetFilters">{{ __('↻ Clear filters') }}</button><p class="jeFilterNote">{{ __('Preview data · Listings are not verified or bookable yet.') }} {{ __('Dates and availability can change. Always check the organiser before travelling.') }}</p></div></aside>
<div class="jeResults"><div class="jeResultsTop"><div><span class="jeResultsEyebrow">{{ __('EVENTS AROUND JORDAN') }}</span><h3><span id="jeResultsCount">{{ $eventDirectory->count() }}</span> {{ __("experiences to explore") }}</h3></div><label class="jeSortControl">{{ __('Sort by') }} <select id="jeSort"><option value="soonest">{{ __('Date: earliest first') }}</option><option value="latest">{{ __('Date: latest first') }}</option><option value="az">{{ __('Name: A to Z') }}</option></select></label></div><div class="jeCardGrid" id="jeEventGrid"></div><noscript><p>{{ __("Enable JavaScript for the interactive carousel and filters.") }}</p><ul>@foreach($events as $event)<li><a href="{{ route('public.events-details',['id'=>$event->id]) }}">{{ \App\Support\PublicContent::text($event->name) }}</a></li>@endforeach</ul>@include('public.partials.pagination',['paginator'=>$events])</noscript><div id="jeEmptyState" class="jeEmptyState" hidden><div class="jeEmptyIcon">⌕</div><h3>{{ __('No events found') }}</h3><p>{{ __('Try a different search or clear your filters.') }}</p><button type="button" id="jeEmptyReset">{{ __('Clear all filters') }}</button></div><div class="jePagination" id="jePagination"></div></div>
</div></section>
<section class="jeFinalCTA"><span class="jeEyebrow">{{ __('BEYOND THE CALENDAR') }}</span><h2>{{ __('Every event is another reason') }}<br>{{ __('to') }} <span>{{ __('visit Jordan.') }}</span></h2><p>{{ __("Explore Jordan's destinations, culture and experiences — and plan a journey around the moments you love.") }}</p><a href="/">{{ __('Explore Visit Jordan') }} <span aria-hidden="true">↗</span></a></section>
</main>
@endsection
