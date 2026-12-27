@extends(auth()->user()->isOwner() ? 'public.partner-layout' : 'public.layout')
@section('title', __('Guide dashboard').' | '.__('Visit Jordan'))
@section('page_head')
<x-public.service-styles :styles="['hotel-booking', 'programs', 'guides']" />
@endsection
@section('content')
<div class="partner-page partner-hotel-management">
<header class="partner-heading"><div><h1>{{ __('Guide dashboard') }}</h1><p>{{ __('Register your professional profile and manage requested tours.') }}</p></div></header>
<x-public.service-notice type="error" :error-bag="$errors" />
<x-public.service-notice type="status" />
@php
$tabs = $guide ? ['overview'=>'Overview','bookings'=>'Bookings','schedule'=>'Schedule','reviews'=>'Reviews','settings'=>'Settings'] : ['settings'=>'Settings'];
$tab = request('tab');
$tab = $errors->any() ? 'settings' : (is_string($tab) && isset($tabs[$tab]) ? $tab : array_key_first($tabs));
@endphp
<nav class="partner-hotel-tabs" aria-label="{{ __('Guide dashboard') }}">@foreach($tabs as $key=>$label)<a href="{{ route('guides.dashboard',['tab'=>$key]) }}" @class(['active'=>$tab===$key]) @if($tab===$key) aria-current="page" @endif>{{ __($label) }}</a>@endforeach</nav>
@if($tab==='overview')
<section class="partner-card partner-hotel-summary"><div><h2>{{ $guide->first_name }} {{ $guide->last_name }}</h2><p>{{ \App\Support\PublicContent::text($guide->bio) }}</p><p>{{ __('Status:') }} {{ __($guide->approval_status) }}</p><p>{{ implode(' · ', $guide->languages ?? []) }}</p></div>@if(!empty($guide->images))<img src="{{ \App\Support\PublicContent::image($guide->images) }}" alt="{{ __('Photo') }}">@endif</section>
<div class="partner-hotel-metrics"><section class="partner-card"><p>{{ __('Bookings') }}</p><h2>{{ $bookings->total() }}</h2></section><section class="partner-card"><p>{{ __('Full day rate (JOD)') }}</p><h2>{{ $guide->daily_price }}</h2></section><section class="partner-card"><p>{{ __('Reviews') }}</p><h2>{{ $reviews->total() }}</h2></section></div>
@elseif($tab==='settings')
<section class="partner-card"><h2>{{ $guide?__('Edit guide profile'):__('Apply as a tour guide') }}</h2>
@if($guide)<p>{{ __('Status:') }} {{ __($guide->approval_status) }} · {{ $guide->license_reviewed_at?__('License reviewed'):__('Awaiting license review') }}</p><p>{{ __('Profile edits require a new review. Resolve active requests before editing.') }}</p>@endif
@if($guide?->demo_key)<p>{{ __('Demo profiles cannot be edited by travelers.') }}</p>@else<form method="POST" enctype="multipart/form-data" action="{{ route('guides.apply') }}">@csrf
<div class="vj-hotel-fields partner-edit-form">
<label class="partner-form-wide">{{ __('Biography') }}<textarea rows="5" name="bio" required maxlength="5000">{{ old('bio',$guide?->bio['en']??'') }}</textarea></label>
<label class="partner-form-wide">{{ __('Qualification') }}<textarea rows="3" name="qualification" required maxlength="1000">{{ old('qualification',$guide?->qualification['en']??'') }}</textarea></label>
<label>{{ __('Professional license number') }}<input name="license_number" required maxlength="255" value="{{ old('license_number',$guide?->license_number??'') }}"></label>
<label>{{ __('License document (PDF/JPG/PNG, max 5 MB)') }}<input type="file" name="license" accept=".pdf,.jpg,.jpeg,.png" @if(!$guide?->license_path) required @endif></label>
<label>{{ __('Experience (years)') }}<input type="number" name="years" min="0" max="70" required value="{{ old('years',$guide?->years_of_experience??0) }}"></label>

