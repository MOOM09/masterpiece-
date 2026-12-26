@extends('public.layout')
@section('title','My local flight bookings | Visit Jordan')
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'owner-dashboard']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">VISIT JORDAN · PARTNER SERVICES</x-slot>
    My local flight bookings
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="status" />
<x-public.service-notice type="error" :error-bag="$errors" />
<section class="vj-hotel-panel">@forelse($bookings as $b)<article class="program-day"><h3>{{ $b->booking_details['flight_number']??'' }} · {{ $b->booking_details['origin']??'' }} → {{ $b->booking_details['destination']??'' }}</h3><p>{{ $b->status }} · {{ $b->currency }} {{ $b->total_amount }}</p><a href="{{ route('local-flights.booking',$b->id) }}">View booking #{{ $b->id }}</a></article>@empty<p>No bookings yet.</p>@endforelse<x-public.service-pagination :paginator="$bookings" /></section>
</div></main>
@endsection
