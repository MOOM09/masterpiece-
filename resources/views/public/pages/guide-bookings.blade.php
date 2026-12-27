@extends('public.layout')
@section('title', __('My guide bookings').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'guides']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __('VISIT JORDAN · TOUR GUIDES') }}</x-slot>
    {{ __('My guide requests') }}
    <x-slot name="description">{{ __('Track approval, payment and your upcoming tours.') }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="error" :error-bag="$errors" />
<x-public.service-notice type="status" />
<section class="vj-hotel-panel"><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>{{ __('Guide') }}</th><th>{{ __('Time') }}</th><th>{{ __('Total') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead><tbody>@forelse($bookings as $b)<tr><td>{{ $b->booking_details['guide_name']??'Guide' }}</td><td>{{ $b->starts_at?->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }}</td><td>JOD {{ $b->total_amount }}</td><td>{{ $b->guide_request_status }} / {{ __($b->status) }}</td><td><a href="{{ route('guides.booking',$b->id) }}">{{ __('Manage') }}</a></td></tr>@empty<tr><td colspan="5">{{ __('No guide bookings.') }}</td></tr>@endforelse</tbody></table></div><x-public.service-pagination :paginator="$bookings" /></section><a href="{{ route('public.plan-tour-guides') }}">{{ __('Explore guides') }}</a>
</div></main>
@endsection
