@extends('public.layout')
@section('title','Tourism programs | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · TOURISM PROGRAMS</span><h1>Explore Jordan together</h1><p>Fixed departures, local tour operators and carefully planned itineraries.</p></div></section><div class="vj-hotel-wrap">
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif

<form class="vj-hotel-panel" method="GET"><h2>{{ __('Find your program') }}</h2><div class="vj-hotel-fields">
<label>{{ __('Search') }}<input name="q" value="{{ $d['q']??'' }}" maxlength="100" placeholder="Program name"></label>
<label>{{ __('Destination') }}<select name="city"><option value="">{{ __('All destinations') }}</option>@foreach(\App\Support\ProgramCatalog::CITIES as $k=>$v)<option value="{{ $k }}" @selected(($d['city']??'')===$k)>{{ $v }}</option>@endforeach</select></label>
<label>{{ __('Duration') }}<select name="type"><option value="">{{ __('All durations') }}</option><option value="day" @selected(($d['type']??'')==='day')>{{ __('Day trip') }}</option><option value="multi" @selected(($d['type']??'')==='multi')>{{ __('Multi-day') }}</option></select></label>
<label>{{ __('Departure date') }}<input type="date" name="date" value="{{ $d['date']??'' }}"></label>
<label>Max price per person (JOD)<input type="number" min="0" step="0.01" name="max_price" value="{{ $d['max_price']??'' }}"></label>
<label>{{ __('Sort') }}<select name="sort">@foreach(['price'=>'Lowest price','price_desc'=>'Highest price','duration'=>'Shortest duration'] as $k=>$v)<option value="{{ $k }}" @selected(($d['sort']??'price')===$k)>{{ $v }}</option>@endforeach</select></label>
<button class="vj-hotel-btn">{{ __('Search programs') }}</button><a class="vj-hotel-link" href="{{ route('public.catalog.programs') }}">{{ __('Reset filters') }}</a></div></form>
<h2>{{ $items->total() }} available programs</h2><div class="vj-hotel-results">
@forelse($items as $row)
@php
$p=$row['program'];
@endphp
<article class="vj-hotel-card"><img class="vj-hotel-card-photo" src="{{ \App\Support\PublicContent::image($p->images) }}" alt="{{ \App\Support\PublicContent::text($p->name) }}" loading="lazy"><div class="vj-hotel-card-body"><span class="vj-hotel-source">{{ $p->demo_key?'DEMO PROGRAM':'LOCAL TOUR OPERATOR' }}</span><h3>{{ \App\Support\PublicContent::text($p->name) }}</h3><p>{{ \App\Support\PublicContent::text($p->company->name) }} · {{ $p->duration_days }} day(s)</p><p>{{ \Illuminate\Support\Str::limit(\App\Support\PublicContent::text($p->description),160) }}</p><p>Next: {{ $row['next']->starts_at->timezone('Asia/Amman')->format('d M Y, H:i') }} · {{ $row['next']->remaining() }} seats</p></div><div class="vj-hotel-card-price"><span class="vj-hotel-meta">From / person</span><strong>JOD {{ number_format((float)$row['price'],2) }}</strong><a class="vj-hotel-btn" href="{{ route('programs.show',$p->id) }}">View program →</a></div></article>
@empty<div class="vj-hotel-panel">No available programs match your search.</div>@endforelse</div>
<nav class="vj-hotel-pages">@if($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">{{ __('Previous') }}</a>@endif<span>Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>@if($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">{{ __('Next') }}</a>@endif</nav>
<p><a class="vj-hotel-link" href="{{ route('programs.mine') }}">{{ __('My bookings') }}</a> · <a class="vj-hotel-link" href="{{ route('programs.favorites') }}">Saved programs</a> · <a class="vj-hotel-link" href="{{ route('programs.manage') }}">Manage programs</a> · <a class="vj-hotel-link" href="{{ route('owner.hotels') }}">Apply as a partner</a></p>

</div></main>
@endsection
