<div class="vj-hotel-fields">
<label>Company<select name="company_id" required>@foreach($companies as $company)<option value="{{ $company->id }}" @selected($p?->company_id===$company->id)>{{ $company->name['en']??'' }}</option>@endforeach</select></label>
<label>Program name<input name="name" value="{{ $p?->name['en']??'' }}" required maxlength="255"></label>
<label>Days<input type="number" name="duration_days" min="1" max="14" value="{{ $p?->duration_days??1 }}" required></label>
<label>Default price per person (JOD)<input type="number" name="price_per_person" min="1" max="10000" step="0.01" value="{{ $p?->price_per_person??50 }}" required></label>
<label>Default seats<input type="number" name="capacity" min="1" max="100" value="{{ $p?->capacity??12 }}" required></label>
<label>Image URL<input type="url" name="image" value="{{ \App\Support\PublicContent::url($p?->images[0]??null)??'' }}"></label>
<label>Visibility<select name="is_active"><option value="1" @selected(!$p||$p->is_active)>Active</option><option value="0" @selected($p&&!$p->is_active)>Hidden</option></select></label>
<label style="grid-column:1/-1">Description<textarea name="description" rows="3" required>{{ $p?->description['en']??'' }}</textarea></label></div>
<h4>Destinations</h4><div class="program-chips">@foreach(\App\Support\ProgramCatalog::CITIES as $k=>$v)<label><input type="checkbox" name="destinations[]" value="{{ $k }}" @checked(in_array($k,$p?->destinations??[],true))> {{ $v }}</label>@endforeach</div>
<h4>Inclusions</h4><div class="program-chips">@foreach(\App\Support\ProgramCatalog::INCLUSIONS as $k=>$v)<label><input type="checkbox" name="inclusions[]" value="{{ $k }}" @checked(in_array($k,$p?->inclusions??[],true))> {{ $v }}</label>@endforeach</div>
<p class="vj-hotel-meta">One activity per line: day | amman, maan or aqaba | activity title | description. Each day and selected destination needs an activity.</p>
<textarea class="program-itinerary" name="itinerary" rows="5" required placeholder="1 | amman | Citadel visit | Explore the historical site.">{{ $p ? $p->activities->sortBy(fn($a)=>[$a->day_number,$a->activity_order])->map(fn($a)=>$a->day_number.' | '.($a->destination??'amman').' | '.($a->name['en']??'').' | '.str_replace(["\r","\n"],' ',$a->description['en']??''))->implode("\n") : '' }}</textarea>
<p><button class="vj-hotel-btn">{{ $p?'Save changes':'Create program' }}</button></p>