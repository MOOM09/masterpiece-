(() => {
 const toggle = document.getElementById('menu-toggle');
 if (toggle) toggle.addEventListener('click', () => {
  const mobile = window.matchMedia('(max-width:800px)').matches;
  const changed = document.body.classList.toggle(mobile ? 'ad-mobile-open' : 'ad-hidden');
  toggle.setAttribute('aria-expanded', String(mobile ? changed : !changed));
 });
 if (toggle) toggle.setAttribute('aria-expanded', String(!window.matchMedia('(max-width:800px)').matches));
 document.querySelector('[data-auto-period]')?.addEventListener('change', event => event.target.form.requestSubmit());
})();
