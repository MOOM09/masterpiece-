document.addEventListener('DOMContentLoaded', () => {
    const button = document.getElementById('menu-toggle');
    const sidebar = document.getElementById('sidebar');
    if (!button || !sidebar) return;
    button.addEventListener('click', () => button.setAttribute('aria-expanded', String(sidebar.classList.toggle('open'))));
});
