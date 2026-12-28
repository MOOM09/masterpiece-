@php($arabicTime = app()->getLocale() === 'ar')
<select name="{{ $field }}" required style="display:block;width:100%;color:#222;background:#fff">
    @for($minute = 0; $minute < 1440; $minute += 15)
        @php($value = sprintf('%02d:%02d', intdiv($minute, 60), $minute % 60))
        <option value="{{ $value }}" @selected(old($field, $default ?? '') === $value)>{{ sprintf('%02d:%02d', intdiv($minute, 60) % 12 ?: 12, $minute % 60) }} {{ $minute < 720 ? ($arabicTime ? 'ص' : 'AM') : ($arabicTime ? 'م' : 'PM') }}</option>
    @endfor
</select>
