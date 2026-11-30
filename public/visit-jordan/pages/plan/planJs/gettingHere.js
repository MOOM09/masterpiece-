'use strict';

// Visit Jordan | Airlines directory
// Image files stay in your EXISTING /visit-jordan/pages/plan/planImage/gettingHere/ folder.
// 'duffel' means part of the user's 21-airline integration shortlist, NOT live availability.
const imageBasePath = '/visit-jordan/pages/plan/planImage/gettingHere/';
const shortlist = new Set(["Royal Jordanian","Emirates","Qatar Airways","Saudia","flydubai","EgyptAir","Kuwait Airways","Oman Air","Royal Air Maroc","Air Algérie","Lufthansa","British Airways","Turkish Airlines","Pegasus Airlines","Wizz Air","Ryanair","Austrian Airlines","Aegean Airlines","Eurowings","American Airlines","Ethiopian Airlines"]);
const airlines = (window.visitJordanAirlines || []).map(a => {
 const metadata=String(a.metadata||'').toLowerCase();
 const region=['jordanian','arab','european','other'].find(r=>metadata.startsWith(r)) || 'other';
 return {...a,region,types:['scheduled','charter','private'].filter(t=>metadata.includes(t)),duffel:shortlist.has(a.name)};
});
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
  const logo=document.createElement('img');logo.src=airline.image;logo.alt=airline.name+' logo';logo.loading='lazy';logoWrap.append(logo);
  const name=document.createElement('h3');name.className='airlineCardName';name.textContent=airline.name;
  const subtype=document.createElement('p');subtype.className='airlineSubtype';subtype.textContent=airline.description || 'Airline';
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

  applyFilters();
}

document.querySelectorAll('input[name="region"],input[name="airlineType"],input[name="apiFilter"]').forEach(el=>el.addEventListener('change',applyFilters));
input.addEventListener('input',applyFilters);sortSelect.addEventListener('change',applyFilters);
document.getElementById('clearFilters').addEventListener('click',resetFilters);
document.getElementById('emptyReset').addEventListener('click',resetFilters);
applyFilters();

