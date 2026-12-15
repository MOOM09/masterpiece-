@extends('public.layout')
@section('title','Saved programs | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · TOURISM PROGRAMS</span><h1>Saved programs</h1><p>Keep your favorite itineraries together.</p></div></section><div class="vj-hotel-wrap">
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif
<section class="vj-hotel-panel">@forelse($programs as $p)<article class="program-day"><h3><a href="{{ route('programs.show',$p->id) }}">{{ \App\Support\PublicContent::text($p->name) }}</a></h3><p>{{ $p->duration_days }} days</p><form action="{{ route('programs.favorite',$p->id) }}" method="POST">@csrf<input type="hidden" name="remove" value="1"><button class="vj-hotel-btn">Remove</button></form></article>@empty<p>No saved programs.</p>@endforelse <nav class="vj-hotel-pages">@if($programs->previousPageUrl())<a href="{{ $programs->previousPageUrl() }}">Previous</a>@endif<span>Page {{ $programs->currentPage() }} of {{ $programs->lastPage() }}</span>@if($programs->nextPageUrl())<a href="{{ $programs->nextPageUrl() }}">Next</a>@endif</nav></section><a class="vj-hotel-link" href="{{ route('public.catalog.programs') }}">Explore programs</a>
</div></main>
@endsection
