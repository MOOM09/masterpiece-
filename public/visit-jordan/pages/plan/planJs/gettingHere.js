'use strict';

// Visit Jordan | Airlines directory
// Image files stay in your EXISTING /visit-jordan/pages/plan/planImage/gettingHere/ folder.
// 'duffel' means part of the user's 21-airline integration shortlist, NOT live availability.
const imageBasePath = '/visit-jordan/pages/plan/planImage/gettingHere/';
const airlines = [
  {name:'Royal Jordanian',image:'royalJordanian.png',region:'jordanian',types:['scheduled'],duffel:true,url:'https://www.rj.com/'},
  {name:'Jordan Aviation',image:'jordanAviation.png',region:'jordanian',types:['scheduled','charter'],duffel:false,url:'https://jordanaviation.jo/'},
  {name:'Arab Wings',image:'arabWings.png',region:'jordanian',types:['private','charter'],duffel:false,url:'https://www.arabwings.com.jo/'},
  {name:'Fly Jordan',image:'flyJordan.png',region:'jordanian',types:['charter'],duffel:false},
  {name:'Emirates',image:'emirates.png',region:'arab',types:['scheduled'],duffel:true,url:'https://www.emirates.com/'},
  {name:'Qatar Airways',image:'qatarAirways.png',region:'arab',types:['scheduled'],duffel:true,url:'https://www.qatarairways.com/'},
  {name:'Saudia',image:'saudia.png',region:'arab',types:['scheduled'],duffel:true,url:'https://www.saudia.com/'},
  {name:'flyadeal',image:'flyadeal.png',region:'arab',types:['scheduled'],duffel:false,url:'https://www.flyadeal.com/'},
  {name:'flynas',image:'flynas.png',region:'arab',types:['scheduled'],duffel:false,url:'https://www.flynas.com/'},
  {name:'Etihad Airways',image:'etihadAirways.png',region:'arab',types:['scheduled'],duffel:false,url:'https://www.etihad.com/'},
  {name:'Gulf Air',image:'gulfAir.png',region:'arab',types:['scheduled'],duffel:false,url:'https://www.gulfair.com/'},
  {name:'flydubai',image:'flydubai.png',region:'arab',types:['scheduled'],duffel:true,url:'https://www.flydubai.com/'},
  {name:'Air Arabia',image:'airArabia.png',region:'arab',types:['scheduled'],duffel:false,url:'https://www.airarabia.com/'},
  {name:'EgyptAir',image:'egyptAir.png',region:'arab',types:['scheduled'],duffel:true,url:'https://www.egyptair.com/'},
  {name:'Air Cairo',image:'airCairo.png',region:'arab',types:['scheduled','charter'],duffel:false,url:'https://aircairo.com/'},
  {name:'Jazeera Airways',image:'jazeeraAirways.png',region:'arab',types:['scheduled'],duffel:false,url:'https://www.jazeeraairways.com/'},
  {name:'Kuwait Airways',image:'kuwaitAirways.png',region:'arab',types:['scheduled'],duffel:true,url:'https://www.kuwaitairways.com/'},
  {name:'Oman Air',image:'omanAir.png',region:'arab',types:['scheduled'],duffel:true,url:'https://www.omanair.com/'},
  {name:'SalamAir',image:'salamAir.png',region:'arab',types:['scheduled'],duffel:false,url:'https://www.salamair.com/'},
  {name:'Middle East Airlines',image:'middleEastAirlines.png',region:'arab',types:['scheduled'],duffel:false,url:'https://www.mea.com.lb/'},
  {name:'Royal Air Maroc',image:'royalAirMaroc.png',region:'arab',types:['scheduled'],duffel:true,url:'https://www.royalairmaroc.com/'},
  {name:'Air Algérie',image:'airAlgerie.png',region:'arab',types:['scheduled'],duffel:true,url:'https://airalgerie.dz/'},
  {name:'Yemenia',image:'yemenia.png',region:'arab',types:['scheduled'],duffel:false,url:'https://www.yemenia.com/'},
  {name:'Lufthansa',image:'lufthansa.png',region:'european',types:['scheduled'],duffel:true,url:'https://www.lufthansa.com/'},
  {name:'British Airways',image:'britishAirways.png',region:'european',types:['scheduled'],duffel:true,url:'https://www.britishairways.com/'},
  {name:'Turkish Airlines',image:'turkishAirlines.png',region:'european',types:['scheduled'],duffel:true,url:'https://www.turkishairlines.com/'},
  {name:'Pegasus Airlines',image:'pegasusAirlines.png',region:'european',types:['scheduled'],duffel:true,url:'https://www.flypgs.com/'},
  {name:'AJet',image:'aJet.png',region:'european',types:['scheduled'],duffel:false,url:'https://ajet.com/'},
  {name:'Wizz Air',image:'wizzAir.png',region:'european',types:['scheduled'],duffel:true,url:'https://wizzair.com/'},
  {name:'Ryanair',image:'ryanair.png',region:'european',types:['scheduled'],duffel:true,url:'https://www.ryanair.com/'},
  {name:'Austrian Airlines',image:'austrianAirlines.png',region:'european',types:['scheduled'],duffel:true,url:'https://www.austrian.com/'},
  {name:'Aegean Airlines',image:'aegeanAirlines.png',region:'european',types:['scheduled'],duffel:true,url:'https://en.aegeanair.com/'},
  {name:'Eurowings',image:'eurowings.png',region:'european',types:['scheduled'],duffel:true,url:'https://www.eurowings.com/'},
  {name:'TAROM',image:'tarom.png',region:'european',types:['scheduled'],duffel:false,url:'https://www.tarom.ro/'},
  {name:'DAN AIR',image:'danAir.png',region:'european',types:['scheduled','charter'],duffel:false},
  {name:'Enter Air',image:'enterAir.png',region:'european',types:['charter'],duffel:false,url:'https://www.enterair.pl/'},
  {name:'American Airlines',image:'americanAirlines.png',region:'other',types:['scheduled'],duffel:true,url:'https://www.aa.com/'},
  {name:'Ethiopian Airlines',image:'ethiopianAirlines.png',region:'other',types:['scheduled'],duffel:true,url:'https://www.ethiopianairlines.com/'},
  {name:'FlyAden',image:'flyAden.png',region:'arab',types:['scheduled'],duffel:false},
  {name:'Petroleum Air Services',image:'petroleumAirServices.png',region:'arab',types:['charter','private'],duffel:false}
];

