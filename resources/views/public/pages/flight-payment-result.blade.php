@extends('public.layout')
@section('title', 'Flight payment | Visit Jordan')
@section('content')
<main style="min-height:65vh;padding:150px 20px 70px;background:#faf7f2">
    <section style="max-width:680px;margin:auto;background:white;border:1px solid #e8e2dc;border-radius:12px;padding:35px;line-height:1.8">
        <p style="color:#9b1b30;font-weight:bold">TEST MODE · NO AIRLINE TICKET</p>
        @if($cancelled)
            <h1>Checkout cancelled</h1><p>No booking confirmation was issued. You can return to flight search.</p>
        @elseif($booking->status === 'confirmed')
            <h1>Simulated booking confirmed</h1>
            <p>Reference: <strong>{{ $booking->external_booking_reference }}</strong></p>
            <p>Paid: {{ $booking->currency }} {{ $booking->total_amount }}</p>
            <p>Your Stripe test payment was verified and the booking was saved in Visit Jordan. No airline reservation or real ticket was issued.</p>
        @else
            <h1>Payment not confirmed</h1><p>Booking status: {{ $booking->status }}. Refresh this page to check the payment again.</p>
        @endif
        @if($booking)<p><a href="{{ route('bookings.show',$booking->id) }}">{{ __('View booking') }}</a></p>@endif
        <a href="{{ route('public.plan-getting-here') }}" style="display:inline-block;background:#9b1b30;color:white;padding:12px 22px;border-radius:5px;margin-top:20px">Back to flights</a>
    </section>
</main>
@endsection
