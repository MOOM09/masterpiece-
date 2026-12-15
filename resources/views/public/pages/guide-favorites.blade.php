@extends('public.layout')
@section('title','Saved guides | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/guides.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · TOUR GUIDES</span><h1>Saved guides</h1><p>Your shortlist of guides.</p></div></section><div class="vj-hotel-wrap">
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif
<div class="vj-hotel-results">@forelse($guides as $g) @include('public.pages.partials.guide-card',['g'=>$g]) <form method="POST" action="{{ route('guides.favorite',$g->id) }}">@csrf<input type="hidden" name="remove" value="1"><button class="vj-hotel-link">Remove</button></form>@empty<section class="vj-hotel-panel">No saved guides.</section>@endforelse</div><nav class="vj-hotel-pages">@if($guides->previousPageUrl())<a href="{{ $guides->previousPageUrl() }}">Previous</a>@endif<span>Page {{ $guides->currentPage() }} of {{ $guides->lastPage() }}</span>@if($guides->nextPageUrl())<a href="{{ $guides->nextPageUrl() }}">Next</a>@endif</nav>
</div></main>
@endsection
