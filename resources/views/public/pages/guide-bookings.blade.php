@extends('public.layout')
@section('title','My guide bookings | Visit Jordan')
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'guides']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">VISIT JORDAN · TOUR GUIDES</x-slot>
    My guide requests
    <x-slot name="description">Track approval, payment and your upcoming tours.</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="error" :error-bag="$errors" />
<x-public.service-notice type="status" />
<section class="vj-hotel-panel"><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>Guide</th><th>Time</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>@forelse($bookings as $b)<tr><td>{{ $b->booking_details['guide_name']??'Guide' }}</td><td>{{ $b->starts_at?->timezone('Asia/Amman')->format('d M Y H:i') }}</td><td>JOD {{ $b->total_amount }}</td><td>{{ $b->guide_request_status }} / {{ $b->status }}</td><td><a href="{{ route('guides.booking',$b->id) }}">Manage</a></td></tr>@empty<tr><td colspan="5">No guide bookings.</td></tr>@endforelse</tbody></table></div><x-public.service-pagination :paginator="$bookings" /></section><a href="{{ route('public.plan-tour-guides') }}">Explore guides</a>
</div></main>
@endsection
