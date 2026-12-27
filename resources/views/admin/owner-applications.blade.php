@extends('admin.layout', ['section' => 'dashboard'])
@section('content')
<h1>{{ __('Establishment applications') }}</h1>
<p>{{ __('Review establishment details before granting access. Approved listings start unpublished.') }}</p>
@if(session('status'))<p role="status">{{ session('status') }}</p>@endif
@foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
@forelse($applications as $application)
<article style="background:white;border:1px solid #e4e5e7;padding:24px;border-radius:12px;margin:16px 0">
    <h2>{{ $application->name }} · {{ __($application->status) }}</h2>
    <p>{{ __($application->initial ? 'New partner account' : 'Additional establishment') }} · {{ __(\App\Models\OwnerEstablishmentApplication::TYPES[$application->type] ?? $application->type) }}</p>
    <dl style="display:grid;grid-template-columns:minmax(140px,1fr) 3fr;gap:12px">
        <dt>{{ __('Business owner') }}</dt><dd>{{ $application->owner->user->name }}</dd>
        <dt>{{ __('Email address') }}</dt><dd>{{ $application->owner->user->email }}</dd>
        <dt>{{ __('Phone number') }}</dt><dd>{{ $application->owner->user->phone }}</dd>
        <dt>{{ __('Governorate') }}</dt><dd>{{ \App\Support\PublicContent::text($application->governorate->name) }}</dd>
        <dt>{{ __('Address') }}</dt><dd>{{ $application->address }}</dd>
        <dt>{{ __('Business license reference') }}</dt><dd>{{ $application->license_reference }}</dd>
        <dt>{{ __('Description') }}</dt><dd style="white-space:pre-wrap;overflow-wrap:anywhere">{{ $application->description }}</dd>
        <dt>{{ __('Contact verification') }}</dt><dd>{{ __($application->owner->user->isFullyVerified() ? 'Verified' : 'Awaiting verification') }}</dd>
    </dl>
    @if($application->status === 'pending')
    <form method="POST" action="{{ route('admin.owner-applications.review', $application) }}">@csrf
        <label>{{ __('Rejection reason') }}<textarea name="rejection_reason" maxlength="2000" rows="2" style="display:block;width:100%"></textarea></label>
        <div style="display:flex;gap:12px;margin-top:12px">
            <button name="status" value="approved" @disabled(!$application->owner->user->isFullyVerified())>{{ __('Approve') }}</button>
            <button name="status" value="rejected" class="secondary">{{ __('Reject') }}</button>
        </div>
    </form>
    @else<p>{{ $application->rejection_reason }}</p>@endif
</article>
@empty<p>{{ __('No establishment applications.') }}</p>@endforelse
@include('public.partials.pagination',['paginator'=>$applications])
@endsection
