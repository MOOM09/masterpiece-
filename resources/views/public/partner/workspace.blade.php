@extends('public.partner-layout')
@section('title', __('My establishments'))
@section('page_head')
<style>
.partner-workspace-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:24px;max-width:1100px}
.partner-workspace-card{padding:28px;border:1px solid #e5e2de;border-radius:18px;display:flex;flex-direction:column;gap:12px;box-shadow:0 5px 18px #29101808}
.partner-workspace-icon{display:grid;place-items:center;width:60px;height:60px;border-radius:16px;background:#f5e8eb;color:#9b1b30;font-size:30px}
.partner-workspace-card p,.partner-workspace-card h2{margin:0}.partner-workspace-card p{color:#737b76}.partner-workspace-card form{margin-top:auto;padding-top:16px}.partner-workspace-card button{width:100%;text-align:center}
</style>
@endsection
@section('content')
<div class="partner-page">
<header class="partner-heading"><h1>{{ __('My establishments') }}</h1><p>{{ __('Choose an establishment to manage.') }}</p></header>
<div class="partner-workspace-grid">
@foreach($options as $key=>$choice)
<article class="partner-card partner-workspace-card">
<span class="partner-workspace-icon" aria-hidden="true">{{ $choice['type'] === 'hotel' ? '⌂' : '♨' }}</span>
<p>{{ __($choice['type'] === 'hotel' ? 'Hotel' : 'Restaurant') }}</p>
<h2>{{ $choice['name'] }}</h2>
<form method="POST" action="{{ route('owner.workspace') }}">@csrf
<input type="hidden" name="workspace" value="{{ $key }}">
<button class="partner-primary">{{ __('Open dashboard') }}</button>
</form>
</article>
@endforeach
@if($other)
<article class="partner-card partner-workspace-card"><h2>{{ __('Other activities') }}</h2><form method="POST" action="{{ route('owner.workspace') }}">@csrf<input type="hidden" name="workspace" value="other"><button class="partner-primary">{{ __('Open dashboard') }}</button></form></article>
@endif
</div>
</div>
@endsection
