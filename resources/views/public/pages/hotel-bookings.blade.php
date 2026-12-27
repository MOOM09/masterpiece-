@extends('public.layout')
@section('title', __('My hotel bookings').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __('MY TRIP · TEST MODE') }}</x-slot>
    {{ __('My hotel bookings') }}
    <x-slot name="description">{{ __('Track and manage your test stays.') }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap"><section class="vj-hotel-panel">
<p><a class="vj-hotel-link" href="{{ route('public.catalog.hotels') }}">{{ __('← Find another hotel') }}</a></p>
<div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>{{ __('Hotel') }}</th><th>{{ __('Stay') }}</th><th>{{ __('Total') }}</th><th>{{ __('Booking') }}</th><th>{{ __('Payment') }}</th><th></th></tr></thead><tbody>
@forelse($bookings as $b)<tr><td>{{ $b->booking_details['hotel_name']??'Hotel' }}</td><td>{{ $b->booking_details['check_in']??'' }} → {{ $b->booking_details['check_out']??'' }}</td><td>{{ $b->currency }} {{ $b->total_amount }}</td><td>{{ ucfirst($b->status) }}</td><td>{{ $b->payments->first()?->status??'Not started' }}</td><td><a class="vj-hotel-link" href="{{ route('hotels.booking',$b->id) }}">{{ __('Manage') }}</a></td></tr>
@empty<tr><td colspan="6">{{ __('No hotel bookings yet.') }}</td></tr>@endforelse</tbody></table></div>
<x-public.service-pagination :paginator="$bookings" />
</section></div></main>
@endsection
