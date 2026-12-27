<div class="vj-owner-site {{ $website?->theme ?? 'sand' }} template-{{ $website?->template ?? 'luxury' }}" data-site-canvas>
    <header class="vj-owner-site-hero">
        <img data-live="hero" class="hero" src="{{ $website?->hero_image_path ? asset('storage/'.$website?->hero_image_path) : ($resources->first()['image'] ?? \App\Support\SiteImage::url('images/petra.webp')) }}" alt="" fetchpriority="high" decoding="async">
        <div class="vj-owner-site-title">
        <img data-live="logo" @if($website?->logo_path) src="{{ asset('storage/'.$website?->logo_path) }}" @else hidden @endif width="100" alt="Logo">

        <h1 data-live="name">{{ $website?->name ?? $owner->business_name }}</h1>
        <p data-live="tagline">{{ $website?->tagline }}</p>

        </div>
    </header>

    <main>
        <p data-live="intro">{{ $website?->intro }}</p>

        @foreach($resources as $key => $resource)
            @php
                $section = $sections->first(fn ($s) =>
                    $s->resource_type.':'.$s->resource_id === $key);
            @endphp

            <article data-preview-section="{{ $key }}">
                <h2 data-live="title">{{ $section?->title ?: $resource['name'] }}</h2>
                <p data-live="description">{{ $section?->description ?: $resource['description'] }}</p>

                @if($resource['url'])
                    <p>
                        <a href="{{ $resource['url'] }}" rel="noopener noreferrer">
                            {{ __('View service') }}
                        </a>
                    </p>
                @endif

                <div class="gallery">
                    <img src="{{ $resource['image'] }}" alt="{{ $resource['name'] }}">

                    @foreach($section?->images ?? [] as $image)
                        <img src="{{ asset('storage/'.$image) }}" alt="">
                    @endforeach
                </div>
            </article>
        @endforeach

        @if($website?->maps_url)
            <p>
                <a href="{{ $website?->maps_url }}" target="_blank" rel="noopener noreferrer">
                    {{ __('View location on Google Maps') }}
                </a>
            </p>
        @endif
    </main>

    <footer>
        <a href="{{ url('/') }}">{{ __('Powered by Visit Jordan') }}</a>
    </footer>
</div>