const regionNames={jordanian:'Jordanian',arab:'Arab & Gulf',european:'European',other:'International'};
const grid=document.getElementById('airlineGrid');
const count=document.getElementById('visibleCount');
const empty=document.getElementById('emptyResults');
const input=document.getElementById('airlineSearch');
const sortSelect=document.getElementById('airlineSort');
const featuredOrder=new Map(airlines.map((airline,index)=>[airline.name,index]));

function getSelected(name){return document.querySelector(`input[name="${name}"]:checked`)?.value||'all';}
function airlineWebsite(airline){return airline.url||`https://www.google.com/search?q=${encodeURIComponent(airline.name+' airline official website')}`;}

function makeCard(airline){
  const card=document.createElement('article');
  card.className='airlineCard';
  // Data is defined above by the project, never fetched from untrusted HTML.
  const head=document.createElement('div');head.className='airlineCardHead';
  const region=document.createElement('span');region.className='airlineRegion';region.textContent=regionNames[airline.region];head.append(region);
  if(airline.duffel){const badge=document.createElement('span');badge.className='airlineApiMark';badge.title='On our 21-airline Duffel integration shortlist; availability not guaranteed';badge.textContent='✦ API shortlist';head.append(badge);}
  const logoWrap=document.createElement('div');logoWrap.className='airlineLogoFrame';
  const logo=document.createElement('img');logo.src=imageBasePath+airline.image;logo.alt=airline.name+' logo';logo.loading='lazy';logoWrap.append(logo);
  const name=document.createElement('h3');name.className='airlineCardName';name.textContent=airline.name;
  const subtype=document.createElement('p');subtype.className='airlineSubtype';subtype.textContent=airline.types.map(type=>type[0].toUpperCase()+type.slice(1)).join(' · ')+' airline';
  const bottom=document.createElement('div');bottom.className='airlineCardBottom';
  const link=document.createElement('a');link.className='airlineCardLink';link.href=airlineWebsite(airline);link.target='_blank';link.rel='noopener noreferrer';link.textContent=airline.url?'Official website ↗':'Find official website ↗';bottom.append(link);
  card.append(head,logoWrap,name,subtype,bottom);
  return card;
}

function applyFilters(){
  const search=input.value.toLocaleLowerCase().trim();
  const region=getSelected('region');
  const type=getSelected('airlineType');
  const api=getSelected('apiFilter');
  const matches=airlines.filter(airline=>(!search||airline.name.toLocaleLowerCase().includes(search))&&(region==='all'||airline.region===region)&&(type==='all'||airline.types.includes(type))&&(api==='all'||airline.duffel));
  if(sortSelect.value==='az')matches.sort((a,b)=>a.name.localeCompare(b.name));
  else if(sortSelect.value==='za')matches.sort((a,b)=>b.name.localeCompare(a.name));
  else matches.sort((a,b)=>featuredOrder.get(a.name)-featuredOrder.get(b.name));
  grid.replaceChildren(...matches.map(makeCard));
  count.textContent=String(matches.length);
  empty.hidden=matches.length!==0;
}

