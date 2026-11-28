@extends('public.layout')
@section('title', $guide ? $guide->first_name.' '.$guide->last_name.' | Visit Jordan' : 'Tour Guides | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/plan/planCss/guides.css">
@endsection
@section('content')
@php($content = \App\Support\PublicContent::class)
<main>
<section class="vj-catalog-hero"><div><span>MEET YOUR LOCAL GUIDE</span><h1>{{ $guide ? $guide->first_name.' '.$guide->last_name : 'Tour Guides' }}</h1><a class="vj-back-light" href="{{ route('public.plan-tour-guides') }}">← All guides</a></div></section>
@if($guide)
<section class="vj-catalog vj-detail-grid">
<article><img class="vj-detail-image" src="{{ $content::image($guide->images,'images/profile.svg') }}" alt=""><h2>About your guide</h2><p class="vj-detail-copy">{{ $content::text($guide->bio) }}</p><h3>Qualifications</h3><p class="vj-detail-copy">{{ $content::text($guide->qualification) }}</p><h3>Destinations</h3><p>{{ $guide->places->map(fn($p)=>$content::text($p->name))->implode(', ') }}</p></article>
<aside class="vj-catalog-card vj-catalog-card-body"><h2>Guide information</h2><p>{{ $guide->years_of_experience }} years of experience</p><p>{{ implode(', ',array_filter($guide->languages ?? [],'is_string')) }}</p><p><strong>{{ $guide->price }} JOD / {{ $guide->price_unit }}</strong></p><p>Online booking is not available yet.</p></aside>
</section>
<section class="vj-catalog"><h2>Traveler reviews</h2>
@forelse($reviews as $review)<article class="vj-review"><strong>{{ $review->rating }}/5</strong><p>{{ $review->comment }}</p></article>@empty<p>No published reviews yet.</p>@endforelse
@include('public.partials.pagination',['paginator'=>$reviews])
</section>
@endif
</main>
@endsection
