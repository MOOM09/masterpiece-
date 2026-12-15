@extends('public.layout')
@section('title',__('My bookings').' | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}">
<link rel="stylesheet" href="{{ asset('css/owner-dashboard.css') }}">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><h1>{{ __('My bookings') }}</h1></div></section><div class="vj-hotel-wrap">
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
<section class="vj-hotel-panel"><nav class="owner-nav"><a href="{{ route('bookings.index') }}">{{ __('My bookings') }}</a><a href="{{ route('favorites.index') }}">{{ __('Favorites') }}</a><a href="{{ route('visit.notifications') }}">{{ __('Notifications') }}</a><a href="{{ route('traveler.profile') }}">{{ __('Profile') }}</a></nav>
<div class="owner-stats">@foreach(['pending','confirmed','completed','cancelled','failed'] as $s)<div><span>{{ __(ucfirst($s)) }}</span><strong>{{ $counts[$s]??0 }}</strong></div>@endforeach</div>
<form method="GET"><div class="vj-hotel-fields"><label>{{ __('Type') }}<select name="type"><option value="">{{ __('All services') }}</option>@foreach(['hotel','restaurant','flight','tour_guide','tourism_program'] as $t)<option value="{{ $t }}" @selected(($d['type']??'')===$t)>{{ __(ucfirst(str_replace('_',' ',$t))) }}</option>@endforeach</select></label><label>{{ __('Status') }}<select name="status"><option value="">{{ __('All statuses') }}</option>@foreach(['pending','confirmed','completed','cancelled','failed'] as $s)<option value="{{ $s }}" @selected(($d['status']??'')===$s)>{{ __(ucfirst($s)) }}</option>@endforeach</select></label><button class="vj-hotel-btn">{{ __('Search') }}</button></div></form></section>
<section class="vj-hotel-panel"><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>{{ __('Booking') }}</th><th>{{ __('Type') }}</th><th>{{ __('Status') }}</th><th>{{ __('Total') }}</th><th>{{ __('Payment') }}</th><th></th></tr></thead><tbody>@forelse($bookings as $b)<tr><td>#{{ $b->id }}<br>{{ $b->external_booking_reference }}</td><td>{{ __(ucfirst(str_replace('_',' ',$b->booking_type))) }}</td><td>{{ __(ucfirst($b->status)) }}<br>{{ $b->guide_request_status?__(ucfirst($b->guide_request_status)):'' }}</td><td dir="ltr">{{ $b->currency }} {{ $b->total_amount }}</td><td>{{ $b->payments->first()?->status?__(ucfirst($b->payments->first()->status)):__('Not started') }}</td><td><a href="{{ route('bookings.show',$b->id) }}">{{ __('View booking') }}</a></td></tr>@empty<tr><td colspan="6">{{ __('No bookings yet.') }}</td></tr>@endforelse</tbody></table></div>
@include('public.partials.pagination',['paginator'=>$bookings])
</section>
</div></main>
@endsection