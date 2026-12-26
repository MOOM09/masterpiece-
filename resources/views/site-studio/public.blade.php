<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $website->name }}</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; }
        header, main, footer { padding: 24px; }
        header { background: #eee; }
        .forest header { background: #dcebdd; }
        .sand header { background: #f3e7d2; }
        .ocean header { background: #dceef8; }
        .orange header { background: #ffe1c4; }
        .midnight header { background: #192333; color: white; }
        img { max-width: 100%; height: auto; }
        article { padding: 20px 0; border-bottom: 1px solid #ddd; }
        .gallery img { width: 220px; margin: 5px; }
        .hero { width: 100%; max-height: 400px; object-fit: cover; }
    </style>
</head>
<body class="{{ $website->theme }}">
    <header>
        @if($website->logo_path)
            <img src="{{ asset('storage/'.$website->logo_path) }}" width="100" alt="Logo">
        @endif

        <h1>{{ $website->name }}</h1>
        <p>{{ $website->tagline }}</p>

        @if($website->hero_image_path)
            <img class="hero" src="{{ asset('storage/'.$website->hero_image_path) }}" alt="">
        @endif
    </header>

    <main>
        <p>{{ $website->intro }}</p>

        @foreach($resources as $key => $resource)
            @php
                $section = $sections->first(fn ($s) =>
                    $s->resource_type.':'.$s->resource_id === $key);
            @endphp

            <article>
                <h2>{{ $section?->title ?: $resource['name'] }}</h2>
                <p>{{ $section?->description ?: $resource['description'] }}</p>

                @if($resource['url'])
                    <p>
                        <a href="{{ $resource['url'] }}" rel="noopener noreferrer">
                            View service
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

        @if($website->maps_url)
            <p>
                <a href="{{ $website->maps_url }}" target="_blank" rel="noopener noreferrer">
                    View location on Google Maps
                </a>
            </p>
        @endif
    </main>

    <footer>
        <a href="{{ url('/') }}">Powered by Visit Jordan</a>
    </footer>
</body>
</html>