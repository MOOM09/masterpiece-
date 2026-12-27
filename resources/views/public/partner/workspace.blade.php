@extends('public.partner-layout')
@section('title', __('My establishments'))
@section('content')
<div class="partner-page">
<header class="partner-heading"><h1>{{ __('My establishments') }}</h1></header>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px">
@foreach($options as $key=>$choice)
<article class="partner-card">
<p>{{ __($choice['type'] === 'hotel' ? 'Hotel' : 'Restaurant') }}</p>
<h2>{{ $choice['name'] }}</h2>
<form method="POST" action="{{ route('owner.workspace') }}">@csrf
<input type="hidden" name="workspace" value="{{ $key }}">
<button class="partner-primary">{{ __('Open dashboard') }}</button>
</form>
</article>
@endforeach
@if($other)
<article class="partner-card"><h2>{{ __('Other activities') }}</h2><form method="POST" action="{{ route('owner.workspace') }}">@csrf<input type="hidden" name="workspace" value="other"><button class="partner-primary">{{ __('Open dashboard') }}</button></form></article>
@endif
</div>
</div>
@endsection
