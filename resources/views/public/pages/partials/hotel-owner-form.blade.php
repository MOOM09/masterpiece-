<div class="vj-hotel-fields">
<label>Hotel name<input name="name" value="{{ $hotel?->name['en']??'' }}" maxlength="255" required></label>
<label>Destination<select name="governorate_id" required>@foreach($governorates as $g)<option value="{{ $g->id }}" @selected($hotel?->governorate_id===$g->id)>{{ $g->name['en']??$g->slug }}</option>@endforeach</select></label>
<label>Stars<select name="stars"><option value="">Not rated</option>@for($i=1;$i<=5;$i++)<option value="{{ $i }}" @selected($hotel?->stars===$i)>{{ $i }}</option>@endfor</select></label>
<label>Address<input name="address" value="{{ $hotel?->address['en']??'' }}" maxlength="500"></label>
<label>Website<input type="url" name="website_url" value="{{ $hotel?->website_url??'' }}"></label>
<label>Photo URL<input type="url" name="image" value="{{ \App\Support\PublicContent::url($hotel?->images[0]??null)??'' }}"></label>
<label>Status<select name="is_active"><option value="1" @selected(!$hotel || $hotel->is_active)>Active</option><option value="0" @selected($hotel && !$hotel->is_active)>Hidden</option></select></label>
<label style="grid-column:1/-1">Description<textarea name="description" rows="3" maxlength="10000">{{ $hotel?->description['en']??'' }}</textarea></label>
<button type="submit" class="vj-hotel-btn">{{ $hotel?'Save & submit for approval':'Submit hotel' }}</button>
</div>
