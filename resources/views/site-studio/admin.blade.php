@extends('admin.layout', ['section' => 'dashboard'])
@section('admin_title', __('Website Studio'))
@section('content')
<div class="ad-heading"><div><h1>{{ __('Owner Websites') }}</h1><p>{{ __('Owner Website Management') }}</p></div></div>
<div class="ad-studio">
    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <form method="GET" class="ad-studio-filter">
        <input name="search" value="{{ request('search') }}" placeholder="{{ __('Search websites') }}">
        <select name="status">
            <option value="">{{ __('All statuses') }}</option>
            @foreach(['active', 'disabled', 'published', 'expired'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    {{ __(ucfirst($status)) }}
                </option>
            @endforeach
        </select>
        <button type="submit">{{ __('Search') }}</button>
    </form>

    @forelse($websites as $website)
        <article class="ad-card ad-site-card">
            <h2>{{ $website->name }}</h2>
            <p>{{ __('Owner') }}: {{ $website->owner->business_name }}</p>
            <p>{{ __('Status') }}: {{ $website->is_active ? __('Enabled') : __('Disabled') }}</p>
            <p>{{ __('Publication') }}: {{ $website->is_published ? __('Published') : __('Unpublished') }}</p>
            <p>{{ __('Trial ends') }}: {{ $website->trial_ends_at?->format('Y-m-d') ?? __('Not started') }}</p>
            <p>{{ __('Paid until') }}: {{ $website->paid_until?->format('Y-m-d') ?? __('Not renewed') }}</p>
            <p>{{ __('Subscription') }}: {{ $website->hasValidSubscription() ? __('Valid') : __('Inactive') }}</p>

            <form method="POST" action="{{ route('admin.owner-sites.toggle', $website->id) }}">
                @csrf
                <button type="submit">{{ $website->is_active ? __('Disable') : __('Enable') }}</button>
            </form>

            @if($website->trial_started_at)
                <form method="POST" action="{{ route('admin.owner-sites.renew', $website->id) }}">
                    @csrf
                    <select name="months" required>
                        @foreach($plans as $plan)
                            <option value="{{ $plan['months'] }}">
                                {{ __($plan['name']) }} - ${{ $plan['price'] }} {{ $currency }}
                            </option>
                        @endforeach
                    </select>

                    <label>
                        <input type="checkbox" name="payment_confirmed" value="1" required>
                        {{ __('Payment received and verified') }}
                    </label>

                    <button type="submit">{{ __('Renew subscription') }}</button>
                </form>
            @endif
        </article>

    @empty
        <p>{{ __('No websites found.') }}</p>
    @endforelse

    @include('public.partials.pagination',['paginator'=>$websites])
</div>
@endsection
