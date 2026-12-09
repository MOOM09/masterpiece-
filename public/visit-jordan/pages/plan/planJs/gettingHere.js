'use strict';

(() => {
    const form = document.getElementById('flightSearchForm');
    if (!form) return;
    const get = id => document.getElementById(id);
    const status = get('flightStatus');
    const results = get('flightResults');
    const cards = get('flightCards');
    const airline = get('flightAirline');
    const stops = get('flightStops');
    const sort = get('flightSort');
    const submit = get('flightSubmit');
    let offers = [];
    const pageSize = 5;
    let currentPage = 1;
    const pagination = get('flightPagination');
    const pageButtons = get('flightPageButtons');
    const pageSummary = get('flightPageSummary');

    function node(tag, text, className) {
        const el = document.createElement(tag);
        if (text !== undefined && text !== null) el.textContent = text;
        if (className) el.className = className;
        return el;
    }
    function feedback(message) {
        status.textContent = message;
        status.hidden = !message;
    }
    function syncReturn() {
        const round = form.elements.trip_type.value === 'round_trip';
        const input = get('flightReturn');
        get('flightReturnField').hidden = !round;
        input.disabled = !round;
        input.required = round;
        input.min = get('flightDeparture').value || get('flightDeparture').min;
    }
    form.querySelectorAll('[name="trip_type"]').forEach(el => el.addEventListener('change', syncReturn));
    get('flightDeparture').addEventListener('change', syncReturn);
    get('flightWorld').addEventListener('input', e => { e.target.value = e.target.value.toUpperCase(); });
    syncReturn();
    const swap = get('flightSwap');
    swap.addEventListener('click', () => {
        const outbound = form.elements.direction.value === 'inbound';
        form.elements.direction.value = outbound ? 'outbound' : 'inbound';
        get('flightWorldLabel').textContent = outbound ? 'TO' : 'FROM';
        get('flightJordanLabel').textContent = outbound ? 'FROM' : 'TO';
        get('flightRouteFields').replaceChildren(outbound ? get('flightJordanField') : get('flightWorldField'), swap, outbound ? get('flightWorldField') : get('flightJordanField'));
    });

    async function request(url, options = {}) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const headers = { Accept: 'application/json', 'Content-Type': 'application/json', ...options.headers };
        if (csrfToken) headers['X-CSRF-TOKEN'] = csrfToken;
        const response = await fetch(url, { ...options, credentials: 'same-origin', headers });
        if (response.status === 419) throw new Error('Your session has expired. Refresh this page and search again.');
        const body = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(Object.values(body.errors || {}).flat()[0] || body.message || 'Unable to load flights. Try again.');
        return body.data;
    }
    const duration = value => {
        const match = /^P(?:(\d+)D)?T?(?:(\d+)H)?(?:(\d+)M)?$/.exec(value || '');
        return match ? Number(match[1] || 0) * 1440 + Number(match[2] || 0) * 60 + Number(match[3] || 0) : null;
    };
    const durationText = value => {
        const n = duration(value);
        return n === null ? 'Duration unavailable' : Math.floor(n / 60) + 'h ' + n % 60 + 'm';
    };
    const totalDuration = offer => offer.slices.reduce((sum, slice) => sum + (duration(slice.duration) ?? Infinity), 0);
    const dateTime = value => value ? value.replace('T', ' ').slice(0, 16) : '—';
    const stopCount = slice => Math.max(0, slice.segments.length - 1) + slice.segments.reduce((sum, s) => sum + (s.technical_stops || 0), 0);
    const price = offer => offer.total_currency + ' ' + offer.total_amount;
    const condition = value => value === true ? 'Allowed (fees may apply)' : value === false ? 'Not allowed' : 'Not specified';
    function sliceRow(slice, index, detailed = false) {
        const row = node('div', null, 'flightSlice');
        const first = slice.segments[0];
        const last = slice.segments.at(-1);
        const n = stopCount(slice);
        row.append(node('span', index === 0 ? 'Outbound' : 'Return', 'flightSmallLabel'));
        row.append(node('strong', slice.origin + ' → ' + slice.destination));
        row.append(node('span', dateTime(first?.departing_at) + ' → ' + dateTime(last?.arriving_at)));
        row.append(node('span', durationText(slice.duration) + ' · ' + (n ? n + ' stop' + (n > 1 ? 's' : '') : 'Nonstop')));
        if (slice.fare) row.append(node('span', slice.fare, 'flightSmallLabel'));
        if (detailed) {
            for (const segment of slice.segments) {
                const detail = node('div', null, 'flightSegment');
                detail.append(node('strong', (segment.carrier || '') + ' ' + (segment.flight_number || '')));
                detail.append(node('span', segment.origin + ' → ' + segment.destination + ' · ' + dateTime(segment.departing_at) + ' → ' + dateTime(segment.arriving_at)));
                if (segment.baggage?.length) detail.append(node('span', 'Baggage (first passenger): ' + segment.baggage.map(b => b.quantity + ' ' + b.type.replaceAll('_', ' ')).join(', ')));
                row.append(detail);
            }
        }
        return row;
    }
    function card(offer) {
        const article = node('article', null, 'flightOffer');
        const header = node('div', null, 'flightOfferHeader');
        const name = node('div', null, 'flightCarrier');
        if (typeof offer.logo === 'string' && offer.logo.startsWith('https://assets.duffel.com/')) {
            const logo = node('img'); logo.src = offer.logo; logo.alt = ''; logo.loading = 'lazy'; name.append(logo);
        }
        name.append(node('strong', offer.airline));
        const cost = node('div', null, 'flightCost');
        cost.append(node('strong', price(offer)), node('span', 'Total for ' + offer.passenger_count + ' adult(s)'));
        header.append(name, cost);
        article.append(header, ...offer.slices.map((s, i) => sliceRow(s, i)));
        const button = node('button', 'View flight details', 'darkButton');
        button.type = 'button';
        button.setAttribute('aria-haspopup', 'dialog');
        button.addEventListener('click', () => openOffer(offer));
        article.append(button);
        return article;
    }
    const dialog = get('flightDialog');
    const dialogDetails = get('flightDialogDetails');
    const dialogStatus = get('flightDialogStatus');
    const checkout = get('flightCheckoutForm');
    const loginNotice = get('flightLoginNotice');
    let selected = null;
    let revision = 0;
    let checkoutKey = '';
    function modalFeedback(message) {
        dialogStatus.textContent = message;
        dialogStatus.hidden = !message;
    }
    get('flightClose').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
    dialog.addEventListener('close', () => {
        revision++; selected = null;
        if (checkout) { checkout.hidden = true; get('flightPay').disabled = false; }
        if (loginNotice) loginNotice.hidden = true;
        document.body.classList.remove('flightModalOpen');
    });
    function passengerFields(count) {
        const fields = get('flightPassengers');
        fields.replaceChildren();
        for (let i = 0; i < count; i++) {
            const fieldset = node('fieldset', null, 'flightPassenger');
            fieldset.append(node('legend', 'Adult ' + (i + 1)));
            for (const [key, label] of [['given_name','First name'],['family_name','Last name']]) {
                const wrapper = node('label', label);
                const input = node('input');
                input.name = 'passenger_' + i + '_' + key;
                input.required = true; input.maxLength = 100;
                wrapper.append(input); fieldset.append(wrapper);
            }
            fields.append(fieldset);
        }
    }
    async function openOffer(offer) {
        const version = ++revision;
        selected = null;
        if (checkout) checkout.hidden = true;
        if (loginNotice) loginNotice.hidden = true;
        dialogDetails.replaceChildren(node('p', 'Checking latest offer…'));
        modalFeedback('');
        if (!dialog.open) dialog.showModal();
        document.body.classList.add('flightModalOpen');
        try {
            const fresh = await request(form.dataset.offerUrl + '/' + encodeURIComponent(offer.id));
            if (version !== revision || !dialog.open) return;
            dialogDetails.replaceChildren(node('h3', fresh.airline + ' · ' + price(fresh)), ...fresh.slices.map((s,i) => sliceRow(s,i,true)),
                node('p', 'Changes: ' + condition(fresh.conditions.change_allowed) + ' · Refunds: ' + condition(fresh.conditions.refund_allowed)));
            if (fresh.expires_at) dialogDetails.append(node('p','Offer expires: ' + new Date(fresh.expires_at).toLocaleString(),'flightSmallLabel'));
            if (fresh.expires_at && Date.parse(fresh.expires_at) <= Date.now()) { modalFeedback('This offer expired. Search again.'); return; }
            selected = fresh;
            checkoutKey = crypto.randomUUID();
            if (checkout) { passengerFields(fresh.passenger_count); checkout.hidden = false; get('flightPay').disabled = false; }
            if (loginNotice) loginNotice.hidden = false;
        } catch (error) {
            if (version !== revision) return;
            dialogDetails.replaceChildren(); modalFeedback(error.message);
        }
    }
    checkout?.addEventListener('submit', async e => {
        e.preventDefault();
        const pay = get('flightPay');
        if (!selected || pay.disabled) return;
        const offer = selected;
        const version = revision;
        const passengers = Array.from({length: offer.passenger_count}, (_,i) => ({
            given_name: checkout.elements['passenger_' + i + '_given_name'].value.trim(),
            family_name: checkout.elements['passenger_' + i + '_family_name'].value.trim(),
        }));
        pay.disabled = true; modalFeedback('Opening secure Stripe test checkout…');
        try {
            const data = await request(form.dataset.checkoutUrl, {method:'POST',body:JSON.stringify({
                offer_id:offer.id, amount:offer.total_amount, currency:offer.total_currency, passengers, checkout_key:checkoutKey
            })});
            if (version === revision && dialog.open) window.location.assign(data.checkout_url);
        } catch (error) { if (version === revision) modalFeedback(error.message); }
        finally { if (version === revision) pay.disabled = false; }
    });
    function render() {
        const filtered = offers.filter(o => (!airline.value || o.airline === airline.value) && (stops.value !== 'direct' || o.slices.every(s => stopCount(s) === 0)));
        filtered.sort((a,b) => sort.value === 'duration' ? totalDuration(a) - totalDuration(b) : a.total_currency.localeCompare(b.total_currency) || Number(a.total_amount) - Number(b.total_amount));
        get('flightCount').textContent = String(filtered.length);
        const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
        currentPage = Math.max(1, Math.min(currentPage, totalPages));
        const start = (currentPage - 1) * pageSize;
        const end = Math.min(start + pageSize, filtered.length);
        cards.replaceChildren(...filtered.slice(start, end).map(card));
        if (!filtered.length) cards.append(node('p', 'No matching flight offers. Try changing your search or filters.', 'flightEmpty'));
        pagination.hidden = filtered.length === 0;
        pageSummary.textContent = filtered.length ? 'Showing ' + (start + 1) + '–' + end + ' of ' + filtered.length + ' offers' : '';
        pageButtons.replaceChildren();
        if (totalPages > 1) {
            const addButton = (label, page, disabled = false, active = false) => {
                const button = node('button', label, 'flightPageButton');
                button.type = 'button';
                button.disabled = disabled;
                if (active) button.setAttribute('aria-current', 'page');
                button.addEventListener('click', () => {
                    currentPage = page;
                    render();
                    const activeButton = pageButtons.querySelector('[aria-current="page"]');
                    activeButton?.focus({preventScroll:true});
                    results.scrollIntoView({block:'start'});
                });
                pageButtons.append(button);
            };
            addButton('‹ Previous', currentPage - 1, currentPage === 1);
            for (let p = 1; p <= totalPages; p++) {
                if (p === 1 || p === totalPages || Math.abs(p-currentPage) <= 2) {
                    addButton(String(p), p, false, p === currentPage);
                } else if (p === currentPage-3 || p === currentPage+3) {
                    const ellipsis = node('span', '…', 'flightPageEllipsis');
                    ellipsis.setAttribute('aria-hidden','true');
                    pageButtons.append(ellipsis);
                }
            }
            addButton('Next ›', currentPage + 1, currentPage === totalPages);
        }
    }
    [airline, stops, sort].forEach(el => el.addEventListener('change', () => {
        currentPage = 1;
        render();
    }));
    form.addEventListener('submit', async e => {
        e.preventDefault();
        if (submit.disabled) return;
        const data = Object.fromEntries(new FormData(form));
        const outbound = data.direction === 'outbound';
        data.origin = (outbound ? data.jordan : data.world).toUpperCase();
        data.destination = (outbound ? data.world : data.jordan).toUpperCase();
        delete data.world; delete data.jordan;
        data.adults = Number(data.adults);
        submit.disabled = true; submit.textContent = 'Searching…'; results.hidden = true; offers = []; cards.replaceChildren();
        feedback('Searching for flight offers. This may take a moment.');
        try {
            offers = await request(form.dataset.searchUrl, { method: 'POST', body: JSON.stringify(data) });
            airline.replaceChildren(new Option('All airlines', ''), ...[...new Set(offers.map(o => o.airline))].sort().map(name => new Option(name, name)));
            stops.value = ''; sort.value = 'price'; currentPage = 1;
            render(); results.hidden = false; feedback('');
        } catch (error) { feedback(error.message); }
        finally { submit.disabled = false; submit.textContent = 'Search flights'; }
    });
})();
