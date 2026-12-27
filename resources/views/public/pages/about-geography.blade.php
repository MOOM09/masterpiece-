@extends('public.layout')
@section('title', __('Our Geography').' | '.__('Visit Jordan'))
@section('page_head')
<link href="/visit-jordan/pages/about/aboutCss/geography.css" rel="stylesheet"/>
@endsection
@section('content')
<main class="geoPage">
<!-- 01: Hero — the caption stays visible; no hover is needed. -->
<section aria-label="Stay in the Wadi Rum desert" class="geoHero">
<img alt="Desert camp beneath the mountains of Wadi Rum" class="geoHeroImage" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo1.png') }}"/>
<div class="geoHeroContent">
<span class="geoHeroLabel">
      {{ __('WADI RUM · SOUTHERN JORDAN') }}
     </span>
<h1>
      {{ __('Sleep Under the Desert Stars') }}
     </h1>
<p>
      {{ __('Stay in a desert camp surrounded by the mountains and wide open spaces of Wadi Rum.') }}
     </p>
</div>
</section>
<!-- 02: Introduction -->
<section class="geoIntroduction geoContainer">
<div class="geoBreadcrumb">
<span>
      {{ __('About Jordan / Our Geography') }}
     </span>
<span>
      {{ __('Explore Jordan') }}
     </span>
</div>
<div class="geoSectionIntro">
<h2>
      {{ __('Explore Jordan\'s Nature') }}
     </h2>
<p>{{ __('From sweeping deserts and green forests to the Red Sea, discover the extraordinary landscapes that shape Jordan.') }}</p>
</div>
<div class="geoNatureGrid">
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="{{ __('Wadi Rum Desert') }}" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo4.png') }}"/>
<div class="geoImageOverlay">
<h3>
        {{ __('Wadi Rum Desert') }}
       </h3>
<p class="geoPlaceLocation">
        {{ __('Wadi Rum, Southern Jordan') }}
       </p>
<p>
        {{ __('Red sand dunes rise between huge sandstone mountains in Wadi Rum. Walk across the soft sand, explore the desert by jeep, or watch the rocks turn gold and red as the sun sets.') }}
       </p>
</div>
</article>
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="The Dead Sea and its white salt shoreline" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/dead.png') }}"/>
<div class="geoImageOverlay">
<h3>
        {{ __('Dead Sea') }}
       </h3>
<p class="geoPlaceLocation">
        {{ __('Dead Sea, Western Jordan') }}
       </p>
<p>
        {{ __('The Dead Sea is famous for its extremely salty water, where visitors can float with ease. White salt crystals along the shore and views of the surrounding hills make this a special place.') }}
       </p>
</div>
</article>
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="{{ __('Ajloun Forests') }}" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo16.png') }}"/>
<div class="geoImageOverlay">
<h3>
        {{ __('Ajloun Forests') }}
       </h3>
<p class="geoPlaceLocation">
        {{ __('Ajloun Governorate, Northern Jordan') }}
       </p>
<p>
        {{ __('Ajloun is one of Jordan’s greenest areas, with wooded hills, fresh air, and peaceful walking trails. Its forests are a lovely place to enjoy nature, especially in spring.') }}
       </p>
</div>
</article>
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="{{ __('Wadi Bin Hammad') }}" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo2.png') }}"/>
<div class="geoImageOverlay">
<h3>
        {{ __('Wadi Bin Hammad') }}
       </h3>
<p class="geoPlaceLocation">
        {{ __('Wadi Bin Hammad, Karak Governorate') }}
       </p>
<p>
        {{ __('This beautiful canyon has flowing water, tall rock walls, and plants growing along the stream. Walking between its cliffs is a refreshing way to discover a greener side of Jordan.') }}
       </p>
</div>
</article>
</div>
</section>
<!-- 03: Geography facts -->
<section aria-label="Quick geography facts" class="geoFacts geoContainer">
<article class="geoFact">
<span aria-hidden="true" class="geoFactSymbol">
      ◇
     </span>
<h2>
      {{ __('Different Landscapes') }}
     </h2>
<p>
      {{ __('Forests, deserts, canyons, mountains and seas.') }}
     </p>
</article>
<article class="geoFact">
<span aria-hidden="true" class="geoFactSymbol">
      ⌖
     </span>
<h2>
      {{ __('Great Location') }}
     </h2>
<p>
      {{ __('Jordan connects many beautiful places in the Middle East.') }}
     </p>
