@extends('public.layout')
@section('title', __('Saved programs').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __('VISIT JORDAN · TOURISM PROGRAMS') }}</x-slot>
    {{ __('Saved programs') }}
    <x-slot name="description">{{ __('Keep your favorite itineraries together.') }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="error" :error-bag="$errors" />
<x-public.service-notice type="status" />
<section class="vj-hotel-panel">@forelse($programs as $p)<article class="program-day"><h3><a href="{{ route('programs.show',$p->id) }}">{{ \App\Support\PublicContent::text($p->name) }}</a></h3><p>{{ $p->duration_days }} {{ __('days') }}</p><form action="{{ route('programs.favorite',$p->id) }}" method="POST">@csrf<input type="hidden" name="remove" value="1"><button class="vj-hotel-btn">{{ __('Remove') }}</button></form></article>@empty<p>{{ __('No saved programs.') }}</p>@endforelse <x-public.service-pagination :paginator="$programs" /></section><a class="vj-hotel-link" href="{{ route('public.catalog.programs') }}">{{ __('Explore programs') }}</a>
</div></main>
@endsection
