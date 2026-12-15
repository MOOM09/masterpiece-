@extends('public.layout')
@section('title','Local flight booking | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/owner-dashboard.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · PARTNER SERVICES</span><h1>Local flight booking</h1></div></section><div class="vj-hotel-wrap">
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
<section class="vj-hotel-panel"><h2>{{ $b->booking_details['flight_number']??'' }} · {{ $b->booking_details['origin']??'' }} → {{ $b->booking_details['destination']??'' }}</h2><p>Reference {{ $b->external_booking_reference??('#'.$b->id) }} · {{ $b->status }}</p><p>{{ $b->starts_at?->timezone('Asia/Amman')->format('d M Y H:i') }} · {{ $b->party_size }} travelers · {{ $b->currency }} {{ $b->total_amount }}</p><p>Payment: {{ $b->payments->first()?->status??'Not started' }}</p><p>Educational simulation only. No real ticket is issued.</p>
@if($b->status==='pending')<div class="program-actions">@if($b->starts_at->gt(now()->addHour()))<form method="POST" action="{{ route('local-flights.resume',$b->id) }}">@csrf<button class="vj-hotel-btn">Resume payment</button></form>@endif @if($b->payments->isNotEmpty())<form method="POST" action="{{ route('local-flights.refresh',$b->id) }}">@csrf<button class="vj-hotel-btn">Refresh payment</button></form><form method="POST" action="{{ route('local-flights.abandon',$b->id) }}">@csrf<button class="vj-hotel-btn">Abandon unpaid checkout</button></form>@endif</div>@endif
@if($b->status==='confirmed') @if(!empty($b->booking_details['refund_state']))<p>Refund submitted or awaiting manual review.</p>@elseif($b->starts_at->gte(now()->addHours(48)))<form method="POST" action="{{ route('local-flights.cancel',$b->id) }}">@csrf<label><input type="checkbox" name="accept" value="1" required> Cancel and receive a full test refund (at least 48 hours before departure)</label><button class="vj-hotel-btn">Cancel booking</button></form>@else<p>Online cancellation is unavailable within 48 hours of departure.</p>@endif @endif
@if($b->status==='cancelled')<p>Refunded: JOD {{ $b->payments->first()?->refunded_amount??0 }}</p>@endif
@if($b->status==='completed'&&!$b->review)<form method="POST" action="{{ route('local-flights.review',$b->id) }}">@csrf<label>Rating<select name="rating">@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }}/5</option>@endfor</select></label><label>Comment<textarea name="comment" maxlength="2000"></textarea></label><button class="vj-hotel-btn">Submit review</button></form>@elseif($b->review)<p>Your review: {{ $b->review->rating }}/5 · {{ $b->review->comment }}</p>@if($b->review->owner_reply)<p>Partner reply: {{ $b->review->owner_reply }}</p>@endif @endif
<p><a href="{{ route('local-flights.mine') }}">My local flights</a></p></section>
</div></main>
@endsection
