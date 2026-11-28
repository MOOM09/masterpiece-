"use strict";
// Geography page behavior. No database or API needed for this informational page.
const header = document.querySelector('.siteHeader');
const navbar = header?.querySelector('.mainNavbar');
const mobileToggle = header?.querySelector('.menuToggleBtn');
const navLinks = header?.querySelector('.navLinks');
const languageButton = header?.querySelector('.languageBtn');
const languageMenu = header?.querySelector('.languageMenu');
const profileButton = header?.querySelector('.profileBtn');
const profileMenu = header?.querySelector('.profileMenu');

mobileToggle?.addEventListener('click', () => {
    const expanded = navLinks.classList.toggle('isOpen');
    mobileToggle.setAttribute('aria-expanded', String(expanded));
});

languageButton?.addEventListener('click', () => {
    languageMenu.hidden = !languageMenu.hidden;
    languageButton.setAttribute('aria-expanded', String(!languageMenu.hidden));
});

languageMenu?.querySelectorAll('button').forEach(button => {
    button.addEventListener('click', () => {
        const selected = button.dataset.language;
        languageMenu.hidden = true;
        languageButton.setAttribute('aria-expanded', 'false');
        if (selected !== 'en') {
            // The shared translation system is not connected to Geography yet.
            languageButton.textContent = 'EN | English';
        }
    });
});

profileButton?.addEventListener('click', () => {
    profileMenu.hidden = !profileMenu.hidden;
    profileButton.setAttribute('aria-expanded', String(!profileMenu.hidden));
});

document.addEventListener('click', event => {
    if (!event.target.closest('.languageSelector') && languageMenu) {
        languageMenu.hidden = true;
        languageButton?.setAttribute('aria-expanded', 'false');
    }
    if (!event.target.closest('.profileDropdown') && profileMenu) {
        profileMenu.hidden = true;
        profileButton?.setAttribute('aria-expanded', 'false');
    }
});

document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    if (languageMenu) languageMenu.hidden = true;
    if (profileMenu) profileMenu.hidden = true;
    languageButton?.setAttribute('aria-expanded', 'false');
    profileButton?.setAttribute('aria-expanded', 'false');
    header?.querySelectorAll('details.aboutDetails[open]').forEach(detail => detail.open = false);
});

// Follow the landing page's condensed navbar when scrolling.
const updateNavbar = () => navbar?.classList.toggle('isScrolled', window.scrollY > 100);
window.addEventListener('scroll', updateNavbar, {passive:true});
updateNavbar();
