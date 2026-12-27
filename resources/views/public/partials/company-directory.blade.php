@php($content = \App\Support\PublicContent::class)
<section class="vj-catalog" id="{{ $directoryId }}"><h2>{{ $directoryTitle }}</h2>
<div class="vj-catalog-grid">
@forelse($companies as $company)<article class="vj-catalog-card"><img src="{{ $content::image($company->images) }}" alt="" loading="lazy"><div class="vj-catalog-card-body"><h3>{{ $content::text($company->name) }}</h3><p>{{ $content::text($company->description) }}</p><a href="{{ route('public.catalog-detail',['kind'=>'company','id'=>$company->id]) }}">{{ __('View details →') }}</a> @if($link=$content::url($company->website_url))<a href="{{ $link }}" target="_blank" rel="noopener noreferrer">{{ __('Official website ↗') }}</a>@endif</div></article>
@empty<div class="vj-empty">{{ __('No approved companies published yet.') }}</div>@endforelse
</div>
@include('public.partials.pagination',['paginator'=>$companies])
</section>
