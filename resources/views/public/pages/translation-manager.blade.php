@extends('public.layout')
@section('title',__('Translations').' | Visit Jordan')
@section('page_head')
<x-public.service-styles :styles="['hotel-booking']" :versioned="false" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    {{ __('Translations') }}
    <x-slot name="description">{{ __('Manual translations are preserved. New content is translated automatically.') }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
@if(session('status'))<p>{{ session('status') }}</p>@endif
@if($errors->any())<p>{{ $errors->first() }}</p>@endif
<form method="GET" class="vj-hotel-panel"><label>{{ __('Type') }}<select name="kind">@foreach($kinds as $k)<option value="{{ $k }}" @selected($kind===$k)>{{ __(ucfirst(str_replace('_',' ',$k))) }}</option>@endforeach</select></label><button class="vj-hotel-btn">{{ __('Search') }}</button></form>
@foreach($records as $m)
<section class="vj-hotel-panel"><h2>#{{ $m->id }} {{ \App\Support\PublicContent::text($m->name??'') }}</h2>
@foreach(\App\Support\TranslationFields::metadata($m) as $field=>$entry)
@continue($kind==='review'&&$field==='comment')
<h3>{{ __(ucfirst(str_replace('_',' ',$field))) }}</h3><p>{{ __('Original text') }}: {{ $entry['source'] }}</p>
<p>{{ !empty($entry['pending'])?__('Translation pending'):__('Translation ready') }}</p>
@foreach(['en'=>'English','ar'=>'العربية','fr'=>'Français'] as $loc=>$label)
<form method="POST" action="{{ route('translations.update',[$kind,$m->id]) }}" class="vj-hotel-fields">@csrf @method('PUT')
<input type="hidden" name="field" value="{{ $field }}"><input type="hidden" name="locale" value="{{ $loc }}">
<label>{{ $label }}{{ isset($entry['manual'][$loc])?' · '.__('Manual'):'' }}<textarea name="text" maxlength="20000" rows="3" dir="auto" required>{{ $entry['translations'][$loc]??'' }}</textarea></label><button class="vj-hotel-btn">{{ __('Save translation') }}</button></form>
@endforeach
@endforeach
</section>
@endforeach
@include('public.partials.pagination',['paginator'=>$records])
</div></main>
@endsection