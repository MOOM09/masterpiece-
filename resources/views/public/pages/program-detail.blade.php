@extends('public.layout')
@section('title','Program details | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · TOURISM PROGRAMS</span><h1>{{ \App\Support\PublicContent::text($p->name) }}</h1><p>{{ \App\Support\PublicContent::text($p->company->name) }} · {{ $p->duration_days }} day(s)</p></div></section><div class="vj-hotel-wrap">
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif

<p class="program-back"><a class="vj-hotel-link" href="{{ route('public.catalog.programs') }}">← All programs</a></p>
@if($p->demo_key)<p class="vj-hotel-alert">Educational demo itinerary. Not a real commercial tour.</p>@endif
<img class="program-cover" src="{{ \App\Support\PublicContent::image($p->images) }}" alt="{{ \App\Support\PublicContent::text($p->name) }}">
<section class="vj-hotel-panel"><h2>{{ __('Overview') }}</h2><p>{{ \App\Support\PublicContent::text($p->description) }}</p>
<p>Destinations: @foreach($p->destinations??[] as $city){{ \App\Support\ProgramCatalog::CITIES[$city]??$city }}@if(!$loop->last) · @endif @endforeach</p>
<h3>What's included</h3><div class="program-chips">@foreach(\App\Support\ProgramCatalog::INCLUSIONS as $key=>$label)<span>{{ in_array($key,$p->inclusions??[],true)?'✓':'–' }} {{ $label }}{{ in_array($key,$p->inclusions??[],true)?' included':' not included' }}</span>@endforeach</div>
@auth @if(!auth()->user()->isAdmin() && auth()->user()->is_active && auth()->user()->isFullyVerified())
<form method="POST" action="{{ route('programs.favorite',$p->id) }}" style="margin-top:18px">@csrf @if($favorite)<input type="hidden" name="remove" value="1">@endif<button class="vj-hotel-btn">{{ $favorite?'Remove from saved':'Save program' }}</button></form>@endif @endauth
</section>
<section class="vj-hotel-panel"><h2>{{ __('Day-by-day itinerary') }}</h2>@foreach($p->activities->groupBy('day_number') as $day=>$activities)<div class="program-day"><h3>Day {{ $day }}</h3>@foreach($activities as $a)<h4>{{ \App\Support\PublicContent::text($a->name) }}</h4><p class="vj-hotel-meta">{{ \App\Support\ProgramCatalog::CITIES[$a->destination]??'' }}</p><p>{{ \App\Support\PublicContent::text($a->description) }}</p>@endforeach</div>@endforeach</section>
<section class="vj-hotel-panel"><h2>{{ __('Choose a fixed departure') }}</h2><p>Full test refund if cancelled at least 48 hours before departure. No online refund for later cancellations. Times in Jordan (Asia/Amman).</p>
@forelse($departures as $row)
@php
$dep=$row['departure'];
@endphp
<article class="program-day"><h3>{{ $dep->starts_at->timezone('Asia/Amman')->format('d M Y, H:i') }} → {{ $dep->ends_at->timezone('Asia/Amman')->format('d M Y, H:i') }}</h3><p>{{ $row['remaining'] }} seats · JOD {{ number_format((float)$dep->price_per_person,2) }} per person</p>
@if($row['remaining']>0)
@auth @if(!auth()->user()->isAdmin() && auth()->user()->is_active && auth()->user()->isFullyVerified())
<form method="POST" action="{{ route('programs.checkout',$dep->id) }}" class="program-checkout" data-price="{{ $dep->price_per_person }}">@csrf<input type="hidden" name="price" value="{{ $dep->price_per_person }}"><input type="hidden" name="checkout_key" value="{{ \Illuminate\Support\Str::uuid() }}"><div class="vj-hotel-fields"><label>{{ __('Travelers') }}<input name="party_size" type="number" min="1" max="{{ min(20,$row['remaining']) }}" value="1" required></label><p>Total: <strong class="program-total">JOD {{ number_format((float)$dep->price_per_person,2) }}</strong></p><label class="program-consent"><input type="checkbox" name="accept" value="1" required> Accept cancellation policy and test mode</label><button class="vj-hotel-btn">Book &amp; pay (test)</button></div></form>
@else<p>Verified traveler account required.</p>@endif
@else<a class="vj-hotel-btn" href="{{ route('login') }}">{{ __('Sign in to book') }}</a>@endauth
@else<p>{{ __('Sold out') }}</p>@endif</article>
@empty<p>No upcoming departures.</p>@endforelse</section>
<section class="vj-hotel-panel"><h2>{{ __('Verified traveler reviews') }}</h2>@forelse($reviews as $review)<article class="program-day"><strong>{{ $review->rating }}/5</strong><p dir="auto">{{ \App\Support\TranslationFields::localized($review,'comment') }}</p>@if($review->comment && \App\Support\TranslationFields::localized($review,'comment')!==$review->comment)<details><summary>{{ __('Original text') }}</summary><p dir="auto">{{ $review->comment }}</p></details>@endif@if($review->owner_reply!==null)<p><strong>{{ __('Partner reply:') }}</strong> {{ \App\Support\TranslationFields::localized($review,'owner_reply') }}@if(\App\Support\TranslationFields::localized($review,'owner_reply')!==$review->owner_reply)<details><summary>{{ __('Original text') }}</summary><p dir="auto">{{ $review->owner_reply }}</p></details>@endif</p>@endif</article>@empty<p>{{ __('No reviews yet.') }}</p>@endforelse <nav class="vj-hotel-pages">@if($reviews->previousPageUrl())<a href="{{ $reviews->previousPageUrl() }}">{{ __('Previous') }}</a>@endif<span>Page {{ $reviews->currentPage() }} of {{ $reviews->lastPage() }}</span>@if($reviews->nextPageUrl())<a href="{{ $reviews->nextPageUrl() }}">{{ __('Next') }}</a>@endif</nav></section>
<script src="{{ asset('js/programs.js') }}?v=1" defer></script>

</div></main>
@endsection
