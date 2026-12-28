<section class="partner-card" style="margin-top:24px">
    <h2>{{ __('Online reservations') }}</h2>
    <p>{{ app()->getLocale() === 'ar' ? 'حدد ساعات العمل وسعة المطعم وسعر الحجز للشخص.' : 'Set opening hours, capacity and price per guest.' }}</p>
    <form action="{{ route('owner.restaurant.reservations', $restaurant->id) }}" method="POST">
        @csrf
        <div class="vj-hotel-fields partner-edit-form">
            <label>{{ __('Online reservations') }}
                <select name="enabled"><option value="0" @selected(! $restaurant->acceptsReservations())>{{ __('Disabled') }}</option><option value="1" @selected($restaurant->acceptsReservations())>{{ __('Enabled') }}</option></select>
            </label>
            <label>{{ __('Reservation price per guest') }} (JOD)<input type="number" name="price" min="1" max="10000" step="0.01" value="{{ $restaurant->reservation_price }}"></label>
            <label>{{ app()->getLocale() === 'ar' ? 'سعة المطعم' : 'Restaurant capacity' }}<input type="number" name="capacity" min="1" max="500" value="{{ $restaurant->reservation_capacity }}"></label>
            <label>{{ app()->getLocale() === 'ar' ? 'من الساعة' : 'From' }} @include('public.partials.reservation-time-select', ['field' => 'opens_at', 'default' => $restaurant->openingWindows()[0][0] ?? '09:00'])</label>
            <label>{{ app()->getLocale() === 'ar' ? 'إلى الساعة' : 'Until' }} @include('public.partials.reservation-time-select', ['field' => 'closes_at', 'default' => $restaurant->openingWindows()[array_key_last($restaurant->openingWindows())][1] ?? '22:00'])</label>
            <button type="submit" class="vj-hotel-btn">{{ __('Save reservation settings') }}</button>
        </div>
    </form>
</section>