</article>
<article class="geoFact">
<span aria-hidden="true" class="geoFactSymbol">
      ☀
     </span>
<h2>
      {{ __('Changing Weather') }}
     </h2>
<p>
      {{ __('Warm summers and cooler winters across the country.') }}
     </p>
</article>
</section>
<!-- 04: Forests, heritage, and weather -->
<section class="geoHighlights geoContainer" id="geoClimate">
<div class="geoHighlightGrid">
<article class="geoHighlightCard">
<figure class="geoPlace geoHighlightPhoto" tabindex="0">
<img decoding="async" alt="{{ __('Barqash Forests') }}" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo5.png') }}"/>
<figcaption class="geoOverlay">
<span class="geoPlaceLocation">
         {{ __('Barqash, Northern Jordan') }}
        </span>

<h3>
         {{ __('Barqash Forests') }}
        </h3>
<p>
         {{ __('The Barqash forests cover rolling northern hills with trees and wild plants. Follow quiet paths, enjoy the shade, and look out over green valleys away from the busy city.') }}
        </p>
</figcaption>
</figure>
<div class="geoHighlightBody">
<h2>
        {{ __('Weather in Jordan') }}
       </h2>
<p>
        {{ __('Jordan has sunny summers and cooler winters. The weather is different across the country.') }}
       </p>
<a class="geoOutlineButton" href="https://www.arabiaweather.com/en/weather-forecast/amman/1797/jo" rel="noopener noreferrer" target="_blank">
        {{ __('Check the Weather ↗') }}
       </a>
</div>
</article>
<article class="geoHighlightCard">
<figure class="geoPlace geoHighlightPhoto" tabindex="0">
<img decoding="async" alt="{{ __('Iraq Al-Amir') }}" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo13.png') }}"/>
<figcaption class="geoOverlay">
<span class="geoPlaceLocation">
         {{ __('West of Amman, Jordan') }}
        </span>

<h3>
         {{ __('Iraq Al-Amir') }}
        </h3>
<p>
         {{ __('Iraq Al-Amir is a peaceful valley known for Qasr Al-Abd, an ancient stone building surrounded by green hills. It is a good stop for visitors who enjoy both nature and history.') }}
        </p>
</figcaption>
</figure>
<div class="geoHighlightBody">
<h2>
        {{ __('Nature and History') }}
       </h2>
<p>
        {{ __('Explore forests, valleys, and amazing historic places.') }}
       </p>
<a class="geoOutlineButton" href="/about/history">
        {{ __('Explore History →') }}
       </a>
</div>
</article>
</div>
</section>
<!-- 05: Desert — a separate image section -->
<section class="geoDesert geoContainer" id="geoDesert">
<div class="geoSectionIntro">
<h2>
      {{ __('Discover Jordan\'s Desert') }}
     </h2>
<p>
      {{ __('Explore the red sands of Wadi Rum and the rocky desert near Petra.') }}
     </p>
</div>
<div class="geoDesertPhotos">
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="Wadi Rum Sand Dunes" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo4.png') }}"/>
<div class="geoImageOverlay">
<h3>
        {{ __('Wadi Rum Dunes') }}
       </h3>
<p class="geoPlaceLocation">
        {{ __('Wadi Rum, Southern Jordan') }}
       </p>
<p>
        {{ __('Red sand dunes rise between huge sandstone mountains in Wadi Rum. Walk across the soft sand, explore the desert by jeep, or watch the rocks turn gold and red as the sun sets.') }}
       </p>
</div>
</article>
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="{{ __('Petra Desert') }}" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo6.jpg') }}"/>
<div class="geoImageOverlay">
<h3>
        {{ __('Petra Desert') }}
       </h3>
<p class="geoPlaceLocation">
        {{ __('Petra, Ma’an Governorate') }}
       </p>
<p>
        {{ __('Petra is surrounded by dramatic sandstone mountains and narrow rocky passages. The natural desert landscape gives the ancient city its famous rose-red colors and beautiful views.') }}
       </p>
</div>
</article>
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="Glamping dome under the stars in Wadi Rum" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo7.jpg') }}"/>
<div class="geoImageOverlay">
<h3>{{ __('Wadi Rum by Night') }}</h3>
<p class="geoPlaceLocation">
        {{ __('Wadi Rum, Aqaba Governorate') }}
       </p>
