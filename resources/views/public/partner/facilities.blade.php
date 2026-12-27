@if($approved)
@php
    $groups = [
        ['Hotels', 'hotel', $hotels, route('owner.hotels')],
        ['Restaurants', 'restaurant', $restaurants, route('owner.dashboard', ['section'=>'restaurants'])],
        ['Companies', 'company', $companies, route('owner.dashboard', ['section'=>'companies'])],
        ['Guide profile', 'guide', $owner->tourGuides()->get(), route('guides.dashboard')],
    ];
@endphp
<div class="partner-facilities">
    @foreach($groups as [$label, $kind, $records, $url])
        @foreach($records as $record)
            @php
                $name = $kind === 'guide' ? trim($record->first_name.' '.$record->last_name) : \App\Support\PublicContent::text($record->name);
                $image = \App\Support\PublicContent::image($record->images, '');
                $visible = $record->approval_status === 'approved' && $record->is_active;
            @endphp
            <article class="partner-card partner-facility-card">
                <div class="partner-facility-cover">
                    @if($image !== asset(''))
                        <img src="{{ $image }}" alt="{{ $name }}" loading="lazy">
                    @else
                        <svg viewBox="0 0 24 24" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 9h1m4 0h1"/></svg>
                    @endif
                    <span class="partner-tag">{{ __($label) }}</span>
                </div>
                <div class="partner-facility-body">
                    <h2>{{ $name }}</h2>
                    <div class="partner-facility-status"><span @class(['partner-state', 'is-approved'=>$record->approval_status === 'approved'])>{{ __($record->approval_status) }}</span><span>{{ __($record->is_active ? 'Active' : 'Hidden') }}</span></div>
                    <div class="partner-facility-actions">
                        <a class="partner-primary" href="{{ $kind === 'hotel' ? route('owner.hotels',['hotel'=>$record->id]) : $url }}">{{ __('Manage establishment') }}</a>
                        @if($visible && in_array($kind, ['hotel','restaurant','company'], true))
                            <a href="{{ route('public.catalog-detail', ['kind'=>$kind,'id'=>$record->id]) }}">{{ __('View public website') }} ↗</a>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    @endforeach
    <a class="partner-facility-add" href="{{ route('owner.dashboard',['section'=>'add']) }}"><span aria-hidden="true">+</span><strong>{{ __('Add establishment') }}</strong></a>
</div>
@endif
<section class="partner-card"><div class="partner-card-title"><h2>{{ __('Establishment applications') }}</h2>@if($approved || $owner?->approval_status === 'rejected')<a href="{{ route('owner.dashboard',['section'=>'add']) }}">{{ __('Add establishment') }} ↗</a>@endif</div>
@forelse($applications as $entry)
<div class="partner-application-row"><div><strong>{{ $entry->name }}</strong><p>{{ __(\App\Models\OwnerEstablishmentApplication::TYPES[$entry->type] ?? $entry->type) }} · {{ \App\Support\PublicContent::text($entry->governorate->name) }}</p>@if($entry->rejection_reason)<p>{{ $entry->rejection_reason }}</p>@endif</div><span class="partner-tag">{{ __($entry->status) }}</span></div>
@empty<p>{{ __('No establishment applications.') }}</p>@endforelse
</section>
