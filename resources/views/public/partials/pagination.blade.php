@if($paginator->hasPages())
<nav dir="ltr" class="vj-pages vj-hotel-pages vj-number-pages" aria-label="{{ __('Page navigation') }}" style="direction:ltr!important;flex-direction:row!important;display:flex;justify-content:center;align-items:center;flex-wrap:wrap;gap:6px;margin:24px 0">
@php
$current = $paginator->currentPage();
$last = $paginator->lastPage();
$start = max(1, min($current - 1, $last - 2));
$end = min($last, $start + 2);
$numbers = collect([1, $last])->merge(range($start, $end))->unique()->sort()->values();
$rtl = false && app()->getLocale() === 'ar';
@endphp
@if($paginator->previousPageUrl())<a aria-label="{{ __('Previous') }}" href="{{ $paginator->previousPageUrl() }}" style="padding:8px 12px;border:1px solid #e5e2de;border-radius:7px;color:#9b1b30">{{ $rtl ? '›' : '‹' }}</a>@endif
@foreach($numbers as $number)
@if(!$loop->first && $number > $numbers[$loop->index-1]+1)<span aria-hidden="true">&hellip;</span>@endif
@if($number === $current)<span class="vj-page-current" aria-current="page" style="padding:8px 12px;border-radius:7px;background:#9b1b30;color:white">{{ $number }}</span>@else<a href="{{ $paginator->url($number) }}" style="padding:8px 12px;border:1px solid #e5e2de;border-radius:7px;color:#9b1b30">{{ $number }}</a>@endif
@endforeach
@if($paginator->nextPageUrl())<a aria-label="{{ __('Next') }}" href="{{ $paginator->nextPageUrl() }}" style="padding:8px 12px;border:1px solid #e5e2de;border-radius:7px;color:#9b1b30">{{ $rtl ? '‹' : '›' }}</a>@endif
</nav>
@endif
