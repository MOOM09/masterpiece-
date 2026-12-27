(() => {
    'use strict';
    const header = document.querySelector('.siteHeader');
    const cover = document.querySelector('[data-vj-cover], .heroSection, .aboutHero, .geoHero, .historyHero, .cultureHero, .kitchenHero, .cityHero, .jeHero, .jeDetailHero, .gaHero, .flightHero');
    if (header) {
        const workspace = document.body.classList.contains('vj-chat-body');
        if (!cover) {
            header.classList.add('vj-no-cover');
            // Keep forms without a cover clear of the fixed navigation.
            const main = document.querySelector('main');
            if (!workspace && main && Number.parseFloat(getComputedStyle(main).paddingTop) < header.offsetHeight) {
                main.style.paddingTop = (header.offsetHeight + 24) + 'px';
            }
        }
        const update = () => {
            header.classList.toggle('vj-top-passed', !workspace && window.scrollY >= 42);
            header.classList.toggle('vj-scrolled', !!cover && cover.getBoundingClientRect().bottom <= header.offsetHeight);
        };
        let pending = false;
        window.addEventListener('scroll', () => {
            if (!pending) {
                pending = true;
                requestAnimationFrame(() => { update(); pending = false; });
            }
        }, {passive:true});
        window.addEventListener('resize', update);
        update();

        const details = [...header.querySelectorAll('details.aboutDetails')];
        details.forEach(detail => {
            const heading = detail.querySelector('.aboutMegaFeature h2');
            const photo = detail.querySelector('.aboutMegaPhoto img');
            const links = [...detail.querySelectorAll('[data-preview]')];
            const preview = link => {
                if (!link || !heading || !photo) return;
                heading.textContent = link.textContent.trim();
                if (photo.getAttribute('src') !== link.dataset.preview) photo.src = link.dataset.preview;
                photo.hidden = false;
            };
            links.forEach(link => {
                link.addEventListener('pointerenter', () => preview(link));
                link.addEventListener('focus', () => preview(link));
                if (new URL(link.href).pathname === location.pathname) link.setAttribute('aria-current', 'page');
            });
            detail.addEventListener('toggle', () => {
                if (detail.open) preview(links.find(link => link.getAttribute('aria-current') === 'page') || links[0]);
            });
        });
    }

    const launcher = document.querySelector('[data-petra-messages]');
    if (launcher) {
        const copy = launcher.querySelector('[data-petra-copy]');
        const messages = JSON.parse(launcher.dataset.petraMessages || '[]');
        let index = 0;
        let quiet = false;
        try { quiet = sessionStorage.getItem('vj-petra-quiet') === '1'; } catch {}
        launcher.classList.toggle('is-quiet',quiet);
        launcher.querySelector('.vj-petra-dismiss').addEventListener('click', () => {
            launcher.classList.add('is-quiet');
            try { sessionStorage.setItem('vj-petra-quiet', '1'); } catch {}
        });
        if (!quiet && messages.length > 1 && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
            const timer = setInterval(() => {
                if (launcher.classList.contains('is-quiet')) { clearInterval(timer); return; }
                if (!document.hidden && !launcher.matches(':hover') && !launcher.contains(document.activeElement)) {
                    index = (index + 1) % messages.length;
                    copy.textContent = messages[index];
                }
            }, 9000);
        }
    }
})();
