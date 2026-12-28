<form method="GET" action="{{ route('public.catalog.hotels') }}" style="display:grid;gap:12px;max-width:420px;margin:24px auto;text-align:start">
    <input type="hidden" name="hotel_id" value="{{ $hotel->id }}">
    <input type="hidden" name="city" value="{{ $city }}">
    <input type="hidden" name="source" value="local">
    <label>{{ $ar ? 'تاريخ الوصول' : 'Check-in' }} <input style="display:block;width:100%;color:#222;background:#fff" type="date" name="check_in" min="{{ today()->toDateString() }}" value="{{ today()->addDay()->toDateString() }}" required></label>
    <label>{{ $ar ? 'تاريخ المغادرة' : 'Check-out' }} <input style="display:block;width:100%;color:#222;background:#fff" type="date" name="check_out" min="{{ today()->addDay()->toDateString() }}" value="{{ today()->addDays(2)->toDateString() }}" required></label>
    <label>{{ __('Guests') }} <input style="display:block;width:100%;color:#222;background:#fff" type="number" name="adults" min="1" max="4" value="2" required></label>
    <button class="premium-site-cta" type="submit">{{ $ar ? 'تحقق من التوفر وتابع للدفع' : 'Check availability and continue to payment' }}</button>
</form>
