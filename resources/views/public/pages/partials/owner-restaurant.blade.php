<div class="vj-hotel-fields">
<label>Name<input name="name" required maxlength="255" value="{{ $rest?->name['en']??'' }}"></label>
<label>Governorate<select name="governorate_id" required>@foreach($governorates as $g)<option value="{{ $g->id }}" @selected($rest?->governorate_id==$g->id)>{{ \App\Support\PublicContent::text($g->name) }}</option>@endforeach</select></label>
<label>Address<input name="address" required maxlength="500" value="{{ $rest?->address['en']??'' }}"></label>
<label>Cuisine<input name="cuisine_type" value="{{ $rest?->cuisine_type['en']??'' }}"></label>
<label>Phone<input name="phone" maxlength="16" value="{{ $rest?->phone }}"></label>
<label>Email<input name="email" type="email" value="{{ $rest?->email }}"></label>
<label>Website<input name="website_url" type="url" value="{{ $rest?->website_url }}"></label>
<label>Photo URL<input name="image" type="url" value="{{ \App\Support\PublicContent::url($rest?->images[0]??null)??'' }}"></label>
<label>Average meal price (JOD)<input name="average_meal_price" type="number" min="0" step="0.01" value="{{ $rest?->average_meal_price }}"></label>
<label>Visibility<select name="is_active"><option value="1" @selected(!$rest||$rest->is_active)>Active</option><option value="0" @selected($rest&&!$rest->is_active)>Hidden</option></select></label>
<label>Description<textarea name="description" maxlength="5000">{{ $rest?->description['en']??'' }}</textarea></label><button class="vj-hotel-btn">Save listing</button></div>