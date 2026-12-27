(() => {
  'use strict';
  const header = document.querySelector('.siteHeader');
  const nav = header?.querySelector('.navLinks');
  const menu = header?.querySelector('.menuToggleBtn');
  const langButton = header?.querySelector('.languageBtn');
  const langMenu = header?.querySelector('.languageMenu');
  // Capture shared controls before legacy page-specific listeners.
  function mobile(open) {
    nav?.classList.toggle('isOpen', open);
    header?.classList.toggle('vj-mobile-open', open);
    menu?.setAttribute('aria-expanded', String(open));
  }
  function language(open) {
    if (!langMenu) return;
    langMenu.hidden = !open;
    langMenu.style.display = open ? 'block' : 'none';
    langButton?.setAttribute('aria-expanded', String(open));
  }
  language(false);
  document.addEventListener('click', event => {
    const t = event.target;
    if (!(t instanceof Element)) return;
    if (t.closest('.menuToggleBtn')) {
      event.preventDefault(); event.stopImmediatePropagation();
      mobile(!nav?.classList.contains('isOpen')); return;
    }
    if (t.closest('.languageBtn')) {
      event.preventDefault(); event.stopImmediatePropagation();
      language(langMenu?.style.display !== 'block'); return;
    }
    if (t.closest('.languageMenu button')) {
      event.preventDefault(); event.stopImmediatePropagation();
      const button = t.closest('button');
      if (button.textContent.trim() !== 'English') alert('Translations will be connected in the localization phase.');
      language(false); return;
    }
    if (!t.closest('.languageSelector')) language(false);
    if (!t.closest('.aboutDetails')) header?.querySelectorAll('details.aboutDetails[open]').forEach(d => d.open = false);
    if (!t.closest('.siteHeader')) mobile(false);
  }, true);
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
      language(false); mobile(false);
      header?.querySelectorAll('details.aboutDetails[open]').forEach(d => d.open = false);
    }
  });
  header?.querySelectorAll('details.aboutDetails').forEach(detail => {
    detail.addEventListener('toggle', () => {
      if (detail.open) header.querySelectorAll('details.aboutDetails[open]').forEach(other => { if(other !== detail) other.open = false; });
      header.classList.toggle('menuIsOpen', !!header.querySelector('details.aboutDetails[open]'));
    });
  });
  const slides = [...document.querySelectorAll('.heroSlider .heroSlide')];
  if (slides.length > 1) {
    let current = Math.max(0, slides.findIndex(s => s.classList.contains('activeSlide')));
    const tabs = [...document.querySelectorAll('[data-hero-slide]')];
    const show = n => {
      current = (n + slides.length) % slides.length;
      slides.forEach((s,i) => { s.classList.toggle('activeSlide', i === current); s.setAttribute('aria-hidden', String(i !== current)); s.inert = i !== current; });
      tabs.forEach((tab,i) => tab.setAttribute('aria-current', String(i === current)));
    };
    document.querySelector('.prevSlideBtn')?.addEventListener('click', () => show(current - 1));
    document.querySelector('.nextSlideBtn')?.addEventListener('click', () => show(current + 1));
    tabs.forEach((tab,i) => tab.addEventListener('click', () => show(i)));
    show(current);
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) setInterval(() => { if(!document.hidden && !document.querySelector('.heroSection:hover') && !document.querySelector('.heroSection:focus-within')) show(current + 1); }, 6500);
  }
})();
document.querySelectorAll('[data-restaurant-reservation]').forEach(form => {
    const price = Number(form.elements.price.value);
    const total = form.querySelector('[data-restaurant-total]');
    const update = () => {
        const guests = Number(form.elements.party_size.value);
        if (total && Number.isFinite(guests)) total.textContent = 'JOD ' + (price * guests).toFixed(2);
    };
    form.elements.party_size.addEventListener('input', update);
    update();
});
