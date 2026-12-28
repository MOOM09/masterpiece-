@extends('public.layout')
@section('title', __('Tour guides').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'guides']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __("VISIT JORDAN · TOUR GUIDES") }}</x-slot>
    {{ __("Explore Jordan with a guide") }}
    <x-slot name="description">{{ __("Choose a guide, request your preferred time and pay only after approval.") }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="error" :error-bag="$errors" />
<x-public.service-notice type="status" />
<section class="vj-hotel-panel" aria-labelledby="ai-guide-title">
    <div class="vj-hotel-source">VISIT JORDAN · AI</div>
    <h2 id="ai-guide-title">{{ ['ar'=>'المرشد السياحي الذكي','fr'=>'Guide touristique IA'][app()->getLocale()] ?? 'AI Tour Guide' }}</h2>
    <p>{{ ['ar'=>'اكتشف معالم الأردن بالكاميرا وتحدث مع مرشدك الذكي.','fr'=>'Découvrez les sites de Jordanie avec votre caméra et votre guide IA.'][app()->getLocale()] ?? 'Discover Jordan’s landmarks with your camera and talk to your AI guide.' }}</p>
    <div class="vj-service-actions"><a class="vj-hotel-btn" href="{{ route('public.landmark') }}">{{ ['ar'=>'ابدأ الجولة الذكية','fr'=>'Commencer la visite'][app()->getLocale()] ?? 'Start AI tour' }}</a></div>
</section>

<form class="vj-hotel-panel" method="GET"><h2>{{ __('Find a guide') }}</h2><div class="vj-hotel-fields">
<label>{{ __('Name') }}<input name="q" maxlength="100" value="{{ $d['q']??'' }}"></label>
<label>{{ __('Governorate') }}<select name="governorate"><option value="">{{ __('All governorates') }}</option>@foreach($governorates as $gov)<option value="{{ $gov->id }}" @selected((string)($d['governorate']??'')===(string)$gov->id)>{{ \App\Support\PublicContent::text($gov->name) }}</option>@endforeach</select></label>
<label>{{ __('Language') }}<select name="language"><option value="">{{ __('Any language') }}</option>@foreach(\App\Support\GuideCatalog::LANGUAGES as $v)<option @selected(($d['language']??'')===$v)>{{ $v }}</option>@endforeach</select></label>
<label>{{ __('Specialty') }}<select name="specialty"><option value="">{{ __('All specialties') }}</option>@foreach(\App\Support\GuideCatalog::SPECIALTIES as $v)<option @selected(($d['specialty']??'')===$v)>{{ $v }}</option>@endforeach</select></label>

<label>{{ __("Max rate (JOD)") }}<input type="number" min="0" step="0.01" name="max_price" value="{{ $d['max_price']??'' }}"></label>
<label>{{ __('Group size') }}<input type="number" min="1" max="30" name="guests" value="{{ $d['guests']??'' }}"></label>
<label>{{ __('Sort') }}<select name="sort"><option value="price" @selected(($d['sort']??'price')==='price')>{{ __("Lowest rate") }}</option><option value="experience" @selected(($d['sort']??'')==='experience')>{{ __("Most experience") }}</option></select></label>
<button class="vj-hotel-btn">{{ __('Search guides') }}</button><a class="vj-hotel-link" href="{{ route('public.plan-tour-guides') }}">{{ __('Reset') }}</a></div></form>
<h2>{{ $guides->total() }} {{ __('guides') }}</h2><div class="vj-hotel-results">@forelse($guides as $g)
@include('public.pages.partials.guide-card',['g'=>$g])
@empty<div class="vj-hotel-panel">{{ __("No matching guides.") }}</div>@endforelse</div>
<x-public.service-pagination :paginator="$guides" :translated="true" /><p><a href="{{ route('guides.dashboard') }}">{{ __("Become a guide") }}</a> · <a href="{{ route('guides.mine') }}">{{ __("My requests and bookings") }}</a> · <a href="{{ route('guides.favorites') }}">{{ __("Saved guides") }}</a></p>
</div></main>
@endsection
