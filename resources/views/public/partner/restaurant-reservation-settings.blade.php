<section class="partner-card" style="margin-top:24px">
    <h2>{{ __('Online reservations') }}</h2>
    <p>{{ __('Set the amount collected per guest and the seats available in each two-hour slot. Leave disabled if online reservations are unavailable.') }}</p>
    <form action="{{ route('owner.restaurant.reservations', $restaurant->id) }}" method="POST">
        @csrf
        <div class="vj-hotel-fields partner-edit-form">
            <label>{{ __('Online reservations') }}
                <select name="enabled"><option value="0" @selected(! $restaurant->acceptsReservations())>{{ __('Disabled') }}</option><option value="1" @selected($restaurant->acceptsReservations())>{{ __('Enabled') }}</option></select>
            </label>
            <label>{{ __('Reservation price per guest') }} (JOD)<input type="number" name="price" min="1" max="10000" step="0.01" value="{{ $restaurant->reservation_price }}"></label>
            <label>{{ __('Seats per slot') }}<input type="number" name="capacity" min="1" max="500" value="{{ $restaurant->reservation_capacity }}"></label>
            <fieldset class="partner-form-wide">
                <legend>{{ __('Daily reservation times') }}</legend>
                @foreach(\App\Models\Restaurant::RESERVATION_SLOTS as $slot)
                    <label style="display:inline-flex;align-items:center;gap:6px;margin:8px"><input type="checkbox" name="slots[]" value="{{ $slot }}" @checked(in_array($slot, $restaurant->reservation_slots ?? [], true))> <span dir="ltr">{{ $slot }}</span></label>
                @endforeach
            </fieldset>
            <button type="submit" class="vj-hotel-btn">{{ __('Save reservation settings') }}</button>
        </div>
    </form>
</section>
