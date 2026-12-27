@php
    $o = $overview;
    $total = array_sum($o['statuses']);
    $series = array_values($o['series']);
    $max = max(1, ...array_column($series, 'count'));
    $colors = ['confirmed'=>'#277e60','pending'=>'#d5b17b','completed'=>'#9b1b30','cancelled'=>'#737b76'];
    $parts = []; $offset = 0;
    foreach ($o['statuses'] as $status=>$count) { $next=$offset+100*$count/max(1,$total); $color=$colors[$status]??'#c9c5bd'; $parts[]="$color $offset% $next%"; $offset=$next; }
@endphp
<form class="partner-overview-filters" data-partner-filters method="GET" action="{{ route('owner.dashboard') }}">
    <input type="hidden" name="section" value="overview">
    <label>{{ __('Period') }}<select name="range">@foreach(['day'=>'Today','week'=>'This week','month'=>'This month','year'=>'This year'] as $key=>$label)<option value="{{ $key }}" @selected($o['range']===$key)>{{ __($label) }}</option>@endforeach</select></label>
    @if(!$airlineOnly && !$tourismOnly && (count($o['options']) > 1 && !$guideOnly))<label>{{ __('My establishments') }}<select name="facility">@foreach($o['options'] as $key=>$label)<option value="{{ $key }}" @selected($o['facility']===$key)>{{ $label }}</option>@endforeach</select></label>@endif
    <noscript><button class="partner-primary">{{ __('Apply') }}</button></noscript>
</form>
<div class="partner-kpis">
    @foreach(['gross'=>'Gross paid','net'=>'Net owner revenue'] as $field=>$label)
    <article><span class="partner-kpi-icon">{{ $field==='gross'?'▤':'↗' }}</span><p>{{ __($label) }}</p>@forelse($o['money'] as $currency=>$amount)<strong>{{ number_format($amount[$field]/1000,3) }} <small>{{ $currency }}</small></strong>@empty<strong>0</strong>@endforelse<small>{{ __('Test transactions only. No real payouts.') }}</small></article>
    @endforeach
    <article><span class="partner-kpi-icon green">▦</span><p>{{ __($guideOnly ? 'Tour bookings' : 'Total bookings') }}</p><strong>{{ $total }}</strong><small>{{ __('Confirmed') }}: {{ $o['statuses']['confirmed']??0 }}</small></article>
    @if($airlineOnly)<article><span class="partner-kpi-icon gold">✈</span><p>{{ __('Upcoming flights') }}</p><strong>{{ \App\Models\LocalFlight::whereIn('company_id',$owner->companies()->where('type','airline')->select('id'))->where('is_active',true)->where('starts_at','>=',now())->count() }}</strong></article>@else<article><span class="partner-kpi-icon gold">☆</span><p>{{ __('Customer rating') }}</p><strong>{{ $o['rating']===null?'—':number_format($o['rating'],1).'/5' }}</strong><small>{{ __('Verified reviews') }}</small></article>@endif
</div>
<article class="partner-card partner-revenue-chart"><div class="partner-card-title"><div><h2>{{ __('Net owner revenue') }}</h2><p>{{ __('Revenue over time') }}</p></div></div>
@forelse($o['money'] as $currency=>$amount)
    @php $values=array_map(fn($day)=>$day['money'][$currency]??0,$series); $peak=max(1,...$values); $points=[]; foreach($values as $i=>$value){$points[]=(30+640*$i/max(1,count($values)-1)).','.(145-120*$value/$peak);} @endphp
    <div class="partner-revenue-label"><strong>{{ $currency }} {{ number_format($amount['net']/1000,3) }}</strong><small>{{ __('Previous period') }}: {{ number_format(($o['prior'][$currency]['net']??0)/1000,3) }} {{ $currency }}</small></div>
    <svg viewBox="0 0 700 170" role="img" aria-label="{{ __('Revenue over time') }} {{ $currency }}" class="partner-line-chart">
        @foreach([25,55,85,115,145] as $y)<line x1="30" y1="{{ $y }}" x2="670" y2="{{ $y }}" stroke="#e5e2de"/>@endforeach
        <polyline points="{{ implode(' ',$points) }}" fill="none" stroke="#9b1b30" stroke-width="3" stroke-linejoin="round"/>
        @foreach($points as $i=>$point) @php [$x,$y]=explode(',',$point); @endphp <circle cx="{{ $x }}" cy="{{ $y }}" r="3" fill="#9b1b30"><title>{{ $series[$i]['label'] }}: {{ number_format($values[$i]/1000,3) }} {{ $currency }}</title></circle>@endforeach
    </svg>
    <div class="partner-chart-dates"><small>{{ $series[0]['label'] }}</small><small>{{ end($series)['label'] }}</small></div>
@empty <p class="partner-empty">{{ __('No paid transactions in this period.') }}</p> @endforelse
</article>
<div class="partner-chart-grid">
    <article class="partner-card"><div class="partner-card-title"><h2>{{ __('Booking activity') }}</h2></div><div class="partner-bars" role="list">@foreach($series as $day)<div class="partner-bar" role="listitem" title="{{ $day['label'] }}: {{ $day['count'] }}"><span>{{ $day['count'] }}</span><div class="partner-bar-track"><i style="height:{{ 100*$day['count']/$max }}%"></i></div><small>{{ $day['label'] }}</small></div>@endforeach</div></article>
    <article class="partner-card"><div class="partner-card-title"><h2>{{ __('Booking status') }}</h2></div><div class="partner-donut" style="background:{{ $total?'conic-gradient('.implode(',',$parts).')':'#edeae5' }}"><div><strong>{{ $total }}</strong><small>{{ __('Bookings') }}</small></div></div><div class="partner-legend">@foreach($o['statuses'] as $status=>$count)<div><i style="background:{{ $colors[$status]??'#c9c5bd' }}"></i><span>{{ __(ucfirst($status)) }}</span><strong>{{ $count }}</strong></div>@endforeach</div></article>
</div>
<article class="partner-card"><div class="partner-card-title"><h2>{{ __('Recent bookings') }}</h2><a class="vj-navigation-link" href="{{ route('owner.dashboard',['section'=>'bookings']) }}">{{ __('View all') }} ↗</a></div><div class="partner-table"><table><thead><tr><th>{{ __('Reference') }}</th><th>{{ __('Date') }}</th><th>{{ __('Total') }}</th><th>{{ __('Status') }}</th></tr></thead><tbody>@forelse($o['recent'] as $booking)<tr><td>#{{ $booking->id }}</td><td>{{ $booking->created_at->timezone('Asia/Amman')->format('Y-m-d') }}</td><td>{{ $booking->currency }} {{ $booking->total_amount }}</td><td><span class="partner-tag">{{ __(ucfirst($booking->status)) }}</span></td></tr>@empty<tr><td colspan="4">{{ __('No bookings.') }}</td></tr>@endforelse</tbody></table></div></article>
