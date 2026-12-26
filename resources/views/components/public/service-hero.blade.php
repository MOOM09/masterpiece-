<section class="vj-hotel-hero">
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
