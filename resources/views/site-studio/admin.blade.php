<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Owner Website Management</title>
</head>
<body>
    <a href="{{ url('/admin') }}">Admin Dashboard</a>
    <h1>Owner Websites</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <form method="GET">
        <input name="search" value="{{ request('search') }}" placeholder="Search websites">
        <select name="status">
            <option value="">All statuses</option>
            @foreach(['active', 'disabled', 'published', 'expired'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
        <button type="submit">Search</button>
    </form>

    @forelse($websites as $website)
        <article>
            <h2>{{ $website->name }}</h2>
            <p>Owner: {{ $website->owner->business_name }}</p>
            <p>Status: {{ $website->is_active ? 'Enabled' : 'Disabled' }}</p>
            <p>Publication: {{ $website->is_published ? 'Published' : 'Unpublished' }}</p>
            <p>Trial ends: {{ $website->trial_ends_at?->format('Y-m-d') ?? 'Not started' }}</p>
            <p>Paid until: {{ $website->paid_until?->format('Y-m-d') ?? 'Not renewed' }}</p>
            <p>Subscription: {{ $website->hasValidSubscription() ? 'Valid' : 'Inactive' }}</p>

            <form method="POST" action="{{ route('admin.owner-sites.toggle', $website->id) }}">
                @csrf
                <button type="submit">{{ $website->is_active ? 'Disable' : 'Enable' }}</button>
            </form>

            @if($website->trial_started_at)
                <form method="POST" action="{{ route('admin.owner-sites.renew', $website->id) }}">
                    @csrf
                    <select name="months" required>
                        @foreach($plans as $plan)
                            <option value="{{ $plan['months'] }}">
                                {{ $plan['name'] }} - ${{ $plan['price'] }} {{ $currency }}
                            </option>
                        @endforeach
                    </select>

                    <label>
                        <input type="checkbox" name="payment_confirmed" value="1" required>
                        Payment received and verified
                    </label>

                    <button type="submit">Renew subscription</button>
                </form>
            @endif
        </article>
        <hr>
    @empty
        <p>No websites found.</p>
    @endforelse

    {{ $websites->links() }}
</body>
</html>