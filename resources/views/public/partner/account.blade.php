@php($user = auth()->user())
<section class="vj-hotel-panel partner-account-card">
<h2>{{ __('Personal information') }}</h2>
<div class="partner-account-identity">
<span class="partner-avatar" id="account-photo-preview">@if(is_string($user->avatar) && str_starts_with($user->avatar,'owner-avatars/'))<img src="{{ asset('storage/'.$user->avatar) }}" alt="">@endif<span>{{ mb_substr($user->name,0,1) }}</span></span>
<div><strong>{{ $user->name }}</strong><p>{{ __($guideOnly ? 'Tour guide' : 'Business owner') }} · {{ __($owner?->approval_status ?? 'Not registered') }}</p></div></div>
@if($user->isOwner())
<form class="partner-edit-form" method="POST" enctype="multipart/form-data" action="{{ route('owner.account.update') }}">@csrf
<label>{{ __('First name') }}<input name="first_name" required maxlength="100" value="{{ old('first_name',$user->first_name) }}"></label>
<label>{{ __('Last name') }}<input name="last_name" required maxlength="100" value="{{ old('last_name',$user->last_name) }}"></label>
<label>{{ __('Email address') }}<input value="{{ $user->email }}" readonly></label>
<label>{{ __('Phone number') }}<input value="{{ $user->phone }}" readonly></label>
<label>{{ __('Change photo') }}<input type="file" name="photo" onchange="const f=this.files[0];if(f){const el=document.getElementById('account-photo-preview');let img=el.querySelector('img');if(!img){img=document.createElement('img');img.alt='';el.prepend(img)}const url=URL.createObjectURL(f);img.onload=()=>URL.revokeObjectURL(url);img.src=url;}" accept="image/jpeg,image/png,image/webp"></label>
<button class="partner-primary">{{ __('Save changes') }}</button>
</form><p>{{ __('Verified contact details cannot be changed here.') }}</p>
@endif
</section>
@if($user->isOwner())
<section class="vj-hotel-panel partner-account-card"><h2>{{ __('Security') }}</h2>
<form class="partner-edit-form" method="POST" action="{{ route('owner.account.password') }}">@csrf
<label>{{ __('Current password') }}<input type="password" name="current_password" autocomplete="current-password" required></label>
<label>{{ __('New password') }}<input type="password" name="password" autocomplete="new-password" required minlength="8"></label>
<label>{{ __('Confirm password') }}<input type="password" name="password_confirmation" autocomplete="new-password" required minlength="8"></label>
<button class="partner-primary">{{ __('Change password') }}</button></form></section>
<section class="vj-hotel-panel partner-account-card"><h2>{{ __('Notifications') }}</h2><p>✓ {{ __('In-app notifications') }}</p><p>✓ {{ __('SMS notifications') }}</p><small>{{ __('SMS is subject to provider availability and charges.') }}</small></section>
@endif
@if(!$approved)
<section class="vj-hotel-panel partner-account-card"><h2>{{ __('Business applications') }}</h2>
@if(!$owner||($owner->approval_status==='rejected' && $applications->isEmpty()))<form action="{{ route('owner.apply') }}" method="POST">@csrf<label>{{ __('Business name') }}<input name="business_name" required maxlength="255" value="{{ old('business_name',$owner?->business_name) }}"></label><button class="vj-hotel-btn">{{ __('Apply as owner') }}</button></form>
@elseif(!$approved)<p>{{ __($owner->approval_status === 'rejected' ? 'Application rejected' : 'Awaiting administrator approval.') }}</p><p>{{ $owner->rejection_reason }}</p><a class="partner-primary" href="{{ route('owner.dashboard',['section'=>'facilities']) }}">{{ __('View application') }}</a>@if($owner->approval_status === 'rejected') <a href="{{ route('owner.dashboard',['section'=>'add']) }}">{{ __('Submit a new application') }}</a>@endif @endif
</section>

@endif
