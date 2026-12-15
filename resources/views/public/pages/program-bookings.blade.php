@extends('public.layout')
@section('title','My programs | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · TOURISM PROGRAMS</span><h1>My program bookings</h1><p>Track your fixed-date trips and test payments.</p></div></section><div class="vj-hotel-wrap">
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif

<section class="vj-hotel-panel"><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>Program</th><th>Departure</th><th>Seats</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>@forelse($bookings as $b)<tr><td>{{ $b->booking_details['program_name']??'Program' }}</td><td>{{ $b->starts_at?->timezone('Asia/Amman')->format('d M Y H:i') }}</td><td>{{ $b->party_size }}</td><td>JOD {{ $b->total_amount }}</td><td>{{ $b->status }}</td><td><a href="{{ route('programs.booking',$b->id) }}">Manage</a></td></tr>@empty<tr><td colspan="6">No bookings yet</td></tr>@endforelse</tbody></table></div><nav class="vj-hotel-pages">@if($bookings->previousPageUrl())<a href="{{ $bookings->previousPageUrl() }}">Previous</a>@endif<span>Page {{ $bookings->currentPage() }} of {{ $bookings->lastPage() }}</span>@if($bookings->nextPageUrl())<a href="{{ $bookings->nextPageUrl() }}">Next</a>@endif</nav></section><a class="vj-hotel-link" href="{{ route('public.catalog.programs') }}">Explore programs</a>
</div></main>
@endsection
