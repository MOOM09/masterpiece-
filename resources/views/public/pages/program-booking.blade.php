@extends('public.layout')
@section('title','Program booking | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · TOURISM PROGRAMS</span><h1>{{ ucfirst($b->status) }}</h1><p>Test booking — no real travel or payment.</p></div></section><div class="vj-hotel-wrap">
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif

<section class="vj-hotel-panel"><h2>{{ $b->booking_details['program_name']??'Program' }}</h2><p>Reference: {{ $b->external_booking_reference??('#'.$b->id) }}</p><p>Departure: {{ $b->starts_at?->timezone('Asia/Amman')->format('d M Y H:i') }} · {{ $b->party_size }} travelers</p><p>Total: JOD {{ $b->total_amount }}</p><p>Stripe: {{ $b->payments->first()?->status??'Not started' }}</p>
@if($b->status==='pending')
<div class="program-actions"><form method="POST" action="{{ route('programs.refresh',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Refresh payment') }}</button></form>@if($b->starts_at->gt(now()->addHour()))<form method="POST" action="{{ route('programs.resume',$b->id) }}">@csrf<button class="vj-hotel-btn">Resume checkout</button></form>@endif @if($b->payments->isNotEmpty())<form method="POST" action="{{ route('programs.abandon',$b->id) }}">@csrf<button class="vj-hotel-btn">{{ __('Abandon unpaid checkout') }}</button></form>@endif</div>
@endif
@if($b->status==='confirmed')
@if(!empty($b->booking_details['refund_state']))<p class="vj-hotel-alert">Refund submitted or awaiting manual review. Do not repeat the request.</p>
@elseif($b->starts_at->gte(now()->addHours(48)))<form method="POST" action="{{ route('programs.cancel',$b->id) }}">@csrf<p>Cancel at least 48 hours before departure for a full test refund.</p><label><input type="checkbox" name="accept" value="1" required> Confirm cancellation and refund</label><p><button class="vj-hotel-btn">{{ __('Cancel booking') }}</button></p></form>
@else<p>Online cancellation and full refund are no longer available within 48 hours of departure.</p>@endif
@endif
@if($b->status==='cancelled')<p>Refunded: JOD {{ $b->payments->first()?->refunded_amount??'0' }}</p>@endif
@if($b->status==='completed' && !$b->review)<form method="POST" action="{{ route('programs.review',$b->id) }}">@csrf<div class="vj-hotel-fields"><label>{{ __('Rating') }}<select name="rating">@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }}/5</option>@endfor</select></label><label>{{ __('Comment') }}<textarea name="comment" maxlength="2000"></textarea></label><button class="vj-hotel-btn">{{ __('Submit review') }}</button></div></form>@elseif($b->review)<p>Your review: {{ $b->review->rating }}/5 · {{ $b->review->comment }}</p>@endif
<p><a class="vj-hotel-link" href="{{ route('programs.mine') }}">{{ __('Back to bookings') }}</a></p></section>
</div></main>
@endsection
