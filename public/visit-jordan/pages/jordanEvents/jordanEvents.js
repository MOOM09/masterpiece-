"use strict";
/* Visit Jordan Events — curated project dataset.
   Event dates below follow the supplied schedule; linked organiser pages provide external confirmation where available. */
const jeEvents = [
  {
    "id": "mds120Jordan",
    "title": "MDS 120 Jordan",
    "start": "2026-10-31",
    "end": "2026-11-07",
    "date": "31 Oct – 7 Nov 2026",
    "governorate": "Aqaba",
    "place": "Wadi Rum",
    "category": "Sports",
    "tag": "Adventure",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/mds120Jordan.png",
    "summary": "Take on a multi-stage desert endurance adventure through Wadi Rum.",
    "description": "Walkers and runners experience an extraordinary multi-stage endurance challenge among Wadi Rum’s sandstone formations, with different course distances and time to experience Jordan’s desert landscapes.",
    "officialUrl": "https://calendar.jo/Events/View/1378",
    "notice": ""
  },
  {
    "id": "aiFromAdoptionToImpact",
    "title": "AI: From Adoption to Impact",
    "start": "2026-11-01",
    "end": "2026-11-01",
    "date": "1 Nov 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Technology",
    "tag": "Conference",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/aiFromAdoptionToImpact.png",
    "summary": "Explore how artificial intelligence moves from adoption into real-world impact.",
    "description": "A technology-focused event examining how businesses, institutions and professionals can transform AI adoption into measurable practical results.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "arabBeekeepersUnionConference",
    "title": "Arab Beekeepers Union Conference",
    "start": "2026-11-01",
    "end": "2026-11-04",
    "date": "1–4 Nov 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Science",
    "tag": "Conference",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/arabBeekeepersUnionConference.png",
    "summary": "Meet beekeeping specialists and explore developments in apiculture.",
    "description": "A gathering for beekeepers and specialists to exchange expertise on bee health, honey production, scientific research and the future of apiculture.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "jordanOrthopaedicAssociationConference",
    "title": "Jordan Orthopaedic Association Conference",
    "start": "2026-11-04",
    "end": "2026-11-07",
    "date": "4–7 Nov 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Science",
    "tag": "Conference",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/jordanOrthopaedicAssociationConference.png",
    "summary": "Discover scientific discussions and new developments in orthopaedics.",
    "description": "An orthopaedic medicine conference bringing medical professionals together for scientific sessions, knowledge exchange and professional networking.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "wAmmanTwins",
    "title": "W Amman X Twins",
    "start": "2026-11-05",
    "end": "2026-11-05",
    "date": "5 Nov 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Music",
    "tag": "Entertainment",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/wAmmanTwins.png",
    "summary": "Enjoy an upbeat music experience in the heart of Amman.",
    "description": "A nightlife and entertainment event at W Amman, bringing a contemporary music atmosphere and an evening of live entertainment.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "amwajAlAqabaFestival",
    "title": "Amwaj Al Aqaba Festival",
    "start": "2026-11-05",
    "end": "2026-11-27",
    "date": "5–6, 12–13, 19–20 & 26–27 Nov 2026",
    "governorate": "Aqaba",
    "place": "Aqaba",
    "category": "Festivals",
    "tag": "Music",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/amwajAlAqabaFestival.png",
    "summary": "Celebrate live music and coastal culture beside the Red Sea.",
    "description": "A recurring celebration of music, culture and entertainment on Aqaba’s Red Sea coast. The supplied calendar lists four November weekends. Confirm the individual performances and exact programme with the organiser.",
    "officialUrl": "https://calendar.jo/Events/View/1422",
    "notice": "Additional festival dates may appear on the official calendar."
  },
  {
    "id": "ramyAyachMayaDiabConcert",
    "title": "Ramy Ayach & Maya Diab Concert",
    "start": "2026-11-06",
    "end": "2026-11-06",
    "date": "6 Nov 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Music",
    "tag": "Concert",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/ramyAyachMayaDiabConcert.png",
    "summary": "See two renowned Arab music artists perform in Amman.",
    "description": "An evening featuring popular Lebanese performers Ramy Ayach and Maya Diab, bringing their songs and live stage energy to Jordan.",
    "officialUrl": "",
    "notice": "Official Jordan calendar also lists 6–7 November; confirm ticket date."
  },
  {
    "id": "rumInternationalMarathon",
    "title": "Rum International Marathon",
    "start": "2026-11-06",
    "end": "2026-11-07",
    "date": "6–7 Nov 2026",
    "governorate": "Aqaba",
    "place": "Wadi Rum",
    "category": "Sports",
    "tag": "Running",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/rumInternationalMarathon.png",
    "summary": "Run among the extraordinary rock formations of Wadi Rum.",
    "description": "A desert running event set amid the sweeping landscapes and dramatic terrain of Wadi Rum, appealing to outdoor and endurance enthusiasts.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "pocketGamerConnectsJordan",
    "title": "Pocket Gamer Connects Jordan",
    "start": "2026-11-07",
    "end": "2026-11-08",
    "date": "7–8 Nov 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Technology",
    "tag": "Business",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/pocketGamerConnectsJordan.png",
    "summary": "Connect with the international games industry in Jordan.",
    "description": "An event focused on game development, mobile gaming and the business of interactive entertainment, with opportunities for professional learning and networking.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "kadimAlSahirAqaba",
    "title": "Kadim Al Sahir – Aqaba",
    "start": "2026-11-13",
    "end": "2026-11-13",
    "date": "13 Nov 2026 · supplied schedule",
    "governorate": "Aqaba",
    "place": "Aqaba",
    "category": "Music",
    "tag": "Concert",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/kadimAlSahirAqaba.png",
    "summary": "Experience the unmistakable voice of Kadim Al Sahir by the sea.",
    "description": "An anticipated concert by celebrated Iraqi singer Kadim Al Sahir, bringing his iconic repertoire to the Red Sea destination of Aqaba.",
    "officialUrl": "",
    "notice": "Date requires reconfirmation: Jordan’s official events calendar currently lists 11 November 2026."
  },
  {
    "id": "ashInPetra",
    "title": "ASH in Petra",
    "start": "2026-11-13",
    "end": "2026-11-13",
    "date": "13 Nov 2026",
    "governorate": "Maan",
    "place": "Petra",
    "category": "Music",
    "tag": "Electronic",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/ashInPetra.png",
    "summary": "Discover an electronic music performance in a striking desert setting.",
    "description": "An electronic music experience featuring artist ASH, set against the distinctive heritage landscapes of Petra.",
    "officialUrl": "https://calendar.jo/Page/5/petra",
    "notice": ""
  },
  {
    "id": "theGoatsComedyShow",
    "title": "The GOATS Comedy Show",
    "start": "2026-11-19",
    "end": "2026-11-19",
    "date": "19 Nov 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Comedy",
    "tag": "Entertainment",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/theGoatsComedyShow.png",
    "summary": "Spend a laughter-filled evening at a comedy show in Amman.",
    "description": "A live comedy event for audiences looking for entertainment, humour and an energetic evening out in the capital.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "hussainAlJassmiPetra",
    "title": "Hussain Al Jassmi in Petra",
    "start": "2026-11-21",
    "end": "2026-11-21",
    "date": "21 Nov 2026",
    "governorate": "Maan",
    "place": "Petra",
    "category": "Music",
    "tag": "Concert",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/hussainAlJassmiPetra.png",
    "summary": "Enjoy the music of Hussain Al Jassmi in spectacular Petra.",
    "description": "Singer Hussain Al Jassmi performs in the historic Petra area, blending an acclaimed Arab music experience with one of Jordan’s signature destinations.",
    "officialUrl": "https://calendar.jo/Page/5/petra",
    "notice": ""
  },
  {
    "id": "jordanImpactMarathon",
    "title": "Jordan Impact Marathon",
    "start": "2026-11-23",
    "end": "2026-11-29",
    "date": "23–29 Nov 2026",
    "governorate": "Aqaba",
    "place": "Wadi Rum",
    "category": "Sports",
    "tag": "Running",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/jordanImpactMarathon.png",
    "summary": "Make every kilometre count in a unique Jordanian adventure.",
    "description": "A multi-day experience combining running, travel and community impact in the desert surroundings of Wadi Rum.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "nationalOliveFestival",
    "title": "National Olive Festival",
    "start": "2026-11-26",
    "end": "2026-12-05",
    "date": "26 Nov – 5 Dec 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Festivals",
    "tag": "Food & Culture",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/nationalOliveFestival.png",
    "summary": "Taste Jordanian olive products and discover local traditions.",
    "description": "A celebration of Jordan’s olive-growing heritage and local producers, presenting olive oil, agricultural products and traditional food culture.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "asiaTriathlonAqaba",
    "title": "Asia Triathlon Aqaba",
    "start": "2026-11-26",
    "end": "2026-11-28",
    "date": "26–28 Nov 2026",
    "governorate": "Aqaba",
    "place": "Aqaba",
    "category": "Sports",
    "tag": "Triathlon",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/asiaTriathlonAqaba.png",
    "summary": "Watch athletes swim, cycle and run beside the Red Sea.",
    "description": "A multi-discipline sports event bringing triathlon competition to Aqaba, with swimming, cycling and running against a coastal backdrop.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "andreaBocelliInPetra",
    "title": "Andrea Bocelli in Petra",
    "start": "2026-11-27",
    "end": "2026-11-27",
    "date": "27 Nov 2026",
    "governorate": "Maan",
    "place": "Little Petra",
    "category": "Music",
    "tag": "Concert",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/andreaBocelliInPetra.png",
    "summary": "Hear one of the world’s great voices in a remarkable heritage setting.",
    "description": "World-renowned tenor Andrea Bocelli is scheduled to perform at Little Petra on 27 November 2026, creating a concert experience shaped by Jordan’s cultural landscape.",
    "officialUrl": "https://www.andreabocelli.com/tickets/2026-11-27/petra-jordan/outdoor-show/",
    "notice": "Performance time differs between published sources; check the organiser before travelling."
  },
  {
    "id": "nasserAlRayessComedy",
    "title": "Nasser Al Rayess Comedy",
    "start": "2026-11-27",
    "end": "2026-11-27",
    "date": "27 Nov 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Comedy",
    "tag": "Stand-up",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/nasserAlRayessComedy.png",
    "summary": "An entertaining stand-up night with Nasser Al Rayess.",
    "description": "Enjoy a live comedy performance by Nasser Al Rayess in Amman, with humour and stories designed for a fun evening out.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "harryPotterCinematicConcert",
    "title": "Harry Potter Cinematic Concert",
    "start": "2026-11-27",
    "end": "2026-11-27",
    "date": "27 Nov 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Music",
    "tag": "Cinematic",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/harryPotterCinematicConcert.png",
    "summary": "Relive memorable fantasy film music in a concert setting.",
    "description": "A cinematic music experience inspired by the Harry Potter films, created for fans of orchestral soundtracks and fantasy storytelling.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "aylaRedSeaHalfMarathon",
    "title": "Ayla Red Sea Half Marathon",
    "start": "2026-12-04",
    "end": "2026-12-04",
    "date": "4 Dec 2026",
    "governorate": "Aqaba",
    "place": "Ayla, Aqaba",
    "category": "Sports",
    "tag": "Running",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/aylaRedSeaHalfMarathon.png",
    "summary": "Race along Aqaba’s stunning Red Sea waterfront.",
    "description": "A destination running event at Ayla in Aqaba, pairing an active outdoor challenge with coastal views and a lively sporting atmosphere.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "arijAnnualForum",
    "title": "ARIJ Annual Forum",
    "start": "2026-12-04",
    "end": "2026-12-06",
    "date": "4–6 Dec 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Media",
    "tag": "Conference",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/conferenceAudiencePhoto.png",
    "summary": "Meet journalists and storytellers advancing impactful reporting.",
    "description": "The 19th ARIJ Annual Forum, “Stories with Impact,” brings together journalists, researchers, media leaders and fact-checkers to exchange ideas and strengthen independent journalism.",
    "officialUrl": "https://arij26.arij.net/register?lang=en",
    "notice": "In-person attendance uses paid registration; virtual participation is listed as free by the organiser."
  },
  {
    "id": "yomsOphthalmologyConference",
    "title": "YOMS Ophthalmology Conference",
    "start": "2026-12-11",
    "end": "2026-12-11",
    "date": "11 Dec 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Science",
    "tag": "Conference",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/yomsOphthalmologyConference.png",
    "summary": "Explore ophthalmology research and advances in eye care.",
    "description": "A professional medical event focused on ophthalmology, allowing specialists to discuss clinical developments and share expertise.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "jifexLogisticsExpo",
    "title": "JIFEX Logistics Expo",
    "start": "2026-12-14",
    "end": "2026-12-16",
    "date": "14–16 Dec 2026",
    "governorate": "Aqaba",
    "place": "Aqaba",
    "category": "Business",
    "tag": "Exhibition",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/jifexLogisticsExpo.png",
    "summary": "Explore the future of shipping, freight and global logistics.",
    "description": "The international JIFEX conference and exhibition brings logistics, freight, customs and supply-chain professionals to Aqaba to discuss innovation and regional connectivity.",
    "officialUrl": "https://www.jifexjordan.com/",
    "notice": ""
  },
  {
    "id": "najwaKaramNewYear",
    "title": "Najwa Karam New Year Concert",
    "start": "2026-12-31",
    "end": "2026-12-31",
    "date": "31 Dec 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Music",
    "tag": "New Year",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/najwaKaramNewYear.png",
    "summary": "Celebrate New Year’s Eve with the songs of Najwa Karam.",
    "description": "A New Year’s Eve concert featuring celebrated Arab music star Najwa Karam, for an evening of music and celebration in Amman.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "georgeWassoufNewYear",
    "title": "George Wassouf New Year Concert",
    "start": "2026-12-31",
    "end": "2026-12-31",
    "date": "31 Dec 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Music",
    "tag": "New Year",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/georgeWassoufNewYear.png",
    "summary": "Welcome the new year with a performance by George Wassouf.",
    "description": "A festive New Year’s Eve concert featuring the much-loved singer George Wassouf and his renowned musical repertoire.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "hussainAlDeekNewYear",
    "title": "Hussain Al Deek New Year Concert",
    "start": "2026-12-31",
    "end": "2026-12-31",
    "date": "31 Dec 2026",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Music",
    "tag": "New Year",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/hussainAlDeekNewYear.png",
    "summary": "Celebrate the arrival of 2027 with Hussain Al Deek.",
    "description": "An Amman New Year’s Eve music event featuring artist Hussain Al Deek and a programme of live entertainment.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "arabTheatreFestival",
    "title": "17th Arab Theatre Festival",
    "start": "2027-01-10",
    "end": "2027-01-16",
    "date": "10–16 Jan 2027",
    "governorate": "Amman",
    "place": "Amman",
    "category": "Culture",
    "tag": "Theatre",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/arabTheatreFestival.png",
    "summary": "Discover theatre, creative expression and Arab storytelling.",
    "description": "The Arab Theatre Festival brings theatre makers, performers and audiences together for stage productions and artistic exchange.",
    "officialUrl": "",
    "notice": ""
  },
  {
    "id": "wadiRumDesertRunners",
    "title": "Wadi Rum Desert Runners",
    "start": "",
    "end": "",
    "date": "Date to be announced",
    "governorate": "Aqaba",
    "place": "Wadi Rum",
    "category": "Sports",
    "tag": "Running",
    "image": "/visit-jordan/pages/jordanEvents/jordanEventsImage/wadiRumDesertRunners.png",
    "summary": "Explore the spirit of desert running in Wadi Rum.",
    "description": "A desert running experience associated with the unique natural landscape of Wadi Rum. The supplied materials do not specify a confirmed event date.",
    "officialUrl": "",
    "notice": "Date has not been announced in the supplied schedule."
  }
];
const jeTrendingIds = ["andreaBocelliInPetra", "kadimAlSahirAqaba", "hussainAlJassmiPetra", "najwaKaramNewYear", "georgeWassoufNewYear", "ramyAyachMayaDiabConcert", "mds120Jordan", "amwajAlAqabaFestival"];
const jeById = new Map(jeEvents.map(event => [event.id, event]));
const jeProvinceLabels = {Amman: "Amman", Aqaba: "Aqaba", Maan: "Ma'an"};
const jeElement = id => document.getElementById(id);
const jeDate = value => value ? new Date(value + "T12:00:00") : null;
const jeEscape = value => String(value).replace(/[&<>"']/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[character]));

function jeBadge(event) {
 if(!event.start) return '<div class="jeDateBadge jeDateTbd"><span>TBD</span><small>Date</small></div>';
 const start=jeDate(event.start), end=jeDate(event.end);
 const beginning=`<span>${String(start.getDate()).padStart(2,'0')}</span><small>${start.toLocaleString('en-US',{month:'short'})}</small>`;
 if(event.start===event.end) return `<div class="jeDateBadge">${beginning}</div>`;
 return `<div class="jeDateBadge">${beginning}<em>to</em><span>${String(end.getDate()).padStart(2,'0')}</span><small>${end.toLocaleString('en-US',{month:'short'})}</small></div>`;
}
function jeEventCard(event) {
 return `<a class="jeEventCard" href="/events/details?id=${encodeURIComponent(event.id)}" aria-label="Explore ${jeEscape(event.title)}">
 <div class="jeCardPicture"><img src="${jeEscape(event.image)}" alt="${jeEscape(event.title)} event poster" loading="lazy" decoding="async">${jeBadge(event)}</div>
 <div class="jeCardInfo"><p class="jeCardPlace"><span aria-hidden="true">⌖</span> ${jeEscape(event.place)}, Jordan</p><h3>${jeEscape(event.title)}</h3><p class="jeCardSummary">${jeEscape(event.summary)}</p><div class="jeCardTags"><span>${jeEscape(event.category)}</span><span>${jeEscape(event.tag)}</span></div><span class="jeCardExplore">View event details <span aria-hidden="true">↗</span></span></div>
 </a>`;
}

function jeInitHero(){
 const host=jeElement('jeHeroSlides');if(!host)return;
 const featured=jeTrendingIds.map(id=>jeById.get(id)).filter(Boolean);
 host.innerHTML=featured.map((event,i)=>`<div class="jeHeroSlide ${i===0?'isActive':''}" aria-hidden="${i!==0}"><img src="${jeEscape(event.image)}" alt="" ${i===0?'fetchpriority="high"':''}></div>`).join('');
 const dots=jeElement('jeHeroProgress');dots.innerHTML=featured.map((event,i)=>`<button type="button" class="jeHeroDot ${i===0?'isActive':''}" data-slide="${i}" aria-label="Show ${jeEscape(event.title)}" aria-current="${i===0}"><span></span></button>`).join('');
 let active=0,timer=null;
 function showSlide(index){
  active=(index+featured.length)%featured.length;const event=featured[active];
  host.querySelectorAll('.jeHeroSlide').forEach((slide,i)=>{slide.classList.toggle('isActive',i===active);slide.setAttribute('aria-hidden',String(i!==active));});
  dots.querySelectorAll('.jeHeroDot').forEach((dot,i)=>{dot.classList.toggle('isActive',i===active);dot.setAttribute('aria-current',String(i===active));});
  jeElement('jeHeroEdition').textContent=`${String(active+1).padStart(2,'0')} / ${String(featured.length).padStart(2,'0')}    FEATURED EVENT`;
  jeElement('jeHeroTitle').textContent=event.title;jeElement('jeHeroText').textContent=event.summary;jeElement('jeHeroDate').textContent='◷  '+event.date;
  jeElement('jeHeroLocation').textContent='⌖  '+event.place+', Jordan';
  jeElement('jeHeroLink').href='/events/details?id='+encodeURIComponent(event.id);
 }
 function stop(){if(timer!==null){clearInterval(timer);timer=null;}}
 function start(){stop();if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches) timer=setInterval(()=>showSlide(active+1),5000);}
 function move(amount){showSlide(active+amount);start();}
 jeElement('jeHeroPrev').addEventListener('click',()=>move(-1));jeElement('jeHeroNext').addEventListener('click',()=>move(1));
 dots.addEventListener('click',e=>{const btn=e.target.closest('[data-slide]');if(btn){showSlide(Number(btn.dataset.slide));start();}});
 const hero=jeElement('featuredEvents');hero.addEventListener('mouseenter',stop);hero.addEventListener('mouseleave',start);hero.addEventListener('focusin',stop);hero.addEventListener('focusout',e=>{if(!hero.contains(e.relatedTarget))start();});
 document.addEventListener('visibilitychange',()=>document.hidden?stop():start());
 showSlide(0);start();
}

function jeInitListing(){
 const grid=jeElement('jeEventGrid');if(!grid)return;
 const state={month:'all',location:new Set(),category:new Set(),search:'',sort:'soonest',page:1};
 const perPage=9;
 const categories=[...new Set(jeEvents.map(event=>event.category))].sort((a,b)=>a.localeCompare(b));
 const regions=[['Amman','Amman'],['Aqaba','Aqaba'],['Maan',"Ma'an (Petra)"]];
 function checkbox(name,value,label){return `<label class="jeCheck"><input type="checkbox" name="${name}" value="${value}"><span class="jeCheckbox"></span><span>${jeEscape(label)}</span></label>`;}
 jeElement('jeLocationFilters').innerHTML=regions.map(([value,label])=>checkbox('location',value,label)).join('');
 jeElement('jeCategoryFilters').innerHTML=categories.map(value=>checkbox('category',value,value)).join('');
 function overlapsMonth(event,month){if(month==='all')return true;if(!event.start)return false;const [year,monthNum]=month.split('-').map(Number);const start=`${month}-01`;const end=new Date(year,monthNum,0).toISOString().slice(0,10);return event.start<=end && event.end>=start;}
 function matches(event){
  if(!overlapsMonth(event,state.month))return false;
  if(state.location.size && !state.location.has(event.governorate))return false;
  if(state.category.size && !state.category.has(event.category))return false;
  const q=state.search.trim().toLowerCase();if(q && ![event.title,event.place,event.summary,event.category,event.tag,event.date].join(' ').toLowerCase().includes(q))return false;
  return true;
 }
 function render(){
  const matchesList=jeEvents.filter(matches).sort((a,b)=>{
   if(state.sort==='az')return a.title.localeCompare(b.title);
   const at=a.start||'9999-12-31',bt=b.start||'9999-12-31';
   return state.sort==='latest'?bt.localeCompare(at):at.localeCompare(bt);
  });
  const pages=Math.ceil(matchesList.length/perPage);state.page=Math.min(state.page,Math.max(1,pages));
  const visible=matchesList.slice((state.page-1)*perPage,state.page*perPage);
  grid.innerHTML=visible.map(jeEventCard).join('');
  jeElement('jeResultsCount').textContent=String(matchesList.length).padStart(2,'0');
  jeElement('jeEmptyState').hidden=matchesList.length>0;
  const nav=jeElement('jePagination');nav.innerHTML=pages>1?`<button type="button" data-page="prev" ${state.page===1?'disabled':''} aria-label="Previous page">←</button>${Array.from({length:pages},(_,i)=>`<button type="button" data-page="${i+1}" class="${state.page===i+1?'isCurrent':''}" aria-label="Page ${i+1}" aria-current="${state.page===i+1?'page':'false'}">${String(i+1).padStart(2,'0')}</button>`).join('')}<button type="button" data-page="next" ${state.page===pages?'disabled':''} aria-label="Next page">→</button>`:'';
 }
 jeElement('jeSearch').addEventListener('input',e=>{state.search=e.target.value;state.page=1;render();});
 for(const name of ['location','category'])document.querySelectorAll(`[name="${name}"]`).forEach(input=>input.addEventListener('change',()=>{const set=state[name];input.checked?set.add(input.value):set.delete(input.value);state.page=1;render();}));
 document.querySelectorAll('.jeMonthTab').forEach(tab=>tab.addEventListener('click',()=>{state.month=tab.dataset.month;state.page=1;document.querySelectorAll('.jeMonthTab').forEach(btn=>{btn.classList.toggle('isActive',btn===tab);btn.setAttribute('aria-pressed',String(btn===tab));});render();}));
 jeElement('jeSort').addEventListener('change',e=>{state.sort=e.target.value;state.page=1;render();});
 function clear(){state.location.clear();state.category.clear();state.search='';state.month='all';state.sort='soonest';state.page=1;jeElement('jeSearch').value='';jeElement('jeSort').value='soonest';document.querySelectorAll('.jeCheck input').forEach(el=>el.checked=false);document.querySelector('.jeMonthTab[data-month="all"]').click();}
 jeElement('jeClearFilters').addEventListener('click',clear);jeElement('jeEmptyReset').addEventListener('click',clear);
 jeElement('jePagination').addEventListener('click',e=>{const btn=e.target.closest('[data-page]');if(!btn||btn.disabled)return;state.page=btn.dataset.page==='prev'?state.page-1:btn.dataset.page==='next'?state.page+1:Number(btn.dataset.page);render();jeElement('jeDiscoverHeading').scrollIntoView({behavior:'smooth',block:'start'});});
 render();
}

function jeInitDetails(){
 if(!jeElement('jeEventDetails'))return;
 const requested=new URLSearchParams(window.location.search).get('id');
 const event=jeById.get(requested);
 if(!event){document.title='Event not found | Visit Jordan';jeElement('jeDetailTitle').textContent='Event not found';jeElement('jeDetailIntro').textContent='This event could not be found. Please return to the full event listing.';jeElement('jeDetailDescription').textContent='Choose a different event from the Jordan Events page.';jeElement('jeDetailHeroImage').hidden=true;jeElement('jeDetailPhoto').hidden=true;document.querySelector('.jeDetailBooking').hidden=true;return;}
 document.title=event.title+' | Visit Jordan';
 const fields={jeDetailTitle:event.title,jeDetailIntro:event.summary,jeDetailCategory:event.category,jeDetailLocationChip:event.place+', Jordan',jeDetailDescription:event.description,jeDetailDate:event.date,jeDetailPlace:event.place+', Jordan',jeDetailGovernorate:jeProvinceLabels[event.governorate],jeDetailType:event.category+' · '+event.tag};
 for(const [id,value] of Object.entries(fields))jeElement(id).textContent=value;
 jeElement('jeDetailHeroImage').src=event.image;jeElement('jeDetailHeroImage').alt=event.title;
 jeElement('jeDetailPhoto').src=event.image;jeElement('jeDetailPhoto').alt=event.title+' event image';
 const note=jeElement('jeDetailNotice');note.hidden=!event.notice;if(event.notice)note.textContent='Please note: '+event.notice;
 const official=jeElement('jeOfficialLink');if(event.officialUrl){official.hidden=false;official.href=event.officialUrl;official.textContent=event.officialUrl.includes('andrea')?'Artist’s event page ↗':event.officialUrl.includes('arij')?'Official registration ↗':'Official event information ↗';}
 const related=jeEvents.filter(item=>item.id!==event.id && item.start && (item.governorate===event.governorate || item.category===event.category)).slice(0,3);jeElement('jeRelatedEvents').innerHTML=related.map(jeEventCard).join('');
}

function jeInitSiteHeader(){
 const header=document.querySelector('.siteHeader'),nav=document.querySelector('.mainNavbar');
 const onScroll=()=>nav?.classList.toggle('isScrolled',window.scrollY>75);window.addEventListener('scroll',onScroll,{passive:true});onScroll();
 const profileButton=document.querySelector('.profileBtn'),profileMenu=document.querySelector('.profileMenu');
 // The actual Visit Jordan profile image takes priority; use a local inline fallback only if missing.
 const profileImage=document.querySelector('.profileImage');
 profileImage?.addEventListener('error',()=>{
  if(profileImage.dataset.fallback)return;
  profileImage.dataset.fallback='true';
  const avatarSvg='<svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96"><rect width="96" height="96" fill="white"/><circle cx="48" cy="34" r="16" fill="#171717"/><path d="M15 90c1-22 14-36 33-36s32 14 33 36" fill="#171717"/></svg>';
  profileImage.src='data:image/svg+xml;charset=utf-8,'+encodeURIComponent(avatarSvg);
 });
 profileButton?.addEventListener('click',()=>{profileMenu.hidden=!profileMenu.hidden;profileButton.setAttribute('aria-expanded',String(!profileMenu.hidden));});
 const langButton=document.querySelector('.languageBtn'),langMenu=document.querySelector('.languageMenu');
 langButton?.addEventListener('click',()=>{const open=langMenu.style.display==='block';langMenu.style.display=open?'none':'block';langButton.setAttribute('aria-expanded',String(!open));});
 document.querySelector('.menuToggleBtn')?.addEventListener('click',e=>{const items=document.querySelector('.navLinks');items.classList.toggle('isOpen');e.currentTarget.setAttribute('aria-expanded',String(items.classList.contains('isOpen')));});
 document.addEventListener('click',e=>{if(!e.target.closest('.profileDropdown')&&profileMenu){profileMenu.hidden=true;profileButton?.setAttribute('aria-expanded','false');}if(!e.target.closest('.languageSelector')&&langMenu)langMenu.style.display='none';});
 document.querySelectorAll('.aboutDetails').forEach(detail=>detail.addEventListener('toggle',()=>header?.classList.toggle('menuIsOpen',!!document.querySelector('.aboutDetails[open]'))));
 const themeButton=document.querySelector('.themeToggleBtn');
 try{document.body.classList.toggle('darkTheme',localStorage.getItem('visitJordanTheme')==='dark');}catch(_){}
 function themeLabel(){if(themeButton)themeButton.textContent=document.body.classList.contains('darkTheme')?'Light Theme':'Dark Theme';}themeLabel();
 themeButton?.addEventListener('click',()=>{const dark=document.body.classList.toggle('darkTheme');themeLabel();try{localStorage.setItem('visitJordanTheme',dark?'dark':'light');}catch(_){}});
 // Existing page link destinations and sign-out behavior are preserved: connect auth handlers in the app's shared auth module.
}

jeInitSiteHeader();jeInitHero();jeInitListing();jeInitDetails();
