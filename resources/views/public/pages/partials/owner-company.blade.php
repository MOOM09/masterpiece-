<div class="vj-hotel-fields partner-edit-form">
<label>{{ __('Name') }}<input name="name" required maxlength="255" value="{{ \App\Support\PublicContent::text($c?->name) }}"></label>
<label>{{ __('Type') }}<select name="type">@foreach(['tourism'=>'Tourism','airline'=>'Airline','transportation'=>'Transportation'] as $k=>$v)<option value="{{ $k }}" @selected($c?->type===$k)>{{ __($v) }}</option>@endforeach</select></label>
<label>{{ __('Phone') }}<input name="phone" value="{{ $c?->phone }}"></label>
<label>{{ __('Photo') }}<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
<label>{{ __('Email') }}<input type="email" name="email" value="{{ $c?->email }}"></label>
<label>{{ __('Website') }}<input type="url" name="website_url" value="{{ $c?->website_url }}"></label>
<label>{{ __('Visibility') }}<select name="is_active"><option value="1" @selected(!$c||$c->is_active)>{{ __('Active') }}</option><option value="0" @selected($c&&!$c->is_active)>{{ __('Hidden') }}</option></select></label>
<label class="partner-form-wide">{{ __('Description') }}<textarea name="description" maxlength="5000">{{ \App\Support\PublicContent::text($c?->description) }}</textarea></label>
<button class="vj-hotel-btn">{{ __('Save company') }}</button></div>