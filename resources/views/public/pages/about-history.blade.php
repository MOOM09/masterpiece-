@extends('public.layout')
@section('title', __('Our History').' | '.__('Visit Jordan'))
@section('page_head')
<link href="/visit-jordan/pages/about/aboutCss/history.css?v=19f" rel="stylesheet"/>
@endsection
@section('content')
<main class="historyPage" id="historyTop">
   <section aria-labelledby="historyHeroTitle" class="historyHero vj-photo-cover" data-vj-cover>
    <img class="vj-cover-image" src="{{ \App\Support\PageImages::current() }}" alt="" decoding="async" fetchpriority="high">
    <div aria-hidden="true" class="historyHeroGlow">
    </div>
    <div class="historyHeroInner historyContainer">
     <span class="historyEyebrow historyEyebrow--light">
      {{ __('VISIT JORDAN · THE STORY OF A LAND') }}
     </span>
     <h1 id="historyHeroTitle">
      {{ __('A Journey Through') }}
      <em>
       {{ __('Jordan\'s History') }}
      </em>
     </h1>
     <p>
      {{ __('From the earliest traces of human creativity to great civilizations, pivotal battles, independence and the Hashemite Kingdom — explore the stories that shaped Jordan across thousands of years.') }}
     </p>
     <a class="historyHeroButton" href="#historyTimeline">{{ __('Explore the timeline') }} <span aria-hidden="true">
       &darr;
      </span></a>
    </div>
    <span aria-hidden="true" class="historyHeroSide">
     {{ __('A LAND OF CIVILIZATIONS') }}
    </span>
   </section>
   <div class="historyBreadcrumb historyContainer">
    <a href="/">
     {{ __('Home') }}
    </a>
    <span aria-hidden="true">
     /
    </span>
    <span>
     {{ __('About') }}
    </span>
    <span aria-hidden="true">
     /
    </span>
    <strong>
     {{ __('Our History') }}
    </strong>
   </div>
   <section aria-labelledby="historyTimelineTitle" class="historyTimelineSection historyContainer" id="historyTimeline">
    <header class="historySectionHeading historySectionHeading--center">
     <span class="historyEyebrow">
      {{ __('A CHRONOLOGICAL JOURNEY') }}
     </span>
     <h2 id="historyTimelineTitle">
      {{ __('History of Jordan') }}
     </h2>
     <p>
      {{ __('Jordan is more than a modern nation: its land preserves the stories of prehistoric communities, ancient kingdoms, influential trade cities, changing empires and the emergence of the Hashemite state.') }}
     </p>
    </header>
    <ol class="historyTimeline">
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">{{ __('14,400 years ago') }}</div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>{{ __('The earliest known direct evidence of bread-making') }}</h3>
       <p>{{ __('Charred flatbread-like remains from Shubayqa 1, in northeastern Jordan.') }}</p>
       <a class="historyInlineLink" href="#historyBread">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">{{ __('c. 7500 BCE') }}</div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        {{ __('Ain Ghazal and early villages') }}
       </h3>
       <p>{{ __('Neolithic communities and remarkable human-shaped plaster statues near present-day Amman.') }}</p>
       <a class="historyInlineLink" href="#historyPrehistoric">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">{{ __('c. 1200–500 BCE') }}</div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        {{ __('Ammon, Moab and Edom') }}
       </h3>
       <p>{{ __('Iron Age kingdoms developed across the highlands and valleys east of the Jordan River.') }}</p>
       <a class="historyInlineLink" href="#historyKingdoms">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">{{ __('4th century BCE–106 CE') }}</div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        {{ __('The Nabataeans and Petra') }}
       </h3>
       <p>{{ __('Desert trade routes connected Petra with a network of settlements and distant markets.') }}</p>
       <a class="historyInlineLink" href="#historyPetra">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">{{ __('106 CE onward') }}</div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        {{ __('Roman and Byzantine periods') }}
       </h3>
       <p>{{ __('Cities, roads, theatres, churches and mosaics transformed the landscape.') }}</p>
       <a class="historyInlineLink" href="#historyRoman">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">{{ __('629–636 CE') }}</div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>{{ __('Battles of Mu’tah, Fahl and Yarmouk') }}</h3>
       <p>{{ __('Major early Islamic-era military encounters in and around today’s Jordan.') }}</p>
       <a class="historyInlineLink" href="#historyBattles">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">{{ __('7th–8th centuries') }}</div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        {{ __('Early Islamic Jordan') }}
       </h3>
       <p>{{ __('New political and cultural connections; Umayyad desert residences including Quseir Amra.') }}</p>
       <a class="historyInlineLink" href="#historyIslamic">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">{{ __('12th–16th centuries') }}</div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>{{ __('Crusader, Ayyubid and Mamluk eras') }}</h3>
       <p>{{ __('Strongholds such as Karak and Ajloun reflect the region’s strategic importance.') }}</p>
       <a class="historyInlineLink" href="#historyMedieval">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       1516&ndash;1918
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        {{ __('The Ottoman period') }}
       </h3>
       <p>{{ __('Local towns, caravan routes, and later railway links shaped the region’s life.') }}</p>
       <a class="historyInlineLink" href="#historyOttoman">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       1916&ndash;1918
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        {{ __('The Great Arab Revolt') }}
       </h3>
       <p>{{ __('Sharif Hussein bin Ali launched the revolt; battles took place at Aqaba, Tafila and beyond.') }}</p>
       <a class="historyInlineLink" href="#historyRevolt">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       1921
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        {{ __('The Emirate of Transjordan') }}
       </h3>
       <p>{{ __('Emir Abdullah bin Al Hussein established the foundations of a new political administration.') }}</p>
       <a class="historyInlineLink" href="#historyModern">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       1946
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        {{ __('Jordanian independence') }}
       </h3>
       <p>{{ __('Transjordan became the independent Hashemite Kingdom of Jordan.') }}</p>
       <a class="historyInlineLink" href="#historyModern">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       1952
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        {{ __('A new constitution') }}
       </h3>
       <p>{{ __('The Constitution of 1952 became a major foundation of Jordan’s constitutional system.') }}</p>
       <a class="historyInlineLink" href="#historyMonarchs">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       1968
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>{{ __('The Battle of Karameh') }}</h3>
       <p>{{ __('A significant military confrontation at Karameh in the Jordan Valley.') }}</p>
       <a class="historyInlineLink" href="#historyBattles">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">{{ __('1999–present') }}</div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        {{ __('Jordan under King Abdullah II') }}
       </h3>
       <p>{{ __('A new reign began in February 1999 and continues into the present.') }}</p>
       <a class="historyInlineLink" href="#historyAbdullah2">
        {{ __('Explore this chapter →') }}
       </a>
      </div>
     </li>
    </ol>
    <p class="historyTimelineNote">{{ __('Dates referring to prehistoric or ancient eras are approximate. Explore the chapters below for context and original sources.') }}</p>
   </section>
   <div class="historyChapterDivider">
    <span>{{ __('THE LAND BEFORE KINGDOMS') }}</span>
   </div>
   <section class="historyStory historyContainer" id="historyBread">
    <div class="historyStoryGrid">
     <div class="historyStoryText">
      <span class="historyEyebrow">{{ __('PREHISTORY · AROUND 14,400 YEARS AGO') }}</span>
      <h2>{{ __('A Bread-Making Discovery That Changed History') }}</h2>
      <p>{{ __('In the Black Desert of northeastern Jordan, archaeologists uncovered charred remains of bread-like food at the Natufian site of Shubayqa 1. The fragments date back approximately 14,400 years and represent the earliest direct archaeological evidence of bread-making reported by the researchers.') }}</p>
      <p>{{ __('These small remains reveal something extraordinary: hunter-gatherers were preparing flatbread-like food from wild cereals and other plants long before farming became widespread. The research showed that bread-making preceded the development of agriculture in the region by at least 4,000 years.') }}</p>
      <p>{{ __('The discovery, published in 2018 in the scientific journal Proceedings of the National Academy of Sciences, gives Jordan an important place in the study of food, innovation and early human societies. Scientists did not find a complete modern-looking loaf, but charred food fragments examined under the microscope.') }}</p>
      <a class="historySource" href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6077754/" rel="noopener noreferrer" target="_blank">{{ __('Scientific research: Shubayqa 1 (PNAS)') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
     <figure aria-label="Shubayqa 1 &middot; Ancient Bread Remains" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--bread" role="img">
     </figure>
    </div>
   </section>
   <section class="historyStory historyStory--soft" id="historyPrehistoric">
    <div class="historyContainer historyStoryGrid historyStoryGrid--reverse">
     <div class="historyStoryText">
      <span class="historyEyebrow">{{ __('NEOLITHIC JORDAN') }}</span>
      <h2>{{ __('Ain Ghazal and the First Settled Communities') }}</h2>
      <p>{{ __('Thousands of years before the appearance of modern cities, communities in the area of present-day Amman established settlements, cultivated plants and experimented with new ways of living. Ain Ghazal is among the best-known sites associated with this transformation from mobile groups to more settled village life.') }}</p>
      <p>{{ __('Its remarkable plaster statues, dating back roughly 9,700 years, are among the earliest large-scale representations of the human form. Their careful construction suggests complex social practices, artistic skill and symbolic traditions that still fascinate archaeologists.') }}</p>
      <p>{{ __('Visitors can explore this chapter of human history through the collections of The Jordan Museum in Amman, which presents artefacts and stories covering an immense span of the region\'s past.') }}</p>
      <a class="historySource" href="https://museums.visitjordan.com/en/Museum/5" rel="noopener noreferrer" target="_blank">{{ __('The Jordan Museum – prehistoric collections') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
     <div aria-label="Ain Ghazal Plaster Statues" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--statues" role="img">
     </div>
    </div>
   </section>
   <div class="historyChapterDivider">
    <span>{{ __('ANCIENT CIVILIZATIONS') }}</span>
   </div>
   <section class="historyStory historyContainer" id="historyKingdoms">
    <div class="historyStoryGrid">
     <div class="historyStoryText">
      <span class="historyEyebrow">{{ __('IRON AGE · FIRST MILLENNIUM BCE') }}</span>
      <h2>
       {{ __('Ammon, Moab and Edom') }}
      </h2>
      <p>{{ __('Long before the modern borders of Jordan existed, the central and southern highlands were home to distinct Iron Age kingdoms. Ammon was associated with the area around present-day Amman, Moab occupied much of the central plateau east of the Dead Sea, and Edom developed farther south.') }}</p>
      <p>{{ __('These kingdoms participated in regional trade, agriculture and diplomacy while maintaining their own rulers and local traditions. Fortified settlements, inscriptions, pottery and religious objects provide evidence of everyday life and political change. The region was never isolated: it formed part of a wider network connected to the Levant, Arabia and Mesopotamia.') }}</p>
      <p>{{ __('Ancient Rabbath-Ammon, now part of Amman\'s historical landscape, is an accessible starting point for learning about the Ammonite past. The surviving remains also remind us that buildings visible today may belong to much later periods than the earliest inhabitants.') }}</p>
      <a class="historySource" href="https://museums.visitjordan.com/en/Museum/5" rel="noopener noreferrer" target="_blank">{{ __('Explore the Jordan Museum’s chronological collections') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
     <div aria-label="Amman Citadel &middot; Ancient Kingdoms" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--ammon" role="img">
     </div>
    </div>
   </section>
   <section class="historyStory historyStory--soft" id="historyPetra">
    <div class="historyContainer historyStoryGrid historyStoryGrid--reverse">
     <div class="historyStoryText">
      <span class="historyEyebrow">{{ __('NABATAEAN CIVILIZATION') }}</span>
      <h2>{{ __('Petra: A City Carved Into History') }}</h2>
      <p>{{ __('The Nabataeans built one of the ancient world\'s most impressive trading centres at Petra. Its position between Arabia, Egypt and the eastern Mediterranean helped merchants connect valuable goods, including incense, spices and textiles, with distant markets.') }}</p>
      <p>{{ __('Yet Petra was much more than a commercial stop. Its carved monuments, tombs, temples and carefully engineered channels and water reservoirs show extraordinary architectural skill and an ability to thrive in a dry mountain environment. The Siq provides a dramatic approach to Al-Khazneh, while other monuments reveal the city\'s wider cultural and religious life.') }}</p>
      <p>{{ __('In 106 CE the Nabataean kingdom was incorporated into the Roman Empire. Petra continued to experience changes under Roman and Byzantine administration. Today it is recognised as a UNESCO World Heritage Site and remains central to Jordan\'s cultural identity and tourism.') }}</p>
      <a class="historySource" href="https://whc.unesco.org/en/list/326" rel="noopener noreferrer" target="_blank">{{ __('UNESCO World Heritage – Petra') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
     <div aria-label="Petra &middot; Al-Khazneh" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--petra" role="img">
     </div>
    </div>
   </section>
   <section class="historyStory historyContainer" id="historyRoman">
    <div class="historyStoryGrid">
     <div class="historyStoryText">
      <span class="historyEyebrow">{{ __('ROMAN & BYZANTINE ERAS') }}</span>
      <h2>{{ __('Cities, Colonnades and Mosaics') }}</h2>
      <p>{{ __('Under Roman rule, urban centres in the region grew within a network of roads and trade routes. Jerash, ancient Gerasa, preserves columns, theatres, plazas and temples that help visitors imagine public life during the Roman period. Umm Qais, ancient Gadara, offers another window into the cities of the wider Decapolis region.') }}</p>
      <p>{{ __('In the Byzantine period, Christian communities built churches and decorated sacred spaces with intricate mosaic floors. Umm ar-Rasas, originally associated with a Roman military site, contains churches and mosaics representing cities and landscapes of the region.') }}</p>
      <p>{{ __('Together these archaeological sites demonstrate that the history of Jordan is not a single uninterrupted culture but a succession of communities, religions, artistic styles and institutions leaving visible traces across the country.') }}</p>
      <a class="historySource" href="https://whc.unesco.org/en/list/1093" rel="noopener noreferrer" target="_blank">{{ __('UNESCO – Umm ar-Rasas and its mosaics') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
     <div aria-label="Jerash Roman Columns" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--jerash" role="img">
     </div>
    </div>
   </section>
   <section class="historyStory historyStory--soft" id="historyIslamic">
    <div class="historyContainer historyStoryGrid historyStoryGrid--reverse">
     <div class="historyStoryText">
      <span class="historyEyebrow">{{ __('7TH–8TH CENTURIES AND BEYOND') }}</span>
      <h2>{{ __('Early Islamic Jordan and the Desert Castles') }}</h2>
      <p>{{ __('In the seventh century, the rise of the early Islamic caliphates reshaped political, economic and cultural connections across the Levant. Jordan became part of an extensive region linking important cities, routes and communities under changing Muslim administrations.') }}</p>
      <p>{{ __('The Umayyad period left a particularly distinctive architectural heritage in the desert east of Amman. Quseir Amra, an early eighth-century desert complex, is famous for its reception hall, bathhouse and exceptional wall paintings. These frescoes preserve scenes of people, animals and celestial imagery that open an unusual window into early Islamic art.') }}</p>
      <p>{{ __('Other desert buildings such as Qasr Kharana and Qasr al-Mushatta show the variety of structures associated with the region. They should not all be treated as military castles: their purposes included residence, administration and hospitality, and some functions remain debated.') }}</p>
      <a class="historySource" href="https://whc.unesco.org/en/list/327" rel="noopener noreferrer" target="_blank">{{ __('UNESCO – Quseir Amra') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
     <div aria-label="Quseir Amra &middot; Desert Heritage" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--castles" role="img">
     </div>
    </div>
   </section>
   <section class="historyStory historyContainer" id="historyMedieval">
    <div class="historyStoryGrid">
     <div class="historyStoryText">
      <span class="historyEyebrow">{{ __('12TH–16TH CENTURIES') }}</span>
      <h2>{{ __('Fortresses and Changing Powers') }}</h2>
      <p>{{ __('During the medieval centuries, Jordan\'s location between Syria, Egypt and the Arabian Peninsula gave its valleys and highlands strategic importance. Crusader forces built or held strongholds along important routes; Karak Castle became a prominent fortress during the twelfth century.') }}</p>
      <p>{{ __('Muslim rulers, including the Ayyubids and later the Mamluks, contested and reorganised this landscape. Ajloun Castle, built under Ayyubid authority in the late twelfth century, helped defend routes and settlements in northern Jordan. The region\'s monuments tell stories of trade, defense, state administration and encounters between communities.') }}</p>
      <p>{{ __('Castles were never simply battlefields: they were also centres of storage, local governance and daily life. The masonry, gates and hilltop views visible today can help visitors imagine how geography shaped power.') }}</p>
      <a class="historySource" href="https://museums.visitjordan.com/en/Museum/5" rel="noopener noreferrer" target="_blank">{{ __('The Jordan Museum – historical periods') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
     <div aria-label="Karak or Ajloun Castle" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--karak" role="img">
     </div>
    </div>
   </section>
   <section class="historyStory historyStory--soft" id="historyOttoman">
    <div class="historyContainer historyStoryGrid historyStoryGrid--reverse">
     <div class="historyStoryText">
      <span class="historyEyebrow">
       1516&ndash;1918
      </span>
      <h2>{{ __('Jordan During the Ottoman Era') }}</h2>
      <p>{{ __('For centuries, the territory of present-day Jordan was part of the Ottoman Empire. Local communities lived in towns, farming villages and pastoral areas, connected by trade, pilgrimage and social networks extending across the region.') }}</p>
      <p>{{ __('In the late Ottoman period, the city of As-Salt became a prosperous commercial centre. Its historic buildings, yellow limestone façades, stairways and traditions of shared urban life offer a rich example of Jordan\'s heritage from the nineteenth and early twentieth centuries.') }}</p>
      <p>{{ __('The Hejaz Railway, constructed in the early twentieth century, linked Damascus with Medina and passed through stations in what is now Jordan. It facilitated travel and later became strategically significant during the First World War and the Great Arab Revolt.') }}</p>
      <a class="historySource" href="https://whc.unesco.org/en/list/689/" rel="noopener noreferrer" target="_blank">{{ __('UNESCO – As-Salt’s Ottoman-era heritage') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
     <div aria-label="Historic As-Salt or Hejaz Railway" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--salt" role="img">
     </div>
    </div>
   </section>
   <div class="historyChapterDivider">
    <span>{{ __('THE BATTLES THAT SHAPED THE REGION') }}</span>
   </div>
   <section aria-labelledby="historyBattlesTitle" class="historyBattles historyContainer" id="historyBattles">
    <div class="historySectionHeading historySectionHeading--center">
     <span class="historyEyebrow">{{ __('MILITARY HISTORY') }}</span>
     <h2 id="historyBattlesTitle">{{ __('Important Battles in Jordan’s History') }}</h2>
     <p>{{ __('From early Islamic-era battles to the Great Arab Revolt and modern conflicts, these events help explain the strategic importance of Jordan\'s valleys, deserts and transport routes.') }}</p>
    </div>
    <div class="historyBattleGrid">
     <article class="historyBattleCard">
      <div aria-label="Suggested photo: Battle of Mu&rsquo;tah" class="historyBattleCardMedia historyPhotoPlaceholder" role="img" style="--historyOptionalImage: url('{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/historyBattleMutah.jpg') }}')">
      </div>
      <div class="historyBattleCardContent">
       <span class="historyDateTag">{{ __('629 CE') }}</span>
       <h3>{{ __('Battle of Mu’tah') }}</h3>
       <p class="historyPlace">{{ __('Mu’tah · Karak Governorate') }}</p>
       <p>{{ __('One of the earliest encounters between a Muslim force and Byzantine-aligned forces took place near Mu’tah. The battle is closely associated with Zayd ibn Harithah, Ja’far ibn Abi Talib and Abdullah ibn Rawahah. It remains an important site of religious and military memory.') }}</p>
       <a class="historySource" href="https://www.jaf.mil.jo/ContentstemplateC/_Geography_and_history.aspx" rel="noopener noreferrer" target="_blank">{{ __('Historical source / tourism reference') }} <span aria-hidden="true">
         &nearrow;
        </span></a>
      </div>
     </article>
     <article class="historyBattleCard">
      <div aria-label="Suggested photo: Battle of Fahl" class="historyBattleCardMedia historyPhotoPlaceholder" role="img" style="--historyOptionalImage: url('{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/historyBattleFahl.jpg') }}')">
      </div>
      <div class="historyBattleCardContent">
       <span class="historyDateTag">{{ __('c. 634–635 CE') }}</span>
       <h3>{{ __('Battle of Fahl') }}</h3>
       <p class="historyPlace">{{ __('Pella (Tabaqat Fahl) · Northern Jordan') }}</p>
       <p>{{ __('Fahl, near the ancient city of Pella in the northern Jordan Valley, was the scene of an early confrontation between Muslim and Byzantine forces. Accounts vary over the precise dating, but the battle is connected with the transition from Byzantine to early Islamic rule.') }}</p>
       <a class="historySource" href="https://biblical.visitjordan.com/en/BiblicalSite/69" rel="noopener noreferrer" target="_blank">{{ __('Historical source / tourism reference') }} <span aria-hidden="true">
         &nearrow;
        </span></a>
      </div>
     </article>
     <article class="historyBattleCard">
      <div aria-label="Suggested photo: Battle of Yarmouk" class="historyBattleCardMedia historyPhotoPlaceholder" role="img" style="--historyOptionalImage: url('{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/historyBattleYarmouk.jpg') }}')">
      </div>
      <div class="historyBattleCardContent">
       <span class="historyDateTag">{{ __('636 CE') }}</span>
       <h3>{{ __('Battle of Yarmouk') }}</h3>
       <p class="historyPlace">{{ __('Yarmouk River region · Jordan–Syria borderlands') }}</p>
       <p>{{ __('This decisive battle took place in the wider Yarmouk River region, close to the modern borderlands rather than simply inside present-day Jordan. Its outcome transformed political power in the Levant and helped end Byzantine control over much of the region.') }}</p>
       <a class="historySource" href="https://international.visitjordan.com/wheretogo/irbid/" rel="noopener noreferrer" target="_blank">{{ __('Historical source / tourism reference') }} <span aria-hidden="true">
         &nearrow;
        </span></a>
      </div>
     </article>
     <article class="historyBattleCard">
      <div aria-label="Suggested photo: The Capture of Aqaba" class="historyBattleCardMedia historyPhotoPlaceholder" role="img" style="--historyOptionalImage: url('{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/historyBattleAqaba.jpg') }}')">
      </div>
      <div class="historyBattleCardContent">
       <span class="historyDateTag">{{ __('1917 CE') }}</span>
       <h3>{{ __('The Capture of Aqaba') }}</h3>
       <p class="historyPlace">{{ __('Aqaba · Southern Jordan') }}</p>
       <p>{{ __('Arab Revolt forces captured Aqaba in July 1917, turning the Red Sea port into an important base for later operations. The event connected the history of today’s Jordan with the wider campaign against Ottoman control during the First World War.') }}</p>
       <a class="historySource" href="https://www.jaf.mil.jo/ContentstemplateC/Great_Arab_Revolt_Battles_in_Jordan.aspx" rel="noopener noreferrer" target="_blank">{{ __('Historical source / tourism reference') }} <span aria-hidden="true">
         &nearrow;
        </span></a>
      </div>
     </article>
     <article class="historyBattleCard">
      <div aria-label="Suggested photo: Battle of Tafila" class="historyBattleCardMedia historyPhotoPlaceholder" role="img" style="--historyOptionalImage: url('{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/historyBattleTafila.jpg') }}')">
      </div>
      <div class="historyBattleCardContent">
       <span class="historyDateTag">{{ __('1918 CE') }}</span>
       <h3>{{ __('Battle of Tafila') }}</h3>
       <p class="historyPlace">{{ __('Tafila · Southern Jordan') }}</p>
       <p>{{ __('In January 1918, Arab Revolt forces fought Ottoman troops near Tafila. The fighting reflected the importance of the southern highlands, communications routes and the campaign to challenge Ottoman garrisons in the region.') }}</p>
       <a class="historySource" href="https://www.jaf.mil.jo/ContentstemplateC/Great_Arab_Revolt_Battles_in_Jordan.aspx" rel="noopener noreferrer" target="_blank">{{ __('Historical source / tourism reference') }} <span aria-hidden="true">
         &nearrow;
        </span></a>
      </div>
     </article>
     <article class="historyBattleCard">
      <div aria-label="Suggested photo: Battle of Karameh" class="historyBattleCardMedia historyPhotoPlaceholder" role="img" style="--historyOptionalImage: url('{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/historyBattleKarameh.jpg') }}')">
      </div>
      <div class="historyBattleCardContent">
       <span class="historyDateTag">{{ __('21 March 1968') }}</span>
       <h3>{{ __('Battle of Karameh') }}</h3>
       <p class="historyPlace">{{ __('Al-Karameh · Jordan Valley') }}</p>
       <p>{{ __('Jordanian armed forces, alongside Palestinian fighters, fought an Israeli military operation in the Jordan Valley. The battle became an important symbol in Jordan’s national military memory after the 1967 war. Accounts of its wider significance vary, so historical study benefits from consulting more than one perspective.') }}</p>
       <a class="historySource" href="https://www.jaf.mil.jo/contentstemplatec/War_of_1968ar.aspx" rel="noopener noreferrer" target="_blank">{{ __('Historical source / tourism reference') }} <span aria-hidden="true">
         &nearrow;
        </span></a>
      </div>
     </article>
    </div>
    <div class="historyNote">
     <strong>{{ __('Historical note') }}</strong>
     <p>{{ __('Some ancient battle dates and sites are debated, and historical boundaries differed from those of modern Jordan. The Yarmouk battle is associated with the border region, not a claim that all fighting took place inside modern Jordan.') }}</p>
    </div>
   </section>
   <div class="historyChapterDivider">
    <span>{{ __('THE ROAD TO MODERN JORDAN') }}</span>
   </div>
   <section class="historyStory historyContainer" id="historyRevolt">
    <div class="historyStoryGrid">
     <div class="historyStoryText">
      <span class="historyEyebrow">{{ __('1916 · THE GREAT ARAB REVOLT') }}</span>
      <h2>{{ __('Sharif Hussein bin Ali and the Great Arab Revolt') }}</h2>
      <p>{{ __('Sharif Hussein bin Ali, the Hashemite leader based in Mecca, launched the Great Arab Revolt against Ottoman rule in June 1916. His sons, including Abdullah and Faisal, took part in military and political campaigns that transformed the future of the region during and after the First World War.') }}</p>
      <p>{{ __('In the territory of present-day Jordan, operations connected with the revolt included the capture of Aqaba in 1917, attacks on the Hejaz Railway and fighting around Tafila and Ma\'an in 1918. The revolt became an important part of the Hashemite political narrative and the story of the modern Jordanian state.') }}</p>
      <p>{{ __('It is important to distinguish the people shown here: Sharif Hussein bin Ali was the leader of the Great Arab Revolt, not one of the four kings of Jordan. His son Abdullah became the founder of the Emirate of Transjordan and later King Abdullah I.') }}</p>
      <a class="historySource" href="https://rhc.jo/en/sharif-hussein-bin-ali-1853-1931" rel="noopener noreferrer" target="_blank">{{ __('Royal Hashemite Court – Sharif Hussein bin Ali') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
      <a class="historySource" href="https://www.jaf.mil.jo/ContentstemplateC/Great_Arab_Revolt_Battles_in_Jordan.aspx" rel="noopener noreferrer" target="_blank">{{ __('Jordan Armed Forces – Arab Revolt battles') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
     <figure class="historyStoryMedia historyPortraitMedia">
      <img decoding="async" alt="Historical portrait of Sharif Hussein bin Ali, leader of the Great Arab Revolt" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/shreef.png') }}"/>
      <figcaption>{{ __('Sharif Hussein bin Ali · Leader of the Great Arab Revolt') }}</figcaption>
     </figure>
    </div>
   </section>
   <section class="historyStory historyStory--soft" id="historyModern">
    <div class="historyContainer historyStoryGrid historyStoryGrid--reverse">
     <div class="historyStoryText">
      <span class="historyEyebrow">
       1921&ndash;1946
      </span>
      <h2>{{ __('From the Emirate to Independence') }}</h2>
      <p>{{ __('Following the First World War and the collapse of Ottoman authority, the region entered a period of major political reorganisation. Abdullah bin Al Hussein arrived in Ma\'an in 1920 and moved north to Amman in 1921. The Emirate of Transjordan took shape under his leadership, during a period of British involvement in the territory.') }}</p>
      <p>{{ __('Institutions of government, administration and public life developed in the following decades. The Basic Law of 1928 established an early constitutional framework. On 25 May 1946, Jordan achieved formal independence and Abdullah became King of the Hashemite Kingdom of Jordan.') }}</p>
      <p>{{ __('These developments did not erase the region\'s earlier identities. Rather, they mark the emergence of the modern state whose population drew on the area\'s urban, rural and Bedouin communities and its long connections across the Levant and Arabia.') }}</p>
      <a class="historySource" href="https://rhc.jo/en/king-abdullah-bin-al-hussein-1882-1951" rel="noopener noreferrer" target="_blank">{{ __('Royal Hashemite Court – King Abdullah I') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
     <div aria-label="Jordanian Independence &middot; 1946" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--independence" role="img">
     </div>
    </div>
   </section>
   <section class="historyFlagSection" id="historyFlag">
    <div class="historyContainer">
     <header class="historySectionHeading historySectionHeading--center">
      <span class="historyEyebrow">{{ __('THE NATIONAL FLAG') }}</span>
      <h2>{{ __('The Story and Meaning of Jordan’s Flag') }}</h2>
      <p>{{ __('Inspired by the Great Arab Revolt, the Jordanian flag brings together colours and symbols linked to centuries of Arab and Hashemite history. Its present design was formally adopted in 1928.') }}</p>
     </header>
     <div class="historyFlagLayout">
      <figure class="historyFlagPhoto">
       <img decoding="async" alt="Flag of Jordan showing black, white and green stripes, a red triangle and a seven-pointed white star" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/historyFlag.jpg') }}"/>
       <figcaption>{{ __('The national flag of the Hashemite Kingdom of Jordan') }}</figcaption>
      </figure>
      <div class="historyFlagMeanings">
       <div class="historyFlagMeaning historyFlagMeaning--black">
        <i aria-hidden="true">
        </i>
        <div>
         <h3>{{ __('Black') }}</h3>
         <strong>{{ __('Abbasid heritage') }}</strong>
         <p>{{ __('Associated with the Abbasid state and the Oqab banner.') }}</p>
        </div>
       </div>
       <div class="historyFlagMeaning historyFlagMeaning--white">
        <i aria-hidden="true">
        </i>
        <div>
         <h3>{{ __('White') }}</h3>
         <strong>{{ __('Umayyad heritage') }}</strong>
         <p>{{ __('The white banner associated with the Umayyad state.') }}</p>
        </div>
       </div>
       <div class="historyFlagMeaning historyFlagMeaning--green">
        <i aria-hidden="true">
        </i>
        <div>
         <h3>{{ __('Green') }}</h3>
         <strong>{{ __('Fatimid heritage') }}</strong>
         <p>{{ __('The green colour associated with the Fatimid state.') }}</p>
        </div>
       </div>
       <div class="historyFlagMeaning historyFlagMeaning--red">
        <i aria-hidden="true">
        </i>
        <div>
         <h3>{{ __('Red') }}</h3>
         <strong>{{ __('Hashemite heritage') }}</strong>
         <p>{{ __('The red triangle recalls the historic banner of the Hashemite family and the Arab Revolt.') }}</p>
        </div>
       </div>
       <div class="historyFlagMeaning historyFlagMeaning--seven-pointed-star">
        <i aria-hidden="true">
        </i>
        <div>
         <h3>{{ __('Seven-pointed star') }}</h3>
         <strong>{{ __('Seven verses of Al-Fatihah') }}</strong>
         <p>{{ __('The white seven-pointed star symbolises the seven verses of Surat Al-Fatihah.') }}</p>
        </div>
       </div>
      </div>
     </div>
     <div class="historyCenteredSource">
      <a class="historySource" href="https://rhc.jo/en/the-jordanian-flag-and-the-national-anthem" rel="noopener noreferrer" target="_blank">{{ __('Royal Hashemite Court – official flag symbolism') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
      <a class="historySource" href="https://www.rhc.jo/en/the-hashemite-flags" rel="noopener noreferrer" target="_blank">{{ __('Royal Hashemite Court – historical Hashemite flags') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
    </div>
   </section>
   <div class="historyChapterDivider">
    <span>{{ __('THE HASHEMITE KINGS OF JORDAN') }}</span>
   </div>
   <section class="historyMonarchIntro historyContainer" id="historyMonarchs">
    <div class="historySectionHeading historySectionHeading--center">
     <span class="historyEyebrow">{{ __('1921–PRESENT') }}</span>
     <h2>{{ __('Four Kings, Four Chapters of Modern Jordan') }}</h2>
     <p>{{ __('Meet the four Hashemite monarchs of Jordan. Each reign is presented as a distinct chapter, with the major milestones and historical context that shaped the country.') }}</p>
    </div>
   </section>
   <section class="historyMonarch historyContainer" id="historyAbdullah1">
    <div class="historyMonarchLayout">
     <figure class="historyMonarchPortrait">
      <img decoding="async" alt="Historical portrait of King Abdullah I, founder of the Hashemite Kingdom of Jordan" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/abdallahone.jpg') }}"/>
      <figcaption>{{ __('King Abdullah I · 1882–1951') }}</figcaption>
     </figure>
     <div class="historyMonarchStory">
      <span class="historyEyebrow">{{ __('THE FOUNDING KING · 1921–1951') }}</span>
      <h2>{{ __('King Abdullah I bin Al Hussein') }}</h2>
      <p class="historyMonarchSubtitle">{{ __('Founder of the Emirate of Transjordan and the Hashemite Kingdom of Jordan') }}</p>
      <p>{{ __('King Abdullah I was born in Mecca in 1882 and participated in the political and military events surrounding the Great Arab Revolt. Following the war and the collapse of Arab rule in Damascus in 1920, he travelled north and arrived in Ma\'an, later reaching Amman.') }}</p>
      <p>{{ __('In 1921, Abdullah became Emir of Transjordan. His government worked to establish institutions of administration, security and political representation in a territory undergoing rapid change. The Basic Law of 1928 and the first legislative elections in 1929 were important developments in this early period.') }}</p>
      <p>{{ __('After independence on 25 May 1946, he became King of the Hashemite Kingdom of Jordan. The 1948 Arab–Israeli war and its consequences deeply affected the country during his reign. King Abdullah I was assassinated in Jerusalem on 20 July 1951.') }}</p>
      <ul class="historyMilestones">
       <li>
        <strong>
         1921
        </strong>
        <span>{{ __('Foundation of the Emirate of Transjordan') }}</span>
       </li>
       <li>
        <strong>
         1928&ndash;1929
        </strong>
        <span>{{ __('Basic Law and first legislative elections') }}</span>
       </li>
       <li>
        <strong>
         1946
        </strong>
        <span>{{ __('Jordanian independence and monarchy') }}</span>
       </li>
       <li>
        <strong>
         1951
        </strong>
        <span>{{ __('End of his reign after his assassination') }}</span>
       </li>
      </ul>
      <a class="historySource" href="https://rhc.jo/en/king-abdullah-bin-al-hussein-1882-1951" rel="noopener noreferrer" target="_blank">{{ __('Official biography – King Abdullah I') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
    </div>
   </section>
   <section class="historyMonarch historyMonarch--soft" id="historyTalal">
    <div class="historyContainer historyMonarchLayout historyMonarchLayout--reverse">
     <figure class="historyMonarchPortrait">
      <img decoding="async" alt="Historical portrait of King Talal bin Abdullah" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/talal.jpg') }}"/>
      <figcaption>{{ __('King Talal · 1909–1972') }}</figcaption>
     </figure>
     <div class="historyMonarchStory">
      <span class="historyEyebrow">{{ __('THE CONSTITUTIONAL KING · 1951–1952') }}</span>
      <h2>{{ __('King Talal bin Abdullah') }}</h2>
      <p class="historyMonarchSubtitle">{{ __('Remembered for the Constitution of 1952') }}</p>
      <p>{{ __('King Talal, the eldest son of King Abdullah I, became monarch in 1951. He had received education in the region and military training at the Royal Military Academy Sandhurst in Britain. His reign was brief, yet it is associated with one of the most consequential institutional documents in Jordan\'s modern history.') }}</p>
      <p>{{ __('The Constitution of 1952 helped define the constitutional monarchy, the responsibilities of government, the legislative process and the rights and duties of citizens. During his reign, free education also received official recognition, and the state continued developing its legal framework.') }}</p>
      <p>{{ __('Because of illness, Talal could not continue to exercise the duties of the throne. In August 1952, his son Hussein was proclaimed King, while a regency council served until Hussein reached the constitutionally required age to assume his powers.') }}</p>
      <ul class="historyMilestones">
       <li>
        <strong>
         1951
        </strong>
        <span>{{ __('Accession to the throne') }}</span>
       </li>
       <li>
        <strong>
         1952
        </strong>
        <span>{{ __('Promulgation of the Constitution of Jordan') }}</span>
       </li>
       <li>
        <strong>{{ __('August 1952') }}</strong>
        <span>{{ __('Succession by King Hussein') }}</span>
       </li>
      </ul>
      <a class="historySource" href="https://rhc.jo/en/king-talal-bin-abdullah-1909-1972" rel="noopener noreferrer" target="_blank">{{ __('Official biography – King Talal') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
    </div>
   </section>
   <section class="historyMonarch historyContainer" id="historyHussein">
    <div class="historyMonarchLayout">
     <figure class="historyMonarchPortrait">
      <img decoding="async" alt="Portrait of King Hussein bin Talal" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/husen.jpg') }}"/>
      <figcaption>{{ __('King Hussein · 1935–1999') }}</figcaption>
     </figure>
     <div class="historyMonarchStory">
      <span class="historyEyebrow">{{ __('A REIGN OF TRANSFORMATION · 1952–1999') }}</span>
      <h2>{{ __('King Hussein bin Talal') }}</h2>
      <p class="historyMonarchSubtitle">{{ __('A long reign through major regional change') }}</p>
      <p>{{ __('King Hussein was proclaimed monarch on 11 August 1952 and assumed his constitutional powers on 2 May 1953. Over nearly five decades, Jordan experienced profound demographic, political and economic changes alongside wars and upheavals across the Middle East.') }}</p>
      <p>{{ __('During his reign, the country expanded education, healthcare and infrastructure while confronting difficult regional pressures. Jordan\'s role in the 1967 Arab–Israeli war resulted in the loss of control of the West Bank, including East Jerusalem. In 1968, the Battle of Karameh became a defining event in Jordanian military memory. The domestic conflict of 1970–1971 was another serious chapter in Jordan\'s modern history.') }}</p>
      <p>{{ __('In the final decades of his rule, Jordan navigated political and economic adjustments, including the resumption of parliamentary elections in 1989. In 1994, Jordan and Israel signed a peace treaty. King Hussein died on 7 February 1999, and his son Abdullah II succeeded him.') }}</p>
      <ul class="historyMilestones">
       <li>
        <strong>
         1953
        </strong>
        <span>{{ __('Assumed constitutional powers') }}</span>
       </li>
       <li>
        <strong>
         1967&ndash;1968
        </strong>
        <span>{{ __('Regional war and Battle of Karameh') }}</span>
       </li>
       <li>
        <strong>
         1989
        </strong>
        <span>{{ __('Resumption of parliamentary elections') }}</span>
       </li>
       <li>
        <strong>
         1994
        </strong>
        <span>{{ __('Jordan–Israel peace treaty') }}</span>
       </li>
       <li>
        <strong>
         1999
        </strong>
        <span>{{ __('End of his reign') }}</span>
       </li>
      </ul>
      <a class="historySource" href="https://rhc.jo/en/king-hussein-bin-talal-1935-1999" rel="noopener noreferrer" target="_blank">{{ __('Official biography – King Hussein') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
      <a class="historySource" href="https://avalon.law.yale.edu/20th_century/jordan_treaty.asp" rel="noopener noreferrer" target="_blank">{{ __('Full text – 1994 Peace Treaty') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
    </div>
   </section>
   <section class="historyMonarch historyMonarch--soft" id="historyAbdullah2">
    <div class="historyContainer historyMonarchLayout historyMonarchLayout--reverse">
     <figure class="historyMonarchPortrait">
      <img decoding="async" alt="Portrait of King Abdullah II bin Al Hussein" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/abdallah2.jpg') }}"/>
      <figcaption>{{ __('King Abdullah II · Born 1962') }}</figcaption>
     </figure>
     <div class="historyMonarchStory">
      <span class="historyEyebrow">{{ __('1999–PRESENT') }}</span>
      <h2>{{ __('King Abdullah II bin Al Hussein') }}</h2>
      <p class="historyMonarchSubtitle">{{ __('The current monarch of Jordan') }}</p>
      <p>{{ __('King Abdullah II was born in Amman on 30 January 1962. He studied in Jordan and abroad and completed military education at Sandhurst. Before becoming king, he served in the Jordan Armed Forces, including leadership roles in the country\'s special forces.') }}</p>
      <p>{{ __('He assumed his constitutional powers as King in February 1999, following the death of King Hussein. His reign has included initiatives related to economic development, educational opportunities, technology, public-sector administration and Jordan\'s international relations, alongside ongoing regional and domestic challenges.') }}</p>
      <p>{{ __('In constitutional and political life, the period has seen institutional reforms and debates about representative government, modernisation and the economy. Jordan\'s cultural heritage — including Petra, As-Salt and other archaeological sites — also remains an important part of its national and international identity.') }}</p>
      <p>{{ __('Because this is a continuing reign, recent policy details and statistics should be checked against up-to-date official publications before they are added to a historical account.') }}</p>
      <ul class="historyMilestones">
       <li>
        <strong>
         1962
        </strong>
        <span>{{ __('Born in Amman') }}</span>
       </li>
       <li>
        <strong>
         1999
        </strong>
        <span>{{ __('Acceded to the throne') }}</span>
       </li>
       <li>
        <strong>
         2009
        </strong>
        <span>{{ __('Prince Al Hussein named Crown Prince') }}</span>
       </li>
       <li>
        <strong>{{ __('Today') }}</strong>
        <span>{{ __('Continuing reign') }}</span>
       </li>
      </ul>
      <a class="historySource" href="https://www.rhc.jo/en/king-abdullah" rel="noopener noreferrer" target="_blank">{{ __('Official biography – King Abdullah II') }} <span aria-hidden="true">
        &nearrow;
       </span></a>
     </div>
    </div>
   </section>
   <section class="historyReferences historyContainer" id="historySources">
    <div class="historySectionHeading historySectionHeading--center">
     <span class="historyEyebrow">
      {{ __('REFERENCES & FURTHER READING') }}
     </span>
     <h2>
      {{ __('Explore the Original Sources') }}
     </h2>
     <p>{{ __('These official, academic and heritage references help visitors check dates, learn more and explore the sites connected with Jordan\'s story.') }}</p>
    </div>
    <div class="historyReferenceGrid">
     <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6077754/" rel="noopener noreferrer" target="_blank">{{ __('PNAS / PubMed Central 14,400-year-old bread from Shubayqa 1 ↗') }}</a>
     <a href="https://museums.visitjordan.com/en/Museum/5" rel="noopener noreferrer" target="_blank">{{ __('The Jordan Museum Prehistoric archaeology and Ain Ghazal ↗') }}</a>
     <a href="https://whc.unesco.org/en/list/326" rel="noopener noreferrer" target="_blank">{{ __('UNESCO – Petra Nabataean heritage and archaeology ↗') }}</a>
     <a href="https://whc.unesco.org/en/list/1093" rel="noopener noreferrer" target="_blank">{{ __('UNESCO – Umm ar-Rasas Roman and Byzantine mosaics ↗') }}</a>
     <a href="https://whc.unesco.org/en/list/327" rel="noopener noreferrer" target="_blank">{{ __('UNESCO – Quseir Amra Umayyad desert architecture ↗') }}</a>
     <a href="https://whc.unesco.org/en/list/689/" rel="noopener noreferrer" target="_blank">{{ __('UNESCO – As-Salt Late Ottoman heritage ↗') }}</a>
     <a href="https://www.jaf.mil.jo/ContentstemplateC/Great_Arab_Revolt_Battles_in_Jordan.aspx" rel="noopener noreferrer" target="_blank">{{ __('Jordan Armed Forces Battles of the Great Arab Revolt ↗') }}</a>
     <a href="https://www.jaf.mil.jo/ContentstemplateC/_Geography_and_history.aspx" rel="noopener noreferrer" target="_blank">{{ __('Jordan Armed Forces Overview of Jordan’s ancient history ↗') }}</a>
     <a href="https://biblical.visitjordan.com/en/BiblicalSite/69" rel="noopener noreferrer" target="_blank">{{ __('Visit Jordan – Pella Early historic site of Fahl ↗') }}</a>
     <a href="https://international.visitjordan.com/wheretogo/irbid/" rel="noopener noreferrer" target="_blank">{{ __('Visit Jordan – Irbid Battle of Yarmouk and northern heritage ↗') }}</a>
     <a href="https://jordan.gov.jo/EN/Pages/Hashemite_Monarchs_of_Jordan" rel="noopener noreferrer" target="_blank">{{ __('Jordan Government The Hashemite monarchs of Jordan ↗') }}</a>
     <a href="https://rhc.jo/en/the-jordanian-flag-and-the-national-anthem" rel="noopener noreferrer" target="_blank">{{ __('Royal Hashemite Court Meaning of the Jordanian flag ↗') }}</a>
     <a href="https://www.jaf.mil.jo/contentstemplatec/War_of_1968ar.aspx" rel="noopener noreferrer" target="_blank">{{ __('Jordan Armed Forces The Battle of Karameh ↗') }}</a>
     <a href="https://avalon.law.yale.edu/20th_century/jordan_treaty.asp" rel="noopener noreferrer" target="_blank">{{ __('Yale Avalon Project Jordan–Israel Peace Treaty (1994) ↗') }}</a>
     <a href="https://whc.unesco.org/en/statesparties/jo/" rel="noopener noreferrer" target="_blank">{{ __('UNESCO – Jordan World Heritage properties in Jordan ↗') }}</a>
    </div>
    <p class="historyEditorialNote">{{ __('Editorial note: This is an educational tourism overview. Prehistoric dates are estimates; accounts of military and political events may differ between historical sources.') }}</p>
   </section>
  </main>
@endsection
