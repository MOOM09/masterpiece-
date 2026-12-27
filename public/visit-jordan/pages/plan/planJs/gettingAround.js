"use strict";
const gaT = (key,params={}) => Object.entries(params).reduce((text,[name,value])=>text.replace(':'+name,String(value)),window.vjRentalTranslations?.[key] || key);
// Visit Jordan — Getting Around. Image assets already exist in planImage/gettingAround/.
const tabs = [...document.querySelectorAll('[data-ga-tab]')];
const panels = [...document.querySelectorAll('[data-ga-panel]')];

function activateTab(key, focusTab = false) {
    const next = tabs.find(tab => tab.dataset.gaTab === key);
    if (!next) return;
    tabs.forEach(tab => {
        const active = tab === next;
        tab.classList.toggle('isActive', active);
        tab.setAttribute('aria-selected', String(active));
        tab.tabIndex = active ? 0 : -1;
    });
    panels.forEach(panel => {
        const active = panel.dataset.gaPanel === key;
        panel.hidden = !active;
        panel.classList.toggle('isActive', active);
    });
    if (focusTab) next.focus();
}

tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => activateTab(tab.dataset.gaTab));
    tab.addEventListener('keydown', event => {
        let nextIndex;
        const direction = getComputedStyle(tab).direction === 'rtl' ? -1 : 1;
        if (event.key === 'ArrowRight') nextIndex = (index + direction + tabs.length) % tabs.length;
        else if (event.key === 'ArrowLeft') nextIndex = (index - direction + tabs.length) % tabs.length;
        else if (event.key === 'Home') nextIndex = 0;
        else if (event.key === 'End') nextIndex = tabs.length - 1;
        else return;
        event.preventDefault();
        activateTab(tabs[nextIndex].dataset.gaTab, true);
    });
});

document.querySelectorAll('[data-switch-tab]').forEach(button => {
    button.addEventListener('click', () => {
        activateTab(button.dataset.switchTab);
        document.getElementById('transportOptions')?.scrollIntoView({behavior:'smooth',block:'start'});
    });
});


const gaRentalProviders = (window.visitJordanRentalProviders || []).map(p=>({...p,cities:['amman','aqaba','maan','irbid'].filter(c=>String(p.metadata||'').toLowerCase().includes(c)),directoryOnly:false}));
const gaRentalCityLabels = {amman:'Amman',aqaba:'Aqaba',maan:"Ma'an / Petra",irbid:'Irbid'};
const gaRentalLogoPath = '/visit-jordan/pages/plan/planImage/gettingAround/rentCar/';
const gaRentalGrid = document.getElementById('gaRentalGrid');
const gaRentalSearch = document.getElementById('gaRentalSearch');
const gaRentalCity = document.getElementById('gaRentalCity');
const gaRentalCount = document.getElementById('gaRentalCount');
const gaRentalEmpty = document.getElementById('gaRentalEmpty');

function gaMakeRentalCard(provider) {
    const card = document.createElement('article');
    card.className = 'gaRentalCard';
    const logoBox = document.createElement('div');
    logoBox.className = 'gaRentalLogo';
    const img = document.createElement('img');
    img.src = provider.image;
    img.alt = gaT(':company logo',{company:provider.name});
    img.loading = 'lazy';
    logoBox.append(img);
    const title = document.createElement('h5');
    title.textContent = provider.name;
    const locations = document.createElement('div');
    locations.className = 'gaRentalCities';
    provider.cities.forEach(city => {
        const tag = document.createElement('span');
        tag.className = 'gaRentalCityTag';
        tag.textContent = gaT(gaRentalCityLabels[city]);
        locations.append(tag);
    });
    const kind = document.createElement('p');
    kind.className = 'gaRentalKind';
    kind.textContent = provider.kind || gaT('Car rental company');
    const footer = document.createElement('div');
    footer.className = 'gaRentalCardFooter';
    const link = document.createElement('a');
    if (provider.url) {
        link.href = provider.url;
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        link.textContent = gaT(provider.directoryOnly ? 'Business listing ↗' : 'Official website ↗');
        footer.append(link);
    } else {
        const text = document.createElement('span');
        text.textContent = gaT('Official site not verified');
        footer.append(text);
    }
    card.append(logoBox,title,locations,kind,footer);
    return card;
}
function gaRenderRentals() {
    if (!gaRentalGrid) return;
    const query = gaRentalSearch.value.trim().toLocaleLowerCase();
    const city = gaRentalCity.value;
    const matching = gaRentalProviders.filter(p =>
        (city === 'all' || p.cities.includes(city)) &&
        (!query || p.name.toLocaleLowerCase().includes(query))
    );
    gaRentalGrid.replaceChildren(...matching.map(gaMakeRentalCard));
    gaRentalCount.textContent = String(matching.length);
    gaRentalEmpty.hidden = matching.length > 0;
}
if (gaRentalGrid && gaRentalSearch && gaRentalCity) {
    gaRentalSearch.addEventListener('input',gaRenderRentals);
    gaRentalCity.addEventListener('change',gaRenderRentals);
    gaRenderRentals();
}
