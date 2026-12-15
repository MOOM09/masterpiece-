@extends('public.layout')
@section('title','Guide dashboard | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/guides.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · TOUR GUIDES</span><h1>Guide dashboard</h1><p>Register your professional profile and manage requested tours.</p></div></section><div class="vj-hotel-wrap">
<p><a href="{{ route('owner.dashboard') }}">← Owner dashboard</a></p>
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif

<section class="vj-hotel-panel"><h2>{{ $guide?'Edit guide profile':'Apply as a tour guide' }}</h2>
@if($guide)<p>Status: {{ $guide->approval_status }} · {{ $guide->license_reviewed_at?'License reviewed':'Awaiting license review' }}</p><p>Profile edits require a new review. Resolve active requests before editing.</p>@endif
<form method="POST" enctype="multipart/form-data" action="{{ route('guides.apply') }}">@csrf
<div class="vj-hotel-fields">
<label>Biography<textarea name="bio" required maxlength="5000">{{ old('bio',$guide?->bio['en']??'') }}</textarea></label>
<label>Qualification<textarea name="qualification" required maxlength="1000">{{ old('qualification',$guide?->qualification['en']??'') }}</textarea></label>
<label>Professional license number<input name="license_number" required maxlength="255" value="{{ old('license_number',$guide?->license_number??'') }}"></label>
<label>License document (PDF/JPG/PNG, max 5 MB)<input type="file" name="license" accept=".pdf,.jpg,.jpeg,.png" @if(!$guide?->license_path) required @endif></label>
<label>Experience (years)<input type="number" name="years" min="0" max="70" required value="{{ old('years',$guide?->years_of_experience??0) }}"></label>
<label>Hourly rate (JOD)<input type="number" step="0.01" name="hourly_price" min="1" max="1000" required value="{{ old('hourly_price',$guide?->hourly_price??15) }}"></label>
<label>Full day rate (JOD)<input type="number" step="0.01" name="daily_price" min="1" max="5000" required value="{{ old('daily_price',$guide?->daily_price??100) }}"></label>
<label>Max guests<input type="number" name="max_guests" min="1" max="30" required value="{{ old('max_guests',$guide?->max_guests??6) }}"></label>
<label>Profile photo URL<input type="url" name="photo" value="{{ old('photo',\App\Support\PublicContent::url($guide?->images[0]??null)??'') }}"></label>
<label>Visibility<select name="is_active"><option value="1" @selected(!$guide||$guide->is_active)>Active</option><option value="0" @selected($guide&&!$guide->is_active)>Hidden</option></select></label>
</div><p class="vj-hotel-meta">Your license is stored privately and is only downloadable by an administrator.</p>
<h3>Languages</h3><div class="program-chips">@foreach(\App\Support\GuideCatalog::LANGUAGES as $v)<label><input type="checkbox" name="languages[]" value="{{ $v }}" @checked(in_array($v,old('languages',$guide?->languages??[]),true))> {{ $v }}</label>@endforeach</div>
<h3>Specialties</h3><div class="program-chips">@foreach(\App\Support\GuideCatalog::SPECIALTIES as $v)<label><input type="checkbox" name="specialties[]" value="{{ $v }}" @checked(in_array($v,old('specialties',$guide?->specialties??[]),true))> {{ $v }}</label>@endforeach</div>
<h3>Governorates</h3><div class="program-chips">@foreach($governorates as $v)<label><input type="checkbox" name="governorate_ids[]" value="{{ $v->id }}" @checked(in_array((string)$v->id,array_map('strval',old('governorate_ids',$guide?->governorate_ids??[])),true))> {{ \App\Support\PublicContent::text($v->name) }}</label>@endforeach</div>
<h3>Places covered (optional)</h3><details><summary>Select specific places in your selected governorates</summary><div class="program-chips">@foreach($places as $v)<label><input type="checkbox" name="place_ids[]" value="{{ $v->id }}" @checked(in_array((string)$v->id,array_map('strval',old('place_ids',$guide?->places->pluck('id')->all()??[])),true))> {{ \App\Support\PublicContent::text($v->name) }}</label>@endforeach</div></details>
<p><button class="vj-hotel-btn">Submit for administrator review</button></p></form></section>
<section class="vj-hotel-panel"><h2>Upcoming schedule · Jordan time</h2>@forelse($schedule as $day=>$entries)<div class="program-day"><h3>{{ $day }}</h3>@foreach($entries as $entry)<p>{{ $entry->starts_at->timezone('Asia/Amman')->format('H:i') }}–{{ $entry->ends_at->timezone('Asia/Amman')->format('H:i') }} · {{ $entry->party_size }} guests · {{ $entry->status==='confirmed'?'Confirmed':'Awaiting payment' }}</p>@endforeach</div>@empty<p>No approved or confirmed appointments.</p>@endforelse</section>
<section class="vj-hotel-panel"><h2>Tour requests and schedule</h2><p>Approve only if you can cover the requested date. Overlapping approved or confirmed bookings are blocked.</p>
<div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>Guide / reference</th><th>Start (Jordan)</th><th>Group</th><th>Total</th><th>Request / booking</th><th>Decision</th></tr></thead><tbody>@forelse($bookings as $b)<tr><td>{{ $b->booking_details['guide_name']??'Guide' }} #{{ $b->id }}</td><td>{{ $b->starts_at?->timezone('Asia/Amman')->format('d M Y H:i') }} · {{ $b->booking_details['hours']??'' }} hours<br>{{ $b->booking_details['language']??'' }}<br>{{ $b->notes }}</td><td>{{ $b->party_size }}</td><td>{{ $b->currency }} {{ $b->total_amount }}</td><td>{{ $b->guide_request_status }} / {{ $b->status }}</td><td>@if($b->status==='pending' && $b->guide_request_status==='requested')<form method="POST" action="{{ route('guides.decision',$b->id) }}">@csrf<button class="vj-hotel-btn" name="decision" value="approved">Approve</button> <button class="vj-hotel-link" name="decision" value="rejected">Reject</button></form>@endif</td></tr>@empty<tr><td colspan="6">No requests.</td></tr>@endforelse</tbody></table></div><nav class="vj-hotel-pages">@if($bookings->previousPageUrl())<a href="{{ $bookings->previousPageUrl() }}">Previous</a>@endif<span>Page {{ $bookings->currentPage() }} of {{ $bookings->lastPage() }}</span>@if($bookings->nextPageUrl())<a href="{{ $bookings->nextPageUrl() }}">Next</a>@endif</nav></section>
</div></main>
@endsection
