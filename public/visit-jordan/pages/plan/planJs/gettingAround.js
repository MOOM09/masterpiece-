"use strict";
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
        if (event.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
        else if (event.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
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

// Restore the landing page's simple navigation controls without importing the
// landing slider/event JS (which assumes unrelated DOM elements exist).
const menuToggle = document.querySelector('.menuToggleBtn');
const navLinks = document.querySelector('.navLinks');
if (menuToggle && navLinks) {
    menuToggle.addEventListener('click', () => {
        const expanded = menuToggle.getAttribute('aria-expanded') !== 'true';
        menuToggle.setAttribute('aria-expanded', String(expanded));
        navLinks.classList.toggle('isOpen', expanded);
    });
}

const profileToggle = document.querySelector('.profileBtn');
const profileMenu = document.getElementById('profileMenu');
if (profileToggle && profileMenu) {
    profileToggle.addEventListener('click', event => {
        event.stopPropagation();
        const opening = profileMenu.hidden;
        profileMenu.hidden = !opening;
        profileToggle.setAttribute('aria-expanded', String(opening));
    });
    document.addEventListener('click', event => {
        if (!event.target.closest('.profileDropdown')) {
            profileMenu.hidden = true;
            profileToggle.setAttribute('aria-expanded', 'false');
        }
    });
}

const languageButton = document.querySelector('.languageBtn');
const languageMenu = document.querySelector('.languageMenu');
if (languageButton && languageMenu) {
    languageButton.setAttribute('aria-expanded','false');
    languageButton.addEventListener('click', event => {
        event.stopPropagation();
        const opening = getComputedStyle(languageMenu).display === 'none';
        languageMenu.style.display = opening ? 'block' : 'none';
        languageButton.setAttribute('aria-expanded', String(opening));
    });
    document.addEventListener('click', event => {
        if (!event.target.closest('.languageSelector')) {
            languageMenu.style.display = 'none';
            languageButton.setAttribute('aria-expanded', 'false');
        }
    });
}

document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    if (profileMenu && profileToggle) {profileMenu.hidden = true;profileToggle.setAttribute('aria-expanded','false');}
    if (languageMenu && languageButton) {languageMenu.style.display = 'none';languageButton.setAttribute('aria-expanded','false');}
    document.querySelectorAll('.aboutDetails[open]').forEach(menu => menu.open = false);
});


// Car rentals. Website links have been reviewed; never invent a company URL.
// City tags are directory guidance, not real-time pickup availability.
const gaRentalProviders = [
    {
        "name": "SIXT",
        "image": "sixt.png",
        "cities": [
            "amman",
            "aqaba"
        ],
        "url": "https://www.sixt.com/car-rental/jordan/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Europcar",
        "image": "europcar.png",
        "cities": [
            "amman",
            "aqaba"
        ],
        "url": "https://www.europcar.jo/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Avis",
        "image": "avis.png",
        "cities": [
            "amman",
            "aqaba"
        ],
        "url": "https://www.avis.com.jo/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Hertz",
        "image": "hertz.png",
        "cities": [
            "amman",
            "aqaba"
        ],
        "url": "https://www.hertz.jo/rentacar/reservation/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Budget",
        "image": "budget.png",
        "cities": [
            "amman",
            "aqaba"
        ],
        "url": "https://www.budgetjordan.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Enterprise",
        "image": "enterprise.png",
        "cities": [
            "amman",
            "aqaba"
        ],
        "url": "https://www.enterprise.com/en/car-rental-locations/jo.html",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Dollar",
        "image": "dollar.png",
        "cities": [
            "amman"
        ],
        "url": "https://www.dollar.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Green Motion",
        "image": "greenMotion.png",
        "cities": [
            "amman"
        ],
        "url": "https://greenmotion.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Thrifty",
        "image": "thrifty.png",
        "cities": [
            "amman",
            "aqaba"
        ],
        "url": "https://www.thrifty.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Alamo",
        "image": "alamo.png",
        "cities": [
            "amman",
            "aqaba"
        ],
        "url": "https://www.alamo.com/en/car-rental-locations/jo.html",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "National",
        "image": "national.png",
        "cities": [
            "amman",
            "aqaba"
        ],
        "url": "https://www.nationalcar.com/en/car-rental-locations/jo.html",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Auto Nation",
        "image": "autoNation.png",
        "cities": [
            "amman"
        ],
        "url": "https://autonationrentacar.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Monte Carlo",
        "image": "monteCarlo.png",
        "cities": [
            "amman"
        ],
        "url": "https://montecar.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Arena",
        "image": "arena.png",
        "cities": [
            "amman",
            "aqaba"
        ],
        "url": "https://arena-jo.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Al Thuraya",
        "image": "alThuraya.png",
        "cities": [
            "amman",
            "aqaba",
            "irbid"
        ],
        "url": "https://althurayarentacar.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Discount AlSharakah",
        "image": "discountAlSharakeh.png",
        "cities": [
            "amman",
            "aqaba"
        ],
        "url": "https://discountcarjo.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "EL Dorado",
        "image": "elDorado.png",
        "cities": [
            "amman"
        ],
        "url": "https://www.eldoradojo.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Trivo",
        "image": "trivo.png",
        "cities": [
            "amman"
        ],
        "url": "https://trivocar.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Direct",
        "image": "direct.png",
        "cities": [
            "amman"
        ],
        "url": "https://direct-jo.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Arabesque",
        "image": "arabesque.png",
        "cities": [
            "amman"
        ],
        "url": "https://arabesquejo.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Layth",
        "image": "layth.png",
        "cities": [
            "amman"
        ],
        "url": "https://www.laythcars.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "Vision",
        "image": "vision.png",
        "cities": [
            "amman"
        ],
        "url": "https://visionrentcars.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "RentGo Aqaba",
        "image": "rentGoAqaba.png",
        "cities": [
            "aqaba"
        ],
        "url": "https://rentgoaqaba.com/",
        "kind": "",
        "directoryOnly": false
    },
    {
        "name": "WePetra",
        "image": "wePetra.png",
        "cities": [
            "maan"
        ],
        "url": "https://wepetra.com/",
        "kind": "Private-driver transfers & tours",
        "directoryOnly": false
    },
    {
        "name": "Al Qimma",
        "image": "alQimma.png",
        "cities": [
            "amman"
        ],
        "url": "https://visitamman.jo/destinations/971",
        "kind": "Official website unavailable",
        "directoryOnly": true
    }
];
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
    img.src = gaRentalLogoPath + provider.image;
    img.alt = provider.name + ' logo';
    img.loading = 'lazy';
    logoBox.append(img);
    const title = document.createElement('h5');
    title.textContent = provider.name;
    const locations = document.createElement('div');
    locations.className = 'gaRentalCities';
    provider.cities.forEach(city => {
        const tag = document.createElement('span');
        tag.className = 'gaRentalCityTag';
        tag.textContent = gaRentalCityLabels[city];
        locations.append(tag);
    });
    const kind = document.createElement('p');
    kind.className = 'gaRentalKind';
    kind.textContent = provider.kind || 'Car rental company';
    const footer = document.createElement('div');
    footer.className = 'gaRentalCardFooter';
    const link = document.createElement('a');
    if (provider.url) {
        link.href = provider.url;
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        link.textContent = provider.directoryOnly ? 'Business listing ↗' : (provider.kind ? 'Explore transfers ↗' : 'Official website ↗');
        footer.append(link);
    } else {
        const text = document.createElement('span');
        text.textContent = 'Official site not verified';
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
