@extends('public.layout')
@section('title', __('Local flight booking').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'owner-dashboard']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __('VISIT JORDAN · PARTNER SERVICES') }}</x-slot>
    {{ __('Local flight booking') }}
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="status" />
<x-public.service-notice type="error" :error-bag="$errors" />
<section class="vj-hotel-panel"><h2>{{ $b->booking_details['flight_number']??'' }} · {{ $b->booking_details['origin']??'' }} → {{ $b->booking_details['destination']??'' }}</h2><p>{{ __('Reference') }} {{ $b->external_booking_reference??('#'.$b->id) }} · {{ __($b->status) }}</p><p>{{ $b->starts_at?->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }} · {{ $b->party_size }} travelers · {{ $b->currency }} {{ $b->total_amount }}</p><p>{{ __('Payment:') }} {{ $b->payments->first()?->status??'Not started' }}</p><p>{{ __('Educational simulation only. No real ticket is issued.') }}</p>
@if($b->status==='pending')<div class="program-actions">@if($b->starts_at->gt(now()->addHour()))<form method="POST" action="{{ route('local-flights.resume',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Resume payment') }}</button></form>@endif @if($b->payments->isNotEmpty())<form method="POST" action="{{ route('local-flights.refresh',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Refresh payment') }}</button></form><form method="POST" action="{{ route('local-flights.abandon',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Abandon unpaid checkout') }}</button></form>@endif</div>@endif
@if($b->status==='confirmed') @if(!empty($b->booking_details['refund_state']))<p>{{ __('Refund submitted or awaiting manual review.') }}</p>@elseif($b->starts_at->gte(now()->addHours(48)))<form method="POST" action="{{ route('local-flights.cancel',$b->id) }}">@csrf<label><input type="checkbox" name="accept" value="1" required> {{ __('Cancel and receive a full test refund (at least 48 hours before departure)') }}</label><button class="vj-hotel-btn">{{ __('Cancel booking') }}</button></form>@else<p>{{ __('Online cancellation is unavailable within 48 hours of departure.') }}</p>@endif @endif
@if($b->status==='cancelled')<p>{{ __('Refunded:') }} JOD {{ $b->payments->first()?->refunded_amount??0 }}</p>@endif
@if($b->status==='completed'&&!$b->review)<form method="POST" action="{{ route('local-flights.review',$b->id) }}">@csrf<label>{{ __('Rating') }}<select name="rating">@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }}/5</option>@endfor</select></label><label>{{ __('Comment') }}<textarea name="comment" maxlength="2000"></textarea></label><button class="vj-hotel-btn">{{ __('Submit review') }}</button></form>@elseif($b->review)<p>{{ __('Your review:') }} {{ $b->review->rating }}/5 · {{ $b->review->comment }}</p>@if($b->review->owner_reply)<p>{{ __('Partner reply:') }} {{ $b->review->owner_reply }}</p>@endif @endif
<p><a href="{{ route('local-flights.mine') }}">{{ __('My local flights') }}</a></p></section>
</div></main>
@endsection
