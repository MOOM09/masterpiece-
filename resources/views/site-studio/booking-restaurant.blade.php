@auth
    @if(! auth()->user()->isAdmin() && auth()->user()->is_active && auth()->user()->isFullyVerified())
        <form method="POST" action="{{ route('restaurants.checkout', $restaurant->id) }}" style="display:grid;gap:12px;max-width:420px;margin:24px auto;text-align:start">
            @csrf
            <input type="hidden" name="checkout_key" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
            <input type="hidden" name="price" value="{{ $restaurant->reservation_price }}">
            <label>{{ __('Date') }} <input style="display:block;width:100%;color:#222;background:#fff" type="date" name="date" min="{{ now('Asia/Amman')->toDateString() }}" max="{{ now('Asia/Amman')->addDays(90)->toDateString() }}" value="{{ now('Asia/Amman')->addDay()->toDateString() }}" required></label>
            <label>{{ app()->getLocale() === 'ar' ? 'من الساعة' : 'From' }} @include('public.partials.reservation-time-select', ['field' => 'slot', 'default' => $restaurant->openingWindows()[0][0] ?? '09:00'])</label>
            <label>{{ app()->getLocale() === 'ar' ? 'إلى الساعة' : 'Until' }} @include('public.partials.reservation-time-select', ['field' => 'end_time', 'default' => $restaurant->openingWindows()[array_key_last($restaurant->openingWindows())][1] ?? '22:00'])</label>
            <label>{{ __('Guests') }} <input style="display:block;width:100%;color:#222;background:#fff" type="number" name="party_size" min="1" max="{{ $restaurant->reservation_capacity }}" value="1" required></label>
            <output style="display:block" aria-live="polite">JOD {{ number_format((float) $restaurant->reservation_price, 2) }}</output>
            <script>document.currentScript.closest('form').addEventListener('input', function () { this.querySelector('output').textContent = 'JOD ' + (Number(this.elements.price.value) * Number(this.elements.party_size.value)).toFixed(2); });</script>
            <p>{{ $ar ? 'السعر بالدينار حسب عدد الضيوف. الدفع التجريبي بالدولار بسعر تحويل 0.709 دينار لكل دولار.' : 'Total in JOD depends on guest count. Test checkout charges USD at 0.709 JOD per USD.' }}</p>
            <label><input type="checkbox" name="accept" value="1" required> {{ __('Test mode only. No real payment or ticket.') }}</label>
            <button class="premium-site-cta" type="submit">{{ $ar ? 'احجز وادفع عبر Stripe (تجريبي)' : 'Reserve and pay with Stripe (test)' }}</button>
        </form>
    @else
        <p>{{ __('Please verify your account before booking.') }}</p>
    @endif
@else
    <a class="premium-site-cta" href="{{ route('login') }}">{{ __('Log in to book') }}</a>
@endauth
