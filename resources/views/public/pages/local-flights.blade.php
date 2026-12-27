@extends('public.layout')
@section('title', __('Local partner flights').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'owner-dashboard']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __("VISIT JORDAN · PARTNER SERVICES") }}</x-slot>
    {{ __('Local partner flights') }}
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="status" />
<x-public.service-notice type="error" :error-bag="$errors" />

<p><a href="{{ route('public.plan-getting-here') }}">{{ __("← Duffel flight search") }}</a> · <a href="{{ route('local-flights.mine') }}">{{ __('My local flight bookings') }}</a></p>
<section class="vj-hotel-panel"><p>{{ __("One-way test offers. No real airline ticket is issued. All dates/times are in Jordan time.") }}</p><form method="GET"><div class="vj-hotel-fields">
<label>{{ __('Origin') }}<input name="origin" maxlength="3" pattern="[A-Z]{3}" value="{{ $d['origin']??'' }}"></label><label>{{ __('Destination') }}<input name="destination" maxlength="3" pattern="[A-Z]{3}" value="{{ $d['destination']??'' }}"></label><label>{{ __('Departure date') }}<input type="date" name="date" value="{{ $d['date']??'' }}"></label><label>{{ __('Travelers') }}<input type="number" name="adults" min="1" max="9" value="{{ $d['adults']??1 }}"></label><button class="vj-hotel-btn">{{ __('Search') }}</button></div></form></section>
@forelse($flights as $f)<section class="vj-hotel-panel"><h2>{{ $f->flight_number }} · {{ $f->origin }} → {{ $f->destination }}</h2><p>{{ \App\Support\PublicContent::text($f->company->name) }} · {{ $f->starts_at->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }} – {{ $f->ends_at->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }}</p><p>JOD {{ $f->price_per_person }} per traveler · {{ $f->remaining() }} {{ __('seats remaining') }}</p>
@if($f->remaining()>0) @auth @if(!auth()->user()->isAdmin()&&auth()->user()->isFullyVerified())
<form method="POST" action="{{ route('local-flights.checkout',$f->id) }}">@csrf<input type="hidden" name="checkout_key" value="{{ \Illuminate\Support\Str::uuid() }}"><input type="hidden" name="price" value="{{ $f->price_per_person }}"><div class="vj-hotel-fields"><label>{{ __('Travelers') }}<input type="number" min="1" max="{{ min(9,$f->remaining()) }}" name="party_size" value="{{ min($d['adults']??1,$f->remaining()) }}" required></label><label><input type="checkbox" name="accept" value="1" required> {{ __('Test booking only; no ticket issued.') }}</label><button class="vj-hotel-btn">{{ __('Book & pay (test)') }}</button></div></form>@endif @else<a href="{{ route('login') }}">{{ __("Log in to book") }}</a>@endauth @else<p>{{ __("Sold out.") }}</p>@endif</section>@empty<section class="vj-hotel-panel">{{ __('No local flights found.') }}</section>@endforelse
<x-public.service-pagination :paginator="$flights" :translated="true" />
</div></main>
@endsection
