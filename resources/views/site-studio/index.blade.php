@extends('public.partner-layout')
@section('title', __('Owner Website Studio'))
@section('page_head')
<link rel="stylesheet" href="{{ asset('css/site-studio-public.css') }}?v=19m6b">
<link rel="stylesheet" href="{{ asset('css/studio-ai-design.css') }}?v=22c">
<link rel="stylesheet" href="{{ asset('css/site-studio.css') }}?v=19m6b">
<link rel="stylesheet" href="{{ asset('css/studio-premium.css') }}?v=22b1">
@endsection
@section('content')
<div class="premium-studio" data-premium-studio>
<div class="studio-heading"><div><h1>{{ __('AI Website Studio') }}</h1><p>{{ ($resources->first()['name'] ?? $owner->business_name) }}</p></div>@if($website)<a class="studio-button secondary" href="{{ route('owner.site-studio.preview') }}" target="_blank" rel="noopener">{{ __('Preview') }} ↗</a>@endif</div>
<div class="premium-command"><div><span class="premium-kicker">✦ {{ __('Website Studio') }}</span><h2>{{ __('Build your digital experience') }}</h2><p>{{ __('Design, preview and publish your establishment website.') }}</p></div></div>
<nav class="premium-nav" aria-label="{{ __('Website Studio') }}"><a href="#studio-settings">{{ __('Design & branding') }}</a>@if($website)<a href="#studio-sections">{{ __('Content & images') }}</a><a href="#studio-ai">{{ __('AI assistant') }}</a><a href="#studio-status">{{ __('Publishing') }}</a>@endif<a href="#studio-plans">{{ __('Subscription plans') }}</a></nav>
<div class="vj-studio-content studio-dashboard">

    @if(session('success'))
        <p class="studio-notice" role="status">{{ __(session('success')) }}</p>
    @endif

    @foreach($errors->all() as $error)
        <p class="studio-error" role="alert">{{ $error }}</p>
    @endforeach

    @if($resources->isEmpty())
        <p>{{ __('You need at least one approved service to publish a website.') }}</p>
    @endif

    <div class="studio-designer" data-studio-designer>
        <div class="studio-tools">
    @if($website)
    <section id="studio-ai"><h2>{{ __('Generate website with AI') }}</h2><p>{{ __('Describe your ideal website. AI will generate its visual direction and copy. Review before publishing.') }}</p>
    <form method="POST" action="{{ route('owner.site-studio.generate') }}">
        @csrf
        <input type="hidden" name="website_id" value="{{ $website->id }}">
        <label>{{ app()->getLocale() === 'ar' ? 'اطلب تعديلاً على موقعك' : 'Ask for a website change' }}
            <textarea name="prompt" maxlength="2000" rows="5" required placeholder="{{ app()->getLocale() === 'ar' ? 'غيّر الألوان فقط إلى الأسود والذهبي' : 'Change only the colors to charcoal and gold' }}">{{ old('prompt') }}</textarea>
        </label>
        <button type="submit" name="mode" value="edit" @disabled($resources->isEmpty())>{{ app()->getLocale() === 'ar' ? 'تعديل بالذكاء الاصطناعي' : 'Edit with AI' }}</button>
        <button type="submit" name="mode" value="generate" @disabled($resources->isEmpty())>{{ __('Generate website with AI') }}</button>
    </form>
    @if(session()->has('studio_ai_undo.'.$website->id))
        <form method="POST" action="{{ route('owner.site-studio.generate') }}">
            @csrf
            <input type="hidden" name="website_id" value="{{ $website->id }}">
            <button class="secondary" type="submit" name="mode" value="undo">{{ app()->getLocale() === 'ar' ? 'تراجع عن آخر تعديل' : 'Undo last AI change' }}</button>
        </form>
    @endif
    </section>
    @endif

    <section id="studio-settings"><h2>{{ __('Website settings') }}</h2>

    <form method="POST"
        enctype="multipart/form-data"
        action="{{ $website ? route('owner.site-studio.update') : route('owner.site-studio.store') }}">
        @csrf
        @if($website)
            @method('PUT')
        @endif

        <p>
            <label>{{ __('Website name') }}
                <input name="name" required maxlength="120"
                    value="{{ old('name', $website?->name ?? ($resources->first()['name'] ?? $owner->business_name)) }}">
            </label>
        </p>

        <p>
            <label>{{ __('Tagline') }}
                <input name="tagline" maxlength="180"
                    value="{{ old('tagline', $website?->tagline) }}">
            </label>
        </p>

        <p>
            <label>{{ __('Introduction') }}
                <textarea name="intro" maxlength="1600">{{ old('intro', $website?->intro) }}</textarea>
            </label>
        </p>

        <p><label>{{ __('Template') }}<select name="template">@foreach(config('site_studio.templates') as $key => $label)<option value="{{ $key }}" @selected(old('template', $website?->template ?? 'luxury') === $key)>{{ __($label) }}</option>@endforeach</select></label></p>
        <p>
            <label>{{ __('Theme') }}
                <select name="theme">
                    @foreach(config('site_studio.themes') as $theme)
                        <option value="{{ $theme }}"
                            @selected(old('theme', $website?->theme ?? 'sand') === $theme)>
                            {{ __(ucfirst($theme)) }}
                        </option>
                    @endforeach
                </select>
            </label>
        </p>

        @if($website)
            @if($website->logo_path)<img class="studio-image" src="{{ asset('storage/'.$website->logo_path) }}" alt="{{ __('Logo') }}">@endif
            <p><label>{{ __('Logo') }} <input type="file" name="logo" accept="image/jpeg,image/png,image/webp"></label></p>
            @if($website->hero_image_path)<img class="studio-image" src="{{ asset('storage/'.$website->hero_image_path) }}" alt="{{ __('Hero') }}">@endif
            <p><label>{{ __('Hero') }} <input type="file" name="hero" accept="image/jpeg,image/png,image/webp"></label></p>

            <p>
                <label>{{ __('Google Maps URL') }}
                    <input type="url" name="maps_url" value="{{ old('maps_url', $website->maps_url) }}">
                </label>
            </p>
            <label>
                <input type="checkbox" name="confirm_maps" value="1">
                {{ __('I confirm this location is correct.') }}
            </label>
        @endif

        <p><button type="submit" @disabled(!$website && $resources->isEmpty())>{{ $website ? __('Save settings') : __('Create website') }}</button></p>
    </form>

    </section>
    @if($website)
        <section id="studio-sections"><h2>{{ __('Website sections') }}</h2>
        @foreach($sections as $section)
            <article data-edit-section="{{ $section->resource_type }}:{{ $section->resource_id }}">
                <h3>{{ __($section->resource_type) }}: {{ $section->title }}</h3>

                <form method="POST" enctype="multipart/form-data"
                    action="{{ route('owner.site-studio.section', $section->id) }}">
                    @csrf
                    @method('PATCH')

                    <p><label>{{ __('Title') }} <input name="title" required maxlength="120" value="{{ $section->title }}"></label></p>
                    <p><label>{{ __('Description') }} <textarea name="description" maxlength="1600">{{ $section->description }}</textarea></label></p>
                    <p><label>{{ __('Order') }} <input type="number" name="sort_order" min="0" max="9999" value="{{ $section->sort_order }}"></label></p>
                    <p><input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp"></p>
                    <button type="submit">{{ __('Save section') }}</button>
                </form>

                @foreach($section->images ?? [] as $index => $image)
                    <img src="{{ asset('storage/'.$image) }}" width="120" alt="">
                    <form method="POST"
                        action="{{ route('owner.site-studio.image.delete', [$section->id, $index]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit">{{ __('Remove image') }}</button>
                    </form>
                @endforeach
            </article>
            <hr>
        @endforeach

        </section>
    @endif
        </div>
        <div class="studio-preview-panel">
            <div class="studio-preview-toolbar"><strong>{{ __('Preview') }}</strong><button type="button" data-device="desktop" aria-pressed="true">{{ __('Desktop') }}</button><button type="button" data-premium-tablet aria-pressed="false">{{ __('Tablet') }}</button><button type="button" data-device="mobile" aria-pressed="false">{{ __('Mobile') }}</button></div>
            <div class="studio-preview-viewport">
                @include('site-studio.canvas', ['editing' => true])
            </div>
        </div>
    </div>
    <script defer src="{{ asset('js/studio-designer.js') }}?v=19m6b"></script>
    @if($website)
        <section id="studio-status"><h2>{{ __('Website status') }}</h2>
        <p>{{ $website->is_active ? __('Enabled') : __('Disabled by admin') }}</p>
        <p>{{ $website->is_published ? __('Published') : __('Unpublished') }}</p>
        <p>{{ __('Trial ends') }}: {{ $website->trial_ends_at?->format('Y-m-d') ?? __('Not started') }}</p>
        <p>{{ __('Paid until') }}: {{ $website->paid_until?->format('Y-m-d') ?? __('Not renewed') }}</p>

        <div class="studio-actions">
        @if(!$website->is_published || !$website->hasAccess())
        <form method="POST" action="{{ route('owner.site-studio.publish') }}">@csrf<button type="submit" @disabled(!$website->is_active || $resources->isEmpty())>{{ __('Publish website') }}</button></form>
        @endif
        @if($website->is_published)<form method="POST" action="{{ route('owner.site-studio.unpublish') }}">@csrf<button class="secondary" type="submit">{{ __('Unpublish website') }}</button></form>@endif
        </div></section>

        @if($website->hasAccess() && $resources->isNotEmpty())
            <section>
                <h2>{{ __('Your website is live!') }}</h2>
                <p>{{ __('Share your website with customers.') }}</p>

                <label for="website-url">{{ __('Your website URL') }}</label>

                <input
                    id="website-url"
                    type="url"
                    value="{{ route('owner-sites.show', $website->slug) }}"
                    readonly
                    size="70"
                >

                <button type="button" id="copy-website-url">
                    {{ __('Copy link') }}
                </button>

                <a href="{{ route('owner-sites.show', $website->slug) }}"
                    target="_blank" rel="noopener noreferrer">
                    {{ __('Visit website') }}
                </a>

                <p id="copy-website-status" data-copied="{{ __('Website link copied!') }}" data-fallback="{{ __('Press Ctrl+C to copy your link.') }}" role="status"></p>
            </section>

            <script src="{{ asset('js/owner-site-studio.js') }}" defer></script>
        @endif
    @endif

    <section id="studio-plans">
    <h2>{{ __('Subscription plans') }}</h2>
    <p>{{ __('First 3 months free from your first publication.') }}</p>
    <p>{{ __('One-time renewal; no automatic recurring charge.') }}</p>

    <div class="vj-studio-plans">
    @foreach(config('site_studio.plans') as $plan)
        <div><strong>{{ __($plan['name']) }}</strong><p><b>${{ $plan['price'] }}</b> USD / {{ $plan['months'] }} {{ __('month(s)') }}</p>
        @if($website?->is_active && $website?->trial_started_at)
        <form action="{{ route('owner.site-studio.payment') }}" method="POST">@csrf
            <input type="hidden" name="months" value="{{ $plan['months'] }}">
            <input type="hidden" name="checkout_key" value="{{ \Illuminate\Support\Str::uuid() }}">
            <button type="submit">{{ __('Renew subscription with Stripe (test)') }}</button>
        </form>
        @endif
        </div>
    @endforeach
    </div>

    </section>
    </div>
</div>
<script defer src="{{ asset('js/studio-premium.js') }}?v=22b1"></script>
@endsection
