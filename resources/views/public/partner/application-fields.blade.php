<div class="field-grid partner-fields">
    <div><label for="establishment-type">{{ __('Establishment type') }}</label><select name="type" id="establishment-type" required><option value="">{{ __('Select a type') }}</option>@foreach(\App\Models\OwnerEstablishmentApplication::TYPES as $value => $label)<option value="{{ $value }}" @selected(old('type') === $value)>{{ __($label) }}</option>@endforeach</select></div>
    <div><label for="establishment-name">{{ __('Establishment name') }}</label><input id="establishment-name" name="name" maxlength="255" value="{{ old('name') }}" required></div>
    <div><label for="establishment-governorate">{{ __('Governorate') }}</label><select name="governorate_id" id="establishment-governorate" required><option value="">{{ __('Select a governorate') }}</option>@foreach($applicationGovernorates as $g)<option value="{{ $g->id }}" @selected(old('governorate_id') == $g->id)>{{ \App\Support\PublicContent::text($g->name) }}</option>@endforeach</select></div>
    <div><label for="establishment-license">{{ __('Business license reference') }}</label><input id="establishment-license" name="license_reference" maxlength="100" value="{{ old('license_reference') }}" required></div>
    <div class="partner-full"><label for="establishment-address">{{ __('Address') }}</label><input id="establishment-address" name="address" maxlength="500" value="{{ old('address') }}" required></div>
    <div class="partner-full"><label for="establishment-description">{{ __('Description') }}</label><textarea id="establishment-description" name="description" maxlength="5000" rows="4" required>{{ old('description') }}</textarea></div>
</div>
@foreach(['type','name','governorate_id','license_reference','address','description'] as $field)
    @error($field)<p class="field-error" role="alert">{{ $message }}</p>@enderror
@endforeach