<label>{{ __('Full day rate (JOD)') }}<input type="number" step="0.01" name="daily_price" min="1" max="5000" required value="{{ old('daily_price',$guide?->daily_price??100) }}"></label>
<label>{{ __('Max guests') }}<input type="number" name="max_guests" min="1" max="30" required value="{{ old('max_guests',$guide?->max_guests??6) }}"></label>
<label>{{ __('Email') }}<input readonly value="{{ auth()->user()->email }}"></label><label>{{ __('Phone') }}<input readonly value="{{ auth()->user()->phone }}"></label><label class="partner-photo-field">{{ __('Photo') }}
@if(!empty($guide?->images))<img src="{{ \App\Support\PublicContent::image($guide->images) }}" alt="{{ __('Photo') }}">@else<img hidden alt="{{ __('Photo') }}">@endif
<input type="file" name="photo_file" @if(empty($guide?->images)) required @endif accept="image/jpeg,image/png,image/webp" onchange="const f=this.files[0];if(f){const img=this.parentElement.querySelector('img');img.src=URL.createObjectURL(f);img.hidden=false;}"><small>JPG / PNG / WebP · 5 MB</small></label>
<label>{{ __('Visibility') }}<select name="is_active"><option value="1" @selected(!$guide||$guide->is_active)>{{ __('Active') }}</option><option value="0" @selected($guide&&!$guide->is_active)>{{ __('Hidden') }}</option></select></label>
</div><p class="vj-hotel-meta">{{ __('Your license is stored privately and is only downloadable by an administrator.') }}</p>
<h3>{{ __('Languages') }}</h3><div class="program-chips">@foreach(\App\Support\GuideCatalog::LANGUAGES as $v)<label><input type="checkbox" name="languages[]" value="{{ $v }}" @checked(in_array($v,old('languages',$guide?->languages??[]),true))> {{ $v }}</label>@endforeach</div>
<h3>{{ __('Specialties') }}</h3><div class="program-chips">@foreach(\App\Support\GuideCatalog::SPECIALTIES as $v)<label><input type="checkbox" name="specialties[]" value="{{ $v }}" @checked(in_array($v,old('specialties',$guide?->specialties??[]),true))> {{ $v }}</label>@endforeach</div>
<h3>{{ __('Governorates') }}</h3><div class="program-chips">@foreach($governorates as $v)<label><input type="checkbox" name="governorate_ids[]" value="{{ $v->id }}" @checked(in_array((string)$v->id,array_map('strval',old('governorate_ids',$guide?->governorate_ids??[])),true))> {{ \App\Support\PublicContent::text($v->name) }}</label>@endforeach</div>
<h3>{{ __('Places covered (optional)') }}</h3><details><summary>{{ __('Select specific places in your selected governorates') }}</summary><div class="program-chips">@foreach($places as $v)<label><input type="checkbox" name="place_ids[]" value="{{ $v->id }}" @checked(in_array((string)$v->id,array_map('strval',old('place_ids',$guide?->places->pluck('id')->all()??[])),true))> {{ \App\Support\PublicContent::text($v->name) }}</label>@endforeach</div></details>
<p><button class="vj-hotel-btn">{{ __('Submit for administrator review') }}</button></p></form>@endif</section>
@elseif($tab==='schedule')
<section class="partner-card"><h2>{{ __('Upcoming schedule · Jordan time') }}</h2>@forelse($schedule as $day=>$entries)<div class="program-day"><h3>{{ $day }}</h3>@foreach($entries as $entry)<p>{{ $entry->starts_at->timezone('Asia/Amman')->format('H:i') }}–{{ $entry->ends_at->timezone('Asia/Amman')->format('H:i') }} · {{ $entry->party_size }} guests · {{ $entry->status==='confirmed'?'Confirmed':'Awaiting payment' }}</p>@endforeach</div>@empty<p>{{ __('No approved or confirmed appointments.') }}</p>@endforelse</section>
@elseif($tab==='bookings')
<section class="partner-card"><h2>{{ __('Tour requests and schedule') }}</h2><p>{{ __('Approve only if you can cover the requested date. Overlapping approved or confirmed bookings are blocked.') }}</p>
<div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>{{ __('Guide / reference') }}</th><th>{{ __('Start (Jordan)') }}</th><th>{{ __('Group') }}</th><th>{{ __('Total') }}</th><th>{{ __('Request / booking') }}</th><th>{{ __('Decision') }}</th></tr></thead><tbody>@forelse($bookings as $b)<tr><td>{{ $b->booking_details['guide_name']??'Guide' }} #{{ $b->id }}</td><td>{{ $b->starts_at?->timezone('Asia/Amman')->locale(app()->getLocale())->translatedFormat('d M Y H:i') }} · {{ $b->booking_details['hours']??'' }} {{ __('hours') }}<br>{{ $b->booking_details['language']??'' }}<br>{{ $b->notes }}</td><td>{{ $b->party_size }}</td><td>{{ $b->currency }} {{ $b->total_amount }}</td><td>{{ $b->guide_request_status }} / {{ __($b->status) }}</td><td>@if($b->status==='pending' && $b->guide_request_status==='requested')<form method="POST" action="{{ route('guides.decision',$b->id) }}">@csrf<button class="vj-hotel-btn" name="decision" value="approved">{{ __('Approve') }}</button> <button class="vj-hotel-link" name="decision" value="rejected">{{ __('Reject') }}</button></form>@endif</td></tr>@empty<tr><td colspan="6">{{ __('No requests.') }}</td></tr>@endforelse</tbody></table></div><x-public.service-pagination :paginator="$bookings" /></section>
@elseif($tab==='reviews')
<section class="partner-card"><h2>{{ __('Reviews') }}</h2>@forelse($reviews as $review)<article class="partner-guide-review"><strong>{{ str_repeat('★', max(0,min(5,(int) $review->rating))) }} {{ $review->rating }}/5</strong><p>{{ $review->comment }}</p><small>{{ $review->created_at?->format('Y-m-d') }}</small></article>@empty<p>{{ __('No reviews yet.') }}</p>@endforelse<x-public.service-pagination :paginator="$reviews" /></section>
@endif
</div>
@endsection
