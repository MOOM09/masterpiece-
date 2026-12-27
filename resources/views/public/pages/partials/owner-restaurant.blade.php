<div class="vj-hotel-fields partner-edit-form">
<label>{{ __('Name') }}<input name="name" required maxlength="255" value="{{ \App\Support\PublicContent::text($rest?->name) }}"></label>
<label>{{ __('Governorate') }}<select name="governorate_id" required>@foreach($governorates as $g)<option value="{{ $g->id }}" @selected($rest?->governorate_id==$g->id)>{{ \App\Support\PublicContent::text($g->name) }}</option>@endforeach</select></label>
<label>{{ __('Address') }}<input name="address" required maxlength="500" value="{{ \App\Support\PublicContent::text($rest?->address) }}"></label>
<label>{{ __('Cuisine') }}<input name="cuisine_type" value="{{ \App\Support\PublicContent::text($rest?->cuisine_type) }}"></label>
<label>{{ __('Phone') }}<input name="phone" maxlength="16" value="{{ $rest?->phone }}"></label>
<label>{{ __('Email') }}<input name="email" type="email" value="{{ $rest?->email }}"></label>
<label>{{ __('Website') }}<input name="website_url" type="url" value="{{ $rest?->website_url }}"></label>
<label class="partner-photo-field">{{ __('Photo') }}
@if(!empty($rest?->images))<img src="{{ \App\Support\PublicContent::image($rest->images) }}" alt="{{ __('Photo') }}">@else<img hidden alt="{{ __('Photo') }}">@endif
<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" onchange="const f=this.files[0]; if(f){const img=this.parentElement.querySelector('img'); if(img){img.src=URL.createObjectURL(f);img.hidden=false;}}"><small>JPG / PNG / WebP · 5 MB</small></label>
<label>{{ __('Average meal price (JOD)') }}<input name="average_meal_price" type="number" min="0" step="0.01" value="{{ $rest?->average_meal_price }}"></label>
<label>{{ __('Visibility') }}<select name="is_active"><option value="1" @selected(!$rest||$rest->is_active)>{{ __('Active') }}</option><option value="0" @selected($rest&&!$rest->is_active)>{{ __('Hidden') }}</option></select></label>
<label class="partner-form-wide">{{ __('Description') }}<textarea rows="5" name="description" maxlength="5000">{{ \App\Support\PublicContent::text($rest?->description) }}</textarea></label><button class="vj-hotel-btn">{{ __('Save listing') }}</button></div>