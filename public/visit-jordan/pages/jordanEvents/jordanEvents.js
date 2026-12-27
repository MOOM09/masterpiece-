"use strict";
/* Visit Jordan Events — curated project dataset.
   Event dates below follow the supplied schedule; linked organiser pages provide external confirmation where available. */
const jeEvents = Array.isArray(window.visitJordanEvents) ? window.visitJordanEvents : [];
const jeTrendingIds = jeEvents.filter(e=>e.trending&&e.isUpcoming).slice(0,8).map(e=>e.id);
const jeById = new Map(jeEvents.map(event => [event.id, event]));
const jeLocale = document.documentElement.lang || 'en';
const jeT = (key, params = {}) => Object.entries(params).reduce((text,[name,value])=>text.replace(':'+name,String(value)),window.vjEventTranslations?.[key] || key);
const jePlace = event => [event.place,jeT('Jordan')].filter(Boolean).join(jeLocale==='ar'?'، ':', ');
const jeElement = id => document.getElementById(id);
const jeDate = value => value ? new Date(value + "T12:00:00") : null;
const jeEscape = value => String(value).replace(/[&<>"']/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[character]));

function jeBadge(event) {
 if(!event.start) return `<div class="jeDateBadge jeDateTbd"><span>${jeEscape(jeT('TBD'))}</span><small>${jeEscape(jeT('Date'))}</small></div>`;
 const start=jeDate(event.start), end=jeDate(event.end);
 const beginning=`<span>${String(start.getDate()).padStart(2,'0')}</span><small>${start.toLocaleString(jeLocale,{month:'short'})}</small>`;
 if(event.start===event.end) return `<div class="jeDateBadge">${beginning}</div>`;
 return `<div class="jeDateBadge">${beginning}<em>${jeEscape(jeT('to'))}</em><span>${String(end.getDate()).padStart(2,'0')}</span><small>${end.toLocaleString(jeLocale,{month:'short'})}</small></div>`;
}
function jeEventCard(event) {
 return `<a class="jeEventCard" href="/events/details?id=${encodeURIComponent(event.id)}" aria-label="${jeEscape(jeT('Explore :title',{title:event.title}))}">
 <div class="jeCardPicture"><img src="${jeEscape(event.image)}" alt="${jeEscape(jeT(':title event poster',{title:event.title}))}" loading="lazy" decoding="async">${jeBadge(event)}</div>
 <div class="jeCardInfo"><p class="jeCardPlace"><span aria-hidden="true">⌖</span> ${jeEscape(jePlace(event))}</p><h3>${jeEscape(event.title)}</h3><p class="jeCardSummary">${jeEscape(event.summary)}</p><div class="jeCardTags">${event.categories.map(c=>`<span>${jeEscape(c)}</span>`).join("")}</div><span class="jeCardExplore">${jeEscape(jeT('View event details'))} <span aria-hidden="true">↗</span></span></div>
 </a>`;
}

function jeInitHero(){
 const host=jeElement('jeHeroSlides');if(!host)return;
 const featured=jeTrendingIds.map(id=>jeById.get(id)).filter(Boolean);
 if(!featured.length) {host.innerHTML='<div class="jeHeroSlide isActive"><img alt=""></div>';host.querySelector('img').src=document.documentElement.dataset.vjFallbackImage || '/images/petra.webp';jeElement('jeHeroEdition').textContent=jeT('DISCOVER JORDAN');jeElement('jeHeroPrev').disabled=true;jeElement('jeHeroNext').disabled=true;return;}
 host.innerHTML=featured.map((event,i)=>`<div class="jeHeroSlide ${i===0?'isActive':''}" aria-hidden="${i!==0}"><img src="${jeEscape(event.image)}" alt="" ${i===0?'fetchpriority="high"':''}></div>`).join('');
 const dots=jeElement('jeHeroProgress');dots.innerHTML=featured.map((event,i)=>`<button type="button" class="jeHeroDot ${i===0?'isActive':''}" data-slide="${i}" aria-label="${jeEscape(jeT('Show :title',{title:event.title}))}" aria-current="${i===0}"><span></span></button>`).join('');
 let active=0,timer=null;
 function showSlide(index){
  active=(index+featured.length)%featured.length;const event=featured[active];
  host.querySelectorAll('.jeHeroSlide').forEach((slide,i)=>{slide.classList.toggle('isActive',i===active);slide.setAttribute('aria-hidden',String(i!==active));});
  dots.querySelectorAll('.jeHeroDot').forEach((dot,i)=>{dot.classList.toggle('isActive',i===active);dot.setAttribute('aria-current',String(i===active));});
  jeElement('jeHeroEdition').textContent=`${String(active+1).padStart(2,'0')} / ${String(featured.length).padStart(2,'0')}    ${jeT('FEATURED EVENT')}`;
  jeElement('jeHeroTitle').textContent=event.title;jeElement('jeHeroText').textContent=event.summary;jeElement('jeHeroDate').textContent='◷  '+event.date;
  jeElement('jeHeroLocation').textContent='⌖  '+jePlace(event);
  jeElement('jeHeroLink').href='/events/details?id='+encodeURIComponent(event.id);
 }
 function stop(){if(timer!==null){clearInterval(timer);timer=null;}}
 function start(){stop();if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches) timer=setInterval(()=>showSlide(active+1),5000);}
 function move(amount){showSlide(active+amount);start();}
 jeElement('jeHeroPrev').textContent=jeLocale==='ar'?'→':'←';jeElement('jeHeroNext').textContent=jeLocale==='ar'?'←':'→';
 jeElement('jeHeroPrev').addEventListener('click',()=>move(-1));jeElement('jeHeroNext').addEventListener('click',()=>move(1));
 dots.addEventListener('click',e=>{const btn=e.target.closest('[data-slide]');if(btn){showSlide(Number(btn.dataset.slide));start();}});
 const hero=jeElement('featuredEvents');hero.addEventListener('mouseenter',stop);hero.addEventListener('mouseleave',start);hero.addEventListener('focusin',stop);hero.addEventListener('focusout',e=>{if(!hero.contains(e.relatedTarget))start();});
 document.addEventListener('visibilitychange',()=>document.hidden?stop():start());
 showSlide(0);start();
}

function jeInitListing(){
 const grid=jeElement('jeEventGrid');if(!grid)return;
 const params=new URLSearchParams(location.search);
 const state={month:params.get('month')||'all',location:new Set(params.get('governorate')?[params.get('governorate')]:[]),category:new Set(),search:params.get('q')||'',sort:['soonest','latest','az'].includes(params.get('sort'))?params.get('sort'):'soonest',page:1};
 for(const e of jeEvents) e.categorySlugs.forEach((slug,i)=>{if(slug===params.get('category'))state.category.add(e.categories[i]);});
 const perPage=9;
 const categories=[...new Set(jeEvents.flatMap(event=>event.categories))].sort((a,b)=>a.localeCompare(b));
 const regions=[...new Map(jeEvents.map(e=>[e.governorate,e.governorateLabel])).entries()].filter(([key])=>key);
 function checkbox(name,value,label){return `<label class="jeCheck"><input type="checkbox" name="${name}" value="${jeEscape(value)}"><span class="jeCheckbox"></span><span>${jeEscape(label)}</span></label>`;}
 jeElement('jeLocationFilters').innerHTML=regions.map(([value,label])=>checkbox('location',value,label)).join('');
 jeElement('jeCategoryFilters').innerHTML=categories.map(value=>checkbox('category',value,value)).join('');
 jeElement('jeSearch').value=state.search;jeElement('jeSort').value=state.sort;
 for(const el of document.querySelectorAll('.jeCheck input'))el.checked=state[el.name].has(el.value);
 const activeMonth=document.querySelectorAll('.jeMonthTab');
 if(![...activeMonth].some(t=>t.dataset.month===state.month))state.month='all';
 activeMonth.forEach(t=>{const on=t.dataset.month===state.month;t.classList.toggle('isActive',on);t.setAttribute('aria-pressed',String(on));});
 function overlapsMonth(event,month){if(month==='all')return true;if(!event.start)return false;const [year,monthNum]=month.split('-').map(Number);const start=`${month}-01`;const end=month+"-"+String(new Date(year,monthNum,0).getDate()).padStart(2,"0");return event.start<=end && event.end>=start;}
 function matches(event){
  if(!overlapsMonth(event,state.month))return false;
  if(state.location.size && !state.location.has(event.governorate))return false;
  if(state.category.size && !event.categories.some(c=>state.category.has(c)))return false;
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
  const nav=jeElement('jePagination');nav.innerHTML=pages>1?`<button type="button" data-page="prev" ${state.page===1?'disabled':''} aria-label="${jeEscape(jeT('Previous page'))}">←</button>${Array.from({length:pages},(_,i)=>`<button type="button" data-page="${i+1}" class="${state.page===i+1?'isCurrent':''}" aria-label="${jeEscape(jeT('Page :page',{page:i+1}))}" aria-current="${state.page===i+1?'page':'false'}">${String(i+1).padStart(2,'0')}</button>`).join('')}<button type="button" data-page="next" ${state.page===pages?'disabled':''} aria-label="${jeEscape(jeT('Next page'))}">→</button>`:'';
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
 if(!event){document.title=jeT('Event not found')+' | '+jeT('Visit Jordan');jeElement('jeDetailTitle').textContent=jeT('Event not found');jeElement('jeDetailIntro').textContent=jeT('This event could not be found. Please return to the full event listing.');jeElement('jeDetailDescription').textContent=jeT('Choose a different event from the Jordan Events page.');jeElement('jeDetailHeroImage').hidden=true;jeElement('jeDetailPhoto').hidden=true;document.querySelector('.jeDetailBooking').hidden=true;return;}
 document.title=event.title+' | '+jeT('Visit Jordan');
 const fields={jeDetailTitle:event.title,jeDetailIntro:event.summary,jeDetailCategory:event.category,jeDetailLocationChip:jePlace(event),jeDetailDescription:event.description,jeDetailDate:event.date,jeDetailPlace:jePlace(event),jeDetailGovernorate:event.governorateLabel,jeDetailType:event.categories.join(" · ")};
 for(const [id,value] of Object.entries(fields))jeElement(id).textContent=value;
 jeElement('jeDetailHeroImage').src=event.image;jeElement('jeDetailHeroImage').alt=event.title;
 jeElement('jeDetailPhoto').src=event.image;jeElement('jeDetailPhoto').alt=jeT(':title event image',{title:event.title});
 const note=jeElement('jeDetailNotice');note.hidden=!event.notice;if(event.notice)note.textContent=jeT('Please note:')+' '+event.notice;
 const official=jeElement('jeOfficialLink');if(event.officialUrl){official.hidden=false;official.href=event.officialUrl;official.textContent=event.officialUrl.includes('andrea')?jeT('Artist’s event page ↗'):event.officialUrl.includes('arij')?jeT('Official registration ↗'):jeT('Official event information ↗');}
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

jeInitHero();jeInitListing();jeInitDetails();
