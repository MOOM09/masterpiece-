@php
    $languages = ['en' => 'English', 'ar' => 'العربية', 'fr' => 'Français'];
    $activeLanguage = app()->getLocale();
@endphp
<form method="POST" action="{{ route('visit.language') }}" class="vj-language-form">
    @csrf
    <details class="vj-language-picker">
        <summary aria-label="{{ __('Language') }}: {{ $languages[$activeLanguage] ?? 'English' }}">
            <span class="vj-language-code" aria-hidden="true">{{ strtoupper($activeLanguage) }}</span>
            <span class="vj-language-name">{{ $languages[$activeLanguage] ?? 'English' }}</span>
        </summary>
        <div class="vj-language-options">
            @foreach($languages as $localeCode => $languageName)
                <button type="submit" name="locale" value="{{ $localeCode }}" @if($activeLanguage === $localeCode) aria-current="true" @endif>{{ $languageName }}</button>
            @endforeach
        </div>
    </details>
</form>
<script defer src="{{ asset('js/language-switcher.js') }}"></script>
