@extends('public.layout')
@section('title',__('Favorites').' | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}">
<link rel="stylesheet" href="{{ asset('css/owner-dashboard.css') }}">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><h1>{{ __('Favorites') }}</h1></div></section><div class="vj-hotel-wrap">
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
<section class="vj-hotel-panel">@forelse($favorites as $f)
<article class="program-day"><h3>{{ $f->target_snapshot['name']??('#'.$f->target_id) }}</h3><p>{{ __(ucfirst(str_replace('_',' ',$f->target_type))) }}</p>
@if($f->source==='local')
@php
$link=match($f->target_type){'tour_guide'=>route('public.plan-tour-guides-details',['id'=>$f->target_id]),'tourism_program'=>route('programs.show',$f->target_id),default=>route('public.catalog-detail',['kind'=>$f->target_type,'id'=>$f->target_id])};
@endphp
<a href="{{ $link }}">{{ __('View details') }}</a>
@endif
<form method="POST" action="{{ route('favorites.remove',$f->id) }}">@csrf @method('DELETE')<button class="vj-hotel-btn">{{ __('Remove') }}</button></form></article>
@empty<p>{{ __('No favorites yet.') }}</p>@endforelse
@include('public.partials.pagination',['paginator'=>$favorites])
</section>
</div></main>
@endsection