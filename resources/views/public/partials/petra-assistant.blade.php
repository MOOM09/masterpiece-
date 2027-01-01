@php
    $locale = app()->getLocale();
    $messages = match ($locale) {
        'ar' => ['خلينا نخطط رحلتك للأردن!', 'معك ميزانية؟ بساعدك ترتبها.', 'اكتشف البترا ووادي رم معي.', 'بدك اقتراحات فنادق وأماكن؟'],
        'fr' => ['Planifions votre voyage en Jordanie !', 'Un budget ? Je peux vous aider.', 'Découvrez Pétra et Wadi Rum.', 'Besoin de suggestions ?'],
        default => ['Let’s plan your Jordan adventure!', 'Have a budget? I can help.', 'Explore Petra and Wadi Rum with me.', 'Need hotel or trip ideas?'],
    };
@endphp
<div class="vj-petra-launcher" data-petra-messages="{{ json_encode($messages, JSON_UNESCAPED_UNICODE) }}">
    <a class="vj-petra-link" href="{{ route('ai.chat') }}" aria-label="{{ __('Open Visit Jordan AI') }}">
        <span class="vj-petra-mascot" aria-hidden="true"><span class="vj-petra-shemagh"></span><span class="vj-petra-face"></span><span class="vj-petra-aghal"></span><span class="vj-petra-thobe"></span><span class="vj-petra-feet"></span><span class="vj-petra-status"></span></span>
        <span class="vj-petra-bubble" dir="auto"><strong>{{ __('Nashmi · Visit Jordan AI') }}</strong><span data-petra-copy>{{ $messages[0] }}</span></span>
    </a>
    <button class="vj-petra-dismiss" type="button" aria-label="{{ __('Hide prompts') }}"><svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;flex-shrink:0;pointer-events:none"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
</div>
