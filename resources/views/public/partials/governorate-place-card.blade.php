@php
    $originalPlaceImages = [
        'irbid' => [
            'Umm Qais' => 'ummQais.png',
            'Irbid City Centre' => 'irbidCityCenter.png',
            'Wadi Rayyan' => 'wadiRayyan.png',
            'Wadi Ziglab' => 'wadiZiglab.png',
        ],
        'ajloun' => [
            'Ajloun Castle' => 'ajlounCastle.png',
            'Ajloun Downtown' => 'ajlounDowntown.png',
            'Ajloun Forests' => 'ajlounForest.png',
            'Ajloun Cable Car' => 'ajlounCableCar.png',
        ],
    ];
    $originalPlaceImage = $originalPlaceImages[$governorate->slug][$place->name['en'] ?? ''] ?? null;
@endphp
<article class="cityPlaceCard" tabindex="0" aria-label="{{ \App\Support\PublicContent::text($place->name) }}: {{ \App\Support\PublicContent::text($place->description) }}">
    <img class="cityPlaceImage" src="{{ $originalPlaceImage ? asset('visit-jordan/pages/about/aboutImage/governoratesImage/'.$originalPlaceImage) : \App\Support\PublicContent::image($place->images) }}" alt="{{ \App\Support\PublicContent::text($place->name) }}" loading="lazy" decoding="async">
    <div class="cityPlaceShade" aria-hidden="true"></div>
    <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">{{ \App\Support\PublicContent::text($governorate->name) }}</span>
        <h3>{{ \App\Support\PublicContent::text($place->name) }}</h3>
        <p>{{ \App\Support\PublicContent::text($place->description) }}</p>
        <a href="{{ route('public.catalog-detail',['kind'=>'place','id'=>$place->id]) }}" class="vj-place-link">{{ __('Explore place') }} <span aria-hidden="true">→</span></a>
    </div>
</article>
