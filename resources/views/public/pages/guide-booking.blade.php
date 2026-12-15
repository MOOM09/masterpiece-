@extends('public.layout')
@section('title','Guide booking | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/guides.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · TOUR GUIDES</span><h1>{{ ucfirst($b->guide_request_status) }}</h1><p>Test guide request — no real tour or charge.</p></div></section><div class="vj-hotel-wrap">
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif

<section class="vj-hotel-panel"><h2>{{ $b->booking_details['guide_name']??'Guide' }}</h2>
<p>Booking: {{ $b->external_booking_reference??('#'.$b->id) }} · {{ $b->status }}</p><p>{{ $b->starts_at?->timezone('Asia/Amman')->format('d M Y H:i') }} → {{ $b->ends_at?->timezone('Asia/Amman')->format('d M Y H:i') }} · {{ $b->party_size }} guests</p><p>{{ $b->booking_details['language']??'' }} · {{ $b->booking_details['hours']??'' }} hours</p><p>Total: JOD {{ $b->total_amount }}</p><p>Payment: {{ $b->payments->first()?->status??'Not started' }}</p>
@if($b->status==='pending')
@if($b->guide_request_status==='requested')<p>Waiting for guide approval. No payment is allowed yet.</p>@endif
@if($b->guide_request_status==='approved')<p>Approved. Pay before {{ $b->guide_payment_deadline?->timezone('Asia/Amman')->format('d M Y H:i') }} (Jordan).</p>
<div class="program-actions">@if($b->guide_payment_deadline?->isFuture())<form method="POST" action="{{ route('guides.resume',$b->id) }}">@csrf<button class="vj-hotel-btn">Pay with Stripe (test)</button></form>@endif
@if($b->payments->isNotEmpty())<form method="POST" action="{{ route('guides.refresh',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Refresh payment') }}</button></form><form method="POST" action="{{ route('guides.abandon',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Abandon unpaid checkout') }}</button></form>@elseif($b->guide_checkout_started_at)<p>Checkout setup started; resume before the deadline or contact support if the outcome is uncertain.</p>@endif</div>
@endif
@if(in_array($b->guide_request_status,['requested','approved'],true)&&!$b->guide_checkout_started_at)<form method="POST" action="{{ route('guides.withdraw',$b->id) }}">@csrf<button class="vj-hotel-link">Withdraw request</button></form>@endif
@endif
@if($b->status==='confirmed')
@if(!empty($b->booking_details['refund_state']))<p class="vj-hotel-alert">Refund needs verification. Do not repeat the request.</p>
@elseif($b->starts_at->gte(now()->addHours(48)))<form method="POST" action="{{ route('guides.cancel',$b->id) }}">@csrf<label><input type="checkbox" name="accept" value="1" required> Confirm cancellation and full test refund</label><p><button class="vj-hotel-btn">{{ __('Cancel booking') }}</button></p></form>
@else<p>Online cancellation and refund are unavailable within 48 hours of the tour.</p>@endif
@endif
@if($b->status==='cancelled')<p>Refunded: JOD {{ $b->payments->first()?->refunded_amount??'0' }}</p>@endif
@if($b->status==='completed'&&!$b->review)<form method="POST" action="{{ route('guides.review',$b->id) }}">@csrf<div class="vj-hotel-fields"><label>{{ __('Rating') }}<select name="rating">@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }}/5</option>@endfor</select></label><label>{{ __('Comment') }}<textarea name="comment" maxlength="2000"></textarea></label><button class="vj-hotel-btn">{{ __('Submit review') }}</button></div></form>@elseif($b->review)<p>Your review: {{ $b->review->rating }}/5 · {{ $b->review->comment }}</p>@endif
<p><a href="{{ route('guides.mine') }}">My guide bookings</a></p></section>
</div></main>
@endsection
