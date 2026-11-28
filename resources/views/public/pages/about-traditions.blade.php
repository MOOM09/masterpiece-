@extends('public.layout')
@section('title', 'Our Culture & Traditions | Visit Jordan')
@section('page_head')
<link rel="stylesheet" href="/visit-jordan/pages/about/aboutCss/culture.css">
@endsection
@section('content')
<main class="culturePage" id="pageTop">
    <!-- Cover -->
    <section class="cultureHero" aria-labelledby="cultureHeroTitle">
        <img class="cultureHeroImage" src="/visit-jordan/pages/about/aboutImage/cultureImage/socialTraditions.png" alt="Jordanian Bedouin hospitality and Arabic coffee in a traditional tent" loading="eager" decoding="async">
        <div class="cultureHeroOverlay"></div>
        <div class="cultureHeroInner cultureContainer">
            <span class="cultureEyebrow cultureEyebrowLight"><span class="cultureLine"></span> THE HEART OF JORDAN</span>
            <h1 id="cultureHeroTitle">More Than a Place.<br><em>A Way of Life.</em></h1>
            <p>From a warm cup of Arabic coffee to the rhythm of the dabke, discover the traditions, celebrations and everyday gestures that make Jordan feel like home.</p>
            <a class="cultureHeroLink" href="#ourCulture">Explore Our Culture <span aria-hidden="true">↘</span></a>
        </div>
        <div class="cultureHeroBottom" aria-hidden="true"><span>OUR CULTURE & TRADITIONS</span><span>SCROLL TO DISCOVER <b>↓</b></span></div>
    </section>

    <nav class="cultureBreadcrumb cultureContainer" aria-label="Breadcrumb">
        <a href="/">Home</a><span>/</span><span>About</span><span>/</span><strong>Our Traditions</strong>
    </nav>

    <!-- Intro -->
    <section class="cultureIntroduction cultureContainer" id="ourCulture" aria-labelledby="cultureIntroTitle">
        <div class="cultureIntroHeading"><span class="cultureEyebrow">ROOTED IN HISTORY · ALIVE TODAY</span><h2 id="cultureIntroTitle">The soul of Jordan lives <em>in its people.</em></h2></div>
        <div class="cultureIntroBody"><p>Jordanian culture is shaped by generations of hospitality, faith, family and creativity. From Bedouin traditions and village gatherings to the celebrations of modern cities, every custom tells a story of belonging.</p><p>Explore eight expressions of our living heritage — and the small details that turn a visit into a connection.</p></div>
        <div class="cultureCategoryIndex" aria-label="Jump to a tradition">
            <a href="#faith">Faith & Celebrations <span>↗</span></a>
            <a href="#hospitality">Hospitality <span>↗</span></a>
            <a href="#weddings">Weddings <span>↗</span></a>
            <a href="#clothing">Traditional Dress <span>↗</span></a>
            <a href="#music">Music & Dance <span>↗</span></a>
            <a href="#crafts">Traditional Crafts <span>↗</span></a>
            <a href="#national">National Moments <span>↗</span></a>
            <a href="#table">Around the Table <span>↗</span></a>
        </div>
    </section>

    <!-- 01 Faith -->
    <section class="cultureSection cultureFaith" id="faith" aria-labelledby="faithTitle">
        <div class="cultureContainer">
            <div class="cultureSectionHeader"><div><span class="cultureEyebrow">01 / 08 — OUR FAITH</span><h2 id="faithTitle">Faith, family & <em>festive moments.</em></h2></div><p>Across Jordan, religious occasions are a time for reflection, generosity, togetherness and traditions shared between generations.</p></div>
            <div class="cultureFaithGrid">
                <article class="cultureFeatureCard cultureFeatureCardTall">
                    <img class="cultureFeatureImage" src="/visit-jordan/pages/about/aboutImage/cultureImage/religiousTraditions.png" alt="A mosque illuminated in Jordan at night" loading="lazy" decoding="async">
                    <div class="cultureImageShade"></div>
                    <div class="cultureFeatureCaption"><span>THE RHYTHM OF DAILY LIFE</span><h3>Prayer & Spiritual Life</h3><p>The call to prayer, Friday gatherings and community worship are familiar parts of daily life for many Jordanians.</p></div>
                </article>
                <article class="cultureFeatureCard">
                    <img class="cultureFeatureImage" src="/visit-jordan/pages/about/aboutImage/cultureImage/ramadanIftar.png" alt="An evening Ramadan iftar gathering in Jordan" loading="lazy" decoding="async">
                    <div class="cultureImageShade"></div>
                    <div class="cultureFeatureCaption"><span>THE HOLY MONTH</span><h3>Ramadan & Iftar</h3><p>As the sun sets, families and neighbours gather to break their fast and share meals, visits and acts of kindness.</p></div>
                </article>
                <article class="cultureFeatureCard">
                    <img class="cultureFeatureImage" src="/visit-jordan/pages/about/aboutImage/cultureImage/eidTraditions.png" alt="Traditional Eid sweets and maamoul" loading="lazy" decoding="async">
                    <div class="cultureImageShade"></div>
                    <div class="cultureFeatureCaption"><span>TIME TOGETHER</span><h3>Eid Celebrations</h3><p>Eid al-Fitr and Eid al-Adha bring family visits, festive food, gifts and joyful gatherings.</p></div>
                </article>
            </div>
            <p class="cultureSectionNote"><strong>A country of many traditions.</strong> Jordan's Christian communities also celebrate Christmas, Easter and other religious occasions, adding to the country's rich cultural tapestry.</p>
        </div>
    </section>

    <!-- 02 Hospitality -->
    <section class="cultureSection cultureHospitality" id="hospitality" aria-labelledby="hospitalityTitle">
        <div class="cultureContainer">
            <div class="cultureHospitalityGrid">
                <div class="cultureHospitalityCopy"><span class="cultureEyebrow cultureEyebrowLight">02 / 08 — SOCIAL TRADITIONS</span><h2 id="hospitalityTitle">A welcome you <em>can feel.</em></h2><p>Hospitality is more than a custom in Jordan — it is a way of honouring others. Whether in a bustling home or a quiet desert camp, guests are often greeted with warmth, conversation and something to share.</p>
                    <div class="cultureCustom"><span class="cultureCustomIndex">01</span><div><h3>Arabic Coffee</h3><p>Served in small cups, often with dates. Traditionally, gently shaking the cup signals that you have had enough.</p></div></div>
                    <div class="cultureCustom"><span class="cultureCustomIndex">02</span><div><h3>Bedouin Tents</h3><p>The <em>beit al-sha'ar</em>, or house of hair, reflects traditions of shelter, storytelling and welcoming travellers.</p></div></div>
                    <div class="cultureCustom"><span class="cultureCustomIndex">03</span><div><h3>Family & Community</h3><p>Visiting relatives, gathering with neighbours and supporting one another remain important parts of social life.</p></div></div>
                </div>
                <div class="cultureHospitalityPhotos">
                    <div class="cultureHospitalityMain"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/bedouinTent.png" alt="A traditional Bedouin tent in the Jordanian desert" loading="lazy" decoding="async"></div>
                    <div class="cultureHospitalityInset"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/arabicCoffee.png" alt="Arabic coffee dallah with finjan cups and dates" loading="lazy" decoding="async"></div>
                    <span class="culturePhotoTag">A CUP OF COFFEE, A STORY TO SHARE</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 03 Weddings -->
    <section class="cultureSection cultureWeddings" id="weddings" aria-labelledby="weddingsTitle">
        <div class="cultureContainer">
            <div class="cultureSectionHeader"><div><span class="cultureEyebrow">03 / 08 — LIFE'S CELEBRATIONS</span><h2 id="weddingsTitle">Where every wedding <em>tells a story.</em></h2></div><p>Jordanian weddings blend music, family and regional customs in celebrations full of energy and meaning.</p></div>
            <div class="cultureWeddingLayout">
                <div class="cultureWeddingPhoto"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/weddingsCelebrations.png" alt="A traditional Jordanian wedding celebration" loading="lazy" decoding="async"><div class="cultureWeddingPhotoText"><span>LOVE · FAMILY · COMMUNITY</span><h3>Moments worth celebrating together.</h3></div></div>
                <div class="cultureWeddingSteps">
                    <article><span>01</span><h3>The Jahah</h3><p>A traditional family gathering in which representatives formally ask for a couple's engagement or marriage.</p></article>
                    <article><span>02</span><h3>Henna Night</h3><p>In some families and communities, a pre-wedding celebration with music, henna and loved ones.</p></article>
                    <article><span>03</span><h3>Zaffeh & Dabke</h3><p>Celebratory processions, lively songs and group dancing fill the occasion with joy.</p></article>
                    <div class="cultureWeddingMini"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/jordanianDabke.png" alt="Jordanian dabke dancers performing in traditional dress" loading="lazy" decoding="async"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 04 Clothing -->
    <section class="cultureSection cultureClothing" id="clothing" aria-labelledby="clothingTitle">
        <div class="cultureContainer cultureClothingGrid">
            <div class="cultureClothingImages">
                <div class="cultureClothingBig"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/traditionalClothing.png" alt="A woman in traditional embroidered Jordanian dress" loading="lazy" decoding="async"></div>
                <div class="cultureClothingSmall"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/jordanianDress.png" alt="Jordanian woman in regional heritage clothing" loading="lazy" decoding="async"></div>
                <span class="cultureVerticalCaption">THREADS OF IDENTITY · STORIES IN EVERY STITCH</span>
            </div>
            <div class="cultureClothingCopy"><span class="cultureEyebrow">04 / 08 — TRADITIONAL CLOTHING</span><h2 id="clothingTitle">Heritage, <em>woven by hand.</em></h2><p>Traditional clothing carries memories of place, family and craftsmanship. Across Jordan, embroidery patterns, fabrics and styles vary from one community to another.</p>
                <div class="cultureClothingDetail"><span class="cultureDetailIcon">✦</span><div><h3>Embroidered Dresses</h3><p>Detailed stitching, colours and motifs reflect regional styles and generations of skilled work.</p></div></div>
                <div class="cultureClothingDetail"><span class="cultureDetailIcon">✦</span><div><h3>Shemagh & Agal</h3><p>Headwear that remains a recognisable expression of Jordanian and broader Arab heritage.</p></div></div>
                <div class="cultureClothingDetail"><span class="cultureDetailIcon">✦</span><div><h3>The Bisht & Traditional Robes</h3><p>Garments often associated with formal occasions, celebrations and expressions of respect.</p></div></div>
            </div>
        </div>
    </section>

    <!-- 05 Music -->
    <section class="cultureSection cultureMusic" id="music" aria-labelledby="musicTitle">
        <div class="cultureContainer">
            <div class="cultureMusicTop"><div><span class="cultureEyebrow cultureEyebrowLight">05 / 08 — MUSIC & MOVEMENT</span><h2 id="musicTitle">The rhythm of <em>our roots.</em></h2></div><p>Music and dance bring people together, carrying stories across the desert, the villages and the cities of Jordan.</p></div>
            <div class="cultureMusicGrid">
                <article class="cultureMusicVisual"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/folkMusicDance.png" alt="Traditional Jordanian folk musicians at a gathering" loading="lazy" decoding="async"><div class="cultureMusicLabel">SONGS THAT CARRY HISTORY</div></article>
                <article class="cultureMusicVisual"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/jordanianDabke.png" alt="Jordanian folk dabke group dancing" loading="lazy" decoding="async"><div class="cultureMusicLabel">STEPS WE SHARE</div></article>
                <div class="cultureMusicTypes"><div><span>01</span><h3>Dabke</h3><p>A spirited group dance often performed at weddings and celebrations.</p></div><div><span>02</span><h3>Al-Samer</h3><p>Traditional communal performance combining poetry, singing and movement.</p></div><div><span>03</span><h3>Rababa & Desert Songs</h3><p>Melodies and verse associated with storytelling and Bedouin musical traditions.</p></div></div>
            </div>
        </div>
    </section>

    <!-- 06 Crafts -->
    <section class="cultureSection cultureCrafts" id="crafts" aria-labelledby="craftsTitle">
        <div class="cultureContainer">
            <div class="cultureSectionHeader"><div><span class="cultureEyebrow">06 / 08 — HANDMADE HERITAGE</span><h2 id="craftsTitle">Made by hand. <em>Remembered forever.</em></h2></div><p>Behind each mosaic, woven textile and handmade object is a craftsperson preserving traditions through patience and imagination.</p></div>
            <div class="cultureCraftsGallery">
                <article class="cultureCraftItem cultureCraftItemLarge"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/mosaicCraft.png" alt="A Jordanian artisan creating traditional mosaics" loading="lazy" decoding="async"><div><span>MADABA & BEYOND</span><h3>The Art of Mosaics</h3><p>Stone by stone, artisans keep a centuries-old visual tradition alive.</p></div></article>
                <article class="cultureCraftItem"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/traditionalCrafts.png" alt="Jordanian artisan working on a handmade ceramic or decorative craft" loading="lazy" decoding="async"><div><span>SKILLED HANDS</span><h3>Handmade Crafts</h3><p>Pottery, painting and other crafts reflect the creativity of local makers.</p></div></article>
                <article class="cultureCraftItem"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/heroFsefsa.png" alt="An intricate historical mosaic design from Jordan" loading="lazy" decoding="async"><div><span>COLOURS OF THE PAST</span><h3>Stories in Stone</h3><p>Patterns and symbols connect today's visitors with Jordan's layered history.</p></div></article>
            </div>
        </div>
    </section>

    <!-- 07 National celebrations -->
    <section class="cultureSection cultureNational" id="national" aria-labelledby="nationalTitle">
        <div class="cultureContainer">
            <div class="cultureNationalIntro"><span class="cultureEyebrow cultureEyebrowLight">07 / 08 — NATIONAL PRIDE</span><h2 id="nationalTitle">One flag. <em>Many shared moments.</em></h2><p>On national occasions, streets and public squares come alive with flags, music and a shared sense of pride.</p></div>
            <div class="cultureNationalGallery">
                <div class="cultureNationalBig"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/independenceDay.png" alt="Jordanian Independence Day parade with national flags" loading="lazy" decoding="async"><div><span>INDEPENDENCE DAY</span><h3>25 May</h3></div></div>
                <div class="cultureNationalSmall"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/nationalCelebrations.png" alt="Jordanians celebrating with national flags" loading="lazy" decoding="async"><div><span>JORDAN'S SHARED SPIRIT</span><h3>Celebrating Together</h3></div></div>
            </div>
            <p class="cultureNationalFoot">National occasions include Independence Day, Jordanian Flag Day and other community celebrations across the Kingdom.</p>
        </div>
    </section>

    <!-- 08 Dining -->
    <section class="cultureSection cultureDining" id="table" aria-labelledby="tableTitle">
        <div class="cultureContainer cultureDiningGrid">
            <div class="cultureDiningCopy"><span class="cultureEyebrow">08 / 08 — AROUND THE TABLE</span><h2 id="tableTitle">Pull up a seat. <em>You're welcome here.</em></h2><p>Food is a language of welcome in Jordan. Sharing a meal is often as much about conversation, connection and generosity as it is about what is on the plate.</p>
                <div class="cultureDiningPoint"><span>01</span><div><h3>Mansaf & Shared Meals</h3><p>Jordan's iconic dish is associated with hospitality and important gatherings, often served for people to share.</p></div></div>
                <div class="cultureDiningPoint"><span>02</span><div><h3>Tea, Coffee & Conversation</h3><p>A visit often begins with an invitation to sit, relax and enjoy a warm drink.</p></div></div>
                <div class="cultureDiningPoint"><span>03</span><div><h3>Food for Every Occasion</h3><p>From Eid sweets to family feasts, food brings people together through the seasons.</p></div></div>
                <a class="cultureOutlineLink" href="/about/cuisine">Explore Jordanian Cuisine <span aria-hidden="true">↗</span></a>
            </div>
            <div class="cultureDiningPhoto"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/diningEtiquette.png" alt="Traditional Jordanian mansaf shared as a family meal" loading="lazy" decoding="async"><div class="cultureDiningPhotoLabel">THE TABLE IS ALWAYS BIG ENOUGH FOR ONE MORE</div></div>
        </div>
    </section>

    <!-- Visitor etiquette -->
    <section class="cultureEtiquette" aria-labelledby="etiquetteTitle">
        <div class="cultureContainer"><div class="cultureEtiquetteHeading"><span class="cultureEyebrow">A LITTLE LOCAL KNOW-HOW</span><h2 id="etiquetteTitle">Visit with curiosity. <em>Leave with connections.</em></h2></div>
            <div class="cultureEtiquetteGrid"><article><span aria-hidden="true">01 /</span><h3>Accept the Welcome</h3><p>Take time to greet your hosts and enjoy the conversation. Hospitality is often part of the experience itself.</p></article><article><span aria-hidden="true">02 /</span><h3>Ask Before Photographing</h3><p>Seek permission before photographing people, homes or private celebrations.</p></article><article><span aria-hidden="true">03 /</span><h3>Respect Sacred Spaces</h3><p>Dress appropriately and follow local guidance when visiting places of worship.</p></article></div>
        </div>
    </section>

    <section class="cultureEnding" aria-labelledby="cultureEndingTitle"><div class="cultureEndingVisual"><img class="culturePhotoFill" src="/visit-jordan/pages/about/aboutImage/cultureImage/petra.png" alt="Petra sandstone heritage landmark in Jordan" loading="lazy" decoding="async"></div><div class="cultureEndingShade"></div><div class="cultureEndingContent cultureContainer"><span class="cultureEyebrow cultureEyebrowLight">THE STORY CONTINUES</span><h2 id="cultureEndingTitle">Come for the places.<br><em>Stay for the people.</em></h2><p>Discover the cities, landscapes and experiences that bring Jordan's culture to life.</p><a href="/about/governorates">Explore Our Governorates <span aria-hidden="true">↗</span></a></div></section>
</main>
<section class="travelInfoSection" id="travelInformation">
<h2 class="travelInfoTitle">
    Things to Know Before Traveling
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
      Getting Here
     </h3>
<p>
      Planning your trip to Jordan?



                Discover how to reach our beautiful country.
     </p>
<a class="travelInfoLink" href="/plan/getting-here">
      Read More →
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
      Travel Tips
     </h3>
<p>
      Make the most of your visit with helpful



                travel advice and essential information.
     </p>
<span aria-label="Travel tips coming soon" class="travelInfoPending">
      Coming Soon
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
      Getting Around
     </h3>
<p>
      Explore Jordan with ease using



                transportation options across the country.
     </p>
<a class="travelInfoLink" href="/plan/getting-around">
      Read More →
     </a>
</article>
</div>
</section>
@endsection
