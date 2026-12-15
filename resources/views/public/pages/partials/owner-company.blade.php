<div class="vj-hotel-fields">
<label>Name<input name="name" required maxlength="255" value="{{ $c?->name['en']??'' }}"></label>
<label>Type<select name="type">@foreach(['tourism'=>'Tourism','airline'=>'Airline','transportation'=>'Transportation'] as $k=>$v)<option value="{{ $k }}" @selected($c?->type===$k)>{{ $v }}</option>@endforeach</select></label>
<label>Email<input type="email" name="email" value="{{ $c?->email }}"></label>
<label>Website<input type="url" name="website_url" value="{{ $c?->website_url }}"></label>
<label>Visibility<select name="is_active"><option value="1" @selected(!$c||$c->is_active)>Active</option><option value="0" @selected($c&&!$c->is_active)>Hidden</option></select></label>
<label>Description<textarea name="description" maxlength="5000">{{ $c?->description['en']??'' }}</textarea></label>
<button class="vj-hotel-btn">Save company</button></div>