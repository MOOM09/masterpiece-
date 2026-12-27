@extends('public.layout')
@section('title', __('Our Culture & Traditions').' | '.__('Visit Jordan'))
@section('page_head')
<link rel="stylesheet" href="{{ asset('visit-jordan/pages/about/aboutCss/culture.css') }}?v=4">
@endsection
@section('content')
@php
$content = \App\Support\PublicContent::class;
@endphp
@php
$layoutRows = [["Faith, family & festive moments.","/visit-jordan/pages/about/aboutImage/cultureImage/religiousTraditions.png"],["A welcome you can feel.","/visit-jordan/pages/about/aboutImage/cultureImage/bedouinTent.png"],["Where every wedding tells a story.","/visit-jordan/pages/about/aboutImage/cultureImage/weddingsCelebrations.png"],["Heritage, woven by hand.","/visit-jordan/pages/about/aboutImage/cultureImage/traditionalClothing.png"],["The rhythm of our roots.","/visit-jordan/pages/about/aboutImage/cultureImage/folkMusicDance.png"],["Made by hand. Remembered forever.","/visit-jordan/pages/about/aboutImage/cultureImage/mosaicCraft.png"],["One flag. Many shared moments.","/visit-jordan/pages/about/aboutImage/cultureImage/independenceDay.png"],["Pull up a seat. You're welcome here.","/visit-jordan/pages/about/aboutImage/cultureImage/diningEtiquette.png"]];
$usedTraditionIds = [];
@endphp
<main class="culturePage" id="pageTop">
    <!-- Cover -->
    <section class="cultureHero" aria-labelledby="cultureHeroTitle">
        <img class="cultureHeroImage" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/cultureImage/socialTraditions.png') }}" alt="Jordanian Bedouin hospitality and Arabic coffee in a traditional tent" loading="eager" decoding="async">
        <div class="cultureHeroOverlay"></div>
        <div class="cultureHeroInner cultureContainer">
            <span class="cultureEyebrow cultureEyebrowLight"><span class="cultureLine"></span> {{ __('THE HEART OF JORDAN') }}</span>
            <h1 id="cultureHeroTitle">{{ __('More Than a Place.') }}<br><em>{{ __('A Way of Life.') }}</em></h1>
            <p>{{ __('From a warm cup of Arabic coffee to the rhythm of the dabke, discover the traditions, celebrations and everyday gestures that make Jordan feel like home.') }}</p>
            <a class="cultureHeroLink" href="#ourCulture">{{ __('Explore Our Culture') }} <span aria-hidden="true">↘</span></a>
        </div>
        <div class="cultureHeroBottom" aria-hidden="true"><span>{{ __('OUR CULTURE & TRADITIONS') }}</span><span>{{ __('SCROLL TO DISCOVER') }} <b>↓</b></span></div>
    </section>

    <nav class="cultureBreadcrumb cultureContainer" aria-label="Breadcrumb">
        <a href="/">{{ __('Home') }}</a><span>/</span><span>{{ __('About') }}</span><span>/</span><strong>{{ __('Our Traditions') }}</strong>
    </nav>

    <!-- Intro -->
    <section class="cultureIntroduction cultureContainer" id="ourCulture" aria-labelledby="cultureIntroTitle">
        <div class="cultureIntroHeading"><span class="cultureEyebrow">{{ __('ROOTED IN HISTORY · ALIVE TODAY') }}</span><h2 id="cultureIntroTitle">{{ __('The soul of Jordan lives') }} <em>{{ __('in its people.') }}</em></h2></div>
        <div class="cultureIntroBody"><p>{{ __('Jordanian culture is shaped by generations of hospitality, faith, family and creativity. From Bedouin traditions and village gatherings to the celebrations of modern cities, every custom tells a story of belonging.') }}</p><p>{{ __('Explore eight expressions of our living heritage — and the small details that turn a visit into a connection.') }}</p></div>
<div class="cultureCategoryIndex" aria-label="Jump to a tradition">
            <a href="#faith">{{ __('Faith & Celebrations') }} <span>↗</span></a>
            <a href="#hospitality">{{ __('Hospitality') }} <span>↗</span></a>
            <a href="#weddings">{{ __('Weddings') }} <span>↗</span></a>
            <a href="#clothing">{{ __('Traditional Dress') }} <span>↗</span></a>
            <a href="#music">{{ __('Music & Dance') }} <span>↗</span></a>
            <a href="#crafts">{{ __('Traditional Crafts') }} <span>↗</span></a>
            <a href="#national">{{ __('National Moments') }} <span>↗</span></a>
            <a href="#table">{{ __('Around the Table') }} <span>↗</span></a>
        </div>
    </section>

    <!-- 01 Faith -->
    @php
