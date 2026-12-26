@extends('public.layout')
@section('title', $title.' | Visit Jordan')
@section('content')
<main>
<section class="vj-catalog-hero">
<div><span>DISCOVER JORDAN</span><h1>{{ $title }}</h1><p>{{ $description }}</p></div>
</section>
<section class="vj-catalog">
<h2>Explore {{ $title }}</h2>
<form method="GET" class="vj-catalog-search">
<label class="sr-only" for="catalog-search">Search {{ $title }}</label>
<input id="catalog-search" type="search" name="q" maxlength="100" value="{{ $search }}" placeholder="Search by name">
<button type="submit">Search</button>
@if($search !== '') <a href="{{ url()->current() }}">Clear</a> @endif
</form>
@if($items->isEmpty())
<div class="vj-empty"><h3>No listings available</h3><p>{{ $search !== '' ? 'Try another search.' : 'Approved listings will appear here as they are added to Visit Jordan.' }}</p></div>
@else
<div class="vj-catalog-grid">
@foreach($items as $item)
<article class="vj-catalog-card">
<img decoding="async" loading="lazy" src="{{ $item['image'] }}" alt="">
<div class="vj-catalog-card-body">
@if($item['location'])<p>{{ $item['location'] }}</p>@endif
<h3>{{ $item['name'] }}</h3>
@if($item['detail'])<p><strong>{{ $item['detail'] }}</strong></p>@endif
<p>{{ $item['description'] }}</p>
<a href="{{ $item['details_url'] }}">View details →</a>
@if($item['url'])<a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer">More information ↗</a>@endif
</div>
</article>
@endforeach
</div>
@if($items->hasPages())
<nav class="vj-pages" aria-label="Pagination">
@if($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">Previous</a>@endif
<span>Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>
@if($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">Next</a>@endif
</nav>
@endif
@endif
</section>
</main>
@endsection
