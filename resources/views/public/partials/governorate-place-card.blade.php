<article class="cityPlaceCard" tabindex="0" aria-label="{{ \App\Support\PublicContent::text($place->name) }}: {{ \App\Support\PublicContent::text($place->description) }}">
    <img class="cityPlaceImage" src="{{ \App\Support\PublicContent::image($place->images) }}" alt="{{ \App\Support\PublicContent::text($place->name) }}" loading="lazy" decoding="async">
    <div class="cityPlaceShade" aria-hidden="true"></div>
    <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">{{ \App\Support\PublicContent::text($governorate->name) }}</span>
        <h3>{{ \App\Support\PublicContent::text($place->name) }}</h3>
        <p>{{ \App\Support\PublicContent::text($place->description) }}</p>
        <a href="{{ route('public.catalog-detail',['kind'=>'place','id'=>$place->id]) }}" class="vj-place-link">{{ __('Explore place') }} <span aria-hidden="true">→</span></a>
    </div>
</article>
