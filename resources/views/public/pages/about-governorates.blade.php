@extends('public.layout')
@section('title', 'Governorates | Visit Jordan')
@section('page_head')
<link href="/visit-jordan/pages/about/aboutCss/governorates.css" rel="stylesheet"/>
@endsection
@section('content')
<main class="cityPage" id="cityTop">
   <!-- Hero behind the shared navbar -->
   <section aria-labelledby="cityHeroTitle" class="cityHero">
    <img alt="Historic Jordanian architecture" class="cityHeroImage" decoding="async" src="/visit-jordan/pages/about/aboutImage/governoratesImage/romani.png"/>
    <div class="cityHeroContent cityContainer">
     <span class="cityEyebrow cityEyebrow--light">
      VISIT JORDAN &middot; DISCOVER THE COUNTRY
     </span>
     <h1 id="cityHeroTitle">
      A Country of
      <em>
       Many Stories
      </em>
     </h1>
     <p>
      From historic northern towns and forested mountains to rose-red deserts and the Red Sea, explore the character of Jordan&rsquo;s twelve governorates.
     </p>
     <a class="cityHeroButton" href="#cityDirectory">
      Explore the governorates
      <span aria-hidden="true">
       &darr;
      </span>
     </a>
    </div>
    <span aria-hidden="true" class="cityHeroSide">
     12 GOVERNORATES &middot; ONE UNFORGETTABLE JOURNEY
    </span>
   </section>
   <nav aria-label="Breadcrumb" class="cityBreadcrumb cityContainer">
    <a href="/">
     Home
    </a>
    <span aria-hidden="true">
     /
    </span>
    <span>
     About
    </span>
    <span aria-hidden="true">
     /
    </span>
    <strong>
     Governorates
    </strong>
   </nav>
   <section aria-labelledby="cityDirectoryTitle" class="cityDirectory" id="cityDirectory">
    <div class="citySectionIntro cityContainer">
     <span class="cityEyebrow">
      FROM THE NORTH TO THE RED SEA
     </span>
     <h2 id="cityDirectoryTitle">
      Discover Jordan&rsquo;s 12 Governorates
     </h2>
     <p>
      Swipe or scroll through all 12 governorates, then select one to explore its landscapes, heritage and local highlights below.
     </p>
    </div>
    <div aria-label="Explore the twelve governorates of Jordan" class="cityCarousel">
     <div aria-label="Scroll horizontally through governorate cards" class="cityCarouselStage" tabindex="0">
      <a aria-label="Explore Irbid Governorate. Featured place: Dar As-Saraya Museum &middot; Irbid." class="cityCarouselCard" href="#city-irbid">
       <img alt="Dar As-Saraya Museum &mdash; Irbid" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/irbidMuseum.png"/>
       <div class="cityCarouselCardTint">
       </div>
       <div class="cityCarouselCardText">
        <span class="cityCarouselCardNumber">
         01 / 12 &middot; Northern Jordan
        </span>
        <h3>
         Irbid
        </h3>
        <p aria-label="About the governorate" class="cityCarouselDescription">
         Irbid brings together ancient cities, fertile countryside, university culture and lively northern markets.
        </p>
        <div class="cityCarouselLandmark">
         <span class="cityCarouselLandmarkLabel">
          IN THE PHOTO &middot; Dar As-Saraya Museum &middot; Irbid
         </span>
         <p>
          Dar As-Saraya Museum occupies a historic Ottoman-era building in central Irbid. Its displays introduce the archaeological heritage of northern Jordan, making it a fitting starting point before exploring Umm Qais, local museums and the surrounding green valleys.
         </p>
        </div>
        <span class="cityCarouselExplore">
         Explore Governorate
         <span aria-hidden="true">
          &nearrow;
         </span>
        </span>
       </div>
      </a>
      <a aria-label="Explore Ajloun Governorate. Featured place: Mar Elias &middot; Ajloun Highlands." class="cityCarouselCard" href="#city-ajloun">
       <img alt="Mar Elias &mdash; Ajloun Highlands" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/marElias.png"/>
       <div class="cityCarouselCardTint">
       </div>
       <div class="cityCarouselCardText">
        <span class="cityCarouselCardNumber">
         02 / 12 &middot; Northern Highlands
        </span>
        <h3>
         Ajloun
        </h3>
        <p aria-label="About the governorate" class="cityCarouselDescription">
         Ajloun is known for its lush hills, medieval fortress, village traditions and woodland trails.
        </p>
        <div class="cityCarouselLandmark">
         <span class="cityCarouselLandmarkLabel">
          IN THE PHOTO &middot; Mar Elias &middot; Ajloun Highlands
         </span>
         <p>
          The hilltop archaeological site of Mar Elias is associated with the Prophet Elijah and contains remains of early Byzantine churches. Set among the highlands northwest of Ajloun, it combines religious heritage, old stonework and peaceful countryside views.
         </p>
        </div>
        <span class="cityCarouselExplore">
         Explore Governorate
         <span aria-hidden="true">
          &nearrow;
         </span>
        </span>
       </div>
      </a>
      <a aria-label="Explore Jerash Governorate. Featured place: King Talal Dam &middot; Jerash." class="cityCarouselCard" href="#city-jerash">
       <img alt="King Talal Dam &mdash; Jerash" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/kingTalalDam.png"/>
       <div class="cityCarouselCardTint">
       </div>
       <div class="cityCarouselCardText">
        <span class="cityCarouselCardNumber">
         03 / 12 &middot; Northern Jordan
        </span>
        <h3>
         Jerash
        </h3>
        <p aria-label="About the governorate" class="cityCarouselDescription">
         Jerash pairs remarkable Roman-era monuments with scenic reservoirs, wooded hills and local town life.
        </p>
        <div class="cityCarouselLandmark">
         <span class="cityCarouselLandmarkLabel">
          IN THE PHOTO &middot; King Talal Dam &middot; Jerash
         </span>
         <p>
          King Talal Dam lies across the Zarqa River in the hills of Jerash Governorate. Its broad reservoir curves between green ridges, offering striking viewpoints and an unexpected natural contrast to the ancient colonnades of nearby Jerash.
         </p>
        </div>
        <span class="cityCarouselExplore">
         Explore Governorate
         <span aria-hidden="true">
          &nearrow;
         </span>
        </span>
       </div>
      </a>
      <a aria-label="Explore Mafraq Governorate. Featured place: Burqu Castle &middot; Eastern Mafraq." class="cityCarouselCard" href="#city-mafraq">
       <img alt="Burqu Castle &mdash; Eastern Mafraq" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/burquCastle.png"/>
       <div class="cityCarouselCardTint">
       </div>
       <div class="cityCarouselCardText">
        <span class="cityCarouselCardNumber">
         04 / 12 &middot; Northeastern Jordan
        </span>
        <h3>
         Mafraq
        </h3>
        <p aria-label="About the governorate" class="cityCarouselDescription">
         Mafraq opens onto Jordan&rsquo;s eastern Badia, with basalt archaeological towns and remote desert landscapes.
        </p>
        <div class="cityCarouselLandmark">
         <span class="cityCarouselLandmarkLabel">
          IN THE PHOTO &middot; Burqu Castle &middot; Eastern Mafraq
         </span>
         <p>
          Burqu Castle stands in a remote desert setting beside the seasonal waters of Burqu. Its weathered stone walls and the surrounding rocky terrain reveal a quieter side of Jordan, shaped by historic travel routes, desert wildlife and wide open horizons.
         </p>
        </div>
        <span class="cityCarouselExplore">
         Explore Governorate
         <span aria-hidden="true">
          &nearrow;
         </span>
        </span>
       </div>
      </a>
      <a aria-label="Explore Zarqa Governorate. Featured place: Shaumari Wildlife Reserve &middot; Azraq." class="cityCarouselCard" href="#city-zarqa">
       <img alt="Shaumari Wildlife Reserve &mdash; Azraq" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/shaumariReserve.png"/>
       <div class="cityCarouselCardTint">
       </div>
       <div class="cityCarouselCardText">
        <span class="cityCarouselCardNumber">
         05 / 12 &middot; Central &amp; Eastern Jordan
        </span>
        <h3>
         Zarqa
        </h3>
        <p aria-label="About the governorate" class="cityCarouselDescription">
         Zarqa connects busy urban neighbourhoods with the oasis landscapes and wildlife of the eastern desert.
        </p>
        <div class="cityCarouselLandmark">
         <span class="cityCarouselLandmarkLabel">
          IN THE PHOTO &middot; Shaumari Wildlife Reserve &middot; Azraq
         </span>
         <p>
          Shaumari Wildlife Reserve near Azraq is an important conservation landscape for desert species, including the Arabian oryx pictured here. The reserve introduces visitors to wildlife protection and the fragile ecosystems of Jordan&rsquo;s arid eastern plains.
         </p>
        </div>
        <span class="cityCarouselExplore">
         Explore Governorate
         <span aria-hidden="true">
          &nearrow;
         </span>
        </span>
       </div>
      </a>
      <a aria-label="Explore Balqa Governorate. Featured place: Baptism Site &middot; Jordan River." class="cityCarouselCard" href="#city-balqa">
       <img alt="Baptism Site &mdash; Jordan River" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/baptismSite.png"/>
       <div class="cityCarouselCardTint">
       </div>
       <div class="cityCarouselCardText">
        <span class="cityCarouselCardNumber">
         06 / 12 &middot; West-Central Jordan
        </span>
        <h3>
         Balqa
        </h3>
        <p aria-label="About the governorate" class="cityCarouselDescription">
         Balqa is home to historic As-Salt, green highlands, the Jordan Valley and Dead Sea landscapes.
        </p>
        <div class="cityCarouselLandmark">
         <span class="cityCarouselLandmarkLabel">
          IN THE PHOTO &middot; Baptism Site &middot; Jordan River
         </span>
         <p>
          Bethany Beyond the Jordan, also known as Al-Maghtas, is a major pilgrimage and archaeological site beside the Jordan River. Its churches and historic remains reflect a long Christian tradition associated with the baptism of Jesus.
         </p>
        </div>
        <span class="cityCarouselExplore">
         Explore Governorate
         <span aria-hidden="true">
          &nearrow;
         </span>
        </span>
       </div>
      </a>
      <a aria-label="Explore Amman Governorate. Featured place: King Abdullah I Mosque &middot; Amman." class="cityCarouselCard" href="#city-amman">
       <img alt="King Abdullah I Mosque &mdash; Amman" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/kingAbdullahMosque.png"/>
       <div class="cityCarouselCardTint">
       </div>
       <div class="cityCarouselCardText">
        <span class="cityCarouselCardNumber">
         07 / 12 &middot; Central Jordan
        </span>
        <h3>
         Amman
        </h3>
        <p aria-label="About the governorate" class="cityCarouselDescription">
         Amman blends ancient hilltop archaeology, vibrant neighbourhoods, modern culture and everyday city life.
        </p>
        <div class="cityCarouselLandmark">
         <span class="cityCarouselLandmarkLabel">
          IN THE PHOTO &middot; King Abdullah I Mosque &middot; Amman
         </span>
         <p>
          The blue-domed King Abdullah I Mosque is one of Amman&rsquo;s most recognisable modern landmarks. Its impressive dome, twin minarets and Islamic design create a distinctive sight in the capital&rsquo;s urban landscape.
         </p>
        </div>
        <span class="cityCarouselExplore">
         Explore Governorate
         <span aria-hidden="true">
          &nearrow;
         </span>
        </span>
       </div>
      </a>
      <a aria-label="Explore Madaba Governorate. Featured place: Mukawir / Machaerus &middot; Madaba." class="cityCarouselCard" href="#city-madaba">
       <img alt="Mukawir / Machaerus &mdash; Madaba" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/mukawir.png"/>
       <div class="cityCarouselCardTint">
       </div>
       <div class="cityCarouselCardText">
        <span class="cityCarouselCardNumber">
         08 / 12 &middot; Central Highlands
        </span>
        <h3>
         Madaba
        </h3>
        <p aria-label="About the governorate" class="cityCarouselDescription">
         Madaba is celebrated for Byzantine mosaics, religious heritage and striking landscapes above the Dead Sea.
        </p>
        <div class="cityCarouselLandmark">
         <span class="cityCarouselLandmarkLabel">
          IN THE PHOTO &middot; Mukawir / Machaerus &middot; Madaba
         </span>
         <p>
          Mukawir, or ancient Machaerus, is a dramatic hilltop fortress site southwest of Madaba. The rugged ruins overlook the Dead Sea and are traditionally connected with the imprisonment and death of John the Baptist, making the place both historic and atmospheric.
         </p>
        </div>
        <span class="cityCarouselExplore">
         Explore Governorate
         <span aria-hidden="true">
          &nearrow;
         </span>
        </span>
       </div>
      </a>
      <a aria-label="Explore Karak Governorate. Featured place: Lot&rsquo;s Cave &middot; Ghor as-Safi." class="cityCarouselCard" href="#city-karak">
       <img alt="Lot&rsquo;s Cave &mdash; Ghor as-Safi" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/lotCave.png"/>
       <div class="cityCarouselCardTint">
       </div>
       <div class="cityCarouselCardText">
        <span class="cityCarouselCardNumber">
         09 / 12 &middot; Southern Highlands
        </span>
        <h3>
         Karak
        </h3>
        <p aria-label="About the governorate" class="cityCarouselDescription">
         Karak offers imposing castles, traditional markets and deep valleys reaching toward the southern Dead Sea.
        </p>
        <div class="cityCarouselLandmark">
         <span class="cityCarouselLandmarkLabel">
          IN THE PHOTO &middot; Lot&rsquo;s Cave &middot; Ghor as-Safi
         </span>
         <p>
          Lot&rsquo;s Cave is located on a hillside near Ghor as-Safi, south of the Dead Sea. Long associated with the biblical story of Lot, the site also preserves remains of a Byzantine church, offering a glimpse into centuries of pilgrimage and regional history.
         </p>
        </div>
        <span class="cityCarouselExplore">
         Explore Governorate
         <span aria-hidden="true">
          &nearrow;
         </span>
        </span>
       </div>
      </a>
      <a aria-label="Explore Tafilah Governorate. Featured place: Afra Hot Springs &middot; Tafilah." class="cityCarouselCard" href="#city-tafilah">
       <img alt="Afra Hot Springs &mdash; Tafilah" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/afraHotSprings.png"/>
       <div class="cityCarouselCardTint">
       </div>
       <div class="cityCarouselCardText">
        <span class="cityCarouselCardNumber">
         10 / 12 &middot; Southern Highlands
        </span>
        <h3>
         Tafilah
        </h3>
        <p aria-label="About the governorate" class="cityCarouselDescription">
         Tafilah is a peaceful southern highland governorate with ancient sites, hot springs and Dana&rsquo;s mountain trails.
        </p>
        <div class="cityCarouselLandmark">
         <span class="cityCarouselLandmarkLabel">
          IN THE PHOTO &middot; Afra Hot Springs &middot; Tafilah
         </span>
         <p>
          Afra Hot Springs lies in a rocky valley in Tafilah, where warm mineral water cascades over stone terraces. The springs bring a surprising oasis-like setting to the surrounding rugged highlands, combining distinctive geology with a long local tradition of bathing.
         </p>
        </div>
        <span class="cityCarouselExplore">
         Explore Governorate
         <span aria-hidden="true">
          &nearrow;
         </span>
        </span>
       </div>
      </a>
      <a aria-label="Explore Maan Governorate. Featured place: Shobak Castle &middot; Ma&rsquo;an." class="cityCarouselCard" href="#city-maan">
       <img alt="Shobak Castle &mdash; Ma&rsquo;an" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/shobakCastle.png"/>
       <div class="cityCarouselCardTint">
       </div>
       <div class="cityCarouselCardText">
        <span class="cityCarouselCardNumber">
         11 / 12 &middot; Southern Jordan
        </span>
        <h3>
         Ma'an
        </h3>
        <p aria-label="About the governorate" class="cityCarouselDescription">
         Ma&rsquo;an is the gateway to Petra and a landscape of sandstone mountains, ancient trade routes and desert journeys.
        </p>
        <div class="cityCarouselLandmark">
         <span class="cityCarouselLandmarkLabel">
          IN THE PHOTO &middot; Shobak Castle &middot; Ma&rsquo;an
         </span>
         <p>
          Shobak Castle rises above the southern Jordanian hills on a remote rocky summit. Built during the Crusader period, its surviving walls and chambers reveal the strategic importance of this mountainous landscape and reward visitors with sweeping views.
         </p>
        </div>
        <span class="cityCarouselExplore">
         Explore Governorate
         <span aria-hidden="true">
          &nearrow;
         </span>
        </span>
       </div>
      </a>
      <a aria-label="Explore Aqaba Governorate. Featured place: Ancient Ayla &middot; Aqaba." class="cityCarouselCard" href="#city-aqaba">
       <img alt="Ancient Ayla &mdash; Aqaba" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/aylaRuins.png"/>
       <div class="cityCarouselCardTint">
       </div>
       <div class="cityCarouselCardText">
        <span class="cityCarouselCardNumber">
         12 / 12 &middot; Southern Red Sea Coast
        </span>
        <h3>
         Aqaba
        </h3>
        <p aria-label="About the governorate" class="cityCarouselDescription">
         Aqaba combines Red Sea beaches, colourful coral habitats, lively city streets and centuries of trade history.
        </p>
        <div class="cityCarouselLandmark">
         <span class="cityCarouselLandmarkLabel">
          IN THE PHOTO &middot; Ancient Ayla &middot; Aqaba
         </span>
         <p>
          Ancient Ayla preserves the excavated stone foundations of an early Islamic coastal town in modern Aqaba. The ruins recall the city&rsquo;s role in trade and travel along the Red Sea, just a short distance from today&rsquo;s busy streets and waterfront.
         </p>
        </div>
        <span class="cityCarouselExplore">
         Explore Governorate
         <span aria-hidden="true">
          &nearrow;
         </span>
        </span>
       </div>
      </a>
     </div>
      <div class="cityCarouselControls" aria-label="Governorates carousel controls">
       <button type="button" id="cityPrevBtn" class="cityCarouselArrow" aria-label="Previous governorate">&larr;</button>
       <button type="button" id="cityNextBtn" class="cityCarouselArrow" aria-label="Next governorate">&rarr;</button>
      </div>
    </div>
   </section>
   <div class="cityChaptersIntro cityContainer">
    <span class="cityEyebrow">
     BEYOND THE POSTCARD
    </span>
    <h2>
     Discover the places, people and landscapes
    </h2>
    <p>
     Every chapter combines the governorate&rsquo;s story with places worth discovering. Hover over each photograph to learn what makes the location special.
    </p>
   </div>
   <section aria-labelledby="city-title-irbid" class="cityProvince cityProvince--editorial" id="city-irbid">
    <div class="cityContainer">
     <div class="cityProvinceEditorialGrid">
      <div class="cityProvinceEditorialText">
       <span class="cityEyebrow">
        GOVERNORATE 01 / 12 &middot; THE CULTURAL NORTH
       </span>
       <h2 id="city-title-irbid">
        Irbid
       </h2>
       <p>
        Irbid is one of Jordan&rsquo;s most culturally rich northern governorates, where university life, busy neighbourhoods and centuries of history meet. Its fertile highlands have long supported agriculture, especially olives, while archaeological sites reveal stories from the classical world and much earlier periods.
       </p>
       <p>
        Start with the streets of Irbid, where caf&eacute;s and local markets bring the city to life, then venture west to Umm Qais for impressive ancient ruins and views across the surrounding landscape. The green valleys of Wadi Rayyan and the countryside around Wadi Ziglab offer a quieter side of the governorate, with scenery that changes beautifully throughout the seasons.
       </p>
       <a class="cityTextLink" href="#city-gallery-irbid">
        Discover local highlights
        <span aria-hidden="true">
         &rarr;
        </span>
       </a>
      </div>
      <div class="cityProvinceEditorialPhotos">
       <article aria-label="Umm Qais: Walk through ancient Gadara, where a Roman theatre and historic stone streets sit high above the northern valleys. Umm Qais brings together archaeology and striking views toward the Yarmouk Valley and Lake Tiberias, making the experience as scenic as it is historical." class="cityPlaceCard" tabindex="0">
        <img alt="Umm Qais in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/ummQais.png"/>
        <div aria-hidden="true" class="cityPlaceShade">
        </div>
        <div class="cityPlaceCaption">
         <span class="cityPlaceLocation">
          Ancient Gadara &middot; Northwest Irbid
         </span>
         <h3>
          Umm Qais
         </h3>
         <p>
          Walk through ancient Gadara, where a Roman theatre and historic stone streets sit high above the northern valleys. Umm Qais brings together archaeology and striking views toward the Yarmouk Valley and Lake Tiberias, making the experience as scenic as it is historical.
         </p>
        </div>
       </article>
       <article aria-label="Irbid City Centre: The modern Irbid City Centre complex shows a different side of northern Jordan: shopping, meeting friends and daily city life. It offers visitors a contemporary stop between museums, local caf&eacute;s and the archaeological sites surrounding Irbid." class="cityPlaceCard" tabindex="0">
        <img alt="Irbid City Centre in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/irbidCityCenter.png"/>
        <div aria-hidden="true" class="cityPlaceShade">
        </div>
        <div class="cityPlaceCaption">
         <span class="cityPlaceLocation">
          Irbid city
         </span>
         <h3>
          Irbid City Centre
         </h3>
         <p>
          The modern Irbid City Centre complex shows a different side of northern Jordan: shopping, meeting friends and daily city life. It offers visitors a contemporary stop between museums, local caf&eacute;s and the archaeological sites surrounding Irbid.
         </p>
        </div>
       </article>
      </div>
     </div>
     <div class="cityProvinceGalleryHeading" id="city-gallery-irbid">
      <h3>
       More to explore in Irbid
      </h3>
      <span>
       Hover over a photo to learn more
      </span>
     </div>
     <div class="cityPlaceGallery cityPlaceGallery--extra">
      <article aria-label="Wadi Rayyan: Wadi Rayyan, also called Wadi al-Yabis, is celebrated for green hills, natural scenery and seasonal watercourses. Its landscape invites nature photography and countryside walks, especially when the surrounding slopes turn green after winter rains." class="cityPlaceCard" tabindex="0">
       <img alt="Wadi Rayyan in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/wadiRayyan.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Green valleys &middot; Irbid Governorate
        </span>
        <h3>
         Wadi Rayyan
        </h3>
        <p>
         Wadi Rayyan, also called Wadi al-Yabis, is celebrated for green hills, natural scenery and seasonal watercourses. Its landscape invites nature photography and countryside walks, especially when the surrounding slopes turn green after winter rains.
        </p>
       </div>
      </article>
      <article aria-label="Wadi Ziglab: Winding roads cut through the hills around Wadi Ziglab, where olive groves and patchwork agricultural landscapes extend toward the Jordan Valley. The valley is a good illustration of the greener, quieter countryside beyond Irbid&rsquo;s urban centre." class="cityPlaceCard" tabindex="0">
       <img alt="Wadi Ziglab in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/wadiZiglab.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Jordan Valley slopes &middot; Irbid Governorate
        </span>
        <h3>
         Wadi Ziglab
        </h3>
        <p>
         Winding roads cut through the hills around Wadi Ziglab, where olive groves and patchwork agricultural landscapes extend toward the Jordan Valley. The valley is a good illustration of the greener, quieter countryside beyond Irbid&rsquo;s urban centre.
        </p>
       </div>
      </article>
     </div>
    </div>
   </section>
   <section aria-labelledby="city-title-ajloun" class="cityProvince cityProvince--banner" id="city-ajloun">
    <div class="cityProvinceHero">
     <img alt="Panoramic scenery from Ajloun Governorate" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/two.png"/>
     <div class="cityProvinceHeroContent cityContainer">
      <span class="cityEyebrow cityEyebrow--light">
       GOVERNORATE 02 / 12 &middot; CASTLES &amp; FORESTS
      </span>
      <h2 id="city-title-ajloun">
       Ajloun
      </h2>
      <p>
       Ajloun is a wonderfully green part of northern Jordan, famous for its wooded mountains, historic villages and medieval castle. Its elevated landscapes offer a refreshing contrast to the country&rsquo;s drier southern and eastern regions, especially during spring when hillsides turn bright green.
      </p>
      <a class="cityProvinceHeroLink" href="#city-gallery-ajloun">
       Discover the places
       <span aria-hidden="true">
        &darr;
       </span>
      </a>
     </div>
    </div>
    <div class="cityContainer cityProvinceBody">
     <div class="cityProvinceStory">
      <span class="cityEyebrow">
       GET TO KNOW AJLOUN
      </span>
      <p>
       Ajloun Castle overlooks the surrounding countryside and recalls the strategic importance of these highlands in the Ayyubid period. Beyond the castle, visitors can wander through the town, enjoy woodland walks and ride the cable car for elevated views of the region. Ajloun rewards travellers who enjoy a mix of history, nature and local hospitality.
      </p>
      <p>
       Ajloun&rsquo;s landscape is shaped by forests, hillside villages and a long history of settlement. The area&rsquo;s medieval castle is a famous landmark, but its quieter religious and archaeological sites, including Mar Elias, reveal more stories from the region&rsquo;s past.
      </p>
      <p>
       A day here can combine a castle visit with a cable-car ride, woodland scenery and time in downtown Ajloun. Spring is especially picturesque in the green highlands, although each season offers a different view of the hills.
      </p>
     </div>
     <div class="cityProvinceGalleryHeading" id="city-gallery-ajloun">
      <h3>
       Places to discover in Ajloun
      </h3>
      <span>
       Hover over a photo to discover its story
      </span>
     </div>
     <div class="cityPlaceGallery cityPlaceGallery--four">
      <article aria-label="Ajloun Castle: Ajloun Castle, a medieval fortress built in the 12th century, occupies a commanding hilltop above forests and villages. Its thick walls, towers and stone chambers reflect a strategic defensive role, while the surrounding viewpoints reveal why this highland position mattered." class="cityPlaceCard" tabindex="0">
       <img alt="Ajloun Castle in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/ajlounCastle.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Ajloun highlands
        </span>
        <h3>
         Ajloun Castle
        </h3>
        <p>
         Ajloun Castle, a medieval fortress built in the 12th century, occupies a commanding hilltop above forests and villages. Its thick walls, towers and stone chambers reflect a strategic defensive role, while the surrounding viewpoints reveal why this highland position mattered.
        </p>
       </div>
      </article>
      <article aria-label="Ajloun Downtown: Downtown Ajloun is an inviting introduction to everyday life in the northern highlands. Market stalls, local shops and neighbourhood streets provide opportunities to discover regional food, meet residents and experience the area beyond its famous castle and forests." class="cityPlaceCard" tabindex="0">
       <img alt="Ajloun Downtown in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/ajlounDowntown.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Ajloun town
        </span>
        <h3>
         Ajloun Downtown
        </h3>
        <p>
         Downtown Ajloun is an inviting introduction to everyday life in the northern highlands. Market stalls, local shops and neighbourhood streets provide opportunities to discover regional food, meet residents and experience the area beyond its famous castle and forests.
        </p>
       </div>
      </article>
      <article aria-label="Ajloun Forests: Ajloun&rsquo;s wooded slopes contain oak trees and other Mediterranean vegetation, creating some of northern Jordan&rsquo;s most pleasant green scenery. The forests are particularly beautiful in spring, and their sheltered trails and viewpoints offer a welcome change from city streets." class="cityPlaceCard" tabindex="0">
       <img alt="Ajloun Forests in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/ajlounForest.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Wooded highlands &middot; Ajloun
        </span>
        <h3>
         Ajloun Forests
        </h3>
        <p>
         Ajloun&rsquo;s wooded slopes contain oak trees and other Mediterranean vegetation, creating some of northern Jordan&rsquo;s most pleasant green scenery. The forests are particularly beautiful in spring, and their sheltered trails and viewpoints offer a welcome change from city streets.
        </p>
       </div>
      </article>
      <article aria-label="Ajloun Cable Car: The Ajloun cable car carries visitors above forested hills, revealing broad views across the governorate&rsquo;s ridges and valleys. The elevated ride offers a memorable perspective on the countryside and a different way to appreciate Ajloun&rsquo;s distinctive green terrain." class="cityPlaceCard" tabindex="0">
       <img alt="Ajloun Cable Car in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/ajlounCableCar.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Ajloun highlands
        </span>
        <h3>
         Ajloun Cable Car
        </h3>
        <p>
         The Ajloun cable car carries visitors above forested hills, revealing broad views across the governorate&rsquo;s ridges and valleys. The elevated ride offers a memorable perspective on the countryside and a different way to appreciate Ajloun&rsquo;s distinctive green terrain.
        </p>
       </div>
      </article>
     </div>
    </div>
   </section>
   <section aria-labelledby="city-title-jerash" class="cityProvince cityProvince--editorial" id="city-jerash">
    <div class="cityContainer">
     <div class="cityProvinceEditorialGrid">
      <div class="cityProvinceEditorialText">
       <span class="cityEyebrow">
        GOVERNORATE 03 / 12 &middot; ANCIENT STREETS
       </span>
       <h2 id="city-title-jerash">
        Jerash
       </h2>
       <p>
        Jerash is celebrated for its exceptionally well-preserved Roman-era city, with grand columns, temples, theatres and public spaces that let visitors imagine life in antiquity. The modern governorate also includes welcoming communities, neighbourhood markets and countryside beyond the famous archaeological park.
       </p>
       <p>
        Spend time among the monumental remains of ancient Gerasa, then explore the local market for a more contemporary perspective. For nature, head toward the forests of Dibeen, where wooded hills and walking routes offer fresh air and a beautiful contrast to the city&rsquo;s golden stone. Jerash brings heritage and outdoor exploration close together.
       </p>
       <a class="cityTextLink" href="#city-gallery-jerash">
        Discover local highlights
        <span aria-hidden="true">
         &rarr;
        </span>
       </a>
      </div>
      <div class="cityProvinceEditorialPhotos">
       <article aria-label="The Ruins of Jerash: At ancient Gerasa, visitors can walk around the monumental Oval Plaza, pass through long colonnaded streets and discover impressive theatres and temples. The remarkably preserved stone architecture makes Jerash one of Jordan&rsquo;s most important windows into urban life during the Roman era." class="cityPlaceCard" tabindex="0">
        <img alt="The Ruins of Jerash in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/jerashRuins.png"/>
        <div aria-hidden="true" class="cityPlaceShade">
        </div>
        <div class="cityPlaceCaption">
         <span class="cityPlaceLocation">
          Ancient Gerasa &middot; Jerash
         </span>
         <h3>
          The Ruins of Jerash
         </h3>
         <p>
          At ancient Gerasa, visitors can walk around the monumental Oval Plaza, pass through long colonnaded streets and discover impressive theatres and temples. The remarkably preserved stone architecture makes Jerash one of Jordan&rsquo;s most important windows into urban life during the Roman era.
         </p>
        </div>
       </article>
       <article aria-label="Jerash Market: Beyond the archaeological park, the streets of Jerash are filled with local shops and everyday activity. Visiting the market offers a chance to see the city as residents know it, from food stalls and small businesses to the social rhythm of the town." class="cityPlaceCard" tabindex="0">
        <img alt="Jerash Market in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/jerashMarket.png"/>
        <div aria-hidden="true" class="cityPlaceShade">
        </div>
        <div class="cityPlaceCaption">
         <span class="cityPlaceLocation">
          Jerash city centre
         </span>
         <h3>
          Jerash Market
         </h3>
         <p>
          Beyond the archaeological park, the streets of Jerash are filled with local shops and everyday activity. Visiting the market offers a chance to see the city as residents know it, from food stalls and small businesses to the social rhythm of the town.
         </p>
        </div>
       </article>
      </div>
     </div>
     <div class="cityProvinceGalleryHeading" id="city-gallery-jerash">
      <h3>
       More to explore in Jerash
      </h3>
      <span>
       Hover over a photo to learn more
      </span>
     </div>
     <div class="cityPlaceGallery cityPlaceGallery--extra">
      <article aria-label="Dibeen Forest: Dibeen Forest is known for rolling hills and Mediterranean woodland landscapes. The blend of pines, oaks and other trees gives Jerash Governorate a wonderfully green character, offering natural views that complement the ancient ruins nearby." class="cityPlaceCard" tabindex="0">
       <img alt="Dibeen Forest in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/dibeenForest.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Dibeen &middot; Jerash Governorate
        </span>
        <h3>
         Dibeen Forest
        </h3>
        <p>
         Dibeen Forest is known for rolling hills and Mediterranean woodland landscapes. The blend of pines, oaks and other trees gives Jerash Governorate a wonderfully green character, offering natural views that complement the ancient ruins nearby.
        </p>
       </div>
      </article>
      <article aria-label="Dibeen Trails: The wooded paths of Dibeen lead through green hills and rocky terrain, with peaceful forest views along the way. Visitors can enjoy the landscape on suitable walking routes while respecting protected natural areas and following local access guidance." class="cityPlaceCard" tabindex="0">
       <img alt="Dibeen Trails in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/dibeenTrails.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Dibeen woodland area
        </span>
        <h3>
         Dibeen Trails
        </h3>
        <p>
         The wooded paths of Dibeen lead through green hills and rocky terrain, with peaceful forest views along the way. Visitors can enjoy the landscape on suitable walking routes while respecting protected natural areas and following local access guidance.
        </p>
       </div>
      </article>
     </div>
    </div>
   </section>
   <section aria-labelledby="city-title-mafraq" class="cityProvince cityProvince--banner" id="city-mafraq">
    <div class="cityProvinceHero">
     <img alt="Panoramic scenery from Mafraq Governorate" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/four.png"/>
     <div class="cityProvinceHeroContent cityContainer">
      <span class="cityEyebrow cityEyebrow--light">
       GOVERNORATE 04 / 12 &middot; BASALT &amp; HORIZONS
      </span>
      <h2 id="city-title-mafraq">
       Mafraq
      </h2>
      <p>
       Mafraq stretches across an important meeting point of northern settlements, trade routes and the open landscapes of eastern Jordan. The governorate combines working towns and markets with remarkably atmospheric archaeological remains, including the black-basalt architecture of Umm al-Jimal.
      </p>
      <a class="cityProvinceHeroLink" href="#city-gallery-mafraq">
       Discover the places
       <span aria-hidden="true">
        &darr;
       </span>
      </a>
     </div>
    </div>
    <div class="cityContainer cityProvinceBody">
     <div class="cityProvinceStory">
      <span class="cityEyebrow">
       GET TO KNOW MAFRAQ
      </span>
      <p>
       Beyond its urban centres, wide desert scenery shapes much of the region&rsquo;s character. Visitors can explore the story of historical settlements and travel routes, see the extraordinary stones of Umm al-Jimal and discover the remote surroundings of Burqu. Because some desert locations are isolated, careful journey planning and appropriate local guidance are important.
      </p>
      <p>
       The governorate preserves impressive basalt-built archaeological sites such as Umm al-Jimal and stretches far into the eastern Badia. This is a region where stone settlements, desert fortifications and seasonal water sources reveal how people adapted to an often demanding environment.
      </p>
      <p>
       Visitors can explore the modern city of Mafraq before heading toward the distant landscapes of Burqu. Remote excursions are best planned with reliable transport, local knowledge and attention to changing weather and road conditions.
      </p>
     </div>
     <div class="cityProvinceGalleryHeading" id="city-gallery-mafraq">
      <h3>
       Places to discover in Mafraq
      </h3>
      <span>
       Hover over a photo to discover its story
      </span>
     </div>
     <div class="cityPlaceGallery cityPlaceGallery--four">
      <article aria-label="Umm al-Jimal: Umm al-Jimal is renowned for its distinctive black basalt buildings, arches and stone streets. The ruins reveal layers of life in a historic settlement on the edge of the eastern Badia, where architecture and volcanic stone give the site its unforgettable character." class="cityPlaceCard" tabindex="0">
       <img alt="Umm al-Jimal in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/ummAlJimal.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Northeast of Mafraq
        </span>
        <h3>
         Umm al-Jimal
        </h3>
        <p>
         Umm al-Jimal is renowned for its distinctive black basalt buildings, arches and stone streets. The ruins reveal layers of life in a historic settlement on the edge of the eastern Badia, where architecture and volcanic stone give the site its unforgettable character.
        </p>
       </div>
      </article>
      <article aria-label="The Eastern Badia: The eastern Badia surrounding Mafraq is known for open desert scenery, striking rock formations and historic travel routes." class="cityPlaceCard" tabindex="0">
       <img alt="The Eastern Badia in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/burquDesert.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Mafraq city
        </span>
        <h3>
         The Eastern Badia
        </h3>
        <p>
         The eastern Badia surrounding Mafraq is known for open desert scenery, striking rock formations and historic travel routes.
        </p>
       </div>
      </article>
      <article aria-label="Burqu Desert: The Burqu area brings together stony desert terrain, seasonal water and the remains of an old stone fortification. This remote landscape is especially memorable for the contrast between dry horizons and water after rain; visits require careful route planning." class="cityPlaceCard" tabindex="0">
       <img alt="Burqu Desert in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/burquDesert.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Eastern Badia &middot; Mafraq
        </span>
        <h3>
         Burqu Lake &amp; Desert
        </h3>
        <p>
         The Burqu area brings together stony desert terrain, seasonal water and the remains of an old stone fortification. This remote landscape is especially memorable for the contrast between dry horizons and water after rain; visits require careful route planning.
        </p>
       </div>
      </article>
      <article aria-label="Burqu Exploration: A traditional outdoor gathering beside the water at Burqu captures the quiet appeal of Jordan&rsquo;s eastern desert. Rugs, cushions and open views invite a slower experience focused on the surrounding landscape, while responsible visitors take care to leave the fragile environment undisturbed." class="cityPlaceCard" tabindex="0">
       <img alt="Burqu Exploration in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/burquAdventure.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Burqu area &middot; Eastern Jordan
        </span>
        <h3>
         Burqu Desert Camp
        </h3>
        <p>
         A traditional outdoor gathering beside the water at Burqu captures the quiet appeal of Jordan&rsquo;s eastern desert. Rugs, cushions and open views invite a slower experience focused on the surrounding landscape, while responsible visitors take care to leave the fragile environment undisturbed.
        </p>
       </div>
      </article>
     </div>
    </div>
   </section>
   <section aria-labelledby="city-title-zarqa" class="cityProvince cityProvince--editorial" id="city-zarqa">
    <div class="cityContainer">
     <div class="cityProvinceEditorialGrid">
      <div class="cityProvinceEditorialText">
       <span class="cityEyebrow">
        GOVERNORATE 05 / 12 &middot; CITY &amp; OASIS
       </span>
       <h2 id="city-title-zarqa">
        Zarqa
       </h2>
       <p>
        Zarqa is a dynamic governorate that connects urban life in central Jordan with the oasis and desert environments farther east. Its busy city districts contrast with Azraq, where wetland habitats, historic forts and desert travel routes tell a different story of the region.
       </p>
       <p>
        The Azraq area has long been significant as a source of water in an arid landscape, while its castle preserves layers of history. Visitors can combine cultural stops with birdwatching opportunities at the wetland reserve and broader views of the eastern desert. The governorate makes a compelling destination for travellers interested in both modern Jordan and its natural environment.
       </p>
       <a class="cityTextLink" href="#city-gallery-zarqa">
        Discover local highlights
        <span aria-hidden="true">
         &rarr;
        </span>
       </a>
      </div>
      <div class="cityProvinceEditorialPhotos">
       <article aria-label="Azraq Castle: Azraq Castle is built largely from dark basalt stone and stands near an oasis that once attracted travellers crossing eastern Jordan. Its heavy stone walls, courtyard and defensive features reflect centuries of history at a strategically important point on desert routes." class="cityPlaceCard" tabindex="0">
        <img alt="Azraq Castle in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/azraqCastle.png"/>
        <div aria-hidden="true" class="cityPlaceShade">
        </div>
        <div class="cityPlaceCaption">
         <span class="cityPlaceLocation">
          Azraq &middot; Zarqa Governorate
         </span>
         <h3>
          Azraq Castle
         </h3>
         <p>
          Azraq Castle is built largely from dark basalt stone and stands near an oasis that once attracted travellers crossing eastern Jordan. Its heavy stone walls, courtyard and defensive features reflect centuries of history at a strategically important point on desert routes.
         </p>
        </div>
       </article>
       <article aria-label="Azraq Oasis: Azraq Wetland Reserve protects an important oasis habitat in Zarqa Governorate, with walking trails and migratory birds." class="cityPlaceCard" tabindex="0">
        <img alt="Azraq Oasis in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/azraqWetland.png"/>
        <div aria-hidden="true" class="cityPlaceShade">
        </div>
        <div class="cityPlaceCaption">
         <span class="cityPlaceLocation">
          Zarqa city
         </span>
         <h3>
          Azraq Oasis
         </h3>
         <p>
          Azraq Wetland Reserve protects an important oasis habitat in Zarqa Governorate, with walking trails and migratory birds.
         </p>
        </div>
       </article>
      </div>
     </div>
     <div class="cityProvinceGalleryHeading" id="city-gallery-zarqa">
      <h3>
       More to explore in Zarqa
      </h3>
      <span>
       Hover over a photo to learn more
      </span>
     </div>
     <div class="cityPlaceGallery cityPlaceGallery--extra">
      <article aria-label="Azraq Wetland Reserve: A wooden boardwalk leads across pools and reeds at Azraq Wetland Reserve, an important refuge for migratory birds. Restoration work helps conserve part of a fragile oasis ecosystem; visitors can appreciate the contrast between open water and the surrounding dry eastern landscape." class="cityPlaceCard" tabindex="0">
       <img alt="Azraq Wetland Reserve in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/azraqWetland.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Azraq oasis &middot; Eastern Jordan
        </span>
        <h3>
         Azraq Wetland Reserve
        </h3>
        <p>
         A wooden boardwalk leads across pools and reeds at Azraq Wetland Reserve, an important refuge for migratory birds. Restoration work helps conserve part of a fragile oasis ecosystem; visitors can appreciate the contrast between open water and the surrounding dry eastern landscape.
        </p>
       </div>
      </article>
      <article aria-label="Eastern Desert Adventure: A guided journey through the eastern Badia reveals wide stony plains, remote roads and subtle desert colours. A suitable vehicle, experienced local guidance and respect for the landscape are important when exploring these exposed areas far from busy towns." class="cityPlaceCard" tabindex="0">
       <img alt="Eastern Desert Adventure in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/easternDesertSafari.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Eastern Badia &middot; Zarqa region
        </span>
        <h3>
         Eastern Desert Adventure
        </h3>
        <p>
         A guided journey through the eastern Badia reveals wide stony plains, remote roads and subtle desert colours. A suitable vehicle, experienced local guidance and respect for the landscape are important when exploring these exposed areas far from busy towns.
        </p>
       </div>
      </article>
     </div>
    </div>
   </section>
   <section aria-labelledby="city-title-balqa" class="cityProvince cityProvince--banner" id="city-balqa">
    <div class="cityProvinceHero">
     <img alt="Panoramic scenery from Balqa Governorate" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/six.png"/>
     <div class="cityProvinceHeroContent cityContainer">
      <span class="cityEyebrow cityEyebrow--light">
       GOVERNORATE 06 / 12 &middot; HIGHLANDS TO THE SEA
      </span>
      <h2 id="city-title-balqa">
       Balqa
      </h2>
      <p>
       Balqa is known for the historic city of As-Salt and a remarkable change of elevation from fertile highlands toward the shores of the Dead Sea. Its old neighbourhoods, stone houses and hospitable communities invite visitors to slow down and appreciate Jordanian urban heritage.
      </p>
      <a class="cityProvinceHeroLink" href="#city-gallery-balqa">
       Discover the places
       <span aria-hidden="true">
        &darr;
       </span>
      </a>
     </div>
    </div>
    <div class="cityContainer cityProvinceBody">
     <div class="cityProvinceStory">
      <span class="cityEyebrow">
       GET TO KNOW BALQA
      </span>
      <p>
       Explore the heritage streets and markets of Salt, then continue toward scenic valleys and the extraordinary mineral-rich waters of the Dead Sea. The landscape offers a rewarding combination of culture, mountains and lowland scenery. This collection also features nearby Iraq al-Amir, which is administratively in Amman Governorate and makes a convenient excursion in the wider west-central Jordan region.
      </p>
      <p>
       As-Salt is a highlight of Balqa, famous for golden-stone architecture, lively streets and long traditions of community life. Beyond the city, the hills descend toward the Jordan Valley and the unusual mineral-rich environment of the Dead Sea.
      </p>
      <p>
       The governorate also includes significant religious and natural attractions, including the Baptism Site near the Jordan River and the valley landscapes of Wadi Shuaib. Together they make Balqa an appealing journey through history, culture and changing terrain.
      </p>
     </div>
     <div class="cityProvinceGalleryHeading" id="city-gallery-balqa">
      <h3>
       Places to discover in Balqa
      </h3>
      <span>
       Hover over a photo to discover its story
      </span>
     </div>
     <div class="cityPlaceGallery cityPlaceGallery--four">
      <article aria-label="Iraq al-Amir: Iraq al-Amir, west of Amman, is known for Qasr al-Abd, a striking ancient stone monument surrounded by a green valley. Although this nearby excursion is in Amman Governorate, it can complement a wider visit to the heritage towns and landscapes of Balqa." class="cityPlaceCard" tabindex="0">
       <img alt="Iraq al-Amir in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/iraqAlAmir.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Nearby excursion &middot; Amman Governorate
        </span>
        <h3>
         Iraq al-Amir
        </h3>
        <p>
         Iraq al-Amir, west of Amman, is known for Qasr al-Abd, a striking ancient stone monument surrounded by a green valley. Although this nearby excursion is in Amman Governorate, it can complement a wider visit to the heritage towns and landscapes of Balqa.
        </p>
       </div>
      </article>
      <article aria-label="Old Salt Markets: The historic streets of As-Salt are lined with distinctive golden-stone buildings and traditional shops. Wandering the market reveals the town&rsquo;s layered urban heritage and a welcoming daily rhythm, with food stalls, small businesses and old neighbourhood lanes." class="cityPlaceCard" tabindex="0">
       <img alt="Old Salt Markets in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/saltMarket.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         As-Salt &middot; Balqa Governorate
        </span>
        <h3>
         Old Salt Markets
        </h3>
        <p>
         The historic streets of As-Salt are lined with distinctive golden-stone buildings and traditional shops. Wandering the market reveals the town&rsquo;s layered urban heritage and a welcoming daily rhythm, with food stalls, small businesses and old neighbourhood lanes.
        </p>
       </div>
      </article>
      <article aria-label="The Dead Sea: The Dead Sea is famous for its extraordinary salinity and the pale mineral formations along its shores. Against a dramatic backdrop of desert hills, the vivid colours of the water make this one of Jordan&rsquo;s most recognisable natural landscapes." class="cityPlaceCard" tabindex="0">
       <img alt="The Dead Sea in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/deadSea.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Western Balqa shore
        </span>
        <h3>
         The Dead Sea
        </h3>
        <p>
         The Dead Sea is famous for its extraordinary salinity and the pale mineral formations along its shores. Against a dramatic backdrop of desert hills, the vivid colours of the water make this one of Jordan&rsquo;s most recognisable natural landscapes.
        </p>
       </div>
      </article>
      <article aria-label="Wadi Shuaib: Wadi Shuaib stretches through the hills and valleys around As-Salt, linking green pockets of countryside with local settlements. Its changing scenery, vegetation and historic associations make the valley an interesting quieter excursion within Balqa." class="cityPlaceCard" tabindex="0">
       <img alt="Wadi Shuaib in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/wadiShuaib.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Balqa highlands
        </span>
        <h3>
         Wadi Shuaib
        </h3>
        <p>
         Wadi Shuaib stretches through the hills and valleys around As-Salt, linking green pockets of countryside with local settlements. Its changing scenery, vegetation and historic associations make the valley an interesting quieter excursion within Balqa.
        </p>
       </div>
      </article>
     </div>
    </div>
   </section>
   <section aria-labelledby="city-title-amman" class="cityProvince cityProvince--editorial" id="city-amman">
    <div class="cityContainer">
     <div class="cityProvinceEditorialGrid">
      <div class="cityProvinceEditorialText">
       <span class="cityEyebrow">
        GOVERNORATE 07 / 12 &middot; THE CAPITAL
       </span>
       <h2 id="city-title-amman">
        Amman
       </h2>
       <p>
        Amman, Jordan&rsquo;s capital governorate, is a city of remarkable contrasts. Its hillside neighbourhoods, archaeological landmarks, caf&eacute;s, cultural spaces and modern commercial centres reveal how ancient and contemporary life coexist. The Citadel tells stories of earlier civilisations, while downtown streets remain full of activity.
       </p>
       <p>
        Visitors can explore historical viewpoints, contemporary shopping districts and greener places for a break from city life. Amman also serves as a useful base for wider trips across Jordan. Whether your interests are architecture, food, local markets or outdoor activities, the governorate offers many different ways to experience the country.
       </p>
       <a class="cityTextLink" href="#city-gallery-amman">
        Discover local highlights
        <span aria-hidden="true">
         &rarr;
        </span>
       </a>
      </div>
      <div class="cityProvinceEditorialPhotos">
       <article aria-label="Amman Citadel: Amman Citadel overlooks the capital from Jabal al-Qal&rsquo;a and preserves evidence of different eras of settlement. Classical columns, archaeological remains and wide city views combine to tell the story of a place where ancient and modern Amman meet." class="cityPlaceCard" tabindex="0">
        <img alt="Amman Citadel in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/ammanCitadel.png"/>
        <div aria-hidden="true" class="cityPlaceShade">
        </div>
        <div class="cityPlaceCaption">
         <span class="cityPlaceLocation">
          Jabal al-Qal&rsquo;a &middot; Amman
         </span>
         <h3>
          Amman Citadel
         </h3>
         <p>
          Amman Citadel overlooks the capital from Jabal al-Qal&rsquo;a and preserves evidence of different eras of settlement. Classical columns, archaeological remains and wide city views combine to tell the story of a place where ancient and modern Amman meet.
         </p>
        </div>
       </article>
       <article aria-label="Modern Amman: The City Mall shopping complex represents contemporary urban life in Amman, with modern retail, caf&eacute;s and indoor gathering spaces. It offers a familiar city experience alongside the capital&rsquo;s older markets, museums and historic neighbourhoods." class="cityPlaceCard" tabindex="0">
        <img alt="Modern Amman in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/cityMall.png"/>
        <div aria-hidden="true" class="cityPlaceShade">
        </div>
        <div class="cityPlaceCaption">
         <span class="cityPlaceLocation">
          Amman shopping districts
         </span>
         <h3>
          Modern Amman
         </h3>
         <p>
          The City Mall shopping complex represents contemporary urban life in Amman, with modern retail, caf&eacute;s and indoor gathering spaces. It offers a familiar city experience alongside the capital&rsquo;s older markets, museums and historic neighbourhoods.
         </p>
        </div>
       </article>
      </div>
     </div>
     <div class="cityProvinceGalleryHeading" id="city-gallery-amman">
      <h3>
       More to explore in Amman
      </h3>
      <span>
       Hover over a photo to learn more
      </span>
     </div>
     <div class="cityPlaceGallery cityPlaceGallery--extra">
      <article aria-label="Amman National Park: Amman National Park offers wooded scenery, rocky open spaces and a quieter atmosphere than the surrounding urban districts. Green areas provide opportunities for relaxed recreation and show that the capital&rsquo;s wider landscapes are not only busy streets and buildings." class="cityPlaceCard" tabindex="0">
       <img alt="Amman National Park in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/ammanNationalPark.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Amman Governorate
        </span>
        <h3>
         Amman National Park
        </h3>
        <p>
         Amman National Park offers wooded scenery, rocky open spaces and a quieter atmosphere than the surrounding urban districts. Green areas provide opportunities for relaxed recreation and show that the capital&rsquo;s wider landscapes are not only busy streets and buildings.
        </p>
       </div>
      </article>
      <article aria-label="Amman National Park: A wooded retreat near the capital, with spaces for outdoor walks and family outings." class="cityPlaceCard" tabindex="0">
       <img alt="Amman National Park in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/ammanNationalPark.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Amman-area climbing locations
        </span>
        <h3>
         Amman National Park
        </h3>
        <p>
         A wooded retreat near the capital, with spaces for outdoor walks and family outings.
        </p>
       </div>
      </article>
     </div>
    </div>
   </section>
   <section aria-labelledby="city-title-madaba" class="cityProvince cityProvince--banner" id="city-madaba">
    <div class="cityProvinceHero">
     <img alt="Panoramic scenery from Madaba Governorate" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/eight.png"/>
     <div class="cityProvinceHeroContent cityContainer">
      <span class="cityEyebrow cityEyebrow--light">
       GOVERNORATE 08 / 12 &middot; MOSAICS &amp; VIEWS
      </span>
      <h2 id="city-title-madaba">
       Madaba
      </h2>
      <p>
       Madaba is internationally known for its exceptional mosaics, religious heritage and scenic highland setting. The town&rsquo;s historic churches and craft traditions make it a rewarding destination for people interested in art, archaeology and the layered history of the region.
      </p>
      <a class="cityProvinceHeroLink" href="#city-gallery-madaba">
       Discover the places
       <span aria-hidden="true">
        &darr;
       </span>
      </a>
     </div>
    </div>
    <div class="cityContainer cityProvinceBody">
     <div class="cityProvinceStory">
      <span class="cityEyebrow">
       GET TO KNOW MADABA
      </span>
      <p>
       Beyond the streets of Madaba, Mount Nebo offers wide views toward the Jordan Valley, while the landscapes around Ma&rsquo;in and Wadi Hidan introduce water, steep valleys and rocky scenery. Together, these attractions create a distinctive mix of cultural discovery and outdoor adventure, often within an easy journey from Amman.
      </p>
      <p>
       Madaba is known as the City of Mosaics, but its attractions extend beyond its churches and famous historical map. Mount Nebo, hilltop ruins, warm mineral springs and dramatic wadis tell stories of faith, nature and ancient travel through the region.
      </p>
      <p>
       Spend time in the local markets, enjoy elevated views toward the Jordan Valley and visit the remains of Mukawir. The governorate offers a memorable balance of archaeology, religious heritage and outdoor scenery.
      </p>
     </div>
     <div class="cityProvinceGalleryHeading" id="city-gallery-madaba">
      <h3>
       Places to discover in Madaba
      </h3>
      <span>
       Hover over a photo to discover its story
      </span>
     </div>
     <div class="cityPlaceGallery cityPlaceGallery--four">
      <article aria-label="Mount Nebo: Mount Nebo is an important religious heritage site with sweeping views toward the Jordan Valley and the Dead Sea. The sanctuary, associated biblical traditions and historic mosaics make it a meaningful stop for visitors interested in history and landscape together." class="cityPlaceCard" tabindex="0">
       <img alt="Mount Nebo in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/mountNebo.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         West of Madaba
        </span>
        <h3>
         Mount Nebo
        </h3>
        <p>
         Mount Nebo is an important religious heritage site with sweeping views toward the Jordan Valley and the Dead Sea. The sanctuary, associated biblical traditions and historic mosaics make it a meaningful stop for visitors interested in history and landscape together.
        </p>
       </div>
      </article>
      <article aria-label="Madaba Town &amp; Markets: Madaba&rsquo;s markets and neighbourhood streets reveal the everyday life behind the city&rsquo;s celebrated mosaics. Shops, local crafts and traditional foods invite travellers to explore slowly and experience the city&rsquo;s warm community character between its historic sites." class="cityPlaceCard" tabindex="0">
       <img alt="Madaba Town &amp; Markets in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/madabaMarket.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Madaba city
        </span>
        <h3>
         Madaba Town &amp; Markets
        </h3>
        <p>
         Madaba&rsquo;s markets and neighbourhood streets reveal the everyday life behind the city&rsquo;s celebrated mosaics. Shops, local crafts and traditional foods invite travellers to explore slowly and experience the city&rsquo;s warm community character between its historic sites.
        </p>
       </div>
      </article>
      <article aria-label="Ma&rsquo;in Hot Springs: At Ma&rsquo;in Hot Springs, mineral-rich warm water flows down cliffs into a dramatic valley landscape. The waterfalls and rocky surroundings create one of Madaba Governorate&rsquo;s most recognisable natural attractions, known for relaxing bathing experiences in designated facilities." class="cityPlaceCard" tabindex="0">
       <img alt="Ma&rsquo;in Hot Springs in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/mainHotSprings.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Ma&rsquo;in &middot; Madaba Governorate
        </span>
        <h3>
         Ma&rsquo;in Hot Springs
        </h3>
        <p>
         At Ma&rsquo;in Hot Springs, mineral-rich warm water flows down cliffs into a dramatic valley landscape. The waterfalls and rocky surroundings create one of Madaba Governorate&rsquo;s most recognisable natural attractions, known for relaxing bathing experiences in designated facilities.
        </p>
       </div>
      </article>
      <article aria-label="Wadi Hidan: Wadi Hidan is a scenic canyon carved through dark rock, where flowing water and rugged walls create opportunities for adventure. Conditions can change with the seasons; canyon excursions are best undertaken with experienced guides and appropriate safety planning." class="cityPlaceCard" tabindex="0">
       <img alt="Wadi Hidan in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/wadiHidan.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Madaba Governorate
        </span>
        <h3>
         Wadi Hidan
        </h3>
        <p>
         Wadi Hidan is a scenic canyon carved through dark rock, where flowing water and rugged walls create opportunities for adventure. Conditions can change with the seasons; canyon excursions are best undertaken with experienced guides and appropriate safety planning.
        </p>
       </div>
      </article>
     </div>
    </div>
   </section>
   <section aria-labelledby="city-title-karak" class="cityProvince cityProvince--editorial" id="city-karak">
    <div class="cityContainer">
     <div class="cityProvinceEditorialGrid">
      <div class="cityProvinceEditorialText">
       <span class="cityEyebrow">
        GOVERNORATE 09 / 12 &middot; FORTRESS &amp; CANYONS
       </span>
       <h2 id="city-title-karak">
        Karak
       </h2>
       <p>
        Karak is a governorate of steep highlands, strong historical identity and remarkable natural scenery. Its famous castle stands above the city as a reminder of medieval routes and military history, while the surrounding countryside descends toward striking valleys and canyons.
       </p>
       <p>
        A visit to Karak can begin with the castle&rsquo;s stone corridors and viewpoints, continue through the city&rsquo;s market streets and finish among the waters and cliffs of Wadi Bin Hammad or the dramatic landscapes of Wadi Mujib. These destinations show the remarkable variety within one governorate, from built heritage to adventure-filled nature.
       </p>
       <a class="cityTextLink" href="#city-gallery-karak">
        Discover local highlights
        <span aria-hidden="true">
         &rarr;
        </span>
       </a>
      </div>
      <div class="cityProvinceEditorialPhotos">
       <article aria-label="Karak Castle: Karak Castle dominates the city from a high ridge. The medieval fortress contains imposing walls, halls and passages that reflect centuries of conflict and strategic importance, while its elevated position offers excellent views over the rugged highlands." class="cityPlaceCard" tabindex="0">
        <img alt="Karak Castle in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/karakCastle.png"/>
        <div aria-hidden="true" class="cityPlaceShade">
        </div>
        <div class="cityPlaceCaption">
         <span class="cityPlaceLocation">
          Karak city
         </span>
         <h3>
          Karak Castle
         </h3>
         <p>
          Karak Castle dominates the city from a high ridge. The medieval fortress contains imposing walls, halls and passages that reflect centuries of conflict and strategic importance, while its elevated position offers excellent views over the rugged highlands.
         </p>
        </div>
       </article>
       <article aria-label="Karak Old Market: Karak&rsquo;s traditional shopping streets bring local life into focus beneath the famous fortress. Market stalls and neighbourhood businesses give visitors a sense of the city&rsquo;s everyday culture and provide a contrast to the monumental stone architecture above." class="cityPlaceCard" tabindex="0">
        <img alt="Karak Old Market in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/karakMarket.png"/>
        <div aria-hidden="true" class="cityPlaceShade">
        </div>
        <div class="cityPlaceCaption">
         <span class="cityPlaceLocation">
          Karak city centre
         </span>
         <h3>
          Karak Old Market
         </h3>
         <p>
          Karak&rsquo;s traditional shopping streets bring local life into focus beneath the famous fortress. Market stalls and neighbourhood businesses give visitors a sense of the city&rsquo;s everyday culture and provide a contrast to the monumental stone architecture above.
         </p>
        </div>
       </article>
      </div>
     </div>
     <div class="cityProvinceGalleryHeading" id="city-gallery-karak">
      <h3>
       More to explore in Karak
      </h3>
      <span>
       Hover over a photo to learn more
      </span>
     </div>
     <div class="cityPlaceGallery cityPlaceGallery--extra">
      <article aria-label="Wadi Bin Hammad: Wadi Bin Hammad is a narrow canyon where water, ferns and hanging vegetation create an unexpected green oasis among rocky cliffs. The combination of flowing streams and dramatic canyon walls makes the valley memorable, although access depends on safe weather and water conditions." class="cityPlaceCard" tabindex="0">
       <img alt="Wadi Bin Hammad in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/wadiBinHammad.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Karak Governorate
        </span>
        <h3>
         Wadi Bin Hammad
        </h3>
        <p>
         Wadi Bin Hammad is a narrow canyon where water, ferns and hanging vegetation create an unexpected green oasis among rocky cliffs. The combination of flowing streams and dramatic canyon walls makes the valley memorable, although access depends on safe weather and water conditions.
        </p>
       </div>
      </article>
      <article aria-label="Wadi Mujib: Wadi Mujib is famous for deep canyon walls and adventurous water routes descending toward the Dead Sea. Its striking rock formations and flowing water create a dramatic natural setting; seasonal access and safety guidance are particularly important here." class="cityPlaceCard" tabindex="0">
       <img alt="Wadi Mujib in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/wadiMujib.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Near the Dead Sea &middot; Karak area
        </span>
        <h3>
         Wadi Mujib
        </h3>
        <p>
         Wadi Mujib is famous for deep canyon walls and adventurous water routes descending toward the Dead Sea. Its striking rock formations and flowing water create a dramatic natural setting; seasonal access and safety guidance are particularly important here.
        </p>
       </div>
      </article>
     </div>
    </div>
   </section>
   <section aria-labelledby="city-title-tafilah" class="cityProvince cityProvince--banner" id="city-tafilah">
    <div class="cityProvinceHero">
     <img alt="Panoramic scenery from Tafilah Governorate" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/ten.png"/>
     <div class="cityProvinceHeroContent cityContainer">
      <span class="cityEyebrow cityEyebrow--light">
       GOVERNORATE 10 / 12 &middot; MOUNTAINS &amp; TRAILS
      </span>
      <h2 id="city-title-tafilah">
       Tafilah
      </h2>
      <p>
       Tafilah is a peaceful highland governorate where dramatic rock formations, historic settlements and protected natural areas define the journey. Its rugged terrain and quieter roads offer a strong sense of the geography and rural traditions of southern Jordan.
      </p>
      <a class="cityProvinceHeroLink" href="#city-gallery-tafilah">
       Discover the places
       <span aria-hidden="true">
        &darr;
       </span>
      </a>
     </div>
    </div>
    <div class="cityContainer cityProvinceBody">
     <div class="cityProvinceStory">
      <span class="cityEyebrow">
       GET TO KNOW TAFILAH
      </span>
      <p>
       Visitors can discover the archaeological landscape around Sela, experience the town&rsquo;s everyday markets and journey toward the diverse environments of Dana Biosphere Reserve. The trails toward Feynan take travellers through changing elevations and beautiful natural scenery. Because routes vary in difficulty, it is best to plan hikes using current local information and responsible guiding services.
      </p>
      <p>
       Tafilah is a place of rugged mountains and surprising natural contrasts. The rocky plateau around Sela recalls ancient settlement, while nearby warm springs and the landscapes of Dana invite visitors to discover different sides of southern Jordan.
      </p>
      <p>
       Hikers can enjoy broad views on routes toward Feynan, while quieter town markets offer a look at everyday life. The governorate is particularly rewarding for travellers who prefer nature, archaeology and a slower pace.
      </p>
     </div>
     <div class="cityProvinceGalleryHeading" id="city-gallery-tafilah">
      <h3>
       Places to discover in Tafilah
      </h3>
      <span>
       Hover over a photo to discover its story
      </span>
     </div>
     <div class="cityPlaceGallery cityPlaceGallery--four">
      <article aria-label="Sela Archaeological Site: The rock-top archaeological landscape of Sela rises above rugged terrain in Tafilah. Its isolated setting, old stone remains and commanding views illustrate how people used the region&rsquo;s natural cliffs for settlement and defense throughout history." class="cityPlaceCard" tabindex="0">
       <img alt="Sela Archaeological Site in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/selaCastle.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Tafilah Governorate
        </span>
        <h3>
         Sela Archaeological Site
        </h3>
        <p>
         The rock-top archaeological landscape of Sela rises above rugged terrain in Tafilah. Its isolated setting, old stone remains and commanding views illustrate how people used the region&rsquo;s natural cliffs for settlement and defense throughout history.
        </p>
       </div>
      </article>
      <article aria-label="Dana Landscapes: Dana Biosphere Reserve is known for dramatic mountain landscapes and trails in Tafilah Governorate." class="cityPlaceCard" tabindex="0">
       <img alt="Dana Landscapes in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/danaReserve.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Tafilah town
        </span>
        <h3>
         Dana Landscapes
        </h3>
        <p>
         Dana Biosphere Reserve is known for dramatic mountain landscapes and trails in Tafilah Governorate.
        </p>
       </div>
      </article>
      <article aria-label="Dana Biosphere Reserve: Dana Biosphere Reserve protects a remarkable landscape of mountains, valleys and distinct ecological zones. Its scenic viewpoints and varied terrain make it an important destination for nature enthusiasts who want to appreciate Jordan&rsquo;s environmental diversity." class="cityPlaceCard" tabindex="0">
       <img alt="Dana Biosphere Reserve in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/danaReserve.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Dana &middot; Tafilah Governorate
        </span>
        <h3>
         Dana Biosphere Reserve
        </h3>
        <p>
         Dana Biosphere Reserve protects a remarkable landscape of mountains, valleys and distinct ecological zones. Its scenic viewpoints and varied terrain make it an important destination for nature enthusiasts who want to appreciate Jordan&rsquo;s environmental diversity.
        </p>
       </div>
      </article>
      <article aria-label="Dana&ndash;Feynan Trails: The Dana&ndash;Feynan area offers rocky hills, deep valleys and extensive walking routes connecting highland and lower-elevation landscapes. These paths showcase dramatic geology and changing natural habitats; longer hikes require suitable preparation and guidance." class="cityPlaceCard" tabindex="0">
       <img alt="Dana&ndash;Feynan Trails in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/danaFeynanTrail.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Dana to Feynan region
        </span>
        <h3>
         Dana&ndash;Feynan Trails
        </h3>
        <p>
         The Dana&ndash;Feynan area offers rocky hills, deep valleys and extensive walking routes connecting highland and lower-elevation landscapes. These paths showcase dramatic geology and changing natural habitats; longer hikes require suitable preparation and guidance.
        </p>
       </div>
      </article>
     </div>
    </div>
   </section>
   <section aria-labelledby="city-title-maan" class="cityProvince cityProvince--editorial" id="city-maan">
    <div class="cityContainer">
     <div class="cityProvinceEditorialGrid">
      <div class="cityProvinceEditorialText">
       <span class="cityEyebrow">
        GOVERNORATE 11 / 12 &middot; THE ROSE-RED SOUTH
       </span>
       <h2 id="city-title-maan">
        Ma'an
       </h2>
       <p>
        Ma'an is home to Petra, one of the world&rsquo;s most recognisable archaeological destinations, and to landscapes shaped by sandstone mountains, ancient trade routes and the communities of southern Jordan. For centuries, travellers and merchants moved through this region, leaving behind an extraordinary cultural legacy.
       </p>
       <p>
        Explore Petra&rsquo;s famous carved monuments, visit the smaller archaeological setting of Little Petra and discover walking routes that reveal viewpoints away from the busiest paths. Wadi Musa provides the modern gateway to these attractions. For a wider southern Jordan itinerary, the gallery also points to Wadi Rum, which lies in Aqaba Governorate rather than Ma'an, and is a separate destination worth planning carefully.
       </p>
       <a class="cityTextLink" href="#city-gallery-maan">
        Discover local highlights
        <span aria-hidden="true">
         &rarr;
        </span>
       </a>
      </div>
      <div class="cityProvinceEditorialPhotos">
       <article aria-label="Petra: Petra&rsquo;s Treasury appears through the towering sandstone cliffs of the Siq, creating one of the most striking entrances in the ancient world. Beyond this famous facade, visitors discover Nabataean tombs, carved temples, trails and a vast archaeological landscape." class="cityPlaceCard" tabindex="0">
        <img alt="Petra in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/petra.png"/>
        <div aria-hidden="true" class="cityPlaceShade">
        </div>
        <div class="cityPlaceCaption">
         <span class="cityPlaceLocation">
          Wadi Musa &middot; Ma&rsquo;an Governorate
         </span>
         <h3>
          Petra
         </h3>
         <p>
          Petra&rsquo;s Treasury appears through the towering sandstone cliffs of the Siq, creating one of the most striking entrances in the ancient world. Beyond this famous facade, visitors discover Nabataean tombs, carved temples, trails and a vast archaeological landscape.
         </p>
        </div>
       </article>
       <article aria-label="Wadi Musa: Colourful souvenir stalls near the Petra visitor routes offer handicrafts, textiles and mementos framed by dramatic sandstone. Wadi Musa is the modern gateway town to Petra, providing travellers with accommodation, shops and services before and after exploring the archaeological site." class="cityPlaceCard" tabindex="0">
        <img alt="Wadi Musa in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/wadiMusaMarket.png"/>
        <div aria-hidden="true" class="cityPlaceShade">
        </div>
        <div class="cityPlaceCaption">
         <span class="cityPlaceLocation">
          Gateway town to Petra &middot; Ma&rsquo;an
         </span>
         <h3>
          Wadi Musa
         </h3>
         <p>
          Colourful souvenir stalls near the Petra visitor routes offer handicrafts, textiles and mementos framed by dramatic sandstone. Wadi Musa is the modern gateway town to Petra, providing travellers with accommodation, shops and services before and after exploring the archaeological site.
         </p>
        </div>
       </article>
      </div>
     </div>
     <div class="cityProvinceGalleryHeading" id="city-gallery-maan">
      <h3>
       More to explore in Ma'an
      </h3>
      <span>
       Hover over a photo to learn more
      </span>
     </div>
     <div class="cityPlaceGallery cityPlaceGallery--extra">
      <article aria-label="Little Petra: Little Petra, also called Siq al-Barid, contains narrow sandstone passages, carved niches and building facades. Its quieter scale offers additional insight into the Nabataean world and makes it a rewarding nearby visit alongside the larger archaeological city of Petra." class="cityPlaceCard" tabindex="0">
       <img alt="Little Petra in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/littlePetra.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Siq al-Barid &middot; Ma&rsquo;an
        </span>
        <h3>
         Little Petra
        </h3>
        <p>
         Little Petra, also called Siq al-Barid, contains narrow sandstone passages, carved niches and building facades. Its quieter scale offers additional insight into the Nabataean world and makes it a rewarding nearby visit alongside the larger archaeological city of Petra.
        </p>
       </div>
      </article>
      <article aria-label="Little Petra: A Nabataean archaeological site near Petra, known for its narrow canyon and rock-carved facades." class="cityPlaceCard" tabindex="0">
       <img alt="Little Petra in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/littlePetra.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Petra area &middot; Ma&rsquo;an
        </span>
        <h3>
         Little Petra
        </h3>
        <p>
         A Nabataean archaeological site near Petra, known for its narrow canyon and rock-carved facades.
        </p>
       </div>
      </article>
      <article aria-label="Wadi Rum &middot; Nearby Excursion: Camel riding against sandstone mountains evokes the traditional desert journeys of Wadi Rum. This famous landscape belongs to Aqaba Governorate; it is shown here as a nearby excursion that can complement a visit to Petra and Ma&rsquo;an&rsquo;s southern attractions." class="cityPlaceCard" tabindex="0">
       <img alt="Wadi Rum &middot; Nearby Excursion in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/rum.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Aqaba Governorate &middot; Southern Jordan
        </span>
        <h3>
         Wadi Rum &middot; Nearby Excursion
        </h3>
        <p>
         Camel riding against sandstone mountains evokes the traditional desert journeys of Wadi Rum. This famous landscape belongs to Aqaba Governorate; it is shown here as a nearby excursion that can complement a visit to Petra and Ma&rsquo;an&rsquo;s southern attractions.
        </p>
       </div>
      </article>
     </div>
    </div>
   </section>
   <section aria-labelledby="city-title-aqaba" class="cityProvince cityProvince--banner" id="city-aqaba">
    <div class="cityProvinceHero">
     <img alt="Panoramic scenery from Aqaba Governorate" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/twelve.png"/>
     <div class="cityProvinceHeroContent cityContainer">
      <span class="cityEyebrow cityEyebrow--light">
       GOVERNORATE 12 / 12 &middot; JORDAN BY THE SEA
      </span>
      <h2 id="city-title-aqaba">
       Aqaba
      </h2>
      <p>
       Aqaba is Jordan&rsquo;s gateway to the Red Sea, where warm weather, mountain views and a vibrant waterfront create a very different atmosphere from the country&rsquo;s inland cities. The governorate combines maritime history, commercial activity and a coastline admired for its clear water and marine life.
      </p>
      <a class="cityProvinceHeroLink" href="#city-gallery-aqaba">
       Discover the places
       <span aria-hidden="true">
        &darr;
       </span>
      </a>
     </div>
    </div>
    <div class="cityContainer cityProvinceBody">
     <div class="cityProvinceStory">
      <span class="cityEyebrow">
       GET TO KNOW AQABA
      </span>
      <p>
       Visitors can explore the city&rsquo;s historical sites and markets, relax beside the water and discover coral reefs through responsible snorkelling and diving. Aqaba also offers convenient access to nearby southern desert scenery, making it a natural final destination for a journey through Jordan&rsquo;s varied landscapes.
      </p>
      <p>
       Aqaba&rsquo;s location on the Gulf of Aqaba gives it a distinctive character: desert mountains behind the city, marine life beneath the water and historic trade routes along the coast. Its archaeological sites include the remains of ancient Ayla and the stone walls of Aqaba Castle.
      </p>
      <p>
       Visitors can alternate between the city centre, seaside walks and responsibly guided diving or snorkelling. Colourful coral habitats and underwater attractions make the gulf especially appealing to travellers interested in marine nature.
      </p>
     </div>
     <div class="cityProvinceGalleryHeading" id="city-gallery-aqaba">
      <h3>
       Places to discover in Aqaba
      </h3>
      <span>
       Hover over a photo to discover its story
      </span>
     </div>
     <div class="cityPlaceGallery cityPlaceGallery--four">
      <article aria-label="Aqaba Castle: Aqaba Castle, also called the Mamluk Fort, stands close to the waterfront and reflects the city&rsquo;s long strategic and maritime history. Its sturdy stone facade and historic associations form a fascinating contrast with the nearby modern port and seaside districts." class="cityPlaceCard" tabindex="0">
       <img alt="Aqaba Castle in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/aqabaCastle.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Aqaba waterfront
        </span>
        <h3>
         Aqaba Castle
        </h3>
        <p>
         Aqaba Castle, also called the Mamluk Fort, stands close to the waterfront and reflects the city&rsquo;s long strategic and maritime history. Its sturdy stone facade and historic associations form a fascinating contrast with the nearby modern port and seaside districts.
        </p>
       </div>
      </article>
      <article aria-label="Aqaba City Centre: The Aqaba City Center complex shows the modern shopping side of Jordan&rsquo;s southern coastal city. Visitors can explore stores and everyday urban life before continuing to the beach, historic monuments and the Red Sea&rsquo;s marine attractions." class="cityPlaceCard" tabindex="0">
       <img alt="Aqaba City Centre in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/aqabaCityCenter.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Aqaba
        </span>
        <h3>
         Aqaba City Center
        </h3>
        <p>
         The Aqaba City Center complex shows the modern shopping side of Jordan&rsquo;s southern coastal city. Visitors can explore stores and everyday urban life before continuing to the beach, historic monuments and the Red Sea&rsquo;s marine attractions.
        </p>
       </div>
      </article>
      <article aria-label="Aqaba Marine Reserve: A submerged military vehicle provides a striking sight at one of Aqaba&rsquo;s underwater diving attractions. Artificial underwater exhibits and marine habitats add interest to guided dives, while responsible practices help protect the Red Sea&rsquo;s delicate coral ecosystems." class="cityPlaceCard" tabindex="0">
       <img alt="Aqaba Marine Reserve in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/aqabaMarineReserve.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Gulf of Aqaba &middot; Dive sites
        </span>
        <h3>
         Aqaba Underwater Attractions
        </h3>
        <p>
         A submerged military vehicle provides a striking sight at one of Aqaba&rsquo;s underwater diving attractions. Artificial underwater exhibits and marine habitats add interest to guided dives, while responsible practices help protect the Red Sea&rsquo;s delicate coral ecosystems.
        </p>
       </div>
      </article>
      <article aria-label="Red Sea Diving: A scuba diver swims among bright fish and coral gardens in the clear waters of the Gulf of Aqaba. The northern Red Sea offers remarkable underwater biodiversity, best enjoyed with qualified operators and care to avoid touching or damaging marine life." class="cityPlaceCard" tabindex="0">
       <img alt="Red Sea Diving in Jordan" class="cityPlaceImage" decoding="async" loading="lazy" src="/visit-jordan/pages/about/aboutImage/governoratesImage/redSeaDiving.png"/>
       <div aria-hidden="true" class="cityPlaceShade">
       </div>
       <div class="cityPlaceCaption">
        <span class="cityPlaceLocation">
         Gulf of Aqaba &middot; Aqaba
        </span>
        <h3>
         Red Sea Diving
        </h3>
        <p>
         A scuba diver swims among bright fish and coral gardens in the clear waters of the Gulf of Aqaba. The northern Red Sea offers remarkable underwater biodiversity, best enjoyed with qualified operators and care to avoid touching or damaging marine life.
        </p>
       </div>
      </article>
     </div>
    </div>
   </section>
   <section class="cityClosing cityContainer">
    <span class="cityEyebrow">
     KEEP EXPLORING
    </span>
    <h2>
     Jordan has more stories waiting for you
    </h2>
    <p>
     Explore more heritage, nature, food and local traditions as you plan your journey across the Kingdom.
    </p>
    <a class="cityReturnButton" href="#cityDirectory">
     Back to the governorates
     <span aria-hidden="true">
      &uarr;
     </span>
    </a>
    <div aria-label="Official reference links" class="citySourceLinks">
     <a href="https://moi.gov.jo/En/List/Governorates_and_Sectors" rel="noopener noreferrer" target="_blank">
      Jordan Ministry of Interior &mdash; Governorates &nearrow;
     </a>
     <a href="https://jordan.gov.jo/EN/List/Where_to_go_in_Jordan2" rel="noopener noreferrer" target="_blank">
      Jordan Government &mdash; Where to Go &nearrow;
     </a>
     <a href="https://international.visitjordan.com/where-to-go/" rel="noopener noreferrer" target="_blank">
      Jordan Tourism Board &mdash; Destinations &nearrow;
     </a>
     <a href="https://jerash.visitjordan.com/en/Site/165" rel="noopener noreferrer" target="_blank">
      Visit Jordan &mdash; King Talal Dam &nearrow;
     </a>
     <a href="https://biblical.visitjordan.com/en/BiblicalSite/83" rel="noopener noreferrer" target="_blank">
      Visit Jordan &mdash; Mar Elias &nearrow;
     </a>
     <a href="https://international.visitjordan.com/wheretogo/madaba/" rel="noopener noreferrer" target="_blank">
      Visit Jordan &mdash; Madaba &amp; Mukawir &nearrow;
     </a>
     <a href="https://visitalkarak.com/en/Explore/8" rel="noopener noreferrer" target="_blank">
      Visit Al Karak &mdash; Lot&rsquo;s Cave &nearrow;
     </a>
    </div>
   </section>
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
      Read More &rarr;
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
      Read More &rarr;
     </a>
    </article>
   </div>
  </section>
  
  <script src="/visit-jordan/pages/about/aboutJs/governorates.js"> </script>
@endsection
