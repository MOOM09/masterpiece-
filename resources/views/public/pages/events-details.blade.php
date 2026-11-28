@extends('public.layout')
@section('title', 'Event Details | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/jordanEvents/jordanEvents.css">
<script src="/visit-jordan/pages/jordanEvents/jordanEvents.js" defer></script>
@endsection
@section('content')
<div class="vj-demo-notice" role="note">Preview data · Listings are not verified or bookable yet.</div>
<main id="jeEventDetails" class="jeDetailMain">
<section class="jeDetailHero" id="jeDetailHero"><img src="" alt="" id="jeDetailHeroImage"><div class="jeDetailHeroShade"></div><div class="jeDetailHeroContent"><a href="/events#exploreEvents" class="jeDetailBack">← All events</a><p class="jeEyebrow">EVENTS IN JORDAN</p><h1 id="jeDetailTitle">Explore the event</h1><p class="jeDetailIntro" id="jeDetailIntro"></p><div class="jeDetailChips"><span id="jeDetailCategory"></span><span id="jeDetailLocationChip"></span></div></div></section>
<section class="jeDetailBody"><article class="jeDetailArticle"><span class="jeEyebrow"><span class="jeRedLine"></span> THE EXPERIENCE</span><h2>About this event</h2><p id="jeDetailDescription"></p><div class="jeDetailStoryImage"><img id="jeDetailPhoto" src="" alt="Event poster" loading="lazy"></div><h3>Plan your visit</h3><p>Check official event updates for final times, venues, registration and ticket availability before making travel plans. Event descriptions use the project-provided schedule unless an official source is linked.</p><p class="jeDetailNotice" id="jeDetailNotice" hidden></p></article>
<aside class="jeDetailBooking"><span class="jeEyebrow">EVENT INFORMATION</span><div class="jeDetailInfoItem"><span>Date</span><strong id="jeDetailDate">—</strong></div><div class="jeDetailInfoItem"><span>Destination</span><strong id="jeDetailPlace">—</strong></div><div class="jeDetailInfoItem"><span>Governorate</span><strong id="jeDetailGovernorate">—</strong></div><div class="jeDetailInfoItem"><span>Category</span><strong id="jeDetailType">—</strong></div><div class="jeDetailInfoItem"><span>Tickets / entry</span><strong>Check with organiser</strong></div><a href="#" id="jeOfficialLink" class="jeDetailOfficial" target="_blank" rel="noopener noreferrer" hidden>Official event information ↗</a><a href="https://calendar.jo/" id="jeCalendarLink" class="jeDetailCalendar" target="_blank" rel="noopener noreferrer">Explore Jordan's events calendar ↗</a><a class="jeDetailReturn" href="/events#exploreEvents">← Browse all events</a></aside></section>
<section class="jeMoreEvents"><div class="jeMoreHead"><span class="jeEyebrow">YOU MAY ALSO LIKE</span><h2>More events in Jordan</h2></div><div class="jeCardGrid" id="jeRelatedEvents"></div></section>
</main>
@endsection
