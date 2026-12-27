<section class="partner-card">
<h3>{{ __('Financial reports · 5% commission on new partner bookings') }}</h3>
<form method="GET" class="partner-overview-filters partner-finance-filters" data-partner-filters><input type="hidden" name="section" value="finances">
<label>{{ __('Period') }}<select name="period">@foreach(['day'=>'Daily','week'=>'Weekly','month'=>'Monthly'] as $k=>$v)<option value="{{ $k }}" @selected($period===$k)>{{ __($v) }}</option>@endforeach</select></label>
<label>{{ __('Date') }}<input type="date" name="date" value="{{ request('date',now('Asia/Amman')->toDateString()) }}"></label>
<noscript><button class="partner-primary">{{ __('Apply') }}</button></noscript><a class="partner-primary" href="{{ route('owner.report',request()->only('period','date')) }}">{{ __('Export PDF') }}</a></form>
<p>{{ $start->copy()->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y') }} – {{ $end->copy()->timezone('Asia/Amman')->subDay()->locale(app()->getLocale())->translatedFormat('d M Y') }}</p>
</section>
<div class="partner-kpis">@foreach(['gross'=>'Gross paid','refunds'=>'Refunds','commission'=>'Platform commission','net'=>'Net owner revenue'] as $key=>$label)<article><p>{{ __($label) }}</p>@forelse($totals as $currency=>$amount)<strong>{{ number_format($amount[$key]/1000,3) }} <small>{{ $currency }}</small></strong>@empty<strong>0</strong>@endforelse</article>@endforeach</div>
<section class="partner-card"><h2>{{ __('Revenue over time') }}</h2>
@forelse($financeSeries as $currency=>$series)
@php $values=[]; for($day=$start->copy()->timezone('Asia/Amman');$day->lt($end);$day->addDay()){$values[$day->format('d M')]=$series[$day->toDateString()]??0;} $peak=max(1,...array_values($values)); $points=[]; foreach(array_values($values) as $i=>$v){$points[]=(30+640*$i/max(1,count($values)-1)).','.(145-120*$v/$peak);} @endphp
<strong>{{ $currency }}</strong><svg viewBox="0 0 700 170" class="partner-line-chart" role="img" aria-label="{{ __('Revenue over time') }} {{ $currency }}">@foreach([25,55,85,115,145] as $y)<line x1="30" y1="{{ $y }}" x2="670" y2="{{ $y }}" stroke="#e5e2de"/>@endforeach<polyline points="{{ implode(' ',$points) }}" fill="none" stroke="#9b1b30" stroke-width="3"/>@foreach($points as $i=>$point) @php [$x,$y]=explode(',',$point); @endphp <circle cx="{{ $x }}" cy="{{ $y }}" r="3" fill="#9b1b30"><title>{{ array_keys($values)[$i] }}: {{ number_format(array_values($values)[$i]/1000,3) }} {{ $currency }}</title></circle>@endforeach</svg><div class="partner-chart-dates"><small>{{ array_key_first($values) }}</small><small>{{ array_key_last($values) }}</small></div>
@empty<p>{{ __('No paid transactions in this period.') }}</p>@endforelse</section>
<section class="partner-card"><h2>{{ __('Transactions') }}</h2>@include('public.partner.finance-table',['rows'=>$financeRows])<x-public.service-pagination :paginator="$financeRows" /></section>
