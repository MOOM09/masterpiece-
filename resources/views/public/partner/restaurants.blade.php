@if($selectedRestaurant)
@php
$rest = $selectedRestaurant;
$tabs = ['overview'=>'Overview','bookings'=>'Bookings','gallery'=>'Gallery','reviews'=>'Reviews','settings'=>'Settings'];
$tab = request('tab');
$tab = is_string($tab) && isset($tabs[$tab]) ? $tab : 'overview';
$params = ['section'=>'restaurants','restaurant'=>$rest->id];
@endphp
<div class="partner-hotel-management">
<div class="partner-card partner-hotel-selector"><label for="managed-restaurant">{{ __('Restaurants') }}</label><form method="GET" action="{{ route('owner.dashboard') }}"><input type="hidden" name="section" value="restaurants"><input type="hidden" name="tab" value="{{ $tab }}"><select id="managed-restaurant" name="restaurant" onchange="this.form.requestSubmit()">@foreach($restaurants as $option)<option value="{{ $option->id }}" @selected($rest->id === $option->id)>{{ \App\Support\PublicContent::text($option->name) }}</option>@endforeach</select><noscript><button class="partner-primary">{{ __('Apply filters') }}</button></noscript></form></div>
<nav class="partner-hotel-tabs" aria-label="{{ __('Restaurants') }}">@foreach($tabs as $key=>$label)<a href="{{ route('owner.dashboard',$params+['tab'=>$key]) }}" @class(['active'=>$tab===$key]) @if($tab===$key) aria-current="page" @endif>{{ __($label) }}</a>@endforeach</nav>
@if($tab==='overview')
<section class="partner-card partner-hotel-summary"><div><h2>{{ \App\Support\PublicContent::text($rest->name) }}</h2><p>{{ \App\Support\PublicContent::text($rest->description) }}</p><p>{{ __('Status') }}: {{ __($rest->approval_status) }} · {{ __($rest->is_active?'Active':'Hidden') }}</p><p>{{ __('Cuisine') }}: {{ \App\Support\PublicContent::text($rest->cuisine_type) }}</p></div>@if(!empty($rest->images))<img src="{{ \App\Support\PublicContent::image($rest->images) }}" alt="{{ \App\Support\PublicContent::text($rest->name) }}">@endif</section>
<div class="partner-hotel-metrics"><section class="partner-card"><p>{{ __('Average meal price (JOD)') }}</p><h2>{{ $rest->average_meal_price ?? '—' }}</h2></section><section class="partner-card"><p>{{ __('Bookings') }}</p><h2>{{ $bookings->total() }}</h2></section></div>
@elseif($tab==='bookings')
<section class="partner-card"><h2>{{ __('Bookings') }}</h2><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>{{ __('Reference') }}</th><th>{{ __('Dates') }}</th><th>{{ __('Guests') }}</th><th>{{ __('Total') }}</th><th>{{ __('Status') }}</th></tr></thead><tbody>@forelse($bookings as $b)<tr><td>#{{ $b->id }}</td><td>{{ $b->starts_at?->timezone('Asia/Amman')->format('Y-m-d H:i') }}</td><td>{{ $b->party_size }}</td><td>{{ $b->currency }} {{ $b->total_amount }}</td><td>{{ __($b->status) }}</td></tr>@empty<tr><td colspan="5">{{ __('No bookings.') }}</td></tr>@endforelse</tbody></table></div><x-public.service-pagination :paginator="$bookings" :translated="true" /></section>
@elseif($tab==='gallery')
<section class="partner-card"><h2>{{ __('Gallery') }}</h2><div class="partner-hotel-gallery">@foreach($rest->images ?? [] as $image)<img src="{{ \App\Support\PublicContent::image([$image]) }}" alt="{{ \App\Support\PublicContent::text($rest->name) }}">@endforeach</div><a class="partner-primary" href="{{ route('owner.dashboard',$params+['tab'=>'settings']) }}">{{ __('Settings') }}</a></section>
@elseif($tab === 'reviews')
@include('public.partner.activity-reviews')
@elseif($tab==='settings')
<section class="partner-card">@if($rest->approval_status!=='rejected')<form method="POST" enctype="multipart/form-data" action="{{ route('owner.restaurant.update',$rest->id) }}">@csrf @method('PUT') @include('public.pages.partials.owner-restaurant',['rest'=>$rest])</form> @include('public.partner.restaurant-reservation-settings',['restaurant'=>$rest])@else<p>{{ __('Contact administrator.') }}</p>@endif</section>
@endif
</div>
@else
<section class="partner-card"><a class="partner-primary" href="{{ route('owner.dashboard',['section'=>'add']) }}">{{ __('Add establishment') }}</a></section>
@endif
