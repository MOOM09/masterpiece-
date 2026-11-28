/* Visit Jordan Tour Guides — static test dataset, ready to replace with Laravel API responses.
   All five people, credentials, and experience counts below are FICTIONAL DEMO DATA.
   Contact actions are intentionally disabled; never use made-up contact details. */
(() => {
  'use strict';
  const svgPin = '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5.5-8 12-8 12S4 15.5 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>';
  const svgLanguage = '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c-6 6-6 12 0 18M12 3c6 6 6 12 0 18"/></svg>';
  const svgArrow = '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h16m-6-6 6 6-6 6"/></svg>';

  const demoGuides = [
    {
      id: 'omar-haddad', name: 'Omar Haddad', role: 'Heritage & Archaeology Guide',
      intro: 'Explore the ancient stories of Petra through its hidden paths, architecture and remarkable Nabataean heritage.',
      bio: 'Omar enjoys bringing centuries of history to life. His sample itinerary focuses on Petra\'s carved facades, ancient water systems and the stories that shaped the Nabataean city. His approach combines relaxed walking with historical context.',
      destinations: ['Petra', 'Wadi Rum'], languages: ['Arabic', 'English'], experience: 8,
      degree: 'BA in Archaeology (sample)', specialization: 'Petra history and Nabataean heritage',
      qualification: 'Cultural heritage interpretation (sample)', interests: ['Archaeology', 'Ancient architecture', 'Local history'],
      style: ['#c7ad97', '#8c6356', '#614637'], featured: 'Petra'
    },
    {
      id: 'layla-mansour', name: 'Layla Mansour', role: 'Culture & City Experiences',
      intro: 'Experience the capital through its historic streets, local culture and the iconic Roman Theatre.',
      bio: 'Layla\'s sample tours connect Jordan\'s urban life with its classical past. From Amman Citadel to the Roman Theatre, her tours place monuments, neighborhoods and daily life into a single engaging story.',
      destinations: ['Amman Citadel', 'Roman Theatre'], languages: ['Arabic', 'English', 'French'], experience: 6,
      degree: 'BA in Tourism Management (sample)', specialization: 'City heritage and cultural walking tours',
      qualification: 'Local cultural interpretation (sample)', interests: ['Roman history', 'Architecture', 'Amman culture'],
      style: ['#9cb3ae', '#527777', '#345b60'], featured: 'Amman Citadel'
    },
    {
      id: 'sami-alrashid', name: 'Sami Al-Rashid', role: 'Desert & Adventure Guide',
      intro: 'Journey through Wadi Rum\'s landscapes and discover the beauty of the desert beyond the usual viewpoints.',
      bio: 'Sami\'s fictional guide profile is built around desert landscapes, walking routes, storytelling and photography-friendly viewpoints. His sample experience connects Wadi Rum with the dramatic scenery of southern Jordan.',
      destinations: ['Wadi Rum', 'Aqaba'], languages: ['Arabic', 'English', 'German'], experience: 10,
      degree: 'Diploma in Tourism Services (sample)', specialization: 'Wadi Rum desert and nature experiences',
      qualification: 'Outdoor interpretation training (sample)', interests: ['Desert landscapes', 'Nature', 'Photography'],
      style: ['#dab98a', '#b2764e', '#684d40'], featured: 'Wadi Rum'
    },
    {
      id: 'nour-khatib', name: 'Nour Khatib', role: 'City Culture & Heritage Guide',
      intro: 'Discover the atmosphere of downtown Amman and explore the cultural highlights of the capital.',
      bio: 'Nour\'s sample profile focuses on Amman\'s heritage, local traditions and accessible cultural storytelling. Her fictional itineraries highlight downtown markets alongside historic landmarks.',
      destinations: ['Downtown Amman', 'Amman Citadel'], languages: ['Arabic', 'French', 'Spanish'], experience: 4,
      degree: 'BA in Geography (sample)', specialization: 'Amman heritage and city experiences',
      qualification: 'Environmental interpretation training (sample)', interests: ['City heritage', 'Architecture', 'Local traditions'],
      style: ['#b5b2cf', '#7778a7', '#545277'], featured: 'Downtown Amman'
    },
    {
      id: 'yazan-nasser', name: 'Yazan Nasser', role: 'Coastal & Southern Jordan Guide',
      intro: 'Explore Aqaba\'s seaside atmosphere and connect your trip with Petra and the heritage of the south.',
      bio: 'Yazan\'s sample tours explore Jordan\'s southern destinations, pairing Aqaba\'s coast and culture with historic Petra. The profile demonstrates how one guide can appear for several destinations and spoken languages.',
      destinations: ['Aqaba', 'Petra'], languages: ['Arabic', 'English', 'Spanish'], experience: 7,
      degree: 'BA in History (sample)', specialization: 'Aqaba and southern Jordan cultural tours',
      qualification: 'Tour storytelling workshop (sample)', interests: ['Coastal culture', 'History', 'Photography'],
      style: ['#9bbcd0', '#537c99', '#34526e'], featured: 'Aqaba'
    }
  ];

  // All escaped text is from trusted in-file test data; encode route params separately.
  const escapeHtml = text => String(text).replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));
  const portrait = guide => `<div class="tgPortrait" role="img" aria-label="Placeholder portrait for ${escapeHtml(guide.name)}" style="--portraitOne:${guide.style[0]};--portraitTwo:${guide.style[1]};--portraitCoat:${guide.style[2]}"><div class="tgPortraitCircle"></div><div class="tgPortraitHead"></div><div class="tgPortraitBody"></div><span class="tgPortraitMark">VISIT JORDAN</span></div>`;

  function initNavigation() {
    const profileBtn = document.querySelector('.profileBtn');
    const profileMenu = document.querySelector('.profileMenu');
    profileBtn?.addEventListener('click', () => {
      const willOpen = profileMenu.hasAttribute('hidden');
      profileMenu.toggleAttribute('hidden', !willOpen);
      profileBtn.setAttribute('aria-expanded', String(willOpen));
    });
    document.addEventListener('click', event => {
      if (profileBtn && profileMenu && !event.target.closest('.profileDropdown')) {
        profileMenu.hidden = true;
        profileBtn.setAttribute('aria-expanded','false');
      }
      if (!event.target.closest('.languageSelector')) {
        const menu = document.querySelector('.languageMenu');
        menu?.classList.remove('isVisible');
        if (menu) menu.style.display = '';
      }
      if (!event.target.closest('.aboutDetails')) document.querySelectorAll('.aboutDetails[open]').forEach(d => d.open = false);
    });
    document.addEventListener('keydown', event => {
      if (event.key !== 'Escape') return;
      document.querySelectorAll('.aboutDetails[open]').forEach(d => d.open = false);
      if (profileMenu) profileMenu.hidden = true;
      profileBtn?.setAttribute('aria-expanded','false');
    });
    // The landing template declares language options; translations aren't wired yet.
    const menuBtn = document.querySelector('.menuToggleBtn');
    const links = document.querySelector('.navLinks');
    menuBtn?.addEventListener('click', () => {
      const isOpen = links.classList.toggle('isOpen');
      menuBtn.setAttribute('aria-expanded', String(isOpen));
    });
    document.querySelectorAll('.aboutDetails').forEach(detail => detail.addEventListener('toggle', () => {
      if (detail.open) document.querySelectorAll('.aboutDetails').forEach(other => { if (other !== detail) other.open = false; });
    }));
    const langBtn = document.querySelector('.languageBtn');
    langBtn?.addEventListener('click', () => {
      const menu = document.querySelector('.languageMenu');
      if (!menu) return;
      menu.classList.toggle('isVisible');
      menu.style.display = menu.classList.contains('isVisible') ? 'block' : '';
    });
    document.querySelectorAll('.languageMenu button').forEach(btn => btn.addEventListener('click', () => {
      const menu = document.querySelector('.languageMenu');
      menu?.classList.remove('isVisible');
      if (menu) menu.style.display = '';
      // Keep the landing's currently selected language unchanged until translations are implemented.
    }));
    document.querySelector('.themeToggleBtn')?.addEventListener('click', () => {
      const isDark = document.body.classList.toggle('tgDark');
      const btn = document.querySelector('.themeToggleBtn');
      if(btn) btn.textContent = isDark ? 'Light Theme' : 'Dark Theme';
    });
  }

  function card(guide, filterParams) {
    const keep = new URLSearchParams(filterParams);
    keep.set('id',guide.id);
    return `<article class="tgGuideCard">
      <div class="tgCardMedia">${portrait(guide)}<span class="tgCardDemoBadge">DEMO PROFILE</span><span class="tgCardPlace">${svgPin}${escapeHtml(guide.featured)}, Jordan</span></div>
      <div class="tgCardContent"><span class="tgCardTag">LOCAL TOUR GUIDE</span><h3>${escapeHtml(guide.name)}</h3>
      <p class="tgCardDescription">${escapeHtml(guide.intro)}</p><div class="tgCardDivider"></div>
      <p class="tgMetaRow">${svgPin}<span><strong>Areas:</strong> ${guide.destinations.map(escapeHtml).join(' · ')}</span></p>
      <p class="tgMetaRow">${svgLanguage}<span><strong>Languages:</strong> ${guide.languages.map(escapeHtml).join(' · ')}</span></p>
      <div class="tgCardExperience"><span>GUIDING EXPERIENCE (SAMPLE)</span><span><strong>${guide.experience}</strong> years</span></div>
      <a class="tgCardLink" href="/plan/tour-guides/details?${keep.toString()}" aria-label="Discover profile of ${escapeHtml(guide.name)}">Discover profile ${svgArrow}</a></div></article>`;
  }

  // The three governorates in Visit Jordan's first release.
  const placeGovernorates = {
    'Amman Citadel': 'Amman',
    'Roman Theatre': 'Amman',
    'Downtown Amman': 'Amman',
    'Petra': "Ma'an",
    'Wadi Rum': 'Aqaba',
    'Aqaba': 'Aqaba'
  };

  function initListing() {
    const grid = document.querySelector('#tgGuideGrid');
    if (!grid) return;
    const search = document.querySelector('#tgGuideSearch');
    const checkboxes = [...document.querySelectorAll('#tgFilterGroups input[type="checkbox"]')];
    const resultsCount = document.querySelector('#tgResultsCount');
    const resultsText = document.querySelector('#tgResultsText');
    const activeCount = document.querySelector('#tgActiveCount');
    const noResults = document.querySelector('#tgNoResults');
    const query = new URLSearchParams(location.search);
    const filterKeys = ['governorate', 'place', 'language'];
    const validValues = new Set(checkboxes.map(input => `${input.name}:${input.value}`));

    // Restore selected chips after visiting an individual guide's profile.
    for (const input of checkboxes) {
      input.checked = query.getAll(input.name).includes(input.value) ||
        (input.name === 'place' && query.get('destination') === input.value);
    }
    if (query.get('search')) search.value = query.get('search');

    function selected(name) {
      return checkboxes.filter(input => input.name === name && input.checked).map(input => input.value);
    }

    function render() {
      const keyword = search.value.trim().toLocaleLowerCase();
      const governorates = selected('governorate');
      const places = selected('place');
      const languages = selected('language');
      const matches = demoGuides.filter(guide => {
        const guideGovernorates = guide.destinations.map(place => placeGovernorates[place]);
        return (!keyword || guide.name.toLocaleLowerCase().includes(keyword)) &&
          (!governorates.length || governorates.some(gov => guideGovernorates.includes(gov))) &&
          (!places.length || places.some(place => guide.destinations.includes(place))) &&
          (!languages.length || languages.some(language => guide.languages.includes(language)));
      });

      const activeFilters = new URLSearchParams();
      for (const name of filterKeys) for (const value of selected(name)) {
        if (validValues.has(`${name}:${value}`)) activeFilters.append(name, value);
      }
      if (keyword) activeFilters.set('search', search.value.trim());
      grid.innerHTML = matches.map(guide => card(guide, activeFilters)).join('');
      resultsCount.textContent = String(matches.length);
      resultsText.textContent = matches.length === 1 ? 'guide to explore' : 'guides to explore';
      noResults.hidden = matches.length > 0;
      grid.hidden = matches.length === 0;
      const numberSelected = checkboxes.filter(input => input.checked).length;
      activeCount.textContent = String(numberSelected);
      activeCount.hidden = numberSelected === 0;
      for (const input of checkboxes) input.closest('.tgFilterChip')?.classList.toggle('isSelected', input.checked);

      // Keep the URL shareable, and allow returning from the details page with filters intact.
      if (location.protocol !== 'about:') {
        const url = new URL(location.href);
        for (const key of [...filterKeys, 'destination', 'search']) url.searchParams.delete(key);
        activeFilters.forEach((value, key) => url.searchParams.append(key, value));
        history.replaceState(null, '', url.pathname + url.search + url.hash);
      }
    }

    function reset() {
      search.value = '';
      for (const input of checkboxes) input.checked = false;
      render();
    }
    search.addEventListener('input', render);
    for (const input of checkboxes) input.addEventListener('change', render);
    document.querySelector('#tgResetFilters').addEventListener('click', reset);
    document.querySelector('#tgResetEmpty').addEventListener('click', reset);
    render();
  }

  function initProfile() {
    const content = document.querySelector('#tgDetailContent');
    if (!content) return;
    const params = new URLSearchParams(location.search);
    const guide = demoGuides.find(guide => guide.id === params.get('id'));
    if (!guide) {
      content.innerHTML = `<div class="tgError"><h2>Guide not found</h2><p>This guide profile isn't available in the demo.</p><a href="/plan/tour-guides">Browse all guides</a></div>`;
      return;
    }
    document.title = `${guide.name} | Tour Guides | Visit Jordan`;
    document.querySelector('#tgBreadcrumbName').textContent = guide.name;
    const backParams = new URLSearchParams();
    for (const key of ['governorate','place','language','search']) for (const value of params.getAll(key)) backParams.append(key,value);
    const backUrl = '/plan/tour-guides' + (backParams.size ? `?${backParams.toString()}` : '');
    content.innerHTML = `
      <a href="${backUrl}" class="tgBackLink"><span aria-hidden="true">←</span> Back to all tour guides</a>
      <div class="tgProfileTop">
        <div class="tgProfilePortrait">${portrait(guide)}<span class="tgCardDemoBadge">DEMO PROFILE</span></div>
        <div class="tgProfileContent"><p class="tgProfileKicker">MEET YOUR GUIDE</p><h2>${escapeHtml(guide.name)}</h2><p class="tgProfileRole">${escapeHtml(guide.role)}</p>
        <p class="tgProfileBio">${escapeHtml(guide.bio)}</p>
        <div class="tgProfileStats"><div class="tgProfileStat"><strong>${guide.experience}</strong><span>Years' experience<br>(sample)</span></div><div class="tgProfileStat"><strong>${guide.destinations.length}</strong><span>Destinations<br>covered</span></div><div class="tgProfileStat"><strong>${guide.languages.length}</strong><span>Spoken<br>languages</span></div></div></div>
      </div>
      <div class="tgProfileColumns">
        <div>
          <section class="tgProfileBox"><h3>About the guide</h3><p>${escapeHtml(guide.bio)}</p></section>
          <section class="tgProfileBox"><h3>Qualifications & specialization</h3>
            <div class="tgDetailItem"><h4>Education / degree</h4><p>${escapeHtml(guide.degree)}</p></div>
            <div class="tgDetailItem"><h4>Specialization</h4><p>${escapeHtml(guide.specialization)}</p></div>
            <div class="tgDetailItem"><h4>Certificates / training</h4><p>${escapeHtml(guide.qualification)}</p></div>
          </section>
          <section class="tgProfileBox"><h3>Areas of interest</h3><div class="tgChipList">${guide.interests.map(a => `<span class="tgChip">${escapeHtml(a)}</span>`).join('')}</div></section>
        </div>
        <div>
          <section class="tgProfileBox"><h3>Destinations covered</h3><div class="tgChipList">${guide.destinations.map(a => `<span class="tgChip">${escapeHtml(a)}</span>`).join('')}</div></section>
          <section class="tgProfileBox"><h3>Languages spoken</h3><div class="tgChipList">${guide.languages.map(a => `<span class="tgChip">${escapeHtml(a)}</span>`).join('')}</div></section>
          <section class="tgContactBox"><h3>Get in touch</h3><p>Connect directly with your guide to ask questions and plan a personal experience.</p>
            <div class="tgContactActions"><button type="button" disabled title="Demo: contact details not yet available">WhatsApp <span aria-hidden="true">↗</span></button><button type="button" disabled title="Demo: contact details not yet available">Phone call <span aria-hidden="true">↗</span></button><button type="button" disabled title="Demo: contact details not yet available">Email <span aria-hidden="true">↗</span></button></div>
            <p class="tgContactHint">Contact buttons will be enabled when real guide profiles and verified contact details are added.</p>
          </section>
        </div>
      </div>
      <a href="${backUrl}" class="tgProfileFooterLink">Explore other guides ${svgArrow}</a>
      <p class="tgDemoNotice"><span aria-hidden="true">ⓘ</span> Test profile only. This person, educational information and experience figures are fictional demonstration content.</p>
    `;
  }

  initNavigation();
  initListing();
  initProfile();
})();
