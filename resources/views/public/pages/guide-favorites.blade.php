@extends('public.layout')
@section('title', __('Saved guides').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'guides']" />
@endsection
@section('content')
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __('VISIT JORDAN · TOUR GUIDES') }}</x-slot>
    {{ __('Saved guides') }}
    <x-slot name="description">{{ __('Your shortlist of guides.') }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
<x-public.service-notice type="error" :error-bag="$errors" />
<x-public.service-notice type="status" />
<div class="vj-hotel-results">@forelse($guides as $g) @include('public.pages.partials.guide-card',['g'=>$g]) <form method="POST" action="{{ route('guides.favorite',$g->id) }}">@csrf<input type="hidden" name="remove" value="1"><button class="vj-hotel-link">{{ __('Remove') }}</button></form>@empty<section class="vj-hotel-panel">{{ __('No saved guides.') }}</section>@endforelse</div><x-public.service-pagination :paginator="$guides" />
</div></main>
@endsection