function resetFilters(){
  input.value='';sortSelect.value='featured';
  document.querySelector('input[name="region"][value="all"]').checked=true;
  document.querySelector('input[name="airlineType"][value="all"]').checked=true;
  document.querySelector('input[name="apiFilter"][value="all"]').checked=true;
  document.querySelector('input[name="seasonality"][value="all"]').checked=true;
  applyFilters();
}

document.querySelectorAll('input[name="region"],input[name="airlineType"],input[name="apiFilter"]').forEach(el=>el.addEventListener('change',applyFilters));
input.addEventListener('input',applyFilters);sortSelect.addEventListener('change',applyFilters);
document.getElementById('clearFilters').addEventListener('click',resetFilters);
document.getElementById('emptyReset').addEventListener('click',resetFilters);
applyFilters();

// Direction switches the country-fixed position; booking is intentionally not live yet.
function updateDirection(){
  const direction=document.querySelector('input[name="direction"]:checked')?.value;
  const cityLabel=document.getElementById('originLabel');
  const airportLabel=document.getElementById('airportLabel');
  cityLabel.textContent=direction==='to'?'DEPARTURE CITY / AIRPORT':'DESTINATION CITY / AIRPORT';
  airportLabel.textContent=direction==='to'?'ARRIVAL IN JORDAN':'DEPARTURE FROM JORDAN';
}
document.querySelectorAll('input[name="direction"]').forEach(el=>el.addEventListener('change',updateDirection));
const departureDate=document.getElementById('departureDate');
const localToday=new Date();localToday.setMinutes(localToday.getMinutes()-localToday.getTimezoneOffset());
departureDate.min=localToday.toISOString().split('T')[0];
document.getElementById('flightSearchForm').addEventListener('submit',event=>{
  event.preventDefault();
  const feedback=document.getElementById('formFeedback');
  const city=document.getElementById('originInput').value.trim();
  const date=departureDate.value;
  feedback.hidden=false;
  if(!city||!date){feedback.textContent='Choose a city / airport and departure date to prepare your search.';return;}
  const airport=document.getElementById('airportSelect').value;
  feedback.textContent=`Your ${getSelected('direction')==='to'?'arrival in':'departure from'} Jordan via ${airport} on ${date} is prepared. Live prices and booking will be available once Laravel and Duffel are integrated.`;
});


// Navigation behavior mirrors the landing page, without a fixed or sticky navbar.
const menuToggle = document.querySelector('.menuToggleBtn');
const navLinks = document.querySelector('.navLinks');
menuToggle?.addEventListener('click', () => {
  const isOpen = navLinks.classList.toggle('isOpen');
  menuToggle.setAttribute('aria-expanded', String(isOpen));
});

const profileBtn = document.querySelector('.profileBtn');
const profileMenu = document.getElementById('profileMenu');
profileBtn?.addEventListener('click', () => {
  const willOpen = profileMenu.hidden;
  profileMenu.hidden = !willOpen;
  profileBtn.setAttribute('aria-expanded', String(willOpen));
});

const languageBtn = document.querySelector('.languageBtn');
const languageMenu = document.querySelector('.languageMenu');
languageBtn?.setAttribute('aria-expanded', 'false');
languageBtn?.addEventListener('click', () => {
  const willOpen = !languageMenu.classList.contains('isOpen');
  languageMenu.classList.toggle('isOpen', willOpen);
  languageBtn.setAttribute('aria-expanded', String(willOpen));
});
languageMenu?.querySelectorAll('button').forEach(button => {
  button.addEventListener('click', () => {
    languageMenu.classList.remove('isOpen');
    languageBtn.setAttribute('aria-expanded','false');
    if (button.textContent.trim() !== 'English') {
      alert('Additional languages will be connected with the site translation system.');
    }
  });
});

// Native <details> elements preserve the landing page's mega menus.
document.addEventListener('click', event => {
  if (!event.target.closest('.profileDropdown') && profileMenu) {
    profileMenu.hidden = true;
    profileBtn?.setAttribute('aria-expanded','false');
  }
  if (!event.target.closest('.languageSelector') && languageMenu) {
    languageMenu.classList.remove('isOpen');
    languageBtn?.setAttribute('aria-expanded','false');
  }
  if (!event.target.closest('.aboutDetails')) {
    document.querySelectorAll('.aboutDetails[open]').forEach(item => { item.open = false; });
  }
});
document.addEventListener('keydown', event => {
  if (event.key !== 'Escape') return;
  document.querySelectorAll('.aboutDetails[open]').forEach(item => { item.open = false; });
  if (profileMenu) profileMenu.hidden = true;
  if (languageMenu) languageMenu.classList.remove('isOpen');
  navLinks?.classList.remove('isOpen');
  menuToggle?.setAttribute('aria-expanded','false');
});

// No scroll handler: the navigation intentionally scrolls away with the page.