<p>{{ __('As night falls, the desert sky reveals brilliant stars above sandstone cliffs. A stay in Wadi Rum lets travellers experience the silence and beauty of the desert after dark.') }}</p>
</div>
</article>
</div>
</section>
<!-- 06: Seas, natural wonders and historic places -->
<section class="geoWaters geoContainer" id="geoWaters">
<!-- Seas & Shores -->
<div class="geoSectionIntro" id="geoSeas">
<h2>
      {{ __('Seas & Shores') }}
     </h2>
<p>
      {{ __('Explore Jordan\'s beautiful seas, beaches, and marine life.') }}
     </p>
</div>
<div class="geoWaterCards geoSeasCards">
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="Red Sea in Aqaba" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo3.png') }}"/>
<div class="geoImageOverlay">
<h3>
        {{ __('The Red Sea') }}
       </h3>
<p class="geoPlaceLocation">
        {{ __('Aqaba, Southern Jordan') }}
       </p>
<p>
        {{ __('Aqaba sits beside the Red Sea, Jordan’s gateway to warm blue water and sandy shores. People visit to swim, take boat trips, and enjoy the mountains rising behind the coast.') }}
       </p>
</div>
</article>
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="Aqaba waterfront" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo8.jpg') }}"/>
<div class="geoImageOverlay">
<h3>
        {{ __('Aqaba Waterfront') }}
       </h3>
<p class="geoPlaceLocation">
        {{ __('Aqaba Waterfront, Southern Jordan') }}
       </p>
<p>
        {{ __('From the waterfront in Aqaba, you can see boats crossing the Red Sea and mountains around the bay. It is a relaxing place for an evening walk and a view of the city lights.') }}
       </p>
</div>
</article>
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="Coral reefs near Aqaba" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo9.jpg') }}"/>
<div class="geoImageOverlay">
<h3>
        {{ __('Aqaba Coral Reefs') }}
       </h3>
<p class="geoPlaceLocation">
        {{ __('Red Sea, Aqaba') }}
       </p>
<p>
        {{ __('The waters near Aqaba are home to colorful coral reefs and many kinds of fish. Visitors can explore this underwater world by snorkeling or diving while helping protect the delicate marine life.') }}
       </p>
</div>
</article>
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="A campfire on a sandy shore at sunset" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo11.jpg') }}"/>
<div class="geoImageOverlay"><h3>{{ __('An Evening by the Water') }}</h3><p class="geoPlaceLocation">{{ __('Jordan’s shores') }}</p><p>{{ __('Evenings by the water invite visitors to slow down, enjoy the changing colours of the sky and experience a quieter side of the Kingdom.') }}</p></div>
</article></div>
<!-- Natural Wonders -->
<div class="geoSectionIntro geoSubsectionTitle" id="geoNatural">
<h2>
      {{ __('Natural Wonders') }}
     </h2>
<p>
      {{ __('Visit the valleys, rivers, and natural beauty of Jordan.') }}
     </p>
</div>
<div class="geoWaterCards">
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="Wadi Mujib waterfall" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo10.jpg') }}"/>
<div class="geoImageOverlay">
<h3>
        {{ __('Wadi Mujib') }}
       </h3>
<p class="geoPlaceLocation">
        {{ __('Wadi Mujib, Near the Dead Sea') }}
       </p>
<p>
        {{ __('Wadi Mujib is a deep rocky canyon where water flows between tall cliffs. Some trails take visitors through pools and waterfalls, creating an exciting nature experience when conditions are safe.') }}
       </p>
</div>
</article>
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="The Dead Sea and its white salt shoreline" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/dead.png') }}"/>
<div class="geoImageOverlay">
<h3>
        {{ __('The Dead Sea') }}
       </h3>
<p class="geoPlaceLocation">
        {{ __('Dead Sea, Western Jordan') }}
       </p>
<p>
        {{ __('The Dead Sea is famous for its extremely salty water, where visitors can float with ease. White salt crystals along the shore and views of the surrounding hills make this a special place.') }}
       </p>
</div>
</article>
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="Lion in a managed wildlife setting, not a species living wild in modern Jordan" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo17.png') }}"/>
<div class="geoImageOverlay"><h3>{{ __('Wildlife & Conservation') }}</h3><p class="geoPlaceLocation">{{ __('Nature and wildlife experiences') }}</p><p>{{ __('Jordan has important protected ecosystems and opportunities to learn about wildlife. When visiting wildlife facilities, choose responsible operators that put animal welfare first.') }}</p></div>
</article></div>
<!-- Historic Places: replaces Coastal Places -->
<div class="geoSectionIntro geoSubsectionTitle" id="geoHistoric">
<h2>{{ __('Desert Castles of Jordan') }}</h2>
<p>{{ __('Discover historic desert buildings and ancient routes across Jordan, from Umayyad palaces to old caravan forts.') }}</p>
</div>
<div class="geoCastlesGrid">
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="{{ __('Qasr Amra') }}" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo12.jpg') }}"/>
<div class="geoImageOverlay">
<h3>
        {{ __('Qasr Amra') }}
       </h3>
