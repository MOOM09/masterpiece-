@extends('public.layout')
@section('title', 'Our History | Visit Jordan')
@section('page_head')
<link href="/visit-jordan/pages/about/aboutCss/history.css" rel="stylesheet"/>
@endsection
@section('content')
<main class="historyPage" id="historyTop">
   <section aria-labelledby="historyHeroTitle" class="historyHero">
    <div aria-hidden="true" class="historyHeroGlow">
    </div>
    <div class="historyHeroInner historyContainer">
     <span class="historyEyebrow historyEyebrow--light">
      VISIT JORDAN &middot; THE STORY OF A LAND
     </span>
     <h1 id="historyHeroTitle">
      A Journey Through
      <em>
       Jordan's History
      </em>
     </h1>
     <p>
      From the earliest traces of human creativity to great civilizations, pivotal battles, independence and the Hashemite Kingdom &mdash; explore the stories that shaped Jordan across thousands of years.
     </p>
     <a class="historyHeroButton" href="#historyTimeline">
      Explore the timeline
      <span aria-hidden="true">
       &darr;
      </span>
     </a>
    </div>
    <span aria-hidden="true" class="historyHeroSide">
     A LAND OF CIVILIZATIONS
    </span>
   </section>
   <div class="historyBreadcrumb historyContainer">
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
     Our History
    </strong>
   </div>
   <section aria-labelledby="historyTimelineTitle" class="historyTimelineSection historyContainer" id="historyTimeline">
    <header class="historySectionHeading historySectionHeading--center">
     <span class="historyEyebrow">
      A CHRONOLOGICAL JOURNEY
     </span>
     <h2 id="historyTimelineTitle">
      History of Jordan
     </h2>
     <p>
      Jordan is more than a modern nation: its land preserves the stories of prehistoric communities, ancient kingdoms, influential trade cities, changing empires and the emergence of the Hashemite state.
     </p>
    </header>
    <ol class="historyTimeline">
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       14,400 years ago
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        The earliest known direct evidence of bread-making
       </h3>
       <p>
        Charred flatbread-like remains from Shubayqa 1, in northeastern Jordan.
       </p>
       <a class="historyInlineLink" href="#historyBread">
        Explore this chapter &rarr;
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       c. 7500 BCE
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        Ain Ghazal and early villages
       </h3>
       <p>
        Neolithic communities and remarkable human-shaped plaster statues near present-day Amman.
       </p>
       <a class="historyInlineLink" href="#historyPrehistoric">
        Explore this chapter &rarr;
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       c. 1200&ndash;500 BCE
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        Ammon, Moab and Edom
       </h3>
       <p>
        Iron Age kingdoms developed across the highlands and valleys east of the Jordan River.
       </p>
       <a class="historyInlineLink" href="#historyKingdoms">
        Explore this chapter &rarr;
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       4th century BCE&ndash;106 CE
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        The Nabataeans and Petra
       </h3>
       <p>
        Desert trade routes connected Petra with a network of settlements and distant markets.
       </p>
       <a class="historyInlineLink" href="#historyPetra">
        Explore this chapter &rarr;
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       106 CE onward
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        Roman and Byzantine periods
       </h3>
       <p>
        Cities, roads, theatres, churches and mosaics transformed the landscape.
       </p>
       <a class="historyInlineLink" href="#historyRoman">
        Explore this chapter &rarr;
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       629&ndash;636 CE
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        Battles of Mu&rsquo;tah, Fahl and Yarmouk
       </h3>
       <p>
        Major early Islamic-era military encounters in and around today&rsquo;s Jordan.
       </p>
       <a class="historyInlineLink" href="#historyBattles">
        Explore this chapter &rarr;
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       7th&ndash;8th centuries
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        Early Islamic Jordan
       </h3>
       <p>
        New political and cultural connections; Umayyad desert residences including Quseir Amra.
       </p>
       <a class="historyInlineLink" href="#historyIslamic">
        Explore this chapter &rarr;
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       12th&ndash;16th centuries
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        Crusader, Ayyubid and Mamluk eras
       </h3>
       <p>
        Strongholds such as Karak and Ajloun reflect the region&rsquo;s strategic importance.
       </p>
       <a class="historyInlineLink" href="#historyMedieval">
        Explore this chapter &rarr;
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
        The Ottoman period
       </h3>
       <p>
        Local towns, caravan routes, and later railway links shaped the region&rsquo;s life.
       </p>
       <a class="historyInlineLink" href="#historyOttoman">
        Explore this chapter &rarr;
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
        The Great Arab Revolt
       </h3>
       <p>
        Sharif Hussein bin Ali launched the revolt; battles took place at Aqaba, Tafila and beyond.
       </p>
       <a class="historyInlineLink" href="#historyRevolt">
        Explore this chapter &rarr;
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
        The Emirate of Transjordan
       </h3>
       <p>
        Emir Abdullah bin Al Hussein established the foundations of a new political administration.
       </p>
       <a class="historyInlineLink" href="#historyModern">
        Explore this chapter &rarr;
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
        Jordanian independence
       </h3>
       <p>
        Transjordan became the independent Hashemite Kingdom of Jordan.
       </p>
       <a class="historyInlineLink" href="#historyModern">
        Explore this chapter &rarr;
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
        A new constitution
       </h3>
       <p>
        The Constitution of 1952 became a major foundation of Jordan&rsquo;s constitutional system.
       </p>
       <a class="historyInlineLink" href="#historyMonarchs">
        Explore this chapter &rarr;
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
       <h3>
        The Battle of Karameh
       </h3>
       <p>
        A significant military confrontation at Karameh in the Jordan Valley.
       </p>
       <a class="historyInlineLink" href="#historyBattles">
        Explore this chapter &rarr;
       </a>
      </div>
     </li>
     <li class="historyTimelineItem">
      <div class="historyTimelineDate">
       1999&ndash;present
      </div>
      <div aria-hidden="true" class="historyTimelineDot">
      </div>
      <div class="historyTimelineDetail">
       <h3>
        Jordan under King Abdullah II
       </h3>
       <p>
        A new reign began in February 1999 and continues into the present.
       </p>
       <a class="historyInlineLink" href="#historyAbdullah2">
        Explore this chapter &rarr;
       </a>
      </div>
     </li>
    </ol>
    <p class="historyTimelineNote">
     Dates referring to prehistoric or ancient eras are approximate. Explore the chapters below for context and original sources.
    </p>
   </section>
   <div class="historyChapterDivider">
    <span>
     THE LAND BEFORE KINGDOMS
    </span>
   </div>
   <section class="historyStory historyContainer" id="historyBread">
    <div class="historyStoryGrid">
     <div class="historyStoryText">
      <span class="historyEyebrow">
       PREHISTORY &middot; AROUND 14,400 YEARS AGO
      </span>
      <h2>
       A Bread-Making Discovery That Changed History
      </h2>
      <p>
       In the Black Desert of northeastern Jordan, archaeologists uncovered charred remains of bread-like food at the Natufian site of
       <strong>
        Shubayqa 1
       </strong>
       . The fragments date back approximately 14,400 years and represent the earliest direct archaeological evidence of bread-making reported by the researchers.
      </p>
      <p>
       These small remains reveal something extraordinary: hunter-gatherers were preparing flatbread-like food from wild cereals and other plants long before farming became widespread. The research showed that bread-making preceded the development of agriculture in the region by at least 4,000 years.
      </p>
      <p>
       The discovery, published in 2018 in the scientific journal
       <em>
        Proceedings of the National Academy of Sciences
       </em>
       , gives Jordan an important place in the study of food, innovation and early human societies. Scientists did not find a complete modern-looking loaf, but charred food fragments examined under the microscope.
      </p>
      <a class="historySource" href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6077754/" rel="noopener noreferrer" target="_blank">
       Scientific research: Shubayqa 1 (PNAS)
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
     </div>
     <figure aria-label="Shubayqa 1 &middot; Ancient Bread Remains" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--bread" role="img">
     </figure>
    </div>
   </section>
   <section class="historyStory historyStory--soft" id="historyPrehistoric">
    <div class="historyContainer historyStoryGrid historyStoryGrid--reverse">
     <div class="historyStoryText">
      <span class="historyEyebrow">
       NEOLITHIC JORDAN
      </span>
      <h2>
       Ain Ghazal and the First Settled Communities
      </h2>
      <p>
       Thousands of years before the appearance of modern cities, communities in the area of present-day Amman established settlements, cultivated plants and experimented with new ways of living.
       <strong>
        Ain Ghazal
       </strong>
       is among the best-known sites associated with this transformation from mobile groups to more settled village life.
      </p>
      <p>
       Its remarkable plaster statues, dating back roughly 9,700 years, are among the earliest large-scale representations of the human form. Their careful construction suggests complex social practices, artistic skill and symbolic traditions that still fascinate archaeologists.
      </p>
      <p>
       Visitors can explore this chapter of human history through the collections of
       <strong>
        The Jordan Museum
       </strong>
       in Amman, which presents artefacts and stories covering an immense span of the region's past.
      </p>
      <a class="historySource" href="https://museums.visitjordan.com/en/Museum/5" rel="noopener noreferrer" target="_blank">
       The Jordan Museum &ndash; prehistoric collections
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
     </div>
     <div aria-label="Ain Ghazal Plaster Statues" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--statues" role="img">
     </div>
    </div>
   </section>
   <div class="historyChapterDivider">
    <span>
     ANCIENT CIVILIZATIONS
    </span>
   </div>
   <section class="historyStory historyContainer" id="historyKingdoms">
    <div class="historyStoryGrid">
     <div class="historyStoryText">
      <span class="historyEyebrow">
       IRON AGE &middot; FIRST MILLENNIUM BCE
      </span>
      <h2>
       Ammon, Moab and Edom
      </h2>
      <p>
       Long before the modern borders of Jordan existed, the central and southern highlands were home to distinct Iron Age kingdoms.
       <strong>
        Ammon
       </strong>
       was associated with the area around present-day Amman,
       <strong>
        Moab
       </strong>
       occupied much of the central plateau east of the Dead Sea, and
       <strong>
        Edom
       </strong>
       developed farther south.
      </p>
      <p>
       These kingdoms participated in regional trade, agriculture and diplomacy while maintaining their own rulers and local traditions. Fortified settlements, inscriptions, pottery and religious objects provide evidence of everyday life and political change. The region was never isolated: it formed part of a wider network connected to the Levant, Arabia and Mesopotamia.
      </p>
      <p>
       Ancient Rabbath-Ammon, now part of Amman's historical landscape, is an accessible starting point for learning about the Ammonite past. The surviving remains also remind us that buildings visible today may belong to much later periods than the earliest inhabitants.
      </p>
      <a class="historySource" href="https://museums.visitjordan.com/en/Museum/5" rel="noopener noreferrer" target="_blank">
       Explore the Jordan Museum&rsquo;s chronological collections
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
     </div>
     <div aria-label="Amman Citadel &middot; Ancient Kingdoms" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--ammon" role="img">
     </div>
    </div>
   </section>
   <section class="historyStory historyStory--soft" id="historyPetra">
    <div class="historyContainer historyStoryGrid historyStoryGrid--reverse">
     <div class="historyStoryText">
      <span class="historyEyebrow">
       NABATAEAN CIVILIZATION
      </span>
      <h2>
       Petra: A City Carved Into History
      </h2>
      <p>
       The Nabataeans built one of the ancient world's most impressive trading centres at
       <strong>
        Petra
       </strong>
       . Its position between Arabia, Egypt and the eastern Mediterranean helped merchants connect valuable goods, including incense, spices and textiles, with distant markets.
      </p>
      <p>
       Yet Petra was much more than a commercial stop. Its carved monuments, tombs, temples and carefully engineered channels and water reservoirs show extraordinary architectural skill and an ability to thrive in a dry mountain environment. The Siq provides a dramatic approach to Al-Khazneh, while other monuments reveal the city's wider cultural and religious life.
      </p>
      <p>
       In 106 CE the Nabataean kingdom was incorporated into the Roman Empire. Petra continued to experience changes under Roman and Byzantine administration. Today it is recognised as a UNESCO World Heritage Site and remains central to Jordan's cultural identity and tourism.
      </p>
      <a class="historySource" href="https://whc.unesco.org/en/list/326" rel="noopener noreferrer" target="_blank">
       UNESCO World Heritage &ndash; Petra
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
     </div>
     <div aria-label="Petra &middot; Al-Khazneh" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--petra" role="img">
     </div>
    </div>
   </section>
   <section class="historyStory historyContainer" id="historyRoman">
    <div class="historyStoryGrid">
     <div class="historyStoryText">
      <span class="historyEyebrow">
       ROMAN &amp; BYZANTINE ERAS
      </span>
      <h2>
       Cities, Colonnades and Mosaics
      </h2>
      <p>
       Under Roman rule, urban centres in the region grew within a network of roads and trade routes.
       <strong>
        Jerash
       </strong>
       , ancient Gerasa, preserves columns, theatres, plazas and temples that help visitors imagine public life during the Roman period.
       <strong>
        Umm Qais
       </strong>
       , ancient Gadara, offers another window into the cities of the wider Decapolis region.
      </p>
      <p>
       In the Byzantine period, Christian communities built churches and decorated sacred spaces with intricate mosaic floors.
       <strong>
        Umm ar-Rasas
       </strong>
       , originally associated with a Roman military site, contains churches and mosaics representing cities and landscapes of the region.
      </p>
      <p>
       Together these archaeological sites demonstrate that the history of Jordan is not a single uninterrupted culture but a succession of communities, religions, artistic styles and institutions leaving visible traces across the country.
      </p>
      <a class="historySource" href="https://whc.unesco.org/en/list/1093" rel="noopener noreferrer" target="_blank">
       UNESCO &ndash; Umm ar-Rasas and its mosaics
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
     </div>
     <div aria-label="Jerash Roman Columns" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--jerash" role="img">
     </div>
    </div>
   </section>
   <section class="historyStory historyStory--soft" id="historyIslamic">
    <div class="historyContainer historyStoryGrid historyStoryGrid--reverse">
     <div class="historyStoryText">
      <span class="historyEyebrow">
       7TH&ndash;8TH CENTURIES AND BEYOND
      </span>
      <h2>
       Early Islamic Jordan and the Desert Castles
      </h2>
      <p>
       In the seventh century, the rise of the early Islamic caliphates reshaped political, economic and cultural connections across the Levant. Jordan became part of an extensive region linking important cities, routes and communities under changing Muslim administrations.
      </p>
      <p>
       The Umayyad period left a particularly distinctive architectural heritage in the desert east of Amman.
       <strong>
        Quseir Amra
       </strong>
       , an early eighth-century desert complex, is famous for its reception hall, bathhouse and exceptional wall paintings. These frescoes preserve scenes of people, animals and celestial imagery that open an unusual window into early Islamic art.
      </p>
      <p>
       Other desert buildings such as
       <strong>
        Qasr Kharana
       </strong>
       and
       <strong>
        Qasr al-Mushatta
       </strong>
       show the variety of structures associated with the region. They should not all be treated as military castles: their purposes included residence, administration and hospitality, and some functions remain debated.
      </p>
      <a class="historySource" href="https://whc.unesco.org/en/list/327" rel="noopener noreferrer" target="_blank">
       UNESCO &ndash; Quseir Amra
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
     </div>
     <div aria-label="Quseir Amra &middot; Desert Heritage" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--castles" role="img">
     </div>
    </div>
   </section>
   <section class="historyStory historyContainer" id="historyMedieval">
    <div class="historyStoryGrid">
     <div class="historyStoryText">
      <span class="historyEyebrow">
       12TH&ndash;16TH CENTURIES
      </span>
      <h2>
       Fortresses and Changing Powers
      </h2>
      <p>
       During the medieval centuries, Jordan's location between Syria, Egypt and the Arabian Peninsula gave its valleys and highlands strategic importance. Crusader forces built or held strongholds along important routes;
       <strong>
        Karak Castle
       </strong>
       became a prominent fortress during the twelfth century.
      </p>
      <p>
       Muslim rulers, including the Ayyubids and later the Mamluks, contested and reorganised this landscape.
       <strong>
        Ajloun Castle
       </strong>
       , built under Ayyubid authority in the late twelfth century, helped defend routes and settlements in northern Jordan. The region's monuments tell stories of trade, defense, state administration and encounters between communities.
      </p>
      <p>
       Castles were never simply battlefields: they were also centres of storage, local governance and daily life. The masonry, gates and hilltop views visible today can help visitors imagine how geography shaped power.
      </p>
      <a class="historySource" href="https://museums.visitjordan.com/en/Museum/5" rel="noopener noreferrer" target="_blank">
       The Jordan Museum &ndash; historical periods
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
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
      <h2>
       Jordan During the Ottoman Era
      </h2>
      <p>
       For centuries, the territory of present-day Jordan was part of the Ottoman Empire. Local communities lived in towns, farming villages and pastoral areas, connected by trade, pilgrimage and social networks extending across the region.
      </p>
      <p>
       In the late Ottoman period, the city of
       <strong>
        As-Salt
       </strong>
       became a prosperous commercial centre. Its historic buildings, yellow limestone fa&ccedil;ades, stairways and traditions of shared urban life offer a rich example of Jordan's heritage from the nineteenth and early twentieth centuries.
      </p>
      <p>
       The
       <strong>
        Hejaz Railway
       </strong>
       , constructed in the early twentieth century, linked Damascus with Medina and passed through stations in what is now Jordan. It facilitated travel and later became strategically significant during the First World War and the Great Arab Revolt.
      </p>
      <a class="historySource" href="https://whc.unesco.org/en/list/689/" rel="noopener noreferrer" target="_blank">
       UNESCO &ndash; As-Salt&rsquo;s Ottoman-era heritage
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
     </div>
     <div aria-label="Historic As-Salt or Hejaz Railway" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--salt" role="img">
     </div>
    </div>
   </section>
   <div class="historyChapterDivider">
    <span>
     THE BATTLES THAT SHAPED THE REGION
    </span>
   </div>
   <section aria-labelledby="historyBattlesTitle" class="historyBattles historyContainer" id="historyBattles">
    <div class="historySectionHeading historySectionHeading--center">
     <span class="historyEyebrow">
      MILITARY HISTORY
     </span>
     <h2 id="historyBattlesTitle">
      Important Battles in Jordan&rsquo;s History
     </h2>
     <p>
      From early Islamic-era battles to the Great Arab Revolt and modern conflicts, these events help explain the strategic importance of Jordan's valleys, deserts and transport routes.
     </p>
    </div>
    <div class="historyBattleGrid">
     <article class="historyBattleCard">
      <div aria-label="Suggested photo: Battle of Mu&rsquo;tah" class="historyBattleCardMedia historyPhotoPlaceholder" role="img" style="--historyOptionalImage: url('{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/historyBattleMutah.jpg') }}')">
      </div>
      <div class="historyBattleCardContent">
       <span class="historyDateTag">
        629 CE
       </span>
       <h3>
        Battle of Mu&rsquo;tah
       </h3>
       <p class="historyPlace">
        Mu&rsquo;tah &middot; Karak Governorate
       </p>
       <p>
        One of the earliest encounters between a Muslim force and Byzantine-aligned forces took place near Mu&rsquo;tah. The battle is closely associated with Zayd ibn Harithah, Ja&rsquo;far ibn Abi Talib and Abdullah ibn Rawahah. It remains an important site of religious and military memory.
       </p>
       <a class="historySource" href="https://www.jaf.mil.jo/ContentstemplateC/_Geography_and_history.aspx" rel="noopener noreferrer" target="_blank">
        Historical source / tourism reference
        <span aria-hidden="true">
         &nearrow;
        </span>
       </a>
      </div>
     </article>
     <article class="historyBattleCard">
      <div aria-label="Suggested photo: Battle of Fahl" class="historyBattleCardMedia historyPhotoPlaceholder" role="img" style="--historyOptionalImage: url('{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/historyBattleFahl.jpg') }}')">
      </div>
      <div class="historyBattleCardContent">
       <span class="historyDateTag">
        c. 634&ndash;635 CE
       </span>
       <h3>
        Battle of Fahl
       </h3>
       <p class="historyPlace">
        Pella (Tabaqat Fahl) &middot; Northern Jordan
       </p>
       <p>
        Fahl, near the ancient city of Pella in the northern Jordan Valley, was the scene of an early confrontation between Muslim and Byzantine forces. Accounts vary over the precise dating, but the battle is connected with the transition from Byzantine to early Islamic rule.
       </p>
       <a class="historySource" href="https://biblical.visitjordan.com/en/BiblicalSite/69" rel="noopener noreferrer" target="_blank">
        Historical source / tourism reference
        <span aria-hidden="true">
         &nearrow;
        </span>
       </a>
      </div>
     </article>
     <article class="historyBattleCard">
      <div aria-label="Suggested photo: Battle of Yarmouk" class="historyBattleCardMedia historyPhotoPlaceholder" role="img" style="--historyOptionalImage: url('{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/historyBattleYarmouk.jpg') }}')">
      </div>
      <div class="historyBattleCardContent">
       <span class="historyDateTag">
        636 CE
       </span>
       <h3>
        Battle of Yarmouk
       </h3>
       <p class="historyPlace">
        Yarmouk River region &middot; Jordan&ndash;Syria borderlands
       </p>
       <p>
        This decisive battle took place in the wider Yarmouk River region, close to the modern borderlands rather than simply inside present-day Jordan. Its outcome transformed political power in the Levant and helped end Byzantine control over much of the region.
       </p>
       <a class="historySource" href="https://international.visitjordan.com/wheretogo/irbid/" rel="noopener noreferrer" target="_blank">
        Historical source / tourism reference
        <span aria-hidden="true">
         &nearrow;
        </span>
       </a>
      </div>
     </article>
     <article class="historyBattleCard">
      <div aria-label="Suggested photo: The Capture of Aqaba" class="historyBattleCardMedia historyPhotoPlaceholder" role="img" style="--historyOptionalImage: url('{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/historyBattleAqaba.jpg') }}')">
      </div>
      <div class="historyBattleCardContent">
       <span class="historyDateTag">
        1917 CE
       </span>
       <h3>
        The Capture of Aqaba
       </h3>
       <p class="historyPlace">
        Aqaba &middot; Southern Jordan
       </p>
       <p>
        Arab Revolt forces captured Aqaba in July 1917, turning the Red Sea port into an important base for later operations. The event connected the history of today&rsquo;s Jordan with the wider campaign against Ottoman control during the First World War.
       </p>
       <a class="historySource" href="https://www.jaf.mil.jo/ContentstemplateC/Great_Arab_Revolt_Battles_in_Jordan.aspx" rel="noopener noreferrer" target="_blank">
        Historical source / tourism reference
        <span aria-hidden="true">
         &nearrow;
        </span>
       </a>
      </div>
     </article>
     <article class="historyBattleCard">
      <div aria-label="Suggested photo: Battle of Tafila" class="historyBattleCardMedia historyPhotoPlaceholder" role="img" style="--historyOptionalImage: url('{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/historyBattleTafila.jpg') }}')">
      </div>
      <div class="historyBattleCardContent">
       <span class="historyDateTag">
        1918 CE
       </span>
       <h3>
        Battle of Tafila
       </h3>
       <p class="historyPlace">
        Tafila &middot; Southern Jordan
       </p>
       <p>
        In January 1918, Arab Revolt forces fought Ottoman troops near Tafila. The fighting reflected the importance of the southern highlands, communications routes and the campaign to challenge Ottoman garrisons in the region.
       </p>
       <a class="historySource" href="https://www.jaf.mil.jo/ContentstemplateC/Great_Arab_Revolt_Battles_in_Jordan.aspx" rel="noopener noreferrer" target="_blank">
        Historical source / tourism reference
        <span aria-hidden="true">
         &nearrow;
        </span>
       </a>
      </div>
     </article>
     <article class="historyBattleCard">
      <div aria-label="Suggested photo: Battle of Karameh" class="historyBattleCardMedia historyPhotoPlaceholder" role="img" style="--historyOptionalImage: url('{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/historyBattleKarameh.jpg') }}')">
      </div>
      <div class="historyBattleCardContent">
       <span class="historyDateTag">
        21 March 1968
       </span>
       <h3>
        Battle of Karameh
       </h3>
       <p class="historyPlace">
        Al-Karameh &middot; Jordan Valley
       </p>
       <p>
        Jordanian armed forces, alongside Palestinian fighters, fought an Israeli military operation in the Jordan Valley. The battle became an important symbol in Jordan&rsquo;s national military memory after the 1967 war. Accounts of its wider significance vary, so historical study benefits from consulting more than one perspective.
       </p>
       <a class="historySource" href="https://www.jaf.mil.jo/contentstemplatec/War_of_1968ar.aspx" rel="noopener noreferrer" target="_blank">
        Historical source / tourism reference
        <span aria-hidden="true">
         &nearrow;
        </span>
       </a>
      </div>
     </article>
    </div>
    <div class="historyNote">
     <strong>
      Historical note
     </strong>
     <p>
      Some ancient battle dates and sites are debated, and historical boundaries differed from those of modern Jordan. The Yarmouk battle is associated with the border region, not a claim that all fighting took place inside modern Jordan.
     </p>
    </div>
   </section>
   <div class="historyChapterDivider">
    <span>
     THE ROAD TO MODERN JORDAN
    </span>
   </div>
   <section class="historyStory historyContainer" id="historyRevolt">
    <div class="historyStoryGrid">
     <div class="historyStoryText">
      <span class="historyEyebrow">
       1916 &middot; THE GREAT ARAB REVOLT
      </span>
      <h2>
       Sharif Hussein bin Ali and the Great Arab Revolt
      </h2>
      <p>
       <strong>
        Sharif Hussein bin Ali
       </strong>
       , the Hashemite leader based in Mecca, launched the Great Arab Revolt against Ottoman rule in June 1916. His sons, including Abdullah and Faisal, took part in military and political campaigns that transformed the future of the region during and after the First World War.
      </p>
      <p>
       In the territory of present-day Jordan, operations connected with the revolt included the capture of Aqaba in 1917, attacks on the Hejaz Railway and fighting around Tafila and Ma'an in 1918. The revolt became an important part of the Hashemite political narrative and the story of the modern Jordanian state.
      </p>
      <p>
       It is important to distinguish the people shown here: Sharif Hussein bin Ali was
       <strong>
        the leader of the Great Arab Revolt, not one of the four kings of Jordan
       </strong>
       . His son Abdullah became the founder of the Emirate of Transjordan and later King Abdullah I.
      </p>
      <a class="historySource" href="https://rhc.jo/en/sharif-hussein-bin-ali-1853-1931" rel="noopener noreferrer" target="_blank">
       Royal Hashemite Court &ndash; Sharif Hussein bin Ali
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
      <a class="historySource" href="https://www.jaf.mil.jo/ContentstemplateC/Great_Arab_Revolt_Battles_in_Jordan.aspx" rel="noopener noreferrer" target="_blank">
       Jordan Armed Forces &ndash; Arab Revolt battles
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
     </div>
     <figure class="historyStoryMedia historyPortraitMedia">
      <img decoding="async" alt="Historical portrait of Sharif Hussein bin Ali, leader of the Great Arab Revolt" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/shreef.png') }}"/>
      <figcaption>
       Sharif Hussein bin Ali &middot; Leader of the Great Arab Revolt
      </figcaption>
     </figure>
    </div>
   </section>
   <section class="historyStory historyStory--soft" id="historyModern">
    <div class="historyContainer historyStoryGrid historyStoryGrid--reverse">
     <div class="historyStoryText">
      <span class="historyEyebrow">
       1921&ndash;1946
      </span>
      <h2>
       From the Emirate to Independence
      </h2>
      <p>
       Following the First World War and the collapse of Ottoman authority, the region entered a period of major political reorganisation.
       <strong>
        Abdullah bin Al Hussein
       </strong>
       arrived in Ma'an in 1920 and moved north to Amman in 1921. The Emirate of Transjordan took shape under his leadership, during a period of British involvement in the territory.
      </p>
      <p>
       Institutions of government, administration and public life developed in the following decades. The Basic Law of 1928 established an early constitutional framework. On
       <strong>
        25 May 1946
       </strong>
       , Jordan achieved formal independence and Abdullah became King of the Hashemite Kingdom of Jordan.
      </p>
      <p>
       These developments did not erase the region's earlier identities. Rather, they mark the emergence of the modern state whose population drew on the area's urban, rural and Bedouin communities and its long connections across the Levant and Arabia.
      </p>
      <a class="historySource" href="https://rhc.jo/en/king-abdullah-bin-al-hussein-1882-1951" rel="noopener noreferrer" target="_blank">
       Royal Hashemite Court &ndash; King Abdullah I
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
     </div>
     <div aria-label="Jordanian Independence &middot; 1946" class="historyStoryMedia historyPhotoPlaceholder historyPhotoPlaceholder--independence" role="img">
     </div>
    </div>
   </section>
   <section class="historyFlagSection" id="historyFlag">
    <div class="historyContainer">
     <header class="historySectionHeading historySectionHeading--center">
      <span class="historyEyebrow">
       THE NATIONAL FLAG
      </span>
      <h2>
       The Story and Meaning of Jordan&rsquo;s Flag
      </h2>
      <p>
       Inspired by the Great Arab Revolt, the Jordanian flag brings together colours and symbols linked to centuries of Arab and Hashemite history. Its present design was formally adopted in 1928.
      </p>
     </header>
     <div class="historyFlagLayout">
      <figure class="historyFlagPhoto">
       <img decoding="async" alt="Flag of Jordan showing black, white and green stripes, a red triangle and a seven-pointed white star" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/historyFlag.jpg') }}"/>
       <figcaption>
        The national flag of the Hashemite Kingdom of Jordan
       </figcaption>
      </figure>
      <div class="historyFlagMeanings">
       <div class="historyFlagMeaning historyFlagMeaning--black">
        <i aria-hidden="true">
        </i>
        <div>
         <h3>
          Black
         </h3>
         <strong>
          Abbasid heritage
         </strong>
         <p>
          Associated with the Abbasid state and the Oqab banner.
         </p>
        </div>
       </div>
       <div class="historyFlagMeaning historyFlagMeaning--white">
        <i aria-hidden="true">
        </i>
        <div>
         <h3>
          White
         </h3>
         <strong>
          Umayyad heritage
         </strong>
         <p>
          The white banner associated with the Umayyad state.
         </p>
        </div>
       </div>
       <div class="historyFlagMeaning historyFlagMeaning--green">
        <i aria-hidden="true">
        </i>
        <div>
         <h3>
          Green
         </h3>
         <strong>
          Fatimid heritage
         </strong>
         <p>
          The green colour associated with the Fatimid state.
         </p>
        </div>
       </div>
       <div class="historyFlagMeaning historyFlagMeaning--red">
        <i aria-hidden="true">
        </i>
        <div>
         <h3>
          Red
         </h3>
         <strong>
          Hashemite heritage
         </strong>
         <p>
          The red triangle recalls the historic banner of the Hashemite family and the Arab Revolt.
         </p>
        </div>
       </div>
       <div class="historyFlagMeaning historyFlagMeaning--seven-pointed-star">
        <i aria-hidden="true">
        </i>
        <div>
         <h3>
          Seven-pointed star
         </h3>
         <strong>
          Seven verses of Al-Fatihah
         </strong>
         <p>
          The white seven-pointed star symbolises the seven verses of Surat Al-Fatihah.
         </p>
        </div>
       </div>
      </div>
     </div>
     <div class="historyCenteredSource">
      <a class="historySource" href="https://rhc.jo/en/the-jordanian-flag-and-the-national-anthem" rel="noopener noreferrer" target="_blank">
       Royal Hashemite Court &ndash; official flag symbolism
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
      <a class="historySource" href="https://www.rhc.jo/en/the-hashemite-flags" rel="noopener noreferrer" target="_blank">
       Royal Hashemite Court &ndash; historical Hashemite flags
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
     </div>
    </div>
   </section>
   <div class="historyChapterDivider">
    <span>
     THE HASHEMITE KINGS OF JORDAN
    </span>
   </div>
   <section class="historyMonarchIntro historyContainer" id="historyMonarchs">
    <div class="historySectionHeading historySectionHeading--center">
     <span class="historyEyebrow">
      1921&ndash;PRESENT
     </span>
     <h2>
      Four Kings, Four Chapters of Modern Jordan
     </h2>
     <p>
      Meet the four Hashemite monarchs of Jordan. Each reign is presented as a distinct chapter, with the major milestones and historical context that shaped the country.
     </p>
    </div>
   </section>
   <section class="historyMonarch historyContainer" id="historyAbdullah1">
    <div class="historyMonarchLayout">
     <figure class="historyMonarchPortrait">
      <img decoding="async" alt="Historical portrait of King Abdullah I, founder of the Hashemite Kingdom of Jordan" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/abdallahone.jpg') }}"/>
      <figcaption>
       King Abdullah I &middot; 1882&ndash;1951
      </figcaption>
     </figure>
     <div class="historyMonarchStory">
      <span class="historyEyebrow">
       THE FOUNDING KING &middot; 1921&ndash;1951
      </span>
      <h2>
       King Abdullah I bin Al Hussein
      </h2>
      <p class="historyMonarchSubtitle">
       Founder of the Emirate of Transjordan and the Hashemite Kingdom of Jordan
      </p>
      <p>
       King Abdullah I was born in Mecca in 1882 and participated in the political and military events surrounding the Great Arab Revolt. Following the war and the collapse of Arab rule in Damascus in 1920, he travelled north and arrived in Ma'an, later reaching Amman.
      </p>
      <p>
       In 1921, Abdullah became Emir of Transjordan. His government worked to establish institutions of administration, security and political representation in a territory undergoing rapid change. The Basic Law of 1928 and the first legislative elections in 1929 were important developments in this early period.
      </p>
      <p>
       After independence on
       <strong>
        25 May 1946
       </strong>
       , he became King of the Hashemite Kingdom of Jordan. The 1948 Arab&ndash;Israeli war and its consequences deeply affected the country during his reign. King Abdullah I was assassinated in Jerusalem on
       <strong>
        20 July 1951
       </strong>
       .
      </p>
      <ul class="historyMilestones">
       <li>
        <strong>
         1921
        </strong>
        <span>
         Foundation of the Emirate of Transjordan
        </span>
       </li>
       <li>
        <strong>
         1928&ndash;1929
        </strong>
        <span>
         Basic Law and first legislative elections
        </span>
       </li>
       <li>
        <strong>
         1946
        </strong>
        <span>
         Jordanian independence and monarchy
        </span>
       </li>
       <li>
        <strong>
         1951
        </strong>
        <span>
         End of his reign after his assassination
        </span>
       </li>
      </ul>
      <a class="historySource" href="https://rhc.jo/en/king-abdullah-bin-al-hussein-1882-1951" rel="noopener noreferrer" target="_blank">
       Official biography &ndash; King Abdullah I
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
     </div>
    </div>
   </section>
   <section class="historyMonarch historyMonarch--soft" id="historyTalal">
    <div class="historyContainer historyMonarchLayout historyMonarchLayout--reverse">
     <figure class="historyMonarchPortrait">
      <img decoding="async" alt="Historical portrait of King Talal bin Abdullah" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/talal.jpg') }}"/>
      <figcaption>
       King Talal &middot; 1909&ndash;1972
      </figcaption>
     </figure>
     <div class="historyMonarchStory">
      <span class="historyEyebrow">
       THE CONSTITUTIONAL KING &middot; 1951&ndash;1952
      </span>
      <h2>
       King Talal bin Abdullah
      </h2>
      <p class="historyMonarchSubtitle">
       Remembered for the Constitution of 1952
      </p>
      <p>
       King Talal, the eldest son of King Abdullah I, became monarch in 1951. He had received education in the region and military training at the Royal Military Academy Sandhurst in Britain. His reign was brief, yet it is associated with one of the most consequential institutional documents in Jordan's modern history.
      </p>
      <p>
       The
       <strong>
        Constitution of 1952
       </strong>
       helped define the constitutional monarchy, the responsibilities of government, the legislative process and the rights and duties of citizens. During his reign, free education also received official recognition, and the state continued developing its legal framework.
      </p>
      <p>
       Because of illness, Talal could not continue to exercise the duties of the throne. In August 1952, his son Hussein was proclaimed King, while a regency council served until Hussein reached the constitutionally required age to assume his powers.
      </p>
      <ul class="historyMilestones">
       <li>
        <strong>
         1951
        </strong>
        <span>
         Accession to the throne
        </span>
       </li>
       <li>
        <strong>
         1952
        </strong>
        <span>
         Promulgation of the Constitution of Jordan
        </span>
       </li>
       <li>
        <strong>
         August 1952
        </strong>
        <span>
         Succession by King Hussein
        </span>
       </li>
      </ul>
      <a class="historySource" href="https://rhc.jo/en/king-talal-bin-abdullah-1909-1972" rel="noopener noreferrer" target="_blank">
       Official biography &ndash; King Talal
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
     </div>
    </div>
   </section>
   <section class="historyMonarch historyContainer" id="historyHussein">
    <div class="historyMonarchLayout">
     <figure class="historyMonarchPortrait">
      <img decoding="async" alt="Portrait of King Hussein bin Talal" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/husen.jpg') }}"/>
      <figcaption>
       King Hussein &middot; 1935&ndash;1999
      </figcaption>
     </figure>
     <div class="historyMonarchStory">
      <span class="historyEyebrow">
       A REIGN OF TRANSFORMATION &middot; 1952&ndash;1999
      </span>
      <h2>
       King Hussein bin Talal
      </h2>
      <p class="historyMonarchSubtitle">
       A long reign through major regional change
      </p>
      <p>
       King Hussein was proclaimed monarch on
       <strong>
        11 August 1952
       </strong>
       and assumed his constitutional powers on
       <strong>
        2 May 1953
       </strong>
       . Over nearly five decades, Jordan experienced profound demographic, political and economic changes alongside wars and upheavals across the Middle East.
      </p>
      <p>
       During his reign, the country expanded education, healthcare and infrastructure while confronting difficult regional pressures. Jordan's role in the
       <strong>
        1967 Arab&ndash;Israeli war
       </strong>
       resulted in the loss of control of the West Bank, including East Jerusalem. In
       <strong>
        1968
       </strong>
       , the Battle of Karameh became a defining event in Jordanian military memory. The domestic conflict of
       <strong>
        1970&ndash;1971
       </strong>
       was another serious chapter in Jordan's modern history.
      </p>
      <p>
       In the final decades of his rule, Jordan navigated political and economic adjustments, including the resumption of parliamentary elections in 1989. In
       <strong>
        1994
       </strong>
       , Jordan and Israel signed a peace treaty. King Hussein died on
       <strong>
        7 February 1999
       </strong>
       , and his son Abdullah II succeeded him.
      </p>
      <ul class="historyMilestones">
       <li>
        <strong>
         1953
        </strong>
        <span>
         Assumed constitutional powers
        </span>
       </li>
       <li>
        <strong>
         1967&ndash;1968
        </strong>
        <span>
         Regional war and Battle of Karameh
        </span>
       </li>
       <li>
        <strong>
         1989
        </strong>
        <span>
         Resumption of parliamentary elections
        </span>
       </li>
       <li>
        <strong>
         1994
        </strong>
        <span>
         Jordan&ndash;Israel peace treaty
        </span>
       </li>
       <li>
        <strong>
         1999
        </strong>
        <span>
         End of his reign
        </span>
       </li>
      </ul>
      <a class="historySource" href="https://rhc.jo/en/king-hussein-bin-talal-1935-1999" rel="noopener noreferrer" target="_blank">
       Official biography &ndash; King Hussein
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
      <a class="historySource" href="https://avalon.law.yale.edu/20th_century/jordan_treaty.asp" rel="noopener noreferrer" target="_blank">
       Full text &ndash; 1994 Peace Treaty
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
     </div>
    </div>
   </section>
   <section class="historyMonarch historyMonarch--soft" id="historyAbdullah2">
    <div class="historyContainer historyMonarchLayout historyMonarchLayout--reverse">
     <figure class="historyMonarchPortrait">
      <img decoding="async" alt="Portrait of King Abdullah II bin Al Hussein" loading="lazy" src="{{ \App\Support\SiteImage::url('visit-jordan/pages/about/aboutImage/historyImage/abdallah2.jpg') }}"/>
      <figcaption>
       King Abdullah II &middot; Born 1962
      </figcaption>
     </figure>
     <div class="historyMonarchStory">
      <span class="historyEyebrow">
       1999&ndash;PRESENT
      </span>
      <h2>
       King Abdullah II bin Al Hussein
      </h2>
      <p class="historyMonarchSubtitle">
       The current monarch of Jordan
      </p>
      <p>
       King Abdullah II was born in Amman on
       <strong>
        30 January 1962
       </strong>
       . He studied in Jordan and abroad and completed military education at Sandhurst. Before becoming king, he served in the Jordan Armed Forces, including leadership roles in the country's special forces.
      </p>
      <p>
       He assumed his constitutional powers as King in
       <strong>
        February 1999
       </strong>
       , following the death of King Hussein. His reign has included initiatives related to economic development, educational opportunities, technology, public-sector administration and Jordan's international relations, alongside ongoing regional and domestic challenges.
      </p>
      <p>
       In constitutional and political life, the period has seen institutional reforms and debates about representative government, modernisation and the economy. Jordan's cultural heritage &mdash; including Petra, As-Salt and other archaeological sites &mdash; also remains an important part of its national and international identity.
      </p>
      <p>
       Because this is a continuing reign, recent policy details and statistics should be checked against up-to-date official publications before they are added to a historical account.
      </p>
      <ul class="historyMilestones">
       <li>
        <strong>
         1962
        </strong>
        <span>
         Born in Amman
        </span>
       </li>
       <li>
        <strong>
         1999
        </strong>
        <span>
         Acceded to the throne
        </span>
       </li>
       <li>
        <strong>
         2009
        </strong>
        <span>
         Prince Al Hussein named Crown Prince
        </span>
       </li>
       <li>
        <strong>
         Today
        </strong>
        <span>
         Continuing reign
        </span>
       </li>
      </ul>
      <a class="historySource" href="https://www.rhc.jo/en/king-abdullah" rel="noopener noreferrer" target="_blank">
       Official biography &ndash; King Abdullah II
       <span aria-hidden="true">
        &nearrow;
       </span>
      </a>
     </div>
    </div>
   </section>
   <section class="historyReferences historyContainer" id="historySources">
    <div class="historySectionHeading historySectionHeading--center">
     <span class="historyEyebrow">
      REFERENCES &amp; FURTHER READING
     </span>
     <h2>
      Explore the Original Sources
     </h2>
     <p>
      These official, academic and heritage references help visitors check dates, learn more and explore the sites connected with Jordan's story.
     </p>
    </div>
    <div class="historyReferenceGrid">
     <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6077754/" rel="noopener noreferrer" target="_blank">
      <strong>
       PNAS / PubMed Central
      </strong>
      <span>
       14,400-year-old bread from Shubayqa 1 &nearrow;
      </span>
     </a>
     <a href="https://museums.visitjordan.com/en/Museum/5" rel="noopener noreferrer" target="_blank">
      <strong>
       The Jordan Museum
      </strong>
      <span>
       Prehistoric archaeology and Ain Ghazal &nearrow;
      </span>
     </a>
     <a href="https://whc.unesco.org/en/list/326" rel="noopener noreferrer" target="_blank">
      <strong>
       UNESCO &ndash; Petra
      </strong>
      <span>
       Nabataean heritage and archaeology &nearrow;
      </span>
     </a>
     <a href="https://whc.unesco.org/en/list/1093" rel="noopener noreferrer" target="_blank">
      <strong>
       UNESCO &ndash; Umm ar-Rasas
      </strong>
      <span>
       Roman and Byzantine mosaics &nearrow;
      </span>
     </a>
     <a href="https://whc.unesco.org/en/list/327" rel="noopener noreferrer" target="_blank">
      <strong>
       UNESCO &ndash; Quseir Amra
      </strong>
      <span>
       Umayyad desert architecture &nearrow;
      </span>
     </a>
     <a href="https://whc.unesco.org/en/list/689/" rel="noopener noreferrer" target="_blank">
      <strong>
       UNESCO &ndash; As-Salt
      </strong>
      <span>
       Late Ottoman heritage &nearrow;
      </span>
     </a>
     <a href="https://www.jaf.mil.jo/ContentstemplateC/Great_Arab_Revolt_Battles_in_Jordan.aspx" rel="noopener noreferrer" target="_blank">
      <strong>
       Jordan Armed Forces
      </strong>
      <span>
       Battles of the Great Arab Revolt &nearrow;
      </span>
     </a>
     <a href="https://www.jaf.mil.jo/ContentstemplateC/_Geography_and_history.aspx" rel="noopener noreferrer" target="_blank">
      <strong>
       Jordan Armed Forces
      </strong>
      <span>
       Overview of Jordan&rsquo;s ancient history &nearrow;
      </span>
     </a>
     <a href="https://biblical.visitjordan.com/en/BiblicalSite/69" rel="noopener noreferrer" target="_blank">
      <strong>
       Visit Jordan &ndash; Pella
      </strong>
      <span>
       Early historic site of Fahl &nearrow;
      </span>
     </a>
     <a href="https://international.visitjordan.com/wheretogo/irbid/" rel="noopener noreferrer" target="_blank">
      <strong>
       Visit Jordan &ndash; Irbid
      </strong>
      <span>
       Battle of Yarmouk and northern heritage &nearrow;
      </span>
     </a>
     <a href="https://jordan.gov.jo/EN/Pages/Hashemite_Monarchs_of_Jordan" rel="noopener noreferrer" target="_blank">
      <strong>
       Jordan Government
      </strong>
      <span>
       The Hashemite monarchs of Jordan &nearrow;
      </span>
     </a>
     <a href="https://rhc.jo/en/the-jordanian-flag-and-the-national-anthem" rel="noopener noreferrer" target="_blank">
      <strong>
       Royal Hashemite Court
      </strong>
      <span>
       Meaning of the Jordanian flag &nearrow;
      </span>
     </a>
     <a href="https://www.jaf.mil.jo/contentstemplatec/War_of_1968ar.aspx" rel="noopener noreferrer" target="_blank">
      <strong>
       Jordan Armed Forces
      </strong>
      <span>
       The Battle of Karameh &nearrow;
      </span>
     </a>
     <a href="https://avalon.law.yale.edu/20th_century/jordan_treaty.asp" rel="noopener noreferrer" target="_blank">
      <strong>
       Yale Avalon Project
      </strong>
      <span>
       Jordan&ndash;Israel Peace Treaty (1994) &nearrow;
      </span>
     </a>
     <a href="https://whc.unesco.org/en/statesparties/jo/" rel="noopener noreferrer" target="_blank">
      <strong>
       UNESCO &ndash; Jordan
      </strong>
      <span>
       World Heritage properties in Jordan &nearrow;
      </span>
     </a>
    </div>
    <p class="historyEditorialNote">
     Editorial note: This is an educational tourism overview. Prehistoric dates are estimates; accounts of military and political events may differ between historical sources.
    </p>
   </section>
  </main>
@endsection
