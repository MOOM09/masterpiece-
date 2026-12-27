@extends(auth()->user()->isOwner() ? 'public.partner-layout' : 'public.layout')
@section('title', __('Manage programs').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs']" />
@endsection
@section('content')
@php
$ownerMode = auth()->user()->isOwner();
$tabs = ["overview"=>"Overview","programs"=>"Tourism programs","departures"=>"Departures","bookings"=>"Bookings","settings"=>"Settings"];
$tab = request("tab");
$tab = is_string($tab) && isset($tabs[$tab]) ? $tab : "overview";
@endphp
@if($ownerMode)
<div class="partner-page partner-tourism-page"><header class="partner-heading"><div><h1>{{ __("Tourism company") }}</h1></div></header>
<nav class="partner-hotel-tabs" aria-label="{{ __("Tourism company") }}">@foreach($tabs as $key=>$label)<a href="{{ route('programs.manage',['tab'=>$key]) }}" @class(['active'=>$tab===$key])>{{ __($label) }}</a>@endforeach</nav>
@else
<main class="vj-hotel-page"><x-public.service-hero>
    <x-slot name="eyebrow">{{ __('VISIT JORDAN · TOURISM PROGRAMS') }}</x-slot>
    {{ __('Tourism operator dashboard') }}
    <x-slot name="description">{{ __('Create itineraries, publish fixed dates and manage available seats.') }}</x-slot>
</x-public.service-hero><div class="vj-hotel-wrap">
@endif

<x-public.service-notice type="error" :error-bag="$errors" />
<x-public.service-notice type="status" />

@if(auth()->user()->isAdmin())<section class="vj-hotel-panel"><h2>{{ __('Register tourism company') }}</h2><p>{{ __('Approved owners can publish companies and programs directly.') }}</p><form method="POST" action="{{ route('programs.company') }}">@csrf<div class="vj-hotel-fields"><label>{{ __('Company name') }}<input name="name" required maxlength="255"></label><label>{{ __('Email') }}<input type="email" name="email"></label><label>{{ __('Website') }}<input type="url" name="website"></label><button class="vj-hotel-btn">{{ __('Submit company') }}</button></div></form></section>@endif
@if($ownerMode && $tab === 'overview')
<div class="partner-hotel-metrics"><section class="partner-card"><p>{{ __('Companies') }}</p><h2>{{ $companies->count() }}</h2></section><section class="partner-card"><p>{{ __('Tourism programs') }}</p><h2>{{ $programs->total() }}</h2></section></div>
@foreach($companies as $c)<section class="partner-card partner-hotel-summary"><div><h2>{{ \App\Support\PublicContent::text($c->name) }}</h2><p>{{ \App\Support\PublicContent::text($c->description) }}</p><p>{{ __($c->approval_status) }}</p></div>@if($c->images)<img src="{{ \App\Support\PublicContent::image($c->images) }}" alt="">@endif</section>@endforeach
@endif
@if($ownerMode && $tab === 'settings')
@foreach($companies as $c)<section class="partner-card"><h2>{{ \App\Support\PublicContent::text($c->name) }}</h2><form method="POST" enctype="multipart/form-data" action="{{ route('owner.company.update',$c->id) }}">@csrf @method('PUT') @include('public.pages.partials.owner-company',['c'=>$c])</form></section>@endforeach
@endif
@if(!$ownerMode || in_array($tab,['programs','departures'],true))
@if($companies->isNotEmpty())
@if(!$ownerMode || $tab==='programs')
<details class="vj-hotel-panel"><summary class="partner-primary">＋ {{ __('Create a program') }}</summary><form method="POST" enctype="multipart/form-data" action="{{ route('programs.store') }}">@csrf @include('public.pages.partials.program-form',['p'=>null])</form></details>@endif
@foreach($programs as $p)
<section class="vj-hotel-panel"><h2>{{ \App\Support\PublicContent::text($p->name) }}</h2><p>{{ __('Approval:') }} {{ __($p->approval_status) }} · {{ $p->duration_days }} {{ __('days') }}</p>@if(!$ownerMode || $tab==='programs')<details><summary>{{ __('Edit itinerary and information') }}</summary><form method="POST" enctype="multipart/form-data" action="{{ route('programs.update',$p->id) }}">@csrf @method('PUT') @include('public.pages.partials.program-form',['p'=>$p])</form></details>@endif
@if(!$ownerMode || $tab==='departures')
<h3>{{ __('Fixed departures') }}</h3>
@foreach($p->departures->sortBy('starts_at') as $dep)
<details class="program-day"><summary>{{ $dep->starts_at->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }} · {{ $dep->remaining() }}/{{ $dep->capacity }} available · JOD {{ $dep->price_per_person }}</summary>
@if($dep->starts_at->isFuture())<form method="POST" action="{{ route('programs.departure.update',[$p->id,$dep->id]) }}">@csrf @method('PUT')<div class="vj-hotel-fields"><label>{{ __('Capacity') }}<input type="number" name="capacity" min="1" max="100" value="{{ $dep->capacity }}" required></label><label>{{ __('Price per person') }}<input type="number" min="1" max="10000" step="0.01" name="price_per_person" value="{{ $dep->price_per_person }}" required></label><label>{{ __('New bookings') }}<select name="is_active"><option value="1" @selected($dep->is_active)>{{ __('Open') }}</option><option value="0" @selected(!$dep->is_active)>{{ __('Closed') }}</option></select></label><button class="vj-hotel-btn">{{ __('Update departure') }}</button></div></form>@endif</details>
@endforeach
<form method="POST" action="{{ route('programs.departure',$p->id) }}">@csrf<div class="vj-hotel-fields"><label>{{ __('Start (Jordan time)') }}<input type="datetime-local" name="starts_at" required></label><label>{{ __('Capacity') }}<input type="number" min="1" max="100" name="capacity" value="{{ $p->capacity??12 }}" required></label><label>{{ __('Price per person') }}<input type="number" min="1" max="10000" step="0.01" name="price_per_person" value="{{ $p->price_per_person }}" required></label><button class="vj-hotel-btn">{{ __('Add fixed date') }}</button></div></form>
@endif
</section>
@endforeach
<x-public.service-pagination :paginator="$programs" :translated="true" />
@else<section class="vj-hotel-panel">{{ __('No approved tourism companies. Register a company above or ask the administrator to approve an existing application.') }}</section>@endif
@endif
@if(!$ownerMode || $tab==='bookings')
<section class="vj-hotel-panel"><h2>{{ __('Recent reservations') }}</h2><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>{{ __('Program') }}</th><th>{{ __('Departure (Jordan)') }}</th><th>{{ __('Seats') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Status') }}</th></tr></thead><tbody>@forelse($bookings as $b)<tr><td>{{ \App\Support\PublicContent::text($b->tourismProgram?->name ?? []) }}</td><td>{{ $b->starts_at?->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }}</td><td>{{ $b->party_size }}</td><td>{{ $b->currency }} {{ $b->total_amount }}</td><td>{{ __($b->status) }}</td></tr>@empty<tr><td colspan="5">{{ __('No reservations') }}</td></tr>@endforelse</tbody></table></div></section><x-public.service-pagination :paginator="$bookings" :translated="true" />
@endif
<p><a href="{{ route('public.catalog.programs') }}" class="vj-hotel-link">{{ __('Public programs') }}</a></p>

@if($ownerMode)</div>@else</div></main>@endif
@endsection
