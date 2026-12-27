@extends('public.layout')
@section('title', __('Program booking').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __('VISIT JORDAN · TOURISM PROGRAMS') }}</x-slot>
    {{ ucfirst($b->status) }}
    <x-slot name="description">{{ __('Test booking — no real travel or payment.') }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="error" :error-bag="$errors" />
<x-public.service-notice type="status" />

<section class="vj-hotel-panel"><h2>{{ $b->booking_details['program_name']??'Program' }}</h2><p>{{ __('Reference:') }} {{ $b->external_booking_reference??('#'.$b->id) }}</p><p>{{ __('Departure:') }} {{ $b->starts_at?->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }} · {{ $b->party_size }} {{ __('travelers') }}</p><p>{{ __('Total:') }} JOD {{ $b->total_amount }}</p><p>{{ __('Stripe:') }} {{ $b->payments->first()?->status??'Not started' }}</p>
@if($b->status==='pending')
<div class="program-actions"><form method="POST" action="{{ route('programs.refresh',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Refresh payment') }}</button></form>@if($b->starts_at->gt(now()->addHour()))<form method="POST" action="{{ route('programs.resume',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Resume checkout') }}</button></form>@endif @if($b->payments->isNotEmpty())<form method="POST" action="{{ route('programs.abandon',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Abandon unpaid checkout') }}</button></form>@endif</div>
@endif
@if($b->status==='confirmed')
@if(!empty($b->booking_details['refund_state']))<p class="vj-hotel-alert">{{ __('Refund submitted or awaiting manual review. Do not repeat the request.') }}</p>
@elseif($b->starts_at->gte(now()->addHours(48)))<form method="POST" action="{{ route('programs.cancel',$b->id) }}">@csrf<p>{{ __('Cancel at least 48 hours before departure for a full test refund.') }}</p><label><input type="checkbox" name="accept" value="1" required> {{ __('Confirm cancellation and refund') }}</label><p><button class="vj-hotel-btn">{{ __('Cancel booking') }}</button></p></form>
@else<p>{{ __('Online cancellation and full refund are no longer available within 48 hours of departure.') }}</p>@endif
@endif
@if($b->status==='cancelled')<p>{{ __('Refunded:') }} JOD {{ $b->payments->first()?->refunded_amount??'0' }}</p>@endif
@if($b->status==='completed' && !$b->review)<form method="POST" action="{{ route('programs.review',$b->id) }}">@csrf<div class="vj-hotel-fields"><label>{{ __('Rating') }}<select name="rating">@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }}/5</option>@endfor</select></label><label>{{ __('Comment') }}<textarea name="comment" maxlength="2000"></textarea></label><button class="vj-hotel-btn">{{ __('Submit review') }}</button></div></form>@elseif($b->review)<p>{{ __('Your review:') }} {{ $b->review->rating }}/5 · {{ $b->review->comment }}</p>@endif
<p><a class="vj-navigation-link vj-hotel-link" href="{{ route('programs.mine') }}">{{ __('Back to bookings') }}</a></p></section>
</div></main>
@endsection
