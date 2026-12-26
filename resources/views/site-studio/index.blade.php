<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Owner Website Studio</title>
</head>
<body>
    <a href="{{ route('owner.dashboard') }}">Owner Dashboard</a>
    <h1>AI Website Studio</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <h2>Subscription plans</h2>
    <p>First 3 months free from your first publication.</p>

    @foreach(config('site_studio.plans') as $plan)
        <p>{{ $plan['name'] }}:
            {{ $plan['months'] }} month(s) -
            ${{ $plan['price'] }} USD
        </p>
    @endforeach

    @if($resources->isEmpty())
        <p>You need at least one approved service to publish a website.</p>
    @endif

    @if($website)
        <h2>Website status</h2>
        <p>{{ $website->is_active ? 'Enabled' : 'Disabled by admin' }}</p>
        <p>{{ $website->is_published ? 'Published' : 'Unpublished' }}</p>
        <p>Trial ends: {{ $website->trial_ends_at?->format('Y-m-d') ?? 'Not started' }}</p>
        <p>Paid until: {{ $website->paid_until?->format('Y-m-d') ?? 'Not renewed' }}</p>

        <a href="{{ route('owner.site-studio.preview') }}" target="_blank" rel="noopener">Preview</a>

        @if($website->hasAccess() && $resources->isNotEmpty())
            <section>
                <h2>Your website is live!</h2>
                <p>Share your website with customers.</p>

                <label for="website-url">Your website URL</label>

                <input
                    id="website-url"
                    type="url"
                    value="{{ route('owner-sites.show', $website->slug) }}"
                    readonly
                    size="70"
                >

                <button type="button" id="copy-website-url">
                    Copy link
                </button>

                <a href="{{ route('owner-sites.show', $website->slug) }}"
                    target="_blank" rel="noopener noreferrer">
                    Visit website
                </a>

                <p id="copy-website-status" role="status"></p>
            </section>

            <script src="{{ asset('js/owner-site-studio.js') }}" defer></script>
        @endif
    @endif

    <h2>Website settings</h2>

    <form method="POST"
        enctype="multipart/form-data"
        action="{{ $website ? route('owner.site-studio.update') : route('owner.site-studio.store') }}">
        @csrf
        @if($website)
            @method('PUT')
        @endif

        <p>
            <label>Website name
                <input name="name" required maxlength="120"
                    value="{{ old('name', $website?->name ?? $owner->business_name) }}">
            </label>
        </p>

        <p>
            <label>Tagline
                <input name="tagline" maxlength="180"
                    value="{{ old('tagline', $website?->tagline) }}">
            </label>
        </p>

        <p>
            <label>Introduction
                <textarea name="intro" maxlength="1600">{{ old('intro', $website?->intro) }}</textarea>
            </label>
        </p>

        <p>
            <label>Theme
                <select name="theme">
                    @foreach(config('site_studio.themes') as $theme)
                        <option value="{{ $theme }}"
                            @selected(old('theme', $website?->theme ?? 'sand') === $theme)>
                            {{ ucfirst($theme) }}
                        </option>
                    @endforeach
                </select>
            </label>
        </p>

        @if($website)
            <p><label>Logo <input type="file" name="logo" accept="image/jpeg,image/png,image/webp"></label></p>
            <p><label>Hero <input type="file" name="hero" accept="image/jpeg,image/png,image/webp"></label></p>

            <p>
                <label>Google Maps URL
                    <input type="url" name="maps_url" value="{{ old('maps_url', $website->maps_url) }}">
                </label>
            </p>
            <label>
                <input type="checkbox" name="confirm_maps" value="1">
                I confirm this location is correct.
            </label>
        @endif

        <p><button type="submit">{{ $website ? 'Save settings' : 'Create website' }}</button></p>
    </form>

    @if($website)
        <form method="POST" action="{{ route('owner.site-studio.generate') }}">
            @csrf
            <button type="submit">Generate content with Gemini</button>
        </form>

        <h2>Website sections</h2>

        @foreach($sections as $section)
            <article>
                <h3>{{ $section->resource_type }}: {{ $section->title }}</h3>

                <form method="POST" enctype="multipart/form-data"
                    action="{{ route('owner.site-studio.section', $section->id) }}">
                    @csrf
                    @method('PATCH')

                    <p><label>Title <input name="title" required maxlength="120" value="{{ $section->title }}"></label></p>
                    <p><label>Description <textarea name="description" maxlength="1600">{{ $section->description }}</textarea></label></p>
                    <p><label>Order <input type="number" name="sort_order" min="0" max="9999" value="{{ $section->sort_order }}"></label></p>
                    <p><input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp"></p>
                    <button type="submit">Save section</button>
                </form>

                @foreach($section->images ?? [] as $index => $image)
                    <img src="{{ asset('storage/'.$image) }}" width="120" alt="">
                    <form method="POST"
                        action="{{ route('owner.site-studio.image.delete', [$section->id, $index]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Remove image</button>
                    </form>
                @endforeach
            </article>
            <hr>
        @endforeach

        <form method="POST" action="{{ route('owner.site-studio.publish') }}">
            @csrf
            <button type="submit">Publish website</button>
        </form>

        <form method="POST" action="{{ route('owner.site-studio.unpublish') }}">
            @csrf
            <button type="submit">Unpublish website</button>
        </form>
    @endif
</body>
</html>