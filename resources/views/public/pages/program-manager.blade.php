@extends('public.layout')
@section('title','Manage programs | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · TOURISM PROGRAMS</span><h1>Tourism operator dashboard</h1><p>Create itineraries, publish fixed dates and manage available seats.</p></div></section><div class="vj-hotel-wrap">
@unless(auth()->user()->isAdmin())<p><a href="{{ route('owner.dashboard') }}">← Owner dashboard</a></p>@endunless
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif

<section class="vj-hotel-panel"><h2>Register tourism company</h2><p>Approved owners can publish companies and programs directly.</p><form method="POST" action="{{ route('programs.company') }}">@csrf<div class="vj-hotel-fields"><label>Company name<input name="name" required maxlength="255"></label><label>Email<input type="email" name="email"></label><label>Website<input type="url" name="website"></label><button class="vj-hotel-btn">Submit company</button></div></form></section>
@if($companies->isNotEmpty())
<section class="vj-hotel-panel"><h2>Create a program</h2><form method="POST" action="{{ route('programs.store') }}">@csrf @include('public.pages.partials.program-form',['p'=>null])</form></section>
@foreach($programs as $p)
<section class="vj-hotel-panel"><h2>{{ $p->name['en']??'Program' }}</h2><p>Approval: {{ $p->approval_status }} · {{ $p->duration_days }} days</p><details><summary>Edit itinerary and information</summary><form method="POST" action="{{ route('programs.update',$p->id) }}">@csrf @method('PUT') @include('public.pages.partials.program-form',['p'=>$p])</form></details>
<h3>Fixed departures</h3>
@foreach($p->departures->sortBy('starts_at') as $dep)
<details class="program-day"><summary>{{ $dep->starts_at->timezone('Asia/Amman')->format('d M Y H:i') }} · {{ $dep->remaining() }}/{{ $dep->capacity }} available · JOD {{ $dep->price_per_person }}</summary>
@if($dep->starts_at->isFuture())<form method="POST" action="{{ route('programs.departure.update',[$p->id,$dep->id]) }}">@csrf @method('PUT')<div class="vj-hotel-fields"><label>Capacity<input type="number" name="capacity" min="1" max="100" value="{{ $dep->capacity }}" required></label><label>Price per person<input type="number" min="1" max="10000" step="0.01" name="price_per_person" value="{{ $dep->price_per_person }}" required></label><label>New bookings<select name="is_active"><option value="1" @selected($dep->is_active)>Open</option><option value="0" @selected(!$dep->is_active)>Closed</option></select></label><button class="vj-hotel-btn">Update departure</button></div></form>@endif</details>
@endforeach
<form method="POST" action="{{ route('programs.departure',$p->id) }}">@csrf<div class="vj-hotel-fields"><label>Start (Jordan time)<input type="datetime-local" name="starts_at" required></label><label>Capacity<input type="number" min="1" max="100" name="capacity" value="{{ $p->capacity??12 }}" required></label><label>Price per person<input type="number" min="1" max="10000" step="0.01" name="price_per_person" value="{{ $p->price_per_person }}" required></label><button class="vj-hotel-btn">Add fixed date</button></div></form>
</section>
@endforeach
<nav class="vj-hotel-pages">@if($programs->previousPageUrl())<a href="{{ $programs->previousPageUrl() }}">Previous</a>@endif<span>Page {{ $programs->currentPage() }} of {{ $programs->lastPage() }}</span>@if($programs->nextPageUrl())<a href="{{ $programs->nextPageUrl() }}">Next</a>@endif</nav>
@else<section class="vj-hotel-panel">No approved tourism companies. Register a company above or ask the administrator to approve an existing application.</section>@endif
<section class="vj-hotel-panel"><h2>Recent reservations</h2><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>Program</th><th>Departure (Jordan)</th><th>Seats</th><th>Amount</th><th>Status</th></tr></thead><tbody>@forelse($bookings as $b)<tr><td>{{ $b->tourismProgram?->name['en']??'' }}</td><td>{{ $b->starts_at?->timezone('Asia/Amman')->format('d M Y H:i') }}</td><td>{{ $b->party_size }}</td><td>{{ $b->currency }} {{ $b->total_amount }}</td><td>{{ $b->status }}</td></tr>@empty<tr><td colspan="5">No reservations</td></tr>@endforelse</tbody></table></div></section>
<p><a href="{{ route('public.catalog.programs') }}" class="vj-hotel-link">Public programs</a></p>

</div></main>
@endsection
