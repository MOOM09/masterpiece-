@extends('public.layout')
@section('title', __('Tourism programs').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __("VISIT JORDAN · TOURISM PROGRAMS") }}</x-slot>
    {{ __("Explore Jordan together") }}
    <x-slot name="description">{{ __("Fixed departures, local tour operators and carefully planned itineraries.") }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="error" :error-bag="$errors" />
<x-public.service-notice type="status" />

<form class="vj-hotel-panel" method="GET"><h2>{{ __('Find your program') }}</h2><div class="vj-hotel-fields">
<label>{{ __('Search') }}<input name="q" value="{{ $d['q']??'' }}" maxlength="100" placeholder="{{ __('Program name') }}"></label>
<label>{{ __('Destination') }}<select name="city"><option value="">{{ __('All destinations') }}</option>@foreach(\App\Support\ProgramCatalog::CITIES as $k=>$v)<option value="{{ $k }}" @selected(($d['city']??'')===$k)>{{ $v }}</option>@endforeach</select></label>
<label>{{ __('Duration') }}<select name="type"><option value="">{{ __('All durations') }}</option><option value="day" @selected(($d['type']??'')==='day')>{{ __('Day trip') }}</option><option value="multi" @selected(($d['type']??'')==='multi')>{{ __('Multi-day') }}</option></select></label>
<label>{{ __('Departure date') }}<input type="date" name="date" value="{{ $d['date']??'' }}"></label>
<label>{{ __("Max price per person (JOD)") }}<input type="number" min="0" step="0.01" name="max_price" value="{{ $d['max_price']??'' }}"></label>
<label>{{ __('Sort') }}<select name="sort">@foreach(['price'=>'Lowest price','price_desc'=>'Highest price','duration'=>'Shortest duration'] as $k=>$v)<option value="{{ $k }}" @selected(($d['sort']??'price')===$k)>{{ $v }}</option>@endforeach</select></label>
<button class="vj-hotel-btn">{{ __('Search programs') }}</button><a class="vj-hotel-link" href="{{ route('public.catalog.programs') }}">{{ __('Reset filters') }}</a></div></form>
<h2>{{ $items->total() }} {{ __('available programs') }}</h2><div class="vj-hotel-results">
@forelse($items as $row)
@php
$p=$row['program'];
@endphp
<article class="vj-hotel-card"><img class="vj-hotel-card-photo" src="{{ \App\Support\PublicContent::image($p->images) }}" alt="{{ \App\Support\PublicContent::text($p->name) }}" loading="lazy"><div class="vj-hotel-card-body"><span class="vj-hotel-source">{{ $p->demo_key?'DEMO PROGRAM':'LOCAL TOUR OPERATOR' }}</span><h3>{{ \App\Support\PublicContent::text($p->name) }}</h3><p>{{ \App\Support\PublicContent::text($p->company->name) }} · {{ $p->duration_days }} day(s)</p><p>{{ \Illuminate\Support\Str::limit(\App\Support\PublicContent::text($p->description),160) }}</p><p>{{ __('Next:') }} {{ $row['next']->starts_at->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y, H:i') }} · {{ $row['next']->remaining() }} {{ __('seats') }}</p></div><div class="vj-hotel-card-price"><span class="vj-hotel-meta">{{ __("From / person") }}</span><strong>JOD {{ number_format((float)$row['price'],2) }}</strong><a class="vj-hotel-btn" href="{{ route('programs.show',$p->id) }}">{{ __("View program →") }}</a></div></article>
@empty<div class="vj-hotel-panel">{{ __("No available programs match your search.") }}</div>@endforelse</div>
<x-public.service-pagination :paginator="$items" :translated="true" />
<p><a class="vj-hotel-link" href="{{ route('programs.mine') }}">{{ __('My bookings') }}</a> · <a class="vj-hotel-link" href="{{ route('programs.favorites') }}">{{ __("Saved programs") }}</a> · <a class="vj-hotel-link" href="{{ route('programs.manage') }}">{{ __("Manage programs") }}</a> · <a class="vj-hotel-link" href="{{ route('owner.hotels') }}">{{ __("Apply as a partner") }}</a></p>

</div></main>
@endsection
