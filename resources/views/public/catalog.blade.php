@extends('public.layout')
@section('title', $title.' | Visit Jordan')
@section('content')
<main>
<section class="vj-catalog-hero vj-photo-cover" data-vj-cover><img class="vj-cover-image" src="{{ \App\Support\PageImages::current() }}" alt="" decoding="async" fetchpriority="high">
<div><span>{{ __('DISCOVER JORDAN') }}</span><h1>{{ $title }}</h1><p>{{ $description }}</p></div>
</section>
<section class="vj-catalog">
<h2>{{ __('Explore') }} {{ $title }}</h2>
@if(request()->routeIs('public.catalog.historical'))
<a href="{{ route('public.landmark') }}" style="display:inline-block;background:#9B1B30;color:white;padding:12px 20px;border-radius:6px">{{ ['ar'=>'المرشد الذكي للمعالم','fr'=>'Guide intelligent des monuments'][app()->getLocale()] ?? 'AI Landmark Guide' }}</a>
@endif
<form method="GET" class="vj-catalog-search">
<label class="sr-only" for="catalog-search">{{ __('Search') }} {{ $title }}</label>
<input id="catalog-search" type="search" name="q" maxlength="100" value="{{ $search }}" placeholder="{{ __('Search by name') }}">
<button type="submit">{{ __('Search') }}</button>
@if($search !== '') <a href="{{ url()->current() }}">{{ __('Clear') }}</a> @endif
</form>
@if($items->isEmpty())
<div class="vj-empty"><h3>{{ __('No listings available') }}</h3><p>{{ $search !== '' ? 'Try another search.' : 'Approved listings will appear here as they are added to Visit Jordan.' }}</p></div>
@else
<div class="vj-catalog-grid">
@foreach($items as $item)
<article class="vj-catalog-card">
<img decoding="async" loading="lazy" src="{{ $item['image'] }}" alt="">
<div class="vj-catalog-card-body">
@if($item['location'])<p>{{ $item['location'] }}</p>@endif
<h3>{{ $item['name'] }}</h3>
@if($item['detail'])<p><strong>{{ $item['detail'] }}</strong></p>@endif
<p>{{ $item['description'] }}</p>
<a href="{{ $item['details_url'] }}">{{ __('View details →') }}</a>
@if($item['url'])<a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer">{{ __('More information ↗') }}</a>@endif
</div>
</article>
@endforeach
</div>
@if($items->hasPages())
@include('public.partials.pagination',['paginator'=>$items])
@endif
@endif
</section>
</main>
@endsection
