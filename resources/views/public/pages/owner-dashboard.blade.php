@extends('public.layout')
@section('title','Unified owner dashboard | Visit Jordan')
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'owner-dashboard']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">VISIT JORDAN · PARTNER SERVICES</x-slot>
    {{ __('Unified owner dashboard') }}
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="status" />
<x-public.service-notice type="error" :error-bag="$errors" />

<section class="vj-hotel-panel"><h2>{{ __('Account') }}</h2><p>{{ $owner?->business_name??auth()->user()->name }} · {{ $owner?->approval_status??'Not registered' }}</p>
@if(!$owner||$owner->approval_status==='rejected')<form action="{{ route('owner.apply') }}" method="POST">@csrf<label>Business name<input name="business_name" required maxlength="255" value="{{ old('business_name',$owner?->business_name) }}"></label><button class="vj-hotel-btn">Apply as owner</button></form>
@elseif(!$approved)<p>Awaiting administrator approval.</p>@endif
<p><a href="{{ route('visit.notifications') }}">{{ __('Notifications') }}</a> @if($approved) · <a href="{{ route('translations.index') }}">{{ __('Translations') }}</a>@endif</p>
<form method="POST" action="{{ route('visit.notifications.preferences') }}">@csrf
<div class="vj-hotel-fields"><label>{{ __('Additional notification channel') }}<select name="channel"><option value="none" @selected(auth()->user()->booking_notification_channel==='none')>{{ __('In-app only') }}</option><option value="email" @selected(auth()->user()->booking_notification_channel==='email')>{{ __('In-app + Email') }}</option><option value="sms" @selected(auth()->user()->booking_notification_channel==='sms')>{{ __('In-app + SMS') }}</option></select></label><button class="vj-hotel-btn">{{ __('Save preference') }}</button></div>
<p>Only the selected external channel is used. SMS is subject to provider availability and charges.</p></form></section>
@if($approved)
<nav class="vj-hotel-panel owner-nav"><a href="#overview">{{ __('Overview') }}</a><a href="{{ route('owner.hotels') }}">{{ __('Hotels') }}</a><a href="#restaurants">{{ __('Restaurants') }}</a><a href="#companies">{{ __('Companies') }}</a><a href="{{ route('programs.manage') }}">{{ __('Programs') }}</a><a href="{{ route('guides.dashboard') }}">{{ __('Guide profile') }}</a><a href="#flights">{{ __('Flights') }}</a><a href="#bookings">{{ __('Bookings') }}</a><a href="#reviews">{{ __('Reviews') }}</a></nav>
<section class="vj-hotel-panel" id="overview"><h2>{{ __('Overview') }}</h2><div class="owner-stats">@foreach($counts as $label=>$count)<div><span>{{ $label }}</span><strong>{{ $count }}</strong></div>@endforeach</div>
<h3>Financial reports · 5% commission on new partner bookings</h3><p>Test transactions only. Commission applies to net collected after refunds. Older bookings retain their original zero rate. No real payouts. Refunds are cumulative to date for the selected payment cohort.</p>
<form method="GET"><div class="vj-hotel-fields"><label>{{ __('Period') }}<select name="period">@foreach(['day'=>'Daily','week'=>'Weekly','month'=>'Monthly'] as $k=>$v)<option value="{{ $k }}" @selected($period===$k)>{{ $v }}</option>@endforeach</select></label><label>{{ __('Date') }}<input type="date" name="date" value="{{ request('date',now('Asia/Amman')->toDateString()) }}"></label><button class="vj-hotel-btn">{{ __('Apply') }}</button><a href="{{ route('owner.report',request()->only('period','date')) }}">{{ __('Export CSV') }}</a></div></form>
<p>{{ $start->copy()->timezone('Asia/Amman')->format('d M Y') }} – {{ $end->copy()->timezone('Asia/Amman')->subDay()->format('d M Y') }}</p>
<div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>{{ __('Currency') }}</th><th>{{ __('Gross paid') }}</th><th>{{ __('Refunds') }}</th><th>{{ __('Platform commission') }}</th><th>{{ __('Net owner revenue') }}</th></tr></thead><tbody>@forelse($totals as $currency=>$row)<tr><td>{{ $currency }}</td>@foreach($row as $amount)<td>{{ number_format($amount/1000,3) }}</td>@endforeach</tr>@empty<tr><td colspan="5">No paid transactions in this period.</td></tr>@endforelse</tbody></table></div></section>
<section class="vj-hotel-panel" id="companies"><h2>{{ __('Companies') }}</h2><p>Register multiple tourism, transportation and airline companies under one approved owner.</p>
<form method="POST" action="{{ route('owner.company.store') }}">@csrf @include('public.pages.partials.owner-company',['c'=>null])</form>
@foreach($companies as $c)<details class="program-day"><summary>{{ \App\Support\PublicContent::text($c->name) }} · {{ $c->type }} · {{ $c->approval_status }}</summary>@if($c->approval_status!=='rejected')<form method="POST" action="{{ route('owner.company.update',$c->id) }}">@csrf @method('PUT') @include('public.pages.partials.owner-company',['c'=>$c])</form>@else<p>Contact administrator.</p>@endif</details>@endforeach</section>
<section class="vj-hotel-panel" id="restaurants"><h2>Restaurants · local directory</h2><p>Manage local restaurant listings. Online table booking and Google Places integration remain deferred.</p>
<form method="POST" action="{{ route('owner.restaurant.store') }}">@csrf @include('public.pages.partials.owner-restaurant',['rest'=>null])</form>
@foreach($restaurants as $rest)<details class="program-day"><summary>{{ \App\Support\PublicContent::text($rest->name) }} · {{ $rest->approval_status }}</summary>@if($rest->approval_status!=='rejected'&&!$rest->external_provider)<form method="POST" action="{{ route('owner.restaurant.update',$rest->id) }}">@csrf @method('PUT') @include('public.pages.partials.owner-restaurant',['rest'=>$rest])</form>@else<p>Contact administrator.</p>@endif</details>@endforeach</section>
<section class="vj-hotel-panel" id="flights"><h2>Local flights</h2><p>Manage one-way educational flight offers to/from Jordan. All times are Jordan time.</p>
@if($companies->where('type','airline')->where('approval_status','approved')->where('is_active',true)->isNotEmpty())
<form method="POST" action="{{ route('owner.flight.store') }}">@csrf @include('public.pages.partials.owner-flight',['f'=>null])</form>
@else<p>Register an active airline company first.</p>@endif
@foreach($flights as $f)<details class="program-day"><summary>{{ $f->flight_number }} · {{ $f->origin }} → {{ $f->destination }} · {{ $f->remaining() }}/{{ $f->capacity }} seats · JOD {{ $f->price_per_person }}</summary>
@if($f->starts_at->gt(now()->addHours(2))&&$companies->where('id',$f->company_id)->where('approval_status','approved')->where('is_active',true)->isNotEmpty())<form method="POST" action="{{ route('owner.flight.update',$f->id) }}">@csrf @method('PUT') @include('public.pages.partials.owner-flight',['f'=>$f])</form>@endif</details>@endforeach
<x-public.service-pagination :paginator="$flights" :translated="true" /><p><a href="{{ route('local-flights.index') }}">Open public local flights</a></p></section>
<section class="vj-hotel-panel" id="bookings"><h2>{{ __('Bookings') }}</h2><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>Reference</th><th>{{ __('Type') }}</th><th>Dates</th><th>{{ __('Guests') }}</th><th>{{ __('Total') }}</th><th>{{ __('Status') }}</th><th>Action</th></tr></thead><tbody>
@forelse($bookings as $b)<tr><td>{{ $b->external_booking_reference??('#'.$b->id) }}</td><td>{{ str_replace('_',' ',$b->booking_type) }}</td><td>{{ $b->starts_at?->timezone('Asia/Amman')->format('d M Y H:i') }} → {{ $b->ends_at?->timezone('Asia/Amman')->format('d M Y H:i') }}</td><td>{{ $b->party_size }}</td><td>{{ $b->currency }} {{ $b->total_amount }}</td><td>{{ $b->status }} {{ $b->guide_request_status }}</td><td>@if($b->status==='confirmed'&&$b->ends_at?->isPast()&&empty($b->booking_details['refund_state'])&&$b->payments->contains('status','paid'))<form method="POST" action="{{ route('owner.booking.complete',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Mark completed') }}</button></form>@elseif($b->guide_request_status==='requested')<a href="{{ route('guides.dashboard') }}">Review request</a>@endif</td></tr>@empty<tr><td colspan="7">No bookings.</td></tr>@endforelse</tbody></table></div>
<x-public.service-pagination :paginator="$bookings" :translated="true" /></section>
<section class="vj-hotel-panel" id="reviews"><h2>{{ __('Verified reviews') }}</h2><p>Latest 50 reviews of completed bookings. Owners may publish one reply, not delete reviews.</p>@forelse($reviews as $v)<article class="program-day"><strong>Booking #{{ $v->booking_id }} · {{ $v->rating }}/5</strong><p>{{ $v->comment }}</p>@if($v->owner_reply!==null)<p><strong>Your reply:</strong> {{ $v->owner_reply }}</p>@else<form method="POST" action="{{ route('owner.review.reply',$v->id) }}">@csrf<label>Public reply<textarea name="reply" maxlength="2000" required></textarea></label><button class="vj-hotel-btn">{{ __('Publish reply') }}</button></form>@endif</article>@empty<p>No verified reviews.</p>@endforelse</section>
@endif
</div></main>
@endsection
