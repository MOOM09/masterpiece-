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
    get('flightOrigin').addEventListener('input', e => { e.target.value = e.target.value.toUpperCase(); });
    syncReturn();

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
        const detail = node('div', null, 'flightDetails');
        detail.hidden = true;
        button.setAttribute('aria-expanded', 'false');
        button.addEventListener('click', async () => {
            if (!detail.hidden) { detail.hidden = true; button.setAttribute('aria-expanded', 'false'); button.textContent = 'View flight details'; return; }
            button.disabled = true; button.textContent = 'Checking offer…';
            try {
                const fresh = await request(form.dataset.offerUrl + '/' + encodeURIComponent(offer.id));
                detail.replaceChildren(node('strong', 'Updated offer · ' + price(fresh)), ...fresh.slices.map((s, i) => sliceRow(s, i, true)),
                    node('p', 'Changes: ' + condition(fresh.conditions.change_allowed) + ' · Refunds: ' + condition(fresh.conditions.refund_allowed)),
                    node('p', 'Booking and payment are not yet enabled. This is a test offer.'));
                if (fresh.expires_at) detail.append(node('p', 'Offer expires: ' + new Date(fresh.expires_at).toLocaleString()));
                detail.hidden = false; button.setAttribute('aria-expanded', 'true'); button.textContent = 'Hide details';
            } catch (error) { detail.replaceChildren(node('p', error.message)); detail.hidden = false; button.setAttribute('aria-expanded', 'true'); button.textContent = 'Hide details'; }
            finally { button.disabled = false; }
        });
        article.append(button, detail);
        return article;
    }
    function render() {
        const filtered = offers.filter(o => (!airline.value || o.airline === airline.value) && (stops.value !== 'direct' || o.slices.every(s => stopCount(s) === 0)));
        filtered.sort((a,b) => sort.value === 'duration' ? totalDuration(a) - totalDuration(b) : a.total_currency.localeCompare(b.total_currency) || Number(a.total_amount) - Number(b.total_amount));
        get('flightCount').textContent = String(filtered.length);
        cards.replaceChildren(...filtered.map(card));
        if (!filtered.length) cards.append(node('p', 'No matching flight offers. Try changing your search or filters.', 'flightEmpty'));
    }
    [airline, stops, sort].forEach(el => el.addEventListener('change', render));
    form.addEventListener('submit', async e => {
        e.preventDefault();
        if (submit.disabled) return;
        const data = Object.fromEntries(new FormData(form));
        data.origin = data.origin.toUpperCase();
        data.adults = Number(data.adults);
        submit.disabled = true; submit.textContent = 'Searching…'; results.hidden = true; offers = []; cards.replaceChildren();
        feedback('Searching for flight offers. This may take a moment.');
        try {
            offers = await request(form.dataset.searchUrl, { method: 'POST', body: JSON.stringify(data) });
            airline.replaceChildren(new Option('All airlines', ''), ...[...new Set(offers.map(o => o.airline))].sort().map(name => new Option(name, name)));
            stops.value = ''; sort.value = 'price';
            render(); results.hidden = false; feedback('');
        } catch (error) { feedback(error.message); }
        finally { submit.disabled = false; submit.textContent = 'Search flights'; }
    });
})();
