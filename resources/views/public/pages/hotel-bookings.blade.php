@extends('public.layout')
@section('title','My hotel bookings | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>MY TRIP · TEST MODE</span><h1>My hotel bookings</h1><p>Track and manage your test stays.</p></div></section><div class="vj-hotel-wrap"><section class="vj-hotel-panel">
<p><a class="vj-hotel-link" href="{{ route('public.catalog.hotels') }}">← Find another hotel</a></p>
<div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>Hotel</th><th>Stay</th><th>Total</th><th>Booking</th><th>Payment</th><th></th></tr></thead><tbody>
@forelse($bookings as $b)<tr><td>{{ $b->booking_details['hotel_name']??'Hotel' }}</td><td>{{ $b->booking_details['check_in']??'' }} → {{ $b->booking_details['check_out']??'' }}</td><td>{{ $b->currency }} {{ $b->total_amount }}</td><td>{{ ucfirst($b->status) }}</td><td>{{ $b->payments->first()?->status??'Not started' }}</td><td><a class="vj-hotel-link" href="{{ route('hotels.booking',$b->id) }}">Manage</a></td></tr>
@empty<tr><td colspan="6">No hotel bookings yet.</td></tr>@endforelse</tbody></table></div>
<nav class="vj-hotel-pages">@if($bookings->previousPageUrl())<a href="{{ $bookings->previousPageUrl() }}">Previous</a>@endif<span>Page {{ $bookings->currentPage() }} of {{ $bookings->lastPage() }}</span>@if($bookings->nextPageUrl())<a href="{{ $bookings->nextPageUrl() }}">Next</a>@endif</nav>
</section></div></main>
@endsection
