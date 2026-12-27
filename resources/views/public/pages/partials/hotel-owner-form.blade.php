<div class="vj-hotel-fields partner-edit-form">
<label>{{ __('Hotel name') }}<input name="name" value="{{ \App\Support\PublicContent::text($hotel?->name) }}" maxlength="255" required></label>
<label>{{ __('Destination') }}<select name="governorate_id" required>@foreach($governorates as $g)<option value="{{ $g->id }}" @selected($hotel?->governorate_id===$g->id)>{{ $g->name['en']??$g->slug }}</option>@endforeach</select></label>
<label>{{ __('Stars') }}<select name="stars"><option value="">{{ __('Not rated') }}</option>@for($i=1;$i<=5;$i++)<option value="{{ $i }}" @selected($hotel?->stars===$i)>{{ $i }}</option>@endfor</select></label>
<label>{{ __('Address') }}<input name="address" value="{{ \App\Support\PublicContent::text($hotel?->address) }}" maxlength="500"></label>
<label>{{ __('Website') }}<input type="url" name="website_url" value="{{ $hotel?->website_url??'' }}"></label>
<label class="partner-photo-field">{{ __('Photo') }}
@if(!empty($hotel?->images))<img src="{{ \App\Support\PublicContent::image($hotel->images) }}" alt="{{ __('Photo') }}">@else<img hidden alt="{{ __('Photo') }}">@endif
<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" onchange="const f=this.files[0]; if(f){const img=this.parentElement.querySelector('img'); if(img){img.src=URL.createObjectURL(f);img.hidden=false;}}"><small>JPG / PNG / WebP · 5 MB</small></label>
<label>{{ __('Status') }}<select name="is_active"><option value="1" @selected(!$hotel || $hotel->is_active)>{{ __('Active') }}</option><option value="0" @selected($hotel && !$hotel->is_active)>{{ __('Hidden') }}</option></select></label>
<label style="grid-column:1/-1">{{ __('Description') }}<textarea name="description" rows="5" maxlength="10000">{{ \App\Support\PublicContent::text($hotel?->description) }}</textarea></label>
<button type="submit" class="vj-hotel-btn">{{ $hotel?__('Save listing'):__('Submit hotel') }}</button>
</div>
