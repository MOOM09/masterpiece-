@extends('public.layout')
@section('title','My programs | Visit Jordan')
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">VISIT JORDAN · TOURISM PROGRAMS</x-slot>
    My program bookings
    <x-slot name="description">Track your fixed-date trips and test payments.</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="error" :error-bag="$errors" />
<x-public.service-notice type="status" />

<section class="vj-hotel-panel"><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>Program</th><th>Departure</th><th>Seats</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>@forelse($bookings as $b)<tr><td>{{ $b->booking_details['program_name']??'Program' }}</td><td>{{ $b->starts_at?->timezone('Asia/Amman')->format('d M Y H:i') }}</td><td>{{ $b->party_size }}</td><td>JOD {{ $b->total_amount }}</td><td>{{ $b->status }}</td><td><a href="{{ route('programs.booking',$b->id) }}">Manage</a></td></tr>@empty<tr><td colspan="6">No bookings yet</td></tr>@endforelse</tbody></table></div><x-public.service-pagination :paginator="$bookings" /></section><a class="vj-hotel-link" href="{{ route('public.catalog.programs') }}">Explore programs</a>
</div></main>
@endsection
