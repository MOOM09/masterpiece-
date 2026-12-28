@extends('public.partner-layout')
@section('title', __('Unified owner dashboard').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'owner-dashboard']" />
@endsection
@section('content')
@php
$sections = ['overview'=>'Overview','facilities'=>'My establishments','add'=>'Add establishment','finances'=>'Financial reports','bookings'=>'Bookings','restaurants'=>'Restaurants','companies'=>'Companies','flights'=>'Flights','account'=>'Account'];
$caps = $approved ? $owner->portalCapabilities() : [];
$selectedWorkspace = $approved ? \App\Support\OwnerWorkspace::current($owner) : null;
if ($selectedWorkspace) {
    $caps = array_replace($caps, ['hotels' => $selectedWorkspace['type'] === 'hotel', 'restaurants' => $selectedWorkspace['type'] === 'restaurant', 'companies' => false, 'guide' => false]);
}
$guideOnly = $approved && $caps['guide'] && !$caps['hotels'] && !$caps['restaurants'] && !$caps['companies'];
$airlineOnly = $approved && $owner->isAirlineOnly();
$tourismOnly = $approved && $owner->isTourismOnly();
if ($tourismOnly) unset($sections['facilities'], $sections['add']);
if ($airlineOnly) { unset($sections['facilities'], $sections['add']); $sections['companies'] = 'Company profile'; }
if ($guideOnly) $sections['finances'] = 'Earnings';
$requested = request('section');
$section = is_string($requested) && isset($sections[$requested]) && ($approved || in_array($requested, ['account','facilities','add'], true)) ? $requested : ($approved ? 'overview' : 'account');
@endphp
<div class="partner-page">
<header class="partner-heading"><div><h1>{{ __($sections[$section]) }}</h1><p>{{ ($approved ? (\App\Support\OwnerWorkspace::current($owner)['name'] ?? $owner->business_name) : $owner?->business_name) ?? auth()->user()->name }}</p></div>
@if($approved && !$guideOnly && !$airlineOnly && !$tourismOnly)<a class="partner-primary" href="{{ route('owner.dashboard',['section'=>'add']) }}">＋ {{ __('Add establishment') }}</a>@endif
</header>
<x-public.service-notice type="status" />
<x-public.service-notice type="error" :error-bag="$errors" />


@if($approved)

