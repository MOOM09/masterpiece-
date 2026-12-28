@php
    $design = $website?->design ?? [];
    $isEditing = $editing ?? false;
    $kind = $resources->first()['type'] ?? 'hotel';
    $ar = app()->getLocale() === 'ar';
    $pages = ['home' => $ar ? 'الرئيسية' : 'Home', 'about' => $ar ? 'عن المنشأة' : 'About', 'experience' => $kind === 'restaurant' ? ($ar ? 'تجربة المطعم' : 'Dining') : ($ar ? 'الإقامة' : 'Stay'), 'contact' => $ar ? 'الموقع والتواصل' : 'Location'];
    if ($website && in_array($kind, ['hotel', 'restaurant'], true)) {
        $pages['booking'] = $ar ? 'الحجز' : 'Book now';
    }
    $requested = request()->query('page', 'home');
    $page = is_string($requested) && isset($pages[$requested]) ? $requested : 'home';
@endphp
<div class="vj-owner-site {{ $website?->theme ?? 'sand' }} template-{{ $website?->template ?? 'luxury' }}" data-site-canvas data-site-kind="{{ $kind }}" data-ai-palette="{{ $design['palette'] ?? '' }}" data-ai-layout="{{ $design['layout'] ?? '' }}">
    <nav class="premium-site-nav" aria-label="{{ $ar ? 'التنقل' : 'Navigation' }}">
        <strong>{{ $website?->name ?? $owner->business_name }}</strong>
        <div>
            @foreach($pages as $slug => $label)
                <a href="{{ $isEditing ? '#premium-'.$slug : request()->url().'?page='.$slug }}" @if($page === $slug) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </div>
    </nav>
    @if($isEditing || $page === 'home')
    <header id="premium-home" class="vj-owner-site-hero">
        <img data-live="hero" class="hero" src="{{ $website?->hero_image_path ? asset('storage/'.$website?->hero_image_path) : ($resources->first()['image'] ?? \App\Support\SiteImage::url('images/petra.webp')) }}" alt="" fetchpriority="high" decoding="async">
        <div class="vj-owner-site-title">
        <img data-live="logo" @if($website?->logo_path) src="{{ asset('storage/'.$website?->logo_path) }}" @else hidden @endif width="100" alt="Logo">

        <h1 data-live="name">{{ $website?->name ?? $owner->business_name }}</h1>
        @if(!empty($design['headline']))<p class="ai-site-headline">{{ $design['headline'] }}</p>@endif
        <p data-live="tagline">{{ $website?->tagline }}</p>

        <a class="premium-site-cta" href="{{ $isEditing ? '#premium-experience' : request()->url().'?page=experience' }}">{{ $pages['experience'] }}</a>
        </div>
    </header>
    @endif

    <main>
        @if($isEditing || in_array($page, ['home', 'about'], true))
        <section id="premium-about" class="premium-site-intro">
            <span>{{ $pages['about'] }}</span>
            <p data-live="intro">{{ $website?->intro }}</p>
        </section>
        @endif
        @if($isEditing || in_array($page, ['home', 'experience'], true))
        <section id="premium-experience" class="premium-site-experience">
            <h2>{{ $pages['experience'] }}</h2>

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
        </section>
        @endif
        @if($website && isset($pages['booking']) && ($isEditing || in_array($page, ['home', 'booking'], true)))
            <section id="premium-booking" class="premium-site-intro">
                <h2>{{ $pages['booking'] }}</h2>
                @foreach($resources as $resource)
                    @if($resource['type'] === 'hotel')
                        @php
                            $hotel = \App\Models\Hotel::query()->where('owner_id', $website->owner_id)->find($resource['id']);
                            $city = $hotel?->governorate?->slug;
                        @endphp
                        @if($hotel)
                            @foreach($hotel->rooms()->where('is_active', true)->get() as $room)
                                <article>
                                    <h3>{{ \App\Support\PublicContent::text($room->name) }}</h3>
                                    <p dir="ltr">{{ $room->currency }} {{ number_format((float) $room->nightly_price, 2) }}</p>
                                    <p>{{ $ar ? 'السعر لليلة الواحدة' : 'Price per night' }} · {{ $ar ? 'الضيوف' : 'Guests' }}: {{ $room->max_adults }}</p>
                                </article>
                            @endforeach
                            @if(in_array($city, ['amman', 'aqaba', 'maan'], true))
                                @include('site-studio.booking-hotel', ['hotel' => $hotel, 'city' => $city])
                            @endif
                        @endif
                    @elseif($resource['type'] === 'restaurant')
                        @php
                            $restaurant = \App\Models\Restaurant::query()->where('owner_id', $website->owner_id)->find($resource['id']);
                        @endphp
                        @if($restaurant)
                            @if($restaurant->average_meal_price !== null)
                                <p>{{ $ar ? 'متوسط سعر الوجبة' : 'Average meal price' }}: <span dir="ltr">JOD {{ number_format((float) $restaurant->average_meal_price, 2) }}</span></p>
                            @endif
                            @if($restaurant->acceptsReservations())
                                <p>{{ $ar ? 'سعر الحجز للشخص' : 'Reservation price per guest' }}: <span dir="ltr">JOD {{ number_format((float) $restaurant->reservation_price, 2) }}</span></p>
                                @include('site-studio.booking-restaurant', ['restaurant' => $restaurant])
                            @else
                                <p>{{ $ar ? 'الحجز الإلكتروني غير متاح حالياً.' : 'Online reservations are currently unavailable.' }}</p>
                            @endif
                        @endif
                    @endif
                @endforeach
            </section>
        @endif
        @if($isEditing || $page === 'contact')
        <section id="premium-contact" class="premium-site-contact">
        <h2>{{ $pages['contact'] }}</h2>
        @if($website?->maps_url)
            <p>
                <a href="{{ $website?->maps_url }}" target="_blank" rel="noopener noreferrer">
                    {{ __('View location on Google Maps') }}
                </a>
            </p>
        @else
            <p>{{ $ar ? 'لم تتم إضافة رابط الموقع بعد.' : 'Location link has not been added yet.' }}</p>
        @endif
        </section>
        @endif
    </main>

    <footer>
        <a href="{{ url('/') }}">{{ __('Powered by Visit Jordan') }}</a>
    </footer>
</div>
