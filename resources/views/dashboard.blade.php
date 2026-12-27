@extends('admin.layout', ['section' => 'dashboard'])
@section('content')
<div class="ad-heading"><div><h1>{{ __('Dashboard overview') }}</h1><p>{{ __('Welcome back,') }} {{ auth()->user()->first_name }}</p></div><form method="GET"><label>{{ __('Period') }} <select name="period" data-auto-period>@foreach(['day'=>'Daily','week'=>'Weekly','month'=>'Monthly','year'=>'Yearly'] as $key=>$label)<option value="{{ $key }}" @selected($period === $key)>{{ __($label) }}</option>@endforeach</select></label><noscript><button>{{ __('Apply') }}</button></noscript></form></div>
<div class="ad-grid ad-kpis">@foreach($cards as $label=>$values)<article class="ad-card"><span>{{ __($label) }}</span><strong>{{ number_format($values[0]) }}</strong>@if($values[1] !== null)<small>{{ __('Previous period') }}: {{ number_format($values[1]) }}</small>@endif</article>@endforeach</div>
<section class="ad-card"><h2>{{ __('Booking trends') }}</h2><div class="ad-trend" role="img" aria-label="{{ __('Booking trends') }}">
@php
    $peak = max(1, max(array_column($trend, 'count') ?: [0]));
@endphp
@foreach($trend as $point)<div class="ad-column" title="{{ $point['label'] }}: {{ $point['count'] }}"><small>{{ $point['count'] }}</small><div class="ad-column-track"><i style="height:{{ 100*$point['count']/$peak }}%"></i></div><small>{{ $loop->iteration }}</small></div>@endforeach</div><details><summary>{{ __('Details') }}</summary><div class="ad-grid">@foreach($trend as $point)<span>{{ $point['label'] }} — {{ $point['count'] }}</span>@endforeach</div></details></section>
<div class="ad-grid ad-charts">@foreach($charts as $title=>$items)<section class="ad-card"><h2>{{ __($title) }}</h2>
@php
$sum = array_sum($items);
$colors = ['#9b1b30','#d5b17b','#277e60','#ba8390','#777e89','#587a9a'];
$segments = []; $offset = 0;
foreach(array_values($items) as $i => $value) {
    $end = $offset + 100 * $value / max(1, $sum);
    $segments[] = $colors[$i % count($colors)].' '.$offset.'% '.$end.'%';
    $offset = $end;
}
@endphp
@if($sum > 0)<div class="ad-donut" role="img" aria-label="{{ __($title) }}: {{ $sum }}" style="background:conic-gradient({{ implode(',', $segments) }})"><strong>{{ number_format($sum) }}</strong></div>@endif
@forelse($items as $label=>$value)<div class="ad-bar-label"><span>{{ __(ucfirst(str_replace('_',' ',$label))) }}</span><strong>{{ $value }}</strong></div><div class="ad-track"><i style="width:{{ 100*$value/max(1,array_sum($items)) }}%"></i></div>@empty<p>{{ __('No records found.') }}</p>@endforelse</section>@endforeach</div>
<section class="ad-card"><h2>{{ __('Financial reports') }}</h2><p>{{ __('Recorded payments, including test payments. Currencies are shown separately.') }}</p><div class="ad-grid">@forelse($money as $currency=>$totals)<div><h3>{{ $currency }}</h3>@foreach(['gross'=>'Gross payments','refunds'=>'Refunds','commission'=>'Platform commission','net'=>'Net after commission'] as $key=>$label)<div class="ad-bar-label"><span>{{ __($label) }}</span><strong>{{ number_format($totals[$key]/1000,3) }}</strong></div>@endforeach</div>@empty<p>{{ __('No records found.') }}</p>@endforelse</div></section>
<section class="ad-card"><h2>{{ __('Platform inventory') }}</h2><div class="ad-grid ad-kpis">@foreach($inventory as $label=>$count)<div class="ad-inventory"><span>{{ __($label) }}</span><strong>{{ number_format($count) }}</strong></div>@endforeach</div></section>
<div class="ad-links"><a href="{{ route('programs.manage') }}">{{ __('Manage program itineraries and fixed departures →') }}</a><a href="{{ route('guides.admin') }}">{{ __('Guide verification and demo requests →') }}</a><a href="{{ route('translations.index') }}">{{ __('Manage translations →') }}</a></div>
@endsection
