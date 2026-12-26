@extends('public.layout')
@section('title','My hotel bookings | Visit Jordan')
@section('page_head')
<x-public.service-styles :styles="['hotel-booking']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">MY TRIP · TEST MODE</x-slot>
    My hotel bookings
    <x-slot name="description">Track and manage your test stays.</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap"><section class="vj-hotel-panel">
<p><a class="vj-hotel-link" href="{{ route('public.catalog.hotels') }}">← Find another hotel</a></p>
<div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>Hotel</th><th>Stay</th><th>Total</th><th>Booking</th><th>Payment</th><th></th></tr></thead><tbody>
@forelse($bookings as $b)<tr><td>{{ $b->booking_details['hotel_name']??'Hotel' }}</td><td>{{ $b->booking_details['check_in']??'' }} → {{ $b->booking_details['check_out']??'' }}</td><td>{{ $b->currency }} {{ $b->total_amount }}</td><td>{{ ucfirst($b->status) }}</td><td>{{ $b->payments->first()?->status??'Not started' }}</td><td><a class="vj-hotel-link" href="{{ route('hotels.booking',$b->id) }}">Manage</a></td></tr>
@empty<tr><td colspan="6">No hotel bookings yet.</td></tr>@endforelse</tbody></table></div>
<x-public.service-pagination :paginator="$bookings" />
</section></div></main>
@endsection
