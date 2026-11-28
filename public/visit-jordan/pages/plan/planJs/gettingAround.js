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

