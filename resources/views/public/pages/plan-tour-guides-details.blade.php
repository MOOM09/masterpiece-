@extends('public.layout')
@section('title', 'Tour Guide Profile | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/plan/planCss/guides.css">

@endsection
@section('content')
@php($content = \App\Support\PublicContent::class)

<a class="tgSkip" href="#tgMain">Skip to main content</a>

<main id="tgMain" data-guide-details>
 <section class="tgDetailBanner" aria-labelledby="tgDetailTitle"><div class="tgWrap tgDetailBannerInner"><p class="tgHeroOverline"><span class="tgHeroLine"></span> MEET YOUR LOCAL GUIDE</p><h1 id="tgDetailTitle">Meet the <em>person.</em><br>Discover the place.</h1><p>A closer look at the people and passions behind the journey.</p></div></section>
 <div class="tgBreadcrumb"><div class="tgWrap"><a href="/">Home</a><span aria-hidden="true">/</span><a href="/plan/tour-guides">Tour Guides</a><span aria-hidden="true">/</span><strong>{{ $guide ? $guide->first_name." ".$guide->last_name : "Guide profile" }}</strong></div></div>
 <section class="tgDetailBody tgWrap">
<a href="{{ route('public.plan-tour-guides') }}" class="tgBackLink">← Back to all tour guides</a>
@if($guide)
<div class="tgProfileTop"><div class="tgProfilePortrait"><img src="{{ $content::image($guide->images,'images/profile.svg') }}" alt="{{ $guide->first_name }} {{ $guide->last_name }}" style="width:100%;height:100%;object-fit:cover"></div><div class="tgProfileContent"><p class="tgProfileKicker">MEET YOUR GUIDE</p><h2>{{ $guide->first_name }} {{ $guide->last_name }}</h2><p class="tgProfileBio">{{ $content::text($guide->bio) }}</p><div class="tgProfileStats"><div class="tgProfileStat"><strong>{{ $guide->years_of_experience }}</strong><span>Years' experience</span></div><div class="tgProfileStat"><strong>{{ $guide->places->count() }}</strong><span>Destinations</span></div><div class="tgProfileStat"><strong>{{ count($guide->languages ?? []) }}</strong><span>Languages</span></div></div></div></div>
<div class="tgProfileColumns"><div><section class="tgProfileBox"><h3>About the guide</h3><p>{{ $content::text($guide->bio) }}</p></section><section class="tgProfileBox"><h3>Qualifications & specialization</h3><p>{{ $content::text($guide->qualification) }}</p></section><section class="tgProfileBox"><h3>Traveler reviews</h3>@forelse($reviews as $review)<article class="vj-review"><strong>{{ $review->rating }}/5</strong><p>{{ $review->comment }}</p></article>@empty<p>No published reviews yet.</p>@endforelse @include('public.partials.pagination',['paginator'=>$reviews])</section></div>
<div><section class="tgProfileBox"><h3>Destinations covered</h3><div class="tgChipList">@foreach($guide->places as $place)<span class="tgChip">{{ $content::text($place->name) }}</span>@endforeach</div></section><section class="tgProfileBox"><h3>Languages spoken</h3><div class="tgChipList">@foreach(array_filter($guide->languages ?? [],'is_string') as $lang)<span class="tgChip">{{ $lang }}</span>@endforeach</div></section><section class="tgContactBox"><h3>Guide information</h3><p><strong>{{ $guide->price }} JOD / {{ $guide->price_unit }}</strong></p><p>Online booking is not available yet.</p></section></div></div>
@else<div class="tgError"><h2>Choose a guide</h2><p>Browse published guide profiles.</p></div>@endif
</section>
</main>
@endsection
