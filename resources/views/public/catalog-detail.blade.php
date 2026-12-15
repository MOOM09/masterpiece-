@extends('public.layout')
@section('title', $card['name'].' | Visit Jordan')
@section('content')
@php($content = \App\Support\PublicContent::class)
<main><section class="vj-catalog-hero"><div><span>DISCOVER JORDAN</span><h1>{{ $card['name'] }}</h1><p>{{ $card['location'] }}</p><a href="{{ route('home') }}" class="vj-back-light">← Visit Jordan</a></div></section>
<section class="vj-catalog vj-detail-grid">
<article><img class="vj-detail-image" src="{{ $card['image'] }}" alt=""><h2>Discover {{ $card['name'] }}</h2><p class="vj-detail-copy">{{ $content::text($item->description) }}</p>
@if($kind === 'program')
<h2>Program itinerary</h2>
@forelse($activities as $activity)<article class="vj-review"><h3>Day {{ $activity->day_number }} · {{ $content::text($activity->name) }}</h3><p class="vj-detail-copy">{{ $content::text($activity->description) }}</p></article>@empty<p>No itinerary published yet.</p>@endforelse
@endif
</article>
<aside class="vj-catalog-card vj-catalog-card-body"><h2>Information</h2><p>{{ $card['detail'] }}</p><p>{{ $content::text($item->address ?? null) }}</p>
@if($card['url'])<p><a href="{{ $card['url'] }}" target="_blank" rel="noopener noreferrer">More information ↗</a></p>@endif
@if(in_array($kind,['hotel','restaurant','program']))<p>Online booking is not available yet.</p>@endif
</aside></section>
@auth @if(!auth()->user()->isAdmin()&&auth()->user()->isFullyVerified()&&in_array($kind,['hotel','restaurant','place'],true))
@php $saved=auth()->user()->favorites()->where('target_type',$kind)->where('target_id',(string)$item->id)->where('source','local')->exists(); @endphp
<form method="POST" action="{{ route('favorites.toggle',[$kind,$item->id]) }}">@csrf @if($saved)<input type="hidden" name="remove" value="1">@endif<button class="vj-hotel-btn">{{ $saved?__('Remove from favorites'):__('Save to favorites') }}</button></form>
@endif @endauth

@if($reviews)<section class="vj-catalog"><h2>Traveler reviews</h2>@forelse($reviews as $review)<article class="vj-review"><strong>{{ $review->rating }}/5</strong><p dir="auto">{{ \App\Support\TranslationFields::localized($review,'comment') }}</p>@if($review->comment && \App\Support\TranslationFields::localized($review,'comment')!==$review->comment)<details><summary>{{ __('Original text') }}</summary><p dir="auto">{{ $review->comment }}</p></details>@endif@if($review->owner_reply!==null)<p><strong>Partner reply:</strong> {{ \App\Support\TranslationFields::localized($review,'owner_reply') }}@if(\App\Support\TranslationFields::localized($review,'owner_reply')!==$review->owner_reply)<details><summary>{{ __('Original text') }}</summary><p dir="auto">{{ $review->owner_reply }}</p></details>@endif</p>@endif</article>@empty<p>No published reviews yet.</p>@endforelse
@include('public.partials.pagination',['paginator'=>$reviews])</section>@endif
</main>
@endsection
