@extends('public.layout')
@section('title', __('Guide booking').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'guides']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __('VISIT JORDAN · TOUR GUIDES') }}</x-slot>
    {{ ucfirst($b->guide_request_status) }}
    <x-slot name="description">{{ __('Test guide request — no real tour or charge.') }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="error" :error-bag="$errors" />
<x-public.service-notice type="status" />

<section class="vj-hotel-panel"><h2>{{ $b->booking_details['guide_name']??'Guide' }}</h2>
<p>{{ __('Booking:') }} {{ $b->external_booking_reference??('#'.$b->id) }} · {{ __($b->status) }}</p><p>{{ $b->starts_at?->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }} → {{ $b->ends_at?->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }} · {{ $b->party_size }} {{ __('guests') }}</p><p>{{ $b->booking_details['language']??'' }} · {{ $b->booking_details['hours']??'' }} {{ __('hours') }}</p><p>{{ __('Total:') }} JOD {{ $b->total_amount }}</p><p>{{ __('Payment:') }} {{ $b->payments->first()?->status??'Not started' }}</p>
@if($b->status==='pending')
@if($b->guide_request_status==='requested')<p>{{ __('Waiting for guide approval. No payment is allowed yet.') }}</p>@endif
@if($b->guide_request_status==='approved')<p>{{ __('Approved. Pay before') }} {{ $b->guide_payment_deadline?->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }} {{ __('(Jordan).') }}</p>
<div class="program-actions">@if($b->guide_payment_deadline?->isFuture())<form method="POST" action="{{ route('guides.resume',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Pay with Stripe (test)') }}</button></form>@endif
@if($b->payments->isNotEmpty())<form method="POST" action="{{ route('guides.refresh',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Refresh payment') }}</button></form><form method="POST" action="{{ route('guides.abandon',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Abandon unpaid checkout') }}</button></form>@elseif($b->guide_checkout_started_at)<p>{{ __('Checkout setup started; resume before the deadline or contact support if the outcome is uncertain.') }}</p>@endif</div>
@endif
@if(in_array($b->guide_request_status,['requested','approved'],true)&&!$b->guide_checkout_started_at)<form method="POST" action="{{ route('guides.withdraw',$b->id) }}">@csrf<button class="vj-hotel-link">{{ __('Withdraw request') }}</button></form>@endif
@endif
@if($b->status==='confirmed')
@if(!empty($b->booking_details['refund_state']))<p class="vj-hotel-alert">{{ __('Refund needs verification. Do not repeat the request.') }}</p>
@elseif($b->starts_at->gte(now()->addHours(48)))<form method="POST" action="{{ route('guides.cancel',$b->id) }}">@csrf<label><input type="checkbox" name="accept" value="1" required> {{ __('Confirm cancellation and full test refund') }}</label><p><button class="vj-hotel-btn">{{ __('Cancel booking') }}</button></p></form>
@else<p>{{ __('Online cancellation and refund are unavailable within 48 hours of the tour.') }}</p>@endif
@endif
@if($b->status==='cancelled')<p>{{ __('Refunded:') }} JOD {{ $b->payments->first()?->refunded_amount??'0' }}</p>@endif
@if($b->status==='completed'&&!$b->review)<form method="POST" action="{{ route('guides.review',$b->id) }}">@csrf<div class="vj-hotel-fields"><label>{{ __('Rating') }}<select name="rating">@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }}/5</option>@endfor</select></label><label>{{ __('Comment') }}<textarea name="comment" maxlength="2000"></textarea></label><button class="vj-hotel-btn">{{ __('Submit review') }}</button></div></form>@elseif($b->review)<p>{{ __('Your review:') }} {{ $b->review->rating }}/5 · {{ $b->review->comment }}</p>@endif
<p><a href="{{ route('guides.mine') }}">{{ __('My guide bookings') }}</a></p></section>
</div></main>
@endsection
