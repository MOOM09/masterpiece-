@extends('public.layout')
@section('title',__('Booking details').' | Visit Jordan')
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'owner-dashboard']" :versioned="false" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    {{ __('Booking details') }}
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="status" />
<x-public.service-notice type="error" :error-bag="$errors" />
@php
$details=$b->booking_details??[];
$manage=match($b->booking_type){'hotel'=>($details['test_mode']??false)?route('hotels.booking',$b->id):null,'tourism_program'=>$b->program_departure_id?route('programs.booking',$b->id):null,'tour_guide'=>$b->guide_request_status!==null?route('guides.booking',$b->id):null,'flight'=>$b->local_flight_id?route('local-flights.booking',$b->id):null,default=>null};
$restaurantCheckout=$b->booking_type==='restaurant'&&($details['restaurant_checkout']??false);
$duffel=$b->booking_type==='flight'&&$b->external_provider==='duffel_test_simulation';
@endphp
<section class="vj-hotel-panel"><h2>{{ __('Booking') }} #{{ $b->id }} · {{ __(ucfirst($b->status)) }}</h2><p>{{ __(ucfirst(str_replace('_',' ',$b->booking_type))) }} · {{ $b->external_booking_reference }}</p>
<p>{{ $details['restaurant_name']??$details['hotel_name']??$details['program_name']??$details['guide_name']??$details['flight_number']??data_get($details,'offer.airline','') }}</p>
<p>{{ __('Travelers') }}: {{ $b->party_size }} · {{ __('Total') }}: <strong dir="ltr">{{ $b->currency }} {{ $b->total_amount }}</strong></p>
@if($b->starts_at)<p>{{ __('Starts at') }}: {{ $b->booking_type==='hotel'&&!empty($details['check_in'])?$details['check_in'].' 15:00':$b->starts_at->timezone('Asia/Amman')->format('Y-m-d H:i') }} ({{ __('Jordan time') }})</p>@endif
@if($manage)<p><a class="vj-hotel-btn" href="{{ $manage }}">{{ __('Manage service booking') }}</a></p>@endif
@if($duffel&&$b->status==='pending'&&$b->payments->isNotEmpty())<div class="program-actions"><form action="{{ route('bookings.flight.refresh',$b->id) }}" method="POST">@csrf<button class="vj-hotel-btn">{{ __('Refresh payment') }}</button></form><form action="{{ route('bookings.flight.abandon',$b->id) }}" method="POST">@csrf<button class="vj-hotel-btn">{{ __('Abandon unpaid checkout') }}</button></form></div>@endif
@if($restaurantCheckout && $b->status === 'pending')
<div class="program-actions">
    <form action="{{ route('restaurants.resume',$b->id) }}" method="POST">@csrf<button class="vj-hotel-btn">{{ __('Resume payment') }}</button></form>
    @if($b->payments->isNotEmpty())
    <form action="{{ route('restaurants.refresh',$b->id) }}" method="POST">@csrf<button class="vj-hotel-btn">{{ __('Refresh payment') }}</button></form>
    <form action="{{ route('restaurants.abandon',$b->id) }}" method="POST">@csrf<button class="vj-hotel-btn">{{ __('Abandon unpaid checkout') }}</button></form>
    @endif
</div>
@endif
@if(\App\Services\BookingInvoice::eligible($b))<p><a class="vj-hotel-btn" href="{{ route('bookings.invoice',$b->id) }}">{{ __('Download PDF invoice') }}</a></p>@endif
@if($b->status==='confirmed')
@if(!empty($details['refund_state']))<p>{{ __('Refund requires verification.') }}</p>
@elseif(\App\Support\BookingPolicy::canCancel($b)&&($manage||$duffel||$restaurantCheckout))<form action="{{ route('bookings.cancel',$b->id) }}" method="POST">@csrf<label><input type="checkbox" name="accept" value="1" required> {{ __('I accept cancellation and full test refund.') }}</label><p><button class="vj-hotel-btn">{{ __('Cancel booking') }}</button></p></form>
@else<p>{{ __('Online cancellation is unavailable. Full refund requires at least 48 hours before departure.') }}</p>@endif
@endif
<p>{{ __('Test mode only. No real payment or ticket.') }}</p></section>
<section class="vj-hotel-panel"><h2>{{ __('Payments and refunds') }}</h2><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>{{ __('Provider') }}</th><th>{{ __('Status') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Refunded') }}</th><th>{{ __('Paid at') }}</th></tr></thead><tbody>@forelse($b->payments as $p)<tr><td>{{ $p->provider }}</td><td>{{ __(ucfirst(str_replace('_',' ',$p->status))) }}</td><td dir="ltr">{{ $p->currency }} {{ $p->amount }}</td><td dir="ltr">{{ $p->currency }} {{ $p->refunded_amount }}</td><td>{{ $p->paid_at?->timezone('Asia/Amman')->format('Y-m-d H:i') }}</td></tr>@empty<tr><td colspan="5">{{ __('No payments yet.') }}</td></tr>@endforelse</tbody></table></div></section>
<section class="vj-hotel-panel"><h2>{{ __('Reviews') }}</h2>
@if($b->review)<p>{{ $b->review->rating }}/5 · {{ \App\Support\TranslationFields::localized($b->review,'comment') }}</p>@if($b->review->comment)<details><summary>{{ __('Original text') }}</summary><p dir="auto">{{ $b->review->comment }}</p></details>@endif
@if($b->review->owner_reply)<p>{{ __('Partner reply:') }} {{ \App\Support\TranslationFields::localized($b->review,'owner_reply') }}</p>@endif
@elseif($b->status==='completed'&&\App\Services\BookingInvoice::eligible($b))
<form method="POST" action="{{ route('bookings.review',$b->id) }}">@csrf<label>{{ __('Rating') }}<select name="rating">@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }}/5</option>@endfor</select></label><label>{{ __('Comment') }}<textarea dir="auto" name="comment" maxlength="2000"></textarea></label><button class="vj-hotel-btn">{{ __('Submit review') }}</button></form>
@endif</section>
<p><a class="vj-navigation-link" href="{{ route('bookings.index') }}">{{ __('Back to bookings') }}</a></p>
</div></main>
@endsection