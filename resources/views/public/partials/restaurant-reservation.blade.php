<div class="vj-restaurant-reservation">
    <h2>{{ __('Reserve a table') }}</h2>
    <p>{{ __('Reservation price per guest') }}: <strong dir="ltr">JOD {{ number_format((float) $restaurant->reservation_price, 2) }}</strong></p>
    <p>{{ __('Two-hour reservation · Jordan time') }}</p>
    @if(! $errors->isEmpty())
        <p role="alert">{{ $errors->first() }}</p>
    @endif
    @auth
        @if(! auth()->user()->isAdmin() && auth()->user()->is_active && auth()->user()->isFullyVerified())
            <form method="POST" action="{{ route('restaurants.checkout', $restaurant->id) }}" data-restaurant-reservation>
                @csrf
                <input type="hidden" name="checkout_key" value="{{ old('checkout_key', (string) \Illuminate\Support\Str::uuid()) }}">
                <input type="hidden" name="price" value="{{ $restaurant->reservation_price }}">
                <label>{{ __('Date') }}<input type="date" name="date" min="{{ now('Asia/Amman')->toDateString() }}" max="{{ now('Asia/Amman')->addDays(90)->toDateString() }}" value="{{ old('date', now('Asia/Amman')->addDay()->toDateString()) }}" required></label>
                <label>{{ __('Time') }}
                    <select name="slot" required>
                        @foreach($restaurant->reservation_slots as $slot)
                            <option value="{{ $slot }}" @selected(old('slot') === $slot)>{{ $slot }}</option>
                        @endforeach
                    </select>
                </label>
                <label>{{ __('Guests') }}<input type="number" name="party_size" min="1" max="{{ min(12, $restaurant->reservation_capacity) }}" value="{{ old('party_size', min(2, $restaurant->reservation_capacity)) }}" required></label>
                <div class="vj-reservation-total"><span>{{ __('Total') }}</span><strong dir="ltr" data-restaurant-total>JOD {{ number_format((float) $restaurant->reservation_price * min(2, $restaurant->reservation_capacity), 2) }}</strong></div>
                <label class="vj-reservation-accept"><input type="checkbox" name="accept" value="1" required> {{ __('Test mode only. No real payment or ticket.') }}</label>
                <button class="vj-home-booking-cta" type="submit">{{ __('Book & pay (test)') }}</button>
            </form>
        @else
            <p>{{ __('Please verify your account before booking.') }}</p>
        @endif
    @else
        <a class="vj-home-booking-cta" href="{{ route('login') }}">{{ __('Log in to book') }}</a>
    @endauth
</div>
