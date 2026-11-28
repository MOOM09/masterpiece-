@extends('public.layout')
@section('title', $event ? \App\Support\PublicContent::text($event->name).' | Visit Jordan' : 'Events | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/jordanEvents/jordanEvents.css">
@endsection
@section('content')
@php($content = \App\Support\PublicContent::class)
<main>
@if($event)
<section class="vj-catalog-hero"><div><a class="vj-back-light" href="{{ route('public.events') }}">← All events</a><h1>{{ $content::text($event->name) }}</h1><p>{{ $content::dateRange($event) }} · {{ $content::text($event->governorate?->name) }}</p></div></section>
<section class="vj-catalog vj-detail-grid"><article><h2>About this event</h2><img class="vj-detail-image" src="{{ $content::image($event->images) }}" alt=""><p class="vj-detail-copy">{{ $content::text($event->description) }}</p></article><aside class="vj-catalog-card vj-catalog-card-body"><h2>Event information</h2><p>{{ $content::dateRange($event) }}</p><p>{{ $content::text($event->location) }}</p>@if($event->start_time)<p>Starts: {{ $event->start_time }}</p>@endif
<p>{{ $event->is_free ? 'Free entry' : ($event->ticket_price !== null ? $event->ticket_price.' JOD' : 'Check with organiser') }}</p>
@foreach($event->categories as $category)<p>{{ $content::text($category->name) }}</p>@endforeach
@if($link=$content::url($event->event_url))<p><a href="{{ $link }}" rel="noopener noreferrer" target="_blank">Official information ↗</a></p>@endif
@if($link=$content::url($event->google_maps_url))<p><a href="{{ $link }}" rel="noopener noreferrer" target="_blank">Map ↗</a></p>@endif
<p>Confirm final dates and ticket availability with the organiser.</p></aside></section>
@if($related->isNotEmpty())<section class="vj-catalog"><h2>More events</h2><div class="vj-catalog-grid">@foreach($related as $event) @include('public.partials.event-card') @endforeach</div></section>@endif
@else<section class="vj-catalog-hero"><div><h1>Explore events</h1><a class="vj-back-light" href="{{ route('public.events') }}">Browse all events →</a></div></section>@endif
</main>
@endsection
