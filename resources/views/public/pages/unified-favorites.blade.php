@extends('public.layout')
@section('title',__('Favorites').' | Visit Jordan')
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'owner-dashboard']" :versioned="false" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    {{ __('Favorites') }}
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="status" />
<x-public.service-notice type="error" :error-bag="$errors" />
<section class="vj-hotel-panel">@forelse($favorites as $f)
<article class="program-day"><h3>{{ $f->target_snapshot['name']??('#'.$f->target_id) }}</h3><p>{{ __(ucfirst(str_replace('_',' ',$f->target_type))) }}</p>
@if($f->source==='local')
@php
$link=match($f->target_type){'tour_guide'=>route('public.plan-tour-guides-details',['id'=>$f->target_id]),'tourism_program'=>route('programs.show',$f->target_id),default=>route('public.catalog-detail',['kind'=>$f->target_type,'id'=>$f->target_id])};
@endphp
<a href="{{ $link }}">{{ __('View details') }}</a>
@endif
<form method="POST" action="{{ route('favorites.remove',$f->id) }}">@csrf @method('DELETE')<button class="vj-hotel-btn">{{ __('Remove') }}</button></form></article>
@empty<p>{{ __('No favorites yet.') }}</p>@endforelse
@include('public.partials.pagination',['paginator'=>$favorites])
</section>
</div></main>
@endsection