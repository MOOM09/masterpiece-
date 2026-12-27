@extends(auth()->user()->isOwner() ? 'public.partner-layout' : 'public.layout')
@section('title', __('Owner hotels').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking']" />
@endsection
@section('content')
<div class="partner-hotel-management">
<header class="partner-hotel-heading"><div><h1>{{ __('Hotels') }}</h1><p>{{ __('Manage your hotel listings, rooms, prices, inventory and test reservations.') }}</p></div><a class="partner-primary" href="{{ route('owner.dashboard',['section'=>'add']) }}">+ {{ __('Add establishment') }}</a></header>
<x-public.service-notice type="status" />
<x-public.service-notice type="error" :error-bag="$errors" />
@if($owner?->establishmentApplications()->exists() && $owner->approval_status !== 'approved')<p><a href="{{ route('owner.dashboard') }}">{{ __('View application') }}</a></p>
@elseif(!$owner || $owner->approval_status==='rejected')
<section class="vj-hotel-panel"><h2>{{ __('Apply as an owner') }}</h2>
@if($owner?->rejection_reason)<p>{{ $owner->rejection_reason }}</p>@endif
<form method="POST" action="{{ route('owner.apply') }}">@csrf<div class="vj-hotel-fields"><label>{{ __('Business name') }}<input name="business_name" value="{{ old('business_name',$owner?->business_name) }}" required maxlength="255"></label><button class="vj-hotel-btn">{{ __('Submit application') }}</button></div></form></section>
@elseif($owner->approval_status!=='approved')
<section class="vj-hotel-panel"><h2>{{ __('Application pending') }}</h2><p>{{ __('An administrator must approve your owner account before you can list a hotel.') }}</p></section>
@else
@if($selectedHotel)
@php
$hotel = $selectedHotel;
$tab = request('tab', 'overview');
$tabs = ['overview'=>'Overview','rooms'=>'Rooms','bookings'=>'Bookings','gallery'=>'Gallery','reviews'=>'Reviews','settings'=>'Settings'];
if (!is_string($tab) || !array_key_exists($tab, $tabs)) $tab = 'overview';
@endphp
<div class="partner-card partner-hotel-selector"><label for="managed-hotel">{{ __('Hotel') }}</label><form method="GET" action="{{ route('owner.hotels') }}"><input type="hidden" name="tab" value="{{ $tab }}"><select id="managed-hotel" name="hotel" onchange="this.form.requestSubmit()">@foreach($hotels as $option)<option value="{{ $option->id }}" @selected($hotel->id === $option->id)>{{ \App\Support\PublicContent::text($option->name) }}</option>@endforeach</select><noscript><button class="partner-primary">{{ __('Apply filters') }}</button></noscript></form></div>
<nav class="partner-hotel-tabs" aria-label="{{ __('Hotels') }}">@foreach($tabs as $key=>$label)<a href="{{ route('owner.hotels',['hotel'=>$hotel->id,'tab'=>$key]) }}" @class(['active'=>$tab===$key]) @if($tab===$key) aria-current="page" @endif>{{ __($label) }}</a>@endforeach</nav>
@if($tab === 'overview')
<section class="partner-card partner-hotel-summary"><div><h2>{{ \App\Support\PublicContent::text($hotel->name) }}</h2><p>{{ \App\Support\PublicContent::text($hotel->description) }}</p><p>{{ __('Status') }}: {{ __($hotel->approval_status) }} · {{ __($hotel->is_active?'Active':'Hidden') }}</p></div>@if(!empty($hotel->images))<img src="{{ \App\Support\PublicContent::image($hotel->images) }}" alt="{{ \App\Support\PublicContent::text($hotel->name) }}">@endif</section>
<div class="partner-hotel-metrics"><section class="partner-card"><p>{{ __('Room type') }}</p><h2>{{ $hotel->rooms->count() }}</h2></section><section class="partner-card"><p>{{ __('Number of rooms') }}</p><h2>{{ $hotel->rooms->sum('stock') }}</h2></section><section class="partner-card"><p>{{ __('Bookings') }}</p><h2>{{ $bookings->total() }}</h2></section></div>
@elseif($tab === 'reviews')
@include('public.partner.activity-reviews')
@elseif($tab === 'settings')
<section class="partner-card"><h2>{{ __('Edit hotel information') }}</h2><form method="POST" enctype="multipart/form-data" action="{{ route('owner.hotels.update',$hotel->id) }}">@csrf @method('PUT') @include('public.pages.partials.hotel-owner-form',['hotel'=>$hotel])</form></section>
@elseif($tab === 'gallery')
<section class="partner-card"><h2>{{ __('Gallery') }}</h2><div class="partner-hotel-gallery">@foreach($hotel->images ?? [] as $image)<img src="{{ \App\Support\PublicContent::image([$image]) }}" alt="{{ \App\Support\PublicContent::text($hotel->name) }}">@endforeach</div><a href="{{ route('owner.hotels',['hotel'=>$hotel->id,'tab'=>'settings']) }}">{{ __('Edit hotel information') }}</a></section>
@elseif($tab === 'rooms')
<section class="partner-card"><h3 style="margin-top:24px">{{ __('Room inventory') }}</h3>
@foreach($hotel->rooms as $room)
<details style="border-top:1px solid #eee;padding:13px 0"><summary>{{ $room->name }} · {{ $room->stock }} rooms · {{ $room->currency }} {{ $room->nightly_price }}{{ __('/night') }}</summary><form method="POST" action="{{ route('owner.rooms.update',[$hotel->id,$room->id]) }}" style="margin-top:14px">@csrf @method('PUT') @include('public.pages.partials.hotel-room-form',['room'=>$room])</form></details>
@endforeach
<details style="margin-top:15px"><summary>{{ __('Add room type') }}</summary><form method="POST" action="{{ route('owner.rooms.store',$hotel->id) }}" style="margin-top:14px">@csrf @include('public.pages.partials.hotel-room-form',['room'=>null])</form></details>
</section>
@elseif($tab === 'bookings')
<section class="vj-hotel-panel"><h2>{{ __('Local reservations') }}</h2><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>{{ __('Hotel') }}</th><th>{{ __('Room') }}</th><th>{{ __('Check-in') }}</th><th>{{ __('Check-out') }}</th><th>{{ __('Guests') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Status') }}</th></tr></thead><tbody>
@forelse($bookings as $b)<tr><td>{{ \App\Support\PublicContent::text($b->hotel?->name) }}</td><td>{{ $b->booking_details['room']??'' }}</td><td>{{ $b->booking_details['check_in']??'' }}</td><td>{{ $b->booking_details['check_out']??'' }}</td><td>{{ $b->party_size }}</td><td>{{ $b->currency }} {{ $b->total_amount }}</td><td>{{ __($b->status) }}</td></tr>@empty<tr><td colspan="7">{{ __('No reservations yet.') }}</td></tr>@endforelse</tbody></table></div>
<x-public.service-pagination :paginator="$bookings" /></section>
@endif
@endif
@endif
<p><a class="vj-navigation-link vj-hotel-link" href="{{ route('public.catalog.hotels') }}">{{ __('Back to hotel search') }}</a></p>
</div>
@endsection
