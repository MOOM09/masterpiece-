@extends('public.layout')
@section('title','Unified owner dashboard | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/hotel-booking.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/programs.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/owner-dashboard.css') }}?v=1">
@endsection
@section('content')
<main class="vj-hotel-page"><section class="vj-hotel-hero"><div class="vj-hotel-wrap"><span>VISIT JORDAN · PARTNER SERVICES</span><h1>Unified owner dashboard</h1></div></section><div class="vj-hotel-wrap">
@if(session('status'))<p class="vj-hotel-alert">{{ session('status') }}</p>@endif
@if($errors->any())<p class="vj-hotel-alert">{{ $errors->first() }}</p>@endif

<section class="vj-hotel-panel"><h2>Account</h2><p>{{ $owner?->business_name??auth()->user()->name }} · {{ $owner?->approval_status??'Not registered' }}</p>
@if(!$owner||$owner->approval_status==='rejected')<form action="{{ route('owner.apply') }}" method="POST">@csrf<label>Business name<input name="business_name" required maxlength="255" value="{{ old('business_name',$owner?->business_name) }}"></label><button class="vj-hotel-btn">Apply as owner</button></form>
@elseif(!$approved)<p>Awaiting administrator approval.</p>@endif
<p><a href="{{ route('visit.notifications') }}">Notifications</a></p>
<form method="POST" action="{{ route('visit.notifications.preferences') }}">@csrf
<div class="vj-hotel-fields"><label>Additional notification channel<select name="channel"><option value="none" @selected(auth()->user()->booking_notification_channel==='none')>In-app only</option><option value="email" @selected(auth()->user()->booking_notification_channel==='email')>In-app + Email</option><option value="sms" @selected(auth()->user()->booking_notification_channel==='sms')>In-app + SMS</option></select></label><button class="vj-hotel-btn">Save preference</button></div>
<p>Only the selected external channel is used. SMS is subject to provider availability and charges.</p></form></section>
@if($approved)
<nav class="vj-hotel-panel owner-nav"><a href="#overview">Overview</a><a href="{{ route('owner.hotels') }}">Hotels</a><a href="#restaurants">Restaurants</a><a href="#companies">Companies</a><a href="{{ route('programs.manage') }}">Programs</a><a href="{{ route('guides.dashboard') }}">Guide profile</a><a href="#flights">Flights</a><a href="#bookings">Bookings</a><a href="#reviews">Reviews</a></nav>
<section class="vj-hotel-panel" id="overview"><h2>Overview</h2><div class="owner-stats">@foreach($counts as $label=>$count)<div><span>{{ $label }}</span><strong>{{ $count }}</strong></div>@endforeach</div>
<h3>Financial reports · 5% commission on new partner bookings</h3><p>Test transactions only. Commission applies to net collected after refunds. Older bookings retain their original zero rate. No real payouts. Refunds are cumulative to date for the selected payment cohort.</p>
<form method="GET"><div class="vj-hotel-fields"><label>Period<select name="period">@foreach(['day'=>'Daily','week'=>'Weekly','month'=>'Monthly'] as $k=>$v)<option value="{{ $k }}" @selected($period===$k)>{{ $v }}</option>@endforeach</select></label><label>Date<input type="date" name="date" value="{{ request('date',now('Asia/Amman')->toDateString()) }}"></label><button class="vj-hotel-btn">Apply</button><a href="{{ route('owner.report',request()->only('period','date')) }}">Export CSV</a></div></form>
<p>{{ $start->copy()->timezone('Asia/Amman')->format('d M Y') }} – {{ $end->copy()->timezone('Asia/Amman')->subDay()->format('d M Y') }}</p>
<div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>Currency</th><th>Gross paid</th><th>Refunds</th><th>Platform commission</th><th>Net owner revenue</th></tr></thead><tbody>@forelse($totals as $currency=>$row)<tr><td>{{ $currency }}</td>@foreach($row as $amount)<td>{{ number_format($amount/1000,3) }}</td>@endforeach</tr>@empty<tr><td colspan="5">No paid transactions in this period.</td></tr>@endforelse</tbody></table></div></section>
<section class="vj-hotel-panel" id="companies"><h2>Companies</h2><p>Register multiple tourism, transportation and airline companies under one approved owner.</p>
<form method="POST" action="{{ route('owner.company.store') }}">@csrf @include('public.pages.partials.owner-company',['c'=>null])</form>
@foreach($companies as $c)<details class="program-day"><summary>{{ \App\Support\PublicContent::text($c->name) }} · {{ $c->type }} · {{ $c->approval_status }}</summary>@if($c->approval_status!=='rejected')<form method="POST" action="{{ route('owner.company.update',$c->id) }}">@csrf @method('PUT') @include('public.pages.partials.owner-company',['c'=>$c])</form>@else<p>Contact administrator.</p>@endif</details>@endforeach</section>
<section class="vj-hotel-panel" id="restaurants"><h2>Restaurants · local directory</h2><p>Manage local restaurant listings. Online table booking and Google Places integration remain deferred.</p>
<form method="POST" action="{{ route('owner.restaurant.store') }}">@csrf @include('public.pages.partials.owner-restaurant',['rest'=>null])</form>
@foreach($restaurants as $rest)<details class="program-day"><summary>{{ \App\Support\PublicContent::text($rest->name) }} · {{ $rest->approval_status }}</summary>@if($rest->approval_status!=='rejected'&&!$rest->external_provider)<form method="POST" action="{{ route('owner.restaurant.update',$rest->id) }}">@csrf @method('PUT') @include('public.pages.partials.owner-restaurant',['rest'=>$rest])</form>@else<p>Contact administrator.</p>@endif</details>@endforeach</section>
<section class="vj-hotel-panel" id="flights"><h2>Local flights</h2><p>Manage one-way educational flight offers to/from Jordan. All times are Jordan time.</p>
@if($companies->where('type','airline')->where('approval_status','approved')->where('is_active',true)->isNotEmpty())
<form method="POST" action="{{ route('owner.flight.store') }}">@csrf @include('public.pages.partials.owner-flight',['f'=>null])</form>
@else<p>Register an active airline company first.</p>@endif
@foreach($flights as $f)<details class="program-day"><summary>{{ $f->flight_number }} · {{ $f->origin }} → {{ $f->destination }} · {{ $f->remaining() }}/{{ $f->capacity }} seats · JOD {{ $f->price_per_person }}</summary>
@if($f->starts_at->gt(now()->addHours(2))&&$companies->where('id',$f->company_id)->where('approval_status','approved')->where('is_active',true)->isNotEmpty())<form method="POST" action="{{ route('owner.flight.update',$f->id) }}">@csrf @method('PUT') @include('public.pages.partials.owner-flight',['f'=>$f])</form>@endif</details>@endforeach
<nav class="vj-hotel-pages">@if($flights->previousPageUrl())<a href="{{ $flights->previousPageUrl() }}">Previous</a>@endif<span>Page {{ $flights->currentPage() }} of {{ $flights->lastPage() }}</span>@if($flights->nextPageUrl())<a href="{{ $flights->nextPageUrl() }}">Next</a>@endif</nav><p><a href="{{ route('local-flights.index') }}">Open public local flights</a></p></section>
<section class="vj-hotel-panel" id="bookings"><h2>Bookings</h2><div class="vj-hotel-table-wrap"><table class="vj-hotel-table"><thead><tr><th>Reference</th><th>Type</th><th>Dates</th><th>Guests</th><th>Total</th><th>Status</th><th>Action</th></tr></thead><tbody>
@forelse($bookings as $b)<tr><td>{{ $b->external_booking_reference??('#'.$b->id) }}</td><td>{{ str_replace('_',' ',$b->booking_type) }}</td><td>{{ $b->starts_at?->timezone('Asia/Amman')->format('d M Y H:i') }} → {{ $b->ends_at?->timezone('Asia/Amman')->format('d M Y H:i') }}</td><td>{{ $b->party_size }}</td><td>{{ $b->currency }} {{ $b->total_amount }}</td><td>{{ $b->status }} {{ $b->guide_request_status }}</td><td>@if($b->status==='confirmed'&&$b->ends_at?->isPast()&&empty($b->booking_details['refund_state'])&&$b->payments->contains('status','paid'))<form method="POST" action="{{ route('owner.booking.complete',$b->id) }}">@csrf<button class="vj-hotel-btn">Mark completed</button></form>@elseif($b->guide_request_status==='requested')<a href="{{ route('guides.dashboard') }}">Review request</a>@endif</td></tr>@empty<tr><td colspan="7">No bookings.</td></tr>@endforelse</tbody></table></div>
<nav class="vj-hotel-pages">@if($bookings->previousPageUrl())<a href="{{ $bookings->previousPageUrl() }}">Previous</a>@endif<span>Page {{ $bookings->currentPage() }} of {{ $bookings->lastPage() }}</span>@if($bookings->nextPageUrl())<a href="{{ $bookings->nextPageUrl() }}">Next</a>@endif</nav></section>
<section class="vj-hotel-panel" id="reviews"><h2>Verified reviews</h2><p>Latest 50 reviews of completed bookings. Owners may publish one reply, not delete reviews.</p>@forelse($reviews as $v)<article class="program-day"><strong>Booking #{{ $v->booking_id }} · {{ $v->rating }}/5</strong><p>{{ $v->comment }}</p>@if($v->owner_reply!==null)<p><strong>Your reply:</strong> {{ $v->owner_reply }}</p>@else<form method="POST" action="{{ route('owner.review.reply',$v->id) }}">@csrf<label>Public reply<textarea name="reply" maxlength="2000" required></textarea></label><button class="vj-hotel-btn">Publish reply</button></form>@endif</article>@empty<p>No verified reviews.</p>@endforelse</section>
@endif
</div></main>
@endsection
