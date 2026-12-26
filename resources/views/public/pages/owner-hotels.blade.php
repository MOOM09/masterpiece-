@extends('public.layout')
@section('title','Owner hotels | Visit Jordan')
@section('page_head')
<x-public.service-styles :styles="['hotel-booking']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">VISIT JORDAN · PARTNERS</x-slot>
    Hotel partner dashboard
    <x-slot name="description">Manage your hotel listings, rooms, prices, inventory and test reservations.</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<p><a href="{{ route('owner.dashboard') }}">← Owner dashboard</a></p>
<x-public.service-notice type="status" />
<x-public.service-notice type="error" :error-bag="$errors" />
@if(!$owner || $owner->approval_status==='rejected')
<section class="vj-hotel-panel"><h2>Apply as an owner</h2>
@if($owner?->rejection_reason)<p>{{ $owner->rejection_reason }}</p>@endif
<form method="POST" action="{{ route('owner.apply') }}">@csrf<div class="vj-hotel-fields"><label>Business name<input name="business_name" value="{{ old('business_name',$owner?->business_name) }}" required maxlength="255"></label><button class="vj-hotel-btn">Submit application</button></div></form></section>
@elseif($owner->approval_status!=='approved')
<section class="vj-hotel-panel"><h2>Application pending</h2><p>An administrator must approve your owner account before you can list a hotel.</p></section>
@else
<section class="vj-hotel-panel"><h2>List a new hotel</h2><form method="POST" action="{{ route('owner.hotels.store') }}">@csrf @include('public.pages.partials.hotel-owner-form',['hotel'=>null])</form></section>
@foreach($hotels as $hotel)
<section class="vj-hotel-panel"><h2>{{ $hotel->name['en']??'Hotel' }}</h2><p class="vj-hotel-meta">Approval: {{ ucfirst($hotel->approval_status) }} · {{ $hotel->is_active?'Active':'Hidden' }}</p>
<details><summary>Edit hotel information</summary><form method="POST" action="{{ route('owner.hotels.update',$hotel->id) }}" style="margin-top:16px">@csrf @method('PUT') @include('public.pages.partials.hotel-owner-form',['hotel'=>$hotel])</form></details>
<h3 style="margin-top:24px">Room inventory</h3>
@foreach($hotel->rooms as $room)
<details style="border-top:1px solid #eee;padding:13px 0"><summary>{{ $room->name }} · {{ $room->stock }} rooms · {{ $room->currency }} {{ $room->nightly_price }}/night</summary><form method="POST" action="{{ route('owner.rooms.update',[$hotel->id,$room->id]) }}" style="margin-top:14px">@csrf @method('PUT') @include('public.pages.partials.hotel-room-form',['room'=>$room])</form></details>
@endforeach
<details style="margin-top:15px"><summary>Add room type</summary><form method="POST" action="{{ route('owner.rooms.store',$hotel->id) }}" style="margin-top:14px">@csrf @include('public.pages.partials.hotel-room-form',['room'=>null])</form></details>
</section>
@endforeach
<section class="vj-hotel-panel"><h2>Local reservations</h2><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>Hotel</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Guests</th><th>Amount</th><th>Status</th></tr></thead><tbody>
@forelse($bookings as $b)<tr><td>{{ $b->hotel?->name['en']??'Hotel' }}</td><td>{{ $b->booking_details['room']??'' }}</td><td>{{ $b->booking_details['check_in']??'' }}</td><td>{{ $b->booking_details['check_out']??'' }}</td><td>{{ $b->party_size }}</td><td>{{ $b->currency }} {{ $b->total_amount }}</td><td>{{ $b->status }}</td></tr>@empty<tr><td colspan="7">No reservations yet.</td></tr>@endforelse</tbody></table></div>
<x-public.service-pagination :paginator="$bookings" /></section>
@endif
<p><a class="vj-hotel-link" href="{{ route('public.catalog.hotels') }}">Back to hotel search</a></p>
</div></main>
@endsection
