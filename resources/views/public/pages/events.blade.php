@extends('public.layout')
@section('title', 'Jordan Events | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/jordanEvents/jordanEvents.css">

@endsection
@section('content')

<main>
<section class="vj-catalog-hero"><div><span>WHAT'S ON IN JORDAN</span><h1>Jordan Events</h1><p>Find your next unforgettable experience.</p></div></section>
<section class="vj-catalog" id="exploreEvents">
@php($content = \App\Support\PublicContent::class)
<h2>Explore events in Jordan</h2>
<form method="GET" class="vj-catalog-search vj-filters">
<label>Search<input name="q" type="search" value="{{ $q }}" placeholder="Event name" maxlength="100"></label>
<label>Governorate<select name="governorate"><option value="">All</option>@foreach($governorates as $g)<option value="{{ $g->slug }}" @selected($governorate===$g->slug)>{{ $content::text($g->name) }}</option>@endforeach</select></label>
<label>Category<select name="category"><option value="">All</option>@foreach($categories as $c)<option value="{{ $c->slug }}" @selected($category===$c->slug)>{{ $content::text($c->name) }}</option>@endforeach</select></label>
<label>Month<input type="month" name="month" value="{{ $month }}"></label>
<label>Sort<select name="sort"><option value="soonest" @selected($sort==='soonest')>Earliest first</option><option value="latest" @selected($sort==='latest')>Latest first</option><option value="az" @selected($sort==='az')>Name A–Z</option></select></label>
<button type="submit">Apply filters</button><a href="{{ route('public.events') }}">Clear</a>
</form><p>{{ $events->total() }} events</p>
@forelse($events as $event)
@if($loop->first)<div class="vj-catalog-grid">@endif
@include('public.partials.event-card')
@if($loop->last)</div>@endif
@empty<div class="vj-empty">No events match your search.</div>@endforelse
@include('public.partials.pagination',['paginator'=>$events])
</section>
<section class="jeFinalCTA"><span class="jeEyebrow">BEYOND THE CALENDAR</span><h2>Every event is another reason<br>to <span>visit Jordan.</span></h2><p>Explore Jordan's destinations, culture and experiences — and plan a journey around the moments you love.</p><a href="/">Explore Visit Jordan <span aria-hidden="true">↗</span></a></section>
</main>
@endsection