$tradition = $traditions->getCollection()->first(fn ($t) => !in_array($t->id,$usedTraditionIds,true) && (($t->name['en'] ?? '') === $layoutRows[0][0] || in_array($layoutRows[0][1],$t->images ?? [],true)));
@endphp
@if($tradition)
@php
$usedTraditionIds[]=$tradition->id;
$paragraphs=preg_split('/\r?\n\s*\r?\n/', $content::text($tradition->description), -1, PREG_SPLIT_NO_EMPTY);
@endphp
<section class="cultureSection cultureFaith" id="faith" aria-labelledby="faithTitle">
        <div class="cultureContainer">
            <div class="cultureSectionHeader"><div><span class="cultureEyebrow">{{ __('01 / 08 — OUR FAITH') }}</span><h2 id="faithTitle">{{ $content::text($tradition->name) }}</h2></div><p>{{ $paragraphs[0] ?? '' }}</p></div>
            <div class="cultureFaithGrid">
                <article class="cultureFeatureCard cultureFeatureCardTall">
                    <img class="cultureFeatureImage" src="{{ $content::image($tradition->images) }}" alt="A mosque illuminated in Jordan at night" loading="lazy" decoding="async">
                    <div class="cultureImageShade"></div>
                    <div class="cultureFeatureCaption"><span>{{ __('THE RHYTHM OF DAILY LIFE') }}</span><h3>{{ __('Prayer & Spiritual Life') }}</h3><p>{{ $paragraphs[1] ?? '' }}</p></div>
                </article>
                <article class="cultureFeatureCard">
                    <img class="cultureFeatureImage" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/cultureImage/ramadanIftar.png') }}" alt="An evening Ramadan iftar gathering in Jordan" loading="lazy" decoding="async">
                    <div class="cultureImageShade"></div>
                    <div class="cultureFeatureCaption"><span>{{ __('THE HOLY MONTH') }}</span><h3>{{ __('Ramadan & Iftar') }}</h3><p>{{ $paragraphs[2] ?? '' }}</p></div>
                </article>
                <article class="cultureFeatureCard">
                    <img class="cultureFeatureImage" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/cultureImage/eidTraditions.png') }}" alt="Traditional Eid sweets and maamoul" loading="lazy" decoding="async">
                    <div class="cultureImageShade"></div>
                    <div class="cultureFeatureCaption"><span>{{ __('TIME TOGETHER') }}</span><h3>{{ __('Eid Celebrations') }}</h3><p>{{ $paragraphs[3] ?? '' }}</p></div>
                </article>
            </div>
            <p class="cultureSectionNote">{{ $paragraphs[4] ?? '' }}</p>
        </div>
    @if(count($paragraphs)>5)<div class="cultureContainer">@foreach(array_slice($paragraphs,5) as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>@endif</section>
@endif

    <!-- 02 Hospitality -->
    @php
$tradition = $traditions->getCollection()->first(fn ($t) => !in_array($t->id,$usedTraditionIds,true) && (($t->name['en'] ?? '') === $layoutRows[1][0] || in_array($layoutRows[1][1],$t->images ?? [],true)));
@endphp
@if($tradition)
@php
$usedTraditionIds[]=$tradition->id;
$paragraphs=preg_split('/\r?\n\s*\r?\n/', $content::text($tradition->description), -1, PREG_SPLIT_NO_EMPTY);
@endphp
<section class="cultureSection cultureHospitality" id="hospitality" aria-labelledby="hospitalityTitle">
        <div class="cultureContainer">
            <div class="cultureHospitalityGrid">
                <div class="cultureHospitalityCopy"><span class="cultureEyebrow cultureEyebrowLight">{{ __('02 / 08 — SOCIAL TRADITIONS') }}</span><h2 id="hospitalityTitle">{{ $content::text($tradition->name) }}</h2><p>{{ $paragraphs[0] ?? '' }}</p>
                    <div class="cultureCustom"><span class="cultureCustomIndex">01</span><div><h3>{{ __('Arabic Coffee') }}</h3><p>{{ $paragraphs[1] ?? '' }}</p></div></div>
                    <div class="cultureCustom"><span class="cultureCustomIndex">02</span><div><h3>{{ __('Bedouin Tents') }}</h3><p>{{ $paragraphs[2] ?? '' }}</p></div></div>
                    <div class="cultureCustom"><span class="cultureCustomIndex">03</span><div><h3>{{ __('Family & Community') }}</h3><p>{{ $paragraphs[3] ?? '' }}</p></div></div>
                </div>
                <div class="cultureHospitalityPhotos">
                    <div class="cultureHospitalityMain"><img class="culturePhotoFill" src="{{ $content::image(isset($tradition->images[0]) ? [$tradition->images[0]] : [], 'visit-jordan/pages/about/aboutImage/cultureImage/bedouinTent.png') }}" alt="A traditional Bedouin tent in the Jordanian desert" loading="lazy" decoding="async"></div>
                    <div class="cultureHospitalityInset"><img class="culturePhotoFill" src="{{ $content::image(isset($tradition->images[1]) ? [$tradition->images[1]] : [], 'visit-jordan/pages/about/aboutImage/cultureImage/arabicCoffee.png') }}" alt="Arabic coffee dallah with finjan cups and dates" loading="lazy" decoding="async"></div>
                    <span class="culturePhotoTag">{{ __('A CUP OF COFFEE, A STORY TO SHARE') }}</span>
                </div>
            </div>
        </div>
    @include('public.partials.culture-extra-paragraphs', ['paragraphs' => $paragraphs])
</section>
@endif

    <!-- 03 Weddings -->
    @php
$tradition = $traditions->getCollection()->first(fn ($t) => !in_array($t->id,$usedTraditionIds,true) && (($t->name['en'] ?? '') === $layoutRows[2][0] || in_array($layoutRows[2][1],$t->images ?? [],true)));
@endphp
@if($tradition)
@php
$usedTraditionIds[]=$tradition->id;
$paragraphs=preg_split('/\r?\n\s*\r?\n/', $content::text($tradition->description), -1, PREG_SPLIT_NO_EMPTY);
@endphp
<section class="cultureSection cultureWeddings" id="weddings" aria-labelledby="weddingsTitle">
        <div class="cultureContainer">
            <div class="cultureSectionHeader"><div><span class="cultureEyebrow">{{ __('03 / 08 — LIFE\'S CELEBRATIONS') }}</span><h2 id="weddingsTitle">{{ $content::text($tradition->name) }}</h2></div><p>{{ $paragraphs[0] ?? '' }}</p></div>
            <div class="cultureWeddingLayout">
                <div class="cultureWeddingPhoto"><img class="culturePhotoFill" src="{{ $content::image($tradition->images) }}" alt="A traditional Jordanian wedding celebration" loading="lazy" decoding="async"><div class="cultureWeddingPhotoText"><span>{{ __('LOVE · FAMILY · COMMUNITY') }}</span><h3>{{ __('Moments worth celebrating together.') }}</h3></div></div>
                <div class="cultureWeddingSteps">
                    <article><span>01</span><h3>{{ __('The Jahah') }}</h3><p>{{ $paragraphs[1] ?? '' }}</p></article>
                    <article><span>02</span><h3>{{ __('Henna Night') }}</h3><p>{{ $paragraphs[2] ?? '' }}</p></article>
                    <article><span>03</span><h3>{{ __('Zaffeh & Dabke') }}</h3><p>{{ $paragraphs[3] ?? '' }}</p></article>
                    <div class="cultureWeddingMini"><img class="culturePhotoFill" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/cultureImage/jordanianDabke.png') }}" alt="Jordanian dabke dancers performing in traditional dress" loading="lazy" decoding="async"></div>
                </div>
            </div>
        </div>
    @include('public.partials.culture-extra-paragraphs', ['paragraphs' => $paragraphs])
</section>
@endif

    <!-- 04 Clothing -->
    @php
$tradition = $traditions->getCollection()->first(fn ($t) => !in_array($t->id,$usedTraditionIds,true) && (($t->name['en'] ?? '') === $layoutRows[3][0] || in_array($layoutRows[3][1],$t->images ?? [],true)));
@endphp
@if($tradition)
@php
$usedTraditionIds[]=$tradition->id;
$paragraphs=preg_split('/\r?\n\s*\r?\n/', $content::text($tradition->description), -1, PREG_SPLIT_NO_EMPTY);
@endphp
<section class="cultureSection cultureClothing" id="clothing" aria-labelledby="clothingTitle">
        <div class="cultureContainer cultureClothingGrid">
            <div class="cultureClothingImages">
                <div class="cultureClothingBig"><img class="culturePhotoFill" src="{{ $content::image($tradition->images) }}" alt="A woman in traditional embroidered Jordanian dress" loading="lazy" decoding="async"></div>
                <div class="cultureClothingSmall"><img class="culturePhotoFill" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/cultureImage/jordanianDress.png') }}" alt="Jordanian woman in regional heritage clothing" loading="lazy" decoding="async"></div>
                <span class="cultureVerticalCaption">{{ __('THREADS OF IDENTITY · STORIES IN EVERY STITCH') }}</span>
            </div>
            <div class="cultureClothingCopy"><span class="cultureEyebrow">{{ __('04 / 08 — TRADITIONAL CLOTHING') }}</span><h2 id="clothingTitle">{{ $content::text($tradition->name) }}</h2><p>{{ $paragraphs[0] ?? '' }}</p>
                <div class="cultureClothingDetail"><span class="cultureDetailIcon">✦</span><div><h3>{{ __('Embroidered Dresses') }}</h3><p>{{ $paragraphs[1] ?? '' }}</p></div></div>
                <div class="cultureClothingDetail"><span class="cultureDetailIcon">✦</span><div><h3>{{ __('Shemagh & Agal') }}</h3><p>{{ $paragraphs[2] ?? '' }}</p></div></div>
                <div class="cultureClothingDetail"><span class="cultureDetailIcon">✦</span><div><h3>{{ __('The Bisht & Traditional Robes') }}</h3><p>{{ $paragraphs[3] ?? '' }}</p></div></div>
            </div>
        </div>
    @include('public.partials.culture-extra-paragraphs', ['paragraphs' => $paragraphs])
</section>
@endif

    <!-- 05 Music -->
    @php
$tradition = $traditions->getCollection()->first(fn ($t) => !in_array($t->id,$usedTraditionIds,true) && (($t->name['en'] ?? '') === $layoutRows[4][0] || in_array($layoutRows[4][1],$t->images ?? [],true)));
@endphp
@if($tradition)
@php
$usedTraditionIds[]=$tradition->id;
$paragraphs=preg_split('/\r?\n\s*\r?\n/', $content::text($tradition->description), -1, PREG_SPLIT_NO_EMPTY);
@endphp
<section class="cultureSection cultureMusic" id="music" aria-labelledby="musicTitle">
        <div class="cultureContainer">
            <div class="cultureMusicTop"><div><span class="cultureEyebrow cultureEyebrowLight">{{ __('05 / 08 — MUSIC & MOVEMENT') }}</span><h2 id="musicTitle">{{ $content::text($tradition->name) }}</h2></div><p>{{ $paragraphs[0] ?? '' }}</p></div>
            <div class="cultureMusicGrid">
                <article class="cultureMusicVisual"><img class="culturePhotoFill" src="{{ $content::image($tradition->images) }}" alt="Traditional Jordanian folk musicians at a gathering" loading="lazy" decoding="async"><div class="cultureMusicLabel">{{ __('SONGS THAT CARRY HISTORY') }}</div></article>
                <article class="cultureMusicVisual"><img class="culturePhotoFill" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/cultureImage/jordanianDabke.png') }}" alt="Jordanian folk dabke group dancing" loading="lazy" decoding="async"><div class="cultureMusicLabel">{{ __('STEPS WE SHARE') }}</div></article>
                <div class="cultureMusicTypes"><div><span>01</span><h3>{{ __('Dabke') }}</h3><p>{{ $paragraphs[1] ?? '' }}</p></div><div><span>02</span><h3>{{ __('Al-Samer') }}</h3><p>{{ $paragraphs[2] ?? '' }}</p></div><div><span>03</span><h3>{{ __('Rababa & Desert Songs') }}</h3><p>{{ $paragraphs[3] ?? '' }}</p></div></div>
            </div>
        </div>
    @include('public.partials.culture-extra-paragraphs', ['paragraphs' => $paragraphs])
</section>
@endif

    <!-- 06 Crafts -->
    @php
$tradition = $traditions->getCollection()->first(fn ($t) => !in_array($t->id,$usedTraditionIds,true) && (($t->name['en'] ?? '') === $layoutRows[5][0] || in_array($layoutRows[5][1],$t->images ?? [],true)));
@endphp
@if($tradition)
@php
$usedTraditionIds[]=$tradition->id;
$paragraphs=preg_split('/\r?\n\s*\r?\n/', $content::text($tradition->description), -1, PREG_SPLIT_NO_EMPTY);
@endphp
<section class="cultureSection cultureCrafts" id="crafts" aria-labelledby="craftsTitle">
        <div class="cultureContainer">
            <div class="cultureSectionHeader"><div><span class="cultureEyebrow">{{ __('06 / 08 — HANDMADE HERITAGE') }}</span><h2 id="craftsTitle">{{ $content::text($tradition->name) }}</h2></div><p>{{ $paragraphs[0] ?? '' }}</p></div>
            <div class="cultureCraftsGallery">
                <article class="cultureCraftItem cultureCraftItemLarge"><img class="culturePhotoFill" src="{{ $content::image($tradition->images) }}" alt="A Jordanian artisan creating traditional mosaics" loading="lazy" decoding="async"><div><span>{{ __('MADABA & BEYOND') }}</span><h3>{{ __('The Art of Mosaics') }}</h3><p>{{ $paragraphs[1] ?? '' }}</p></div></article>
                <article class="cultureCraftItem"><img class="culturePhotoFill" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/cultureImage/traditionalCrafts.png') }}" alt="Jordanian artisan working on a handmade ceramic or decorative craft" loading="lazy" decoding="async"><div><span>{{ __('SKILLED HANDS') }}</span><h3>{{ __('Handmade Crafts') }}</h3><p>{{ $paragraphs[2] ?? '' }}</p></div></article>
                <article class="cultureCraftItem"><img class="culturePhotoFill" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/cultureImage/heroFsefsa.png') }}" alt="An intricate historical mosaic design from Jordan" loading="lazy" decoding="async"><div><span>{{ __('COLOURS OF THE PAST') }}</span><h3>{{ __('Stories in Stone') }}</h3><p>{{ $paragraphs[3] ?? '' }}</p></div></article>
            </div>
        </div>
    @include('public.partials.culture-extra-paragraphs', ['paragraphs' => $paragraphs])
</section>
@endif

    <!-- 07 National celebrations -->
    @php
$tradition = $traditions->getCollection()->first(fn ($t) => !in_array($t->id,$usedTraditionIds,true) && (($t->name['en'] ?? '') === $layoutRows[6][0] || in_array($layoutRows[6][1],$t->images ?? [],true)));
@endphp
@if($tradition)
@php
$usedTraditionIds[]=$tradition->id;
$paragraphs=preg_split('/\r?\n\s*\r?\n/', $content::text($tradition->description), -1, PREG_SPLIT_NO_EMPTY);
@endphp
<section class="cultureSection cultureNational" id="national" aria-labelledby="nationalTitle">
        <div class="cultureContainer">
            <div class="cultureNationalIntro"><span class="cultureEyebrow cultureEyebrowLight">{{ __('07 / 08 — NATIONAL PRIDE') }}</span><h2 id="nationalTitle">{{ $content::text($tradition->name) }}</h2><p>{{ $paragraphs[0] ?? '' }}</p></div>
            <div class="cultureNationalGallery">
                <div class="cultureNationalBig"><img class="culturePhotoFill" src="{{ $content::image($tradition->images) }}" alt="Jordanian Independence Day parade with national flags" loading="lazy" decoding="async"><div><span>{{ __('INDEPENDENCE DAY') }}</span><h3>{{ __('25 May') }}</h3></div></div>
                <div class="cultureNationalSmall"><img class="culturePhotoFill" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/cultureImage/nationalCelebrations.png') }}" alt="Jordanians celebrating with national flags" loading="lazy" decoding="async"><div><span>{{ __('JORDAN\'S SHARED SPIRIT') }}</span><h3>{{ __('Celebrating Together') }}</h3></div></div>
            </div>
            <p class="cultureNationalFoot">{{ $paragraphs[1] ?? '' }}</p>
        </div>
    @if(count($paragraphs)>2)<div class="cultureContainer">@foreach(array_slice($paragraphs,2) as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>@endif</section>
@endif

    <!-- 08 Dining -->
    @php
$tradition = $traditions->getCollection()->first(fn ($t) => !in_array($t->id,$usedTraditionIds,true) && (($t->name['en'] ?? '') === $layoutRows[7][0] || in_array($layoutRows[7][1],$t->images ?? [],true)));
@endphp
@if($tradition)
@php
$usedTraditionIds[]=$tradition->id;
$paragraphs=preg_split('/\r?\n\s*\r?\n/', $content::text($tradition->description), -1, PREG_SPLIT_NO_EMPTY);
@endphp
<section class="cultureSection cultureDining" id="table" aria-labelledby="tableTitle">
        <div class="cultureContainer cultureDiningGrid">
            <div class="cultureDiningCopy"><span class="cultureEyebrow">{{ __('08 / 08 — AROUND THE TABLE') }}</span><h2 id="tableTitle">{{ $content::text($tradition->name) }}</h2><p>{{ $paragraphs[0] ?? '' }}</p>
                <div class="cultureDiningPoint"><span>01</span><div><h3>{{ __('Mansaf & Shared Meals') }}</h3><p>{{ $paragraphs[1] ?? '' }}</p></div></div>
                <div class="cultureDiningPoint"><span>02</span><div><h3>{{ __('Tea, Coffee & Conversation') }}</h3><p>{{ $paragraphs[2] ?? '' }}</p></div></div>
                <div class="cultureDiningPoint"><span>03</span><div><h3>{{ __('Food for Every Occasion') }}</h3><p>{{ $paragraphs[3] ?? '' }}</p></div></div>
                <a class="cultureOutlineLink" href="/about/cuisine">{{ __('Explore Jordanian Cuisine') }} <span aria-hidden="true">↗</span></a>
            </div>
            <div class="cultureDiningPhoto"><img class="culturePhotoFill" src="{{ $content::image($tradition->images) }}" alt="Traditional Jordanian mansaf shared as a family meal" loading="lazy" decoding="async"><div class="cultureDiningPhotoLabel">{{ __('THE TABLE IS ALWAYS BIG ENOUGH FOR ONE MORE') }}</div></div>
        </div>
    @include('public.partials.culture-extra-paragraphs', ['paragraphs' => $paragraphs])
</section>
@endif

    <!-- Visitor etiquette -->
    @foreach($traditions as $tradition)
@if(!in_array($tradition->id,$usedTraditionIds,true))<section class="cultureSection" id="tradition-{{ $tradition->id }}"><div class="cultureContainer cultureHospitalityGrid"><div><h2>{{ $content::text($tradition->name) }}</h2><p style="white-space:pre-line">{{ $content::text($tradition->description) }}</p></div><img class="culturePhotoFill" src="{{ $content::image($tradition->images) }}" alt="{{ $content::text($tradition->name) }}" loading="lazy"></div></section>@endif
@endforeach
@include('public.partials.pagination',['paginator'=>$traditions])
<section class="cultureEtiquette" aria-labelledby="etiquetteTitle">
        <div class="cultureContainer"><div class="cultureEtiquetteHeading"><span class="cultureEyebrow">{{ __('A LITTLE LOCAL KNOW-HOW') }}</span><h2 id="etiquetteTitle">{{ __('Visit with curiosity.') }} <em>{{ __('Leave with connections.') }}</em></h2></div>
            <div class="cultureEtiquetteGrid"><article><span aria-hidden="true">01 /</span><h3>{{ __('Accept the Welcome') }}</h3><p>{{ __('Take time to greet your hosts and enjoy the conversation. Hospitality is often part of the experience itself.') }}</p></article><article><span aria-hidden="true">02 /</span><h3>{{ __('Ask Before Photographing') }}</h3><p>{{ __('Seek permission before photographing people, homes or private celebrations.') }}</p></article><article><span aria-hidden="true">03 /</span><h3>{{ __('Respect Sacred Spaces') }}</h3><p>{{ __('Dress appropriately and follow local guidance when visiting places of worship.') }}</p></article></div>
        </div>
    </section>

    <section class="cultureEnding" aria-labelledby="cultureEndingTitle"><div class="cultureEndingVisual"><img class="culturePhotoFill" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/cultureImage/petra.png') }}" alt="Petra sandstone heritage landmark in Jordan" loading="lazy" decoding="async"></div><div class="cultureEndingShade"></div><div class="cultureEndingContent cultureContainer"><span class="cultureEyebrow cultureEyebrowLight">{{ __('THE STORY CONTINUES') }}</span><h2 id="cultureEndingTitle">{{ __('Come for the places.') }}<br><em>{{ __('Stay for the people.') }}</em></h2><p>{{ __('Discover the cities, landscapes and experiences that bring Jordan\'s culture to life.') }}</p><a href="/about/governorates">{{ __('Explore Our Governorates') }} <span aria-hidden="true">↗</span></a></div></section>
</main>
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
<span aria-label="Travel tips coming soon" class="travelInfoPending">
      {{ __('Coming Soon') }}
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
@endsection
