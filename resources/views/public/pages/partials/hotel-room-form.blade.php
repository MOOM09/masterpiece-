<div class="vj-hotel-fields">
<label>{{ __('Room type') }}<input name="name" value="{{ $room?->name??'' }}" maxlength="255" required></label>
<label>{{ __('Adults per room') }}<input type="number" name="max_adults" min="1" max="4" value="{{ $room?->max_adults??2 }}" required></label>
<label>{{ __('Number of rooms') }}<input type="number" name="stock" min="1" max="500" value="{{ $room?->stock??1 }}" required></label>
<label>{{ __('Nightly price') }}<input type="number" name="nightly_price" min="1" max="10000" step="0.01" value="{{ $room?->nightly_price??50 }}" required></label>
<label>{{ __('Currency') }}<select name="currency">@foreach(['JOD','EUR','USD','GBP'] as $c)<option value="{{ $c }}" @selected(($room?->currency??'JOD')===$c)>{{ $c }}</option>@endforeach</select></label>
<label>{{ __('Meal plan') }}<select name="board">@foreach(['ROOM ONLY','BED AND BREAKFAST'] as $b)<option value="{{ $b }}" @selected(($room?->board??'ROOM ONLY')===$b)>{{ $b }}</option>@endforeach</select></label>
<label>{{ __('Status') }}<select name="is_active"><option value="1" @selected(!$room || $room->is_active)>{{ __('Available') }}</option><option value="0" @selected($room && !$room->is_active)>{{ __('Disabled') }}</option></select></label>
<button type="submit" class="vj-hotel-btn">{{ $room?__('Save room'):__('Add room') }}</button>
</div>
