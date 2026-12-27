@extends('public.layout')
@section('title', __('My programs').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __('VISIT JORDAN · TOURISM PROGRAMS') }}</x-slot>
    {{ __('My program bookings') }}
    <x-slot name="description">{{ __('Track your fixed-date trips and test payments.') }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="error" :error-bag="$errors" />
<x-public.service-notice type="status" />

<section class="vj-hotel-panel"><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>{{ __('Program') }}</th><th>{{ __('Departure') }}</th><th>{{ __('Seats') }}</th><th>{{ __('Total') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead><tbody>@forelse($bookings as $b)<tr><td>{{ $b->booking_details['program_name']??'Program' }}</td><td>{{ $b->starts_at?->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }}</td><td>{{ $b->party_size }}</td><td>JOD {{ $b->total_amount }}</td><td>{{ __($b->status) }}</td><td><a href="{{ route('programs.booking',$b->id) }}">{{ __('Manage') }}</a></td></tr>@empty<tr><td colspan="6">{{ __('No bookings yet') }}</td></tr>@endforelse</tbody></table></div><x-public.service-pagination :paginator="$bookings" /></section><a class="vj-hotel-link" href="{{ route('public.catalog.programs') }}">{{ __('Explore programs') }}</a>
</div></main>
@endsection
