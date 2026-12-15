@extends('public.layout')
@section('title','Tour guides | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/guides.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · TOUR GUIDES</span><h1>Explore Jordan with a guide</h1><p>Choose a guide, request your preferred time and pay only after approval.</p></div></section><div class="vj-hotel-wrap">
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif

<form class="vj-hotel-panel" method="GET"><h2>{{ __('Find a guide') }}</h2><div class="vj-hotel-fields">
<label>{{ __('Name') }}<input name="q" maxlength="100" value="{{ $d['q']??'' }}"></label>
<label>{{ __('Governorate') }}<select name="governorate"><option value="">{{ __('All governorates') }}</option>@foreach($governorates as $gov)<option value="{{ $gov->id }}" @selected((string)($d['governorate']??'')===(string)$gov->id)>{{ \App\Support\PublicContent::text($gov->name) }}</option>@endforeach</select></label>
<label>{{ __('Language') }}<select name="language"><option value="">{{ __('Any language') }}</option>@foreach(\App\Support\GuideCatalog::LANGUAGES as $v)<option @selected(($d['language']??'')===$v)>{{ $v }}</option>@endforeach</select></label>
<label>{{ __('Specialty') }}<select name="specialty"><option value="">{{ __('All specialties') }}</option>@foreach(\App\Support\GuideCatalog::SPECIALTIES as $v)<option @selected(($d['specialty']??'')===$v)>{{ $v }}</option>@endforeach</select></label>
<label>{{ __('Rate unit') }}<select name="unit"><option value="hour" @selected(($d['unit']??'hour')==='hour')>{{ __('Hour') }}</option><option value="day" @selected(($d['unit']??'')==='day')>{{ __('Full day') }}</option></select></label>
<label>Max rate (JOD)<input type="number" min="0" step="0.01" name="max_price" value="{{ $d['max_price']??'' }}"></label>
<label>{{ __('Group size') }}<input type="number" min="1" max="30" name="guests" value="{{ $d['guests']??'' }}"></label>
<label>{{ __('Sort') }}<select name="sort"><option value="price" @selected(($d['sort']??'price')==='price')>Lowest rate</option><option value="experience" @selected(($d['sort']??'')==='experience')>Most experience</option></select></label>
<button class="vj-hotel-btn">{{ __('Search guides') }}</button><a class="vj-hotel-link" href="{{ route('public.plan-tour-guides') }}">{{ __('Reset') }}</a></div></form>
<h2>{{ $guides->total() }} guides</h2><div class="vj-hotel-results">@forelse($guides as $g)
@include('public.pages.partials.guide-card',['g'=>$g])
@empty<div class="vj-hotel-panel">No matching guides.</div>@endforelse</div>
<nav class="vj-hotel-pages">@if($guides->previousPageUrl())<a href="{{ $guides->previousPageUrl() }}">{{ __('Previous') }}</a>@endif<span>Page {{ $guides->currentPage() }} of {{ $guides->lastPage() }}</span>@if($guides->nextPageUrl())<a href="{{ $guides->nextPageUrl() }}">{{ __('Next') }}</a>@endif</nav><p><a href="{{ route('guides.dashboard') }}">Become a guide</a> · <a href="{{ route('guides.mine') }}">My requests and bookings</a> · <a href="{{ route('guides.favorites') }}">Saved guides</a></p>
</div></main>
@endsection
