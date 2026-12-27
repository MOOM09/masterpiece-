document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-partner-filters] select, [data-partner-filters] input[type=date]').forEach(select => {
        select.addEventListener('change', () => select.form.requestSubmit());
    });
    const calendar = document.getElementById('partner-calendar-filter');
    calendar?.querySelectorAll('select').forEach(el => el.addEventListener('change', () => {
        calendar.elements.month.value = document.getElementById('calendar-year').value + '-' + document.getElementById('calendar-month').value;
        calendar.requestSubmit();
    }));
    document.querySelectorAll('[data-calendar-day]').forEach(el => el.addEventListener('click', () => document.getElementById('calendar-day-' + el.dataset.calendarDay)?.showModal()));
    document.addEventListener('click', e => document.querySelectorAll('.partner-notification-menu[open], .partner-account-menu[open]').forEach(el => { if (!el.contains(e.target)) el.open = false; }));
    const button = document.querySelector('[data-partner-toggle]');
    const overlay = document.querySelector('[data-partner-close]');
    const menu = document.getElementById('partner-menu');
    if (!button || !menu || !overlay) return;
    const mobile = window.matchMedia('(max-width: 780px)');
    const body = document.body;
    const sync = () => {
        const open = mobile.matches ? body.classList.contains('partner-menu-open') : !body.classList.contains('partner-menu-collapsed');
        button.setAttribute('aria-expanded', String(open));
        overlay.hidden = !mobile.matches || !open;
        menu.inert = !open;
    };
    menu.querySelectorAll('nav a').forEach(link => {
        const label = link.querySelector('.partner-nav-text')?.textContent.trim();
        if (label) { link.setAttribute('aria-label', label); link.title = label; }
    });
    const close = () => { body.classList.remove('partner-menu-open'); sync(); button.focus(); };
    button.addEventListener('click', () => {
        body.classList.toggle(mobile.matches ? 'partner-menu-open' : 'partner-menu-collapsed');
        sync();
        if (mobile.matches && body.classList.contains('partner-menu-open')) menu.querySelector('a')?.focus();
    });
    overlay.addEventListener('click', close);
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && body.classList.contains('partner-menu-open')) close();
    });
    mobile.addEventListener('change', () => { body.classList.remove('partner-menu-open'); sync(); });
    sync();
});

document.addEventListener('click', event => {
    const trigger = event.target.closest('[data-flight-dialog]');
    if (trigger) document.getElementById(trigger.dataset.flightDialog)?.showModal();
});
