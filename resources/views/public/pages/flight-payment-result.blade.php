@extends('public.layout')
@section('title', __('Flight payment').' | '.__('Visit Jordan'))
@section('content')
<main style="min-height:65vh;padding-bottom:70px;background:#faf7f2"><x-public.service-hero>{{ __('Flight payment') }}</x-public.service-hero>
    <section style="max-width:680px;margin:auto;background:white;border:1px solid #e8e2dc;border-radius:12px;padding:35px;line-height:1.8">
        <p style="color:#9b1b30;font-weight:bold">{{ __('TEST MODE · NO AIRLINE TICKET') }}</p>
        @if($cancelled)
            <h2>{{ __('Checkout cancelled') }}</h2><p>{{ __('No booking confirmation was issued. You can return to flight search.') }}</p>
        @elseif($booking->status === 'confirmed')
            <h2>{{ __('Simulated booking confirmed') }}</h2>
            <p>{{ __('Reference:') }} <strong>{{ $booking->external_booking_reference }}</strong></p>
            <p>{{ __('Paid:') }} {{ $booking->currency }} {{ $booking->total_amount }}</p>
            <p>{{ __('Your Stripe test payment was verified and the booking was saved in Visit Jordan. No airline reservation or real ticket was issued.') }}</p>
        @else
            <h2>{{ __('Payment not confirmed') }}</h2><p>{{ __('Booking status:') }} {{ __($booking->status) }}. {{ __('Refresh this page to check the payment again.') }}</p>
        @endif
        @if($booking)<p><a href="{{ route('bookings.show',$booking->id) }}">{{ __('View booking') }}</a></p>@endif
        <a class="vj-navigation-link" href="{{ route('public.plan-getting-here') }}" style="display:inline-block;background:#9b1b30;color:#fff!important;text-decoration:none!important;padding:12px 22px;border-radius:5px;margin-top:20px">{{ __('Back to flights') }}</a>
    </section>
</main>
@endsection
