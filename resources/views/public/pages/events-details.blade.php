@extends('public.layout')
@section('title', __('Event Details').' | '.__('Visit Jordan'))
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

<main id="jeEventDetails" class="jeDetailMain">
<section class="jeDetailHero" id="jeDetailHero"><img src="" alt="" id="jeDetailHeroImage"><div class="jeDetailHeroShade"></div><div class="jeDetailHeroContent"><a href="/events#exploreEvents" class="jeDetailBack">{{ __("← All events") }}</a><p class="jeEyebrow">{{ __("EVENTS IN JORDAN") }}</p><h1 id="jeDetailTitle">{{ __("Explore the event") }}</h1><p class="jeDetailIntro" id="jeDetailIntro"></p><div class="jeDetailChips"><span id="jeDetailCategory"></span><span id="jeDetailLocationChip"></span></div></div></section>
<section class="jeDetailBody"><article class="jeDetailArticle"><span class="jeEyebrow"><span class="jeRedLine"></span> {{ __("THE EXPERIENCE") }}</span><h2>{{ __("About this event") }}</h2><p id="jeDetailDescription"></p><div class="jeDetailStoryImage"><img decoding="async" id="jeDetailPhoto" src="" alt="{{ __('Event poster') }}" loading="lazy"></div><h3>{{ __("Plan your visit") }}</h3><p>{{ __("Check official event updates for final times, venues, registration and ticket availability before making travel plans. Event descriptions use the project-provided schedule unless an official source is linked.") }}</p><p class="jeDetailNotice" id="jeDetailNotice" hidden></p></article>
<aside class="jeDetailBooking"><span class="jeEyebrow">{{ __("EVENT INFORMATION") }}</span><div class="jeDetailInfoItem"><span>{{ __('Date') }}</span><strong id="jeDetailDate">—</strong></div><div class="jeDetailInfoItem"><span>{{ __('Destination') }}</span><strong id="jeDetailPlace">—</strong></div><div class="jeDetailInfoItem"><span>{{ __('Governorate') }}</span><strong id="jeDetailGovernorate">—</strong></div><div class="jeDetailInfoItem"><span>{{ __("Category") }}</span><strong id="jeDetailType">—</strong></div><div class="jeDetailInfoItem"><span>{{ __("Tickets / entry") }}</span><strong>{{ __("Check with organiser") }}</strong></div><a href="#" id="jeOfficialLink" class="jeDetailOfficial" target="_blank" rel="noopener noreferrer" hidden>{{ __("Official event information ↗") }}</a><a href="https://calendar.jo/" id="jeCalendarLink" class="jeDetailCalendar" target="_blank" rel="noopener noreferrer">{{ __("Explore Jordan's events calendar ↗") }}</a><a class="jeDetailReturn" href="/events#exploreEvents">{{ __("← Browse all events") }}</a></aside></section>
<section class="jeMoreEvents"><div class="jeMoreHead"><span class="jeEyebrow">{{ __("YOU MAY ALSO LIKE") }}</span><h2>{{ __("More events in Jordan") }}</h2></div><div class="jeCardGrid" id="jeRelatedEvents"></div></section>
</main>
@endsection