<p class="geoPlaceLocation">
        {{ __('Qasr Amra, Eastern Jordan near Azraq') }}
       </p>
<p>
        {{ __('Qasr Amra is a small historic desert building from the Umayyad period. It is well known for the old wall paintings inside, which offer a rare look at art and life many centuries ago.') }}
       </p>
</div>
</article>

<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="{{ __('Qatrana Castle') }}" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo14.png') }}"/>
<div class="geoImageOverlay">
<h3>
        {{ __('Qatrana Castle') }}
       </h3>
<p class="geoPlaceLocation">
        {{ __('Qatrana, Karak Governorate') }}
       </p>
<p>
        {{ __('Qatrana Castle is a historic stone fort along an old travel route through Jordan. Its simple strong walls recall the journeys of traders and pilgrims who crossed the region.') }}
       </p>
</div>
</article>
<article class="geoImageCard" tabindex="0">
<img decoding="async" alt="{{ __('Qasr Kharana') }}" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/geographyImage/geo15.jpg') }}"/>
<div class="geoImageOverlay">
<h3>
        {{ __('Qasr Kharana') }}
       </h3>
<p class="geoPlaceLocation">
        {{ __('Eastern Desert, Jordan') }}
       </p>
<p>
        {{ __('Qasr Kharana stands alone on the desert plain, with thick walls and corner towers. This early Islamic building is one of Jordan’s most recognizable desert landmarks.') }}
       </p>
</div>
</article>
</div>
</section>
<!-- 07: Climate summary -->
<section class="travelInfoSection" id="travelInformation">
<h2 class="travelInfoTitle">
     {{ __('Things to Know Before Traveling') }}
    </h2>
<div class="travelInfoGrid">
<!-- Getting Here -->
<article class="travelInfoItem">
<div class="travelInfoIcon">
<svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewbox="0 0 64 64">
<path d="M32 5c-2 0-3 3-3 6v19L9 42v8l20-7v10l-7 5v4l10-4 10 4v-4l-7-5V43l20 7v-8L35 30V11c0-3-1-6-3-6Z">
</path>
</svg>
</div>
<h3>
       {{ __('Getting Here') }}
      </h3>
<p>
       {{ __('Planning your trip to Jordan? Discover how to reach our beautiful country.') }}
      </p>
<a class="travelInfoLink" href="/plan/getting-here">
       {{ __('Read More →') }}
      </a>
</article>
<!-- Travel Tips -->
<article class="travelInfoItem">
<div class="travelInfoIcon">
<svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewbox="0 0 64 64">
<path d="M7 16 24 9l16 7 17-7v39l-17 7-16-7-17 7V16Z">
</path>
<path d="M24 9v39M40 16v39">
</path>
<circle cx="40" cy="25" r="5">
</circle>
<path d="M40 30v9">
</path>
</svg>
</div>
<h3>
       {{ __('Travel Tips') }}
      </h3>
<p>
       {{ __('Make the most of your visit with helpful travel advice and essential information.') }}
      </p>
<span class="travelInfoPending" title="Travel Tips page is coming soon">
       {{ __('Read More →') }}
      </span>
</article>
<!-- Getting Around -->
<article class="travelInfoItem">
<div class="travelInfoIcon">
<svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewbox="0 0 64 64">
<path d="M9 55V21l15-7v41M24 55V7l17 6v42M41 55V27l14-6v34">
</path>
<path d="M15 29v3m0 7v3m15-25v3m6-3v3m-6 8v3m6-3v3m-6 8v3m6-3v3m11-10v3m0 7v3">
</path>
</svg>
</div>
<h3>
       {{ __('Getting Around') }}
      </h3>
<p>
       {{ __('Explore Jordan with ease using transportation options across the country.') }}
      </p>
<a class="travelInfoLink" href="/plan/getting-around">
       {{ __('Read More →') }}
      </a>
</article>
</div>
</section>
</main>

<script defer="" src="/visit-jordan/pages/about/aboutJs/geography.js"></script>
@endsection
