<section class="vj-hotel-hero vj-photo-cover" data-vj-cover>
    <img class="vj-cover-image" src="{{ \App\Support\PageImages::current() }}" alt="" decoding="async" fetchpriority="high">
    <div class="vj-hotel-wrap">
        @isset($eyebrow)
            <span>{{ $eyebrow }}</span>
        @endisset
        <h1>{{ $slot }}</h1>
        @isset($description)
            <p>{{ $description }}</p>
        @endisset
    </div>
</section>