@if($section === 'overview')
@include('public.partner.overview')
@endif
@if($section === 'finances')
@include('public.partner.finances')
@endif
@if($section === 'companies')
<section class="partner-card partner-company-panel" id="companies">
@unless($airlineOnly || $tourismOnly)<p><a class="partner-primary" href="{{ route('owner.dashboard',['section'=>'add']) }}">{{ __('Add establishment') }}</a></p>@endunless
@foreach($companies as $c)
<article class="partner-company-item"><header class="partner-company-head">
@if(!empty($c->images[0]))<img src="{{ \App\Support\PublicContent::image($c->images) }}" alt="">@endif
<div><h2>{{ \App\Support\PublicContent::text($c->name) }}</h2><p>{{ __($c->type) }} · <span class="partner-status">{{ __($c->approval_status) }}</span></p></div></header>
@if($c->approval_status!=='rejected')<form method="POST" enctype="multipart/form-data" action="{{ route('owner.company.update',$c->id) }}">@csrf @method('PUT') @include('public.pages.partials.owner-company',['c'=>$c])</form>@else<p>{{ __('Contact administrator.') }}</p>@endif</article>
@endforeach</section>
@endif
@if($section === 'restaurants')
@include('public.partner.restaurants')
@endif
@if($section === 'flights')
<section class="partner-card" id="flights"><div class="partner-card-title"><div><h2>{{ __('Local flights') }}</h2><p>{{ __('Manage one-way educational flight offers to/from Jordan. All times are Jordan time.') }}</p></div></div>
@if($companies->where('type','airline')->where('approval_status','approved')->where('is_active',true)->isNotEmpty())
<details class="partner-flight-add"><summary class="partner-primary">＋ {{ __('Add flight') }}</summary><form method="POST" action="{{ route('owner.flight.store') }}">@csrf @include('public.pages.partials.owner-flight',['f'=>null])</form></details>
@else<p>{{ __('Register an active airline company first.') }}</p>@endif
<form method="GET" class="partner-overview-filters"><input type="hidden" name="section" value="flights"><label>{{ __('Search') }}<input name="flight_search" maxlength="30" value="{{ request('flight_search') }}"></label><label>{{ __('Status') }}<select name="flight_status"><option value="">{{ __('All') }}</option>@foreach(['upcoming'=>'Upcoming','past'=>'Past','closed'=>'Closed'] as $key=>$label)<option value="{{ $key }}" @selected(request('flight_status')===$key)>{{ __($label) }}</option>@endforeach</select></label><button class="partner-primary">{{ __('Search') }}</button></form>
<div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr>@foreach(['Flight number','Route','Departure (Jordan time)','Seat capacity','Fare per person (JOD)','Status','Action'] as $label)<th>{{ __($label) }}</th>@endforeach</tr></thead><tbody>
@forelse($flights as $f)<tr><td>{{ $f->flight_number }}</td><td dir="ltr">{{ $f->origin }} → {{ $f->destination }}</td><td>{{ $f->starts_at->timezone('Asia/Amman')->format('d M Y H:i') }}</td><td>{{ $f->remaining() }}/{{ $f->capacity }}</td><td>{{ $f->price_per_person }}</td><td><span class="partner-status">{{ __(!$f->is_active?'Closed':($f->starts_at->isPast()?'Past':'Open')) }}</span></td><td>
@if($f->starts_at->gt(now()->addHours(2))&&$companies->where('id',$f->company_id)->where('approval_status','approved')->where('is_active',true)->isNotEmpty())<button type="button" class="partner-primary" data-flight-dialog="flight-{{ $f->id }}">{{ __('Edit') }}</button>@endif</td></tr>
@empty<tr><td colspan="7">{{ __('No local flights found.') }}</td></tr>@endforelse</tbody></table></div>
@foreach($flights as $f) @if($f->starts_at->gt(now()->addHours(2))&&$companies->where('id',$f->company_id)->where('approval_status','approved')->where('is_active',true)->isNotEmpty())<dialog class="partner-flight-dialog" id="flight-{{ $f->id }}"><form method="dialog"><button class="partner-primary">{{ __('Close') }}</button></form><form method="POST" action="{{ route('owner.flight.update',$f->id) }}">@csrf @method('PUT') @include('public.pages.partials.owner-flight',['f'=>$f])</form></dialog>@endif @endforeach
<x-public.service-pagination :paginator="$flights" :translated="true" /><p><a href="{{ route('local-flights.index') }}">{{ __('Open public local flights') }}</a></p></section>
@endif
@if($section === 'bookings')
<section class="vj-hotel-panel" id="bookings"><h2>{{ __('Bookings') }}</h2><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>{{ __('Reference') }}</th><th>{{ __('Type') }}</th><th>{{ __('Dates') }}</th><th>{{ __('Guests') }}</th><th>{{ __('Total') }}</th><th>{{ __('Status') }}</th><th>{{ __('Action') }}</th></tr></thead><tbody>
@forelse($bookings as $b)<tr><td>{{ $b->external_booking_reference??('#'.$b->id) }}</td><td>{{ __(str_replace('_',' ',$b->booking_type)) }}</td><td>{{ $b->starts_at?->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }} → {{ $b->ends_at?->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }}</td><td>{{ $b->party_size }}</td><td>{{ $b->currency }} {{ $b->total_amount }}</td><td><span class="partner-status" data-status="{{ $b->status }}">{{ __($b->status) }}</span> {{ $b->guide_request_status }}</td><td>@if($b->status==='confirmed'&&$b->ends_at?->isPast()&&empty($b->booking_details['refund_state'])&&$b->payments->contains('status','paid'))<form method="POST" action="{{ route('owner.booking.complete',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Mark completed') }}</button></form>@elseif($b->guide_request_status==='requested')<a href="{{ route('guides.dashboard') }}">{{ __('Review request') }}</a>@endif</td></tr>@empty<tr><td colspan="7">{{ __('No bookings.') }}</td></tr>@endforelse</tbody></table></div>
<x-public.service-pagination :paginator="$bookings" :translated="true" /></section>
@endif

@endif
@if($section === 'facilities')
@include('public.partner.facilities')
@endif
@if($section === 'add' && ($approved || $owner?->approval_status === 'rejected'))
<section class="vj-hotel-panel partner-application"><h2>{{ __('Establishment details') }}</h2><p>{{ __('Your application will be reviewed by an administrator.') }}</p><form method="POST" action="{{ route('owner.establishments.store') }}">@csrf @include('public.partner.application-fields')<button class="partner-primary" type="submit">{{ __('Submit application') }}</button></form></section>
@endif
@if($section === 'account')
@include('public.partner.account')

@endif
</div>
@endsection
