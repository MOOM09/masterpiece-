@extends('public.layout')
@section('title', __('AI Landmark Guide').' | Visit Jordan')
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'guides']" />
<link rel="stylesheet" href="{{ asset('css/landmark-guide.css') }}?v=23J">
@endsection
@section('content')
@php
    $locale = app()->getLocale();
    $words = [
        'ar' => ['المرشد الذكي للمعالم', 'اكتشف معالم الأردن بالكاميرا أو بصورة من جهازك.', 'تحليل الصورة', 'لم نتمكن من تحديد المعلم بثقة. جرّب صورة أوضح.', 'نتيجة محتملة', 'استمع للشرح', 'تُرسل الصورة إلى Gemini للتحليل. لا تُحفظ في الموقع.'],
        'fr' => ['Guide intelligent des monuments', 'Découvrez les sites de Jordanie avec votre caméra ou une photo.', 'Analyser la photo', 'Monument non identifié avec certitude. Essayez une autre photo.', 'Identification possible', 'Écouter', 'La photo est envoyée à Gemini pour analyse, sans stockage sur ce site.'],
        'en' => ['AI Landmark Guide', 'Discover Jordan’s landmarks with your camera or a photo.', 'Analyze photo', 'Landmark not confidently identified. Try a clearer photo.', 'Possible match', 'Listen', 'Your photo is sent to Gemini for analysis and is not stored by this site.'],
    ][$locale] ?? ['AI Landmark Guide', 'Discover Jordan’s landmarks.', 'Analyze photo', 'Landmark not identified.', 'Possible match', 'Listen', 'Your photo is sent to Gemini for analysis.'];
@endphp
<main class="vj-hotel-page landmark-guide" data-transcribe="{{ route('public.landmark.transcribe') }}" data-speak="{{ route('public.landmark.speak') }}" lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<section class="vj-hotel-hero vj-photo-cover" data-vj-cover>
<img class="vj-cover-image" src="{{ \App\Support\SiteImage::url('images/petra.webp') }}" alt="" decoding="async" fetchpriority="high">
<div class="vj-hotel-wrap"><span>VISIT JORDAN · AI</span><h1>{{ $words[0] }}</h1><p>{{ $words[1] }}</p></div>
</section>
<div class="vj-hotel-wrap guide-workspace">
<nav class="guide-navigation">
<a class="vj-hotel-link" href="{{ route('public.plan-tour-guides') }}">{{ ['ar'=>'العودة للمرشدين','fr'=>'Retour aux guides'][$locale] ?? 'Back to tour guides' }}</a>
</nav>
<div class="guide-columns">
<section id="live-guide" data-recognize="{{ route('public.landmark.recognize') }}" data-ask="{{ route('public.landmark.ask') }}">
<h2>{{ ['ar'=>'المرشد السياحي المباشر','fr'=>'Guide touristique en direct'][$locale] ?? 'Live AI Tour Guide' }}</h2>
<video id="live-video" autoplay muted playsinline hidden></video>
<p id="live-status" role="status"></p>
<div class="live-actions"><button type="button" id="live-start">{{ ['ar'=>'🎙 ابدأ الصوت والكاميرا','fr'=>'🎙 Voix et caméra'][$locale] ?? '🎙 Start voice and camera' }}</button>
<button type="button" id="live-scan" hidden>{{ ['ar'=>'↻ إعادة تحليل الصورة','fr'=>'↻ Réanalyser'][$locale] ?? '↻ Analyze again' }}</button>
<button type="button" id="live-flip" hidden>{{ ['ar'=>'بدّل الكاميرا','fr'=>'Changer de caméra'][$locale] ?? 'Flip camera' }}</button>
<button type="button" id="live-mute" hidden aria-pressed="false">{{ ['ar'=>'كتم الصوت','fr'=>'Couper le son'][$locale] ?? 'Mute' }}</button>
<button type="button" id="live-stop" hidden>{{ ['ar'=>'إنهاء الجلسة','fr'=>'Terminer'][$locale] ?? 'End session' }}</button>
</div><div id="live-result" hidden>
<button type="button" id="live-listen">{{ $words[5] }}</button>
<h3 id="live-name"></h3><p id="live-description"></p><a id="live-details">{{ __('View details →') }}</a>
</div><form id="live-question" method="POST" action="{{ route('public.landmark.ask') }}">@csrf
<input type="hidden" name="guide_locale" value="{{ $locale }}">
<label for="live-input">{{ ['ar'=>'اسأل المرشد','fr'=>'Interroger le guide'][$locale] ?? 'Ask your guide' }}</label>
<div class="live-composer"><label class="guide-upload" for="live-photo" title="{{ $words[2] }}">＋ {{ ['ar'=>'صورة','fr'=>'Photo'][$locale] ?? 'Photo' }}</label><input id="live-photo" type="file" accept="image/jpeg,image/png,image/webp" class="guide-file"><input id="live-input" maxlength="500" required autocomplete="off" placeholder="{{ ['ar'=>'اكتب سؤالك هنا…','fr'=>'Écrivez votre question…'][$locale] ?? 'Type your question…' }}">
<button type="submit">{{ ['ar'=>'إرسال','fr'=>'Envoyer'][$locale] ?? 'Send' }}</button>
<button type="button" id="live-mic">{{ ['ar'=>'🎙 تحدث','fr'=>'🎙 Parler'][$locale] ?? '🎙 Speak' }}</button>
</div><p id="live-answer" role="status" aria-live="polite"></p>
</form><img id="live-preview" alt="" hidden>
<div class="guide-privacy"><p>{{ ['ar'=>'الصوت: يرسل تسجيل المايك إلى Groq ونص الرد إلى ElevenLabs. اضغط المايك واحكِ ثم توقف لإرسال السؤال تلقائياً.','fr'=>'Le microphone envoie votre enregistrement à Groq et le texte de réponse à ElevenLabs. Parlez puis faites une pause.'][$locale] ?? 'Voice: microphone recordings go to Groq and reply text goes to ElevenLabs. Tap the microphone, speak, then pause to send automatically.' }}</p>
<p>{{ $words[6] }}</p></div></section></div></div>
</main>
@endsection
@push('scripts')
<script src="{{ asset('js/guide-voice.js') }}?v=23J" defer></script>
<script src="{{ asset('js/live-landmark-guide.js') }}?v=23J" defer></script>
@endpush
