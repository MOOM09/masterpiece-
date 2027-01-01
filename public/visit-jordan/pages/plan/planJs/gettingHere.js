'use strict';

(() => {
    const form = document.getElementById('flightSearchForm');
    if (!form) return;
    const messages = JSON.parse(document.getElementById('flightTranslations').textContent);
    const tr = (key, values = {}) => (messages[key] || key).replace(/:([a-z]+)/g, (match, name) => Object.hasOwn(values, name) ? String(values[name]) : match);
    const get = id => document.getElementById(id);
    const status = get('flightStatus');
    const results = get('flightResults');
    const cards = get('flightCards');
    const airline = get('flightAirline');
    const stops = get('flightStops');
    const sort = get('flightSort');
    const minPrice = get('flightMinPrice');
    const maxPrice = get('flightMaxPrice');
    const currency = get('flightCurrency');
    const maxDuration = get('flightMaxDuration');
    const departureTime = get('flightDepartureTime');
    const refund = get('flightRefund');
    let currencies = [];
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
    const world = get('flightWorld');
    const airportOptions = get('flightAirportOptions');
    const airports = Array.from(get('flightOrigins').options);
    function closeAirports() {
        airportOptions.hidden = true;
        world.setAttribute('aria-expanded', 'false');
    }
    function showAirports() {
        const query = world.value.trim().toUpperCase();
        airportOptions.replaceChildren();
        airports.filter(option => option.value.includes(query)).forEach(option => {
            const button = node('button');
            button.type = 'button';
            const code = node('b', option.value); code.dir = 'ltr';
            button.append(code, node('span', option.textContent));
            button.addEventListener('click', () => {
                world.value = option.value;
                closeAirports();
            });
            airportOptions.append(button);
        });
        airportOptions.hidden = !airportOptions.childElementCount;
        world.setAttribute('aria-expanded', String(!airportOptions.hidden));
    }
    world.addEventListener('focus', showAirports);
    world.addEventListener('click', showAirports);
    world.addEventListener('input', () => { world.value = world.value.toUpperCase(); showAirports(); });
    world.addEventListener('keydown', event => {
        if (event.key === 'ArrowDown' && !airportOptions.hidden) {
            event.preventDefault(); airportOptions.querySelector('button')?.focus();
        }
    });
    get('flightWorldField').addEventListener('keydown', event => {
        if (event.key === 'Escape') { world.focus(); closeAirports(); }
    });
    get('flightWorldField').addEventListener('focusout', event => {
        if (!get('flightWorldField').contains(event.relatedTarget)) closeAirports();
    });
    document.addEventListener('pointerdown', event => {
        if (!get('flightWorldField').contains(event.target)) closeAirports();
    });
    form.addEventListener('submit', closeAirports);
    syncReturn();
    const swap = get('flightSwap');
    swap.addEventListener('click', () => {
        const outbound = form.elements.direction.value === 'inbound';
        form.elements.direction.value = outbound ? 'outbound' : 'inbound';
        get('flightWorldLabel').textContent = outbound ? tr('TO') : tr('FROM');
        get('flightJordanLabel').textContent = outbound ? tr('FROM') : tr('TO');
        get('flightRouteFields').replaceChildren(outbound ? get('flightJordanField') : get('flightWorldField'), swap, outbound ? get('flightWorldField') : get('flightJordanField'));
    });

    async function request(url, options = {}) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const headers = { Accept: 'application/json', 'Content-Type': 'application/json', ...options.headers };
        if (csrfToken) headers['X-CSRF-TOKEN'] = csrfToken;
        const response = await fetch(url, { ...options, credentials: 'same-origin', headers });
        if (response.status === 419) throw new Error(tr('Your session has expired. Refresh this page and search again.'));
        const body = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(Object.values(body.errors || {}).flat()[0] || body.message || tr('Unable to load flights. Try again.'));
        return options.fullResponse ? body : body.data;
    }
    const duration = value => {
        const match = /^P(?:(\d+)D)?T?(?:(\d+)H)?(?:(\d+)M)?$/.exec(value || '');
        return match ? Number(match[1] || 0) * 1440 + Number(match[2] || 0) * 60 + Number(match[3] || 0) : null;
    };
    const durationText = value => {
        const n = duration(value);
        return n === null ? tr('Duration unavailable') : tr(':hours h :minutes m', {hours: Math.floor(n / 60), minutes: n % 60});
    };
    const totalDuration = offer => offer.slices.reduce((sum, slice) => sum + (duration(slice.duration) ?? Infinity), 0);
    const dateTime = value => value ? value.replace('T', ' ').slice(0, 16) : '—';
    const stopCount = slice => Math.max(0, slice.segments.length - 1) + slice.segments.reduce((sum, s) => sum + (s.technical_stops || 0), 0);
    const price = offer => offer.total_currency + ' ' + offer.total_amount;
    const condition = value => value === true ? tr('Allowed (fees may apply)') : value === false ? tr('Not allowed') : tr('Not specified');
    function sliceRow(slice, index) {
        const row = node('div', null, 'flightSlice');
        const first = slice.segments[0];
        const last = slice.segments.at(-1);
        const n = stopCount(slice);
        row.append(node('span', index === 0 ? tr('Outbound') : tr('Return'), 'flightSmallLabel'));
        row.append(node('strong', slice.origin + ' → ' + slice.destination));
        row.append(node('span', dateTime(first?.departing_at) + ' → ' + dateTime(last?.arriving_at)));
        row.append(node('span', durationText(slice.duration) + ' · ' + (n ? tr(':count stop(s)', {count: n}) : tr('Nonstop'))));
        if (slice.fare) row.append(node('span', slice.fare, 'flightSmallLabel'));
        return row;
    }
    const locale = document.documentElement.lang || 'en';
    function airportTime(code, value, label) {
        const box = node('div', null, 'fdAirport');
        const time = node('strong', value?.slice(11, 16) || '—'); time.dir = 'ltr';
        const airport = node('b', code || '—'); airport.dir = 'ltr';
        let day = '—';
        if (/^\d{4}-\d{2}-\d{2}/.test(value || '')) {
            const date = new Date(value.slice(0, 10) + 'T00:00:00Z');
            if (!isNaN(date)) day = new Intl.DateTimeFormat(locale, {day:'numeric',month:'short',year:'numeric',timeZone:'UTC'}).format(date);
        }
        box.append(node('small', label), time, airport, node('small', day));
        return box;
    }
    function detailSlice(slice, index) {
        const section = node('section', null, 'fdSection');
        section.append(node('h4', tr(index === 0 ? 'Outbound' : 'Return')));
        const first = slice.segments[0], last = slice.segments.at(-1);
        if (!first || !last) return section;
        const summary = node('div', null, 'fdRoute');
        const middle = node('div', null, 'fdMiddle');
        const n = stopCount(slice);
        middle.append(node('span', durationText(slice.duration)), node('div', '✈', 'fdLine'), node('small', n ? tr(':count stop(s)', {count:n}) : tr('Nonstop')));
        summary.append(airportTime(slice.origin, first.departing_at, tr('Departure')), middle, airportTime(slice.destination, last.arriving_at, tr('Arrival')));
        section.append(summary);
        if (slice.fare) section.append(node('p', slice.fare, 'flightSmallLabel'));
        section.append(node('h4', tr('Flight itinerary')));
        slice.segments.forEach((segment, i) => {
            if (i) {
                const previous = slice.segments[i-1];
                const gap = previous.destination === segment.origin ? (Date.parse(segment.departing_at?.slice(0,19)+'Z') - Date.parse(previous.arriving_at?.slice(0,19)+'Z')) / 60000 : NaN;
                const wait = Number.isFinite(gap) && gap >= 0 ? tr(':hours h :minutes m', {hours:Math.floor(gap/60),minutes:Math.floor(gap%60)}) : tr('Duration unavailable');
                section.append(node('p', tr('Connection at :airport', {airport:segment.origin}) + ' · ' + wait, 'fdWait'));
            }
            const leg = node('div', null, 'fdLeg');
            leg.append(node('strong', [segment.carrier, segment.flight_number].filter(Boolean).join(' · ')));
            const route = node('div', null, 'fdRoute');
            route.append(airportTime(segment.origin, segment.departing_at, tr('Departure')), node('small', durationText(segment.duration), 'fdMiddle'), airportTime(segment.destination, segment.arriving_at, tr('Arrival')));
            leg.append(route);
            const bags = node('div', null, 'fdBags');
            bags.append(node('small', tr('Baggage (first passenger):')));
            for (const bag of segment.baggage || []) {
                const type = {checked:'Checked baggage',carry_on:'Carry-on baggage'}[bag.type] || 'Other baggage';
                bags.append(node('span', tr(type) + ': ' + bag.quantity));
            }
            if (!segment.baggage?.length) bags.append(node('span', tr('Not specified')));
            leg.append(bags); section.append(leg);
        });
        return section;
    }
    function detailHeader(offer) {
        const header = node('div', null, 'fdHeader');
        const name = node('div', null, 'flightCarrier');
        if (typeof offer.logo === 'string' && offer.logo.startsWith('https://assets.duffel.com/')) {
            const logo = node('img'); logo.src = offer.logo; logo.alt = ''; name.append(logo);
        }
        name.append(node('strong', offer.airline));
        const cost = node('div', null, 'flightCost');
        const amount = node('strong', price(offer)); amount.dir = 'ltr';
        cost.append(amount, node('small', tr('Total for :count adult(s)', {count:offer.passenger_count})));
        header.append(name, cost); return header;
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
        cost.append(node('strong', price(offer)), node('span', tr('Total for :count adult(s)', {count: offer.passenger_count})));
        header.append(name, cost);
        article.append(header, ...offer.slices.map((s, i) => sliceRow(s, i)));
        const button = node('button', tr('View flight details'), 'darkButton');
        button.type = 'button';
        button.setAttribute('aria-haspopup', 'dialog');
        button.addEventListener('click', () => {
            if (offer.source === 'local') openLocalOffer(offer);
            else openOffer(offer);
        });
        article.append(button);
        return article;
    }
    const dialog = get('flightDialog');
    const dialogDetails = get('flightDialogDetails');
    const dialogStatus = get('flightDialogStatus');
    const checkout = get('flightCheckoutForm');
    const localCheckout = get('flightLocalCheckoutForm');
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
        if (localCheckout) localCheckout.hidden = true;
        if (checkout) { checkout.hidden = true; get('flightPay').disabled = false; }
        if (loginNotice) loginNotice.hidden = true;
        document.body.classList.remove('flightModalOpen');
    });
    function passengerFields(count) {
        const fields = get('flightPassengers');
        fields.replaceChildren();
        for (let i = 0; i < count; i++) {
            const fieldset = node('fieldset', null, 'flightPassenger');
            fieldset.append(node('legend', tr('Adult :count', {count: i + 1})));
            for (const [key, label] of [['given_name',tr('First name')],['family_name',tr('Last name')]]) {
                const wrapper = node('label', label);
                const input = node('input');
                input.name = 'passenger_' + i + '_' + key;
                input.required = true; input.maxLength = 100;
                wrapper.append(input); fieldset.append(wrapper);
            }
            fields.append(fieldset);
        }
    }
    function openLocalOffer(offer) {
        ++revision;
        selected = null;
        if (checkout) checkout.hidden = true;
        if (localCheckout) localCheckout.hidden = true;
        if (loginNotice) loginNotice.hidden = true;
        modalFeedback('');
        dialogDetails.replaceChildren(detailHeader(offer), ...offer.slices.map(detailSlice));
        if (localCheckout) {
            localCheckout.reset();
            localCheckout.action = offer.booking_url;
            localCheckout.elements.checkout_key.value = crypto.randomUUID();
            localCheckout.elements.price.value = offer.price_per_person;
            localCheckout.elements.party_size.value = offer.passenger_count;
            localCheckout.hidden = false;
        }
        if (loginNotice) loginNotice.hidden = false;
        if (!dialog.open) dialog.showModal();
        document.body.classList.add('flightModalOpen');
    }
    async function openOffer(offer) {
        if (localCheckout) localCheckout.hidden = true;
        const version = ++revision;
        selected = null;
        if (checkout) checkout.hidden = true;
        if (loginNotice) loginNotice.hidden = true;
        dialogDetails.replaceChildren(node('p', tr('Checking latest offer…')));
        modalFeedback('');
        if (!dialog.open) dialog.showModal();
        document.body.classList.add('flightModalOpen');
        try {
            const fresh = await request(form.dataset.offerUrl + '/' + encodeURIComponent(offer.id));
            if (version !== revision || !dialog.open) return;
            dialogDetails.replaceChildren(detailHeader(fresh), ...fresh.slices.map(detailSlice),
                node('h4', tr('Ticket conditions')), node('p', tr('Changes:') + ' ' + condition(fresh.conditions.change_allowed)), node('p', tr('Refunds:') + ' ' + condition(fresh.conditions.refund_allowed)));
            if (fresh.expires_at) dialogDetails.append(node('p',tr('Offer expires:') + ' ' + new Date(fresh.expires_at).toLocaleString(locale),'flightSmallLabel'));
            if (fresh.expires_at && Date.parse(fresh.expires_at) <= Date.now()) { modalFeedback(tr('This offer expired. Search again.')); return; }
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
        pay.disabled = true; modalFeedback(tr('Opening secure Stripe test checkout…'));
        try {
            const data = await request(form.dataset.checkoutUrl, {method:'POST',body:JSON.stringify({
                offer_id:offer.id, amount:offer.total_amount, currency:offer.total_currency, passengers, checkout_key:checkoutKey
            })});
            if (version === revision && dialog.open) window.location.assign(data.checkout_url);
        } catch (error) { if (version === revision) modalFeedback(error.message); }
        finally { if (version === revision) pay.disabled = false; }
    });
    function departureHour(offer) {
        const value = offer.slices[0]?.segments[0]?.departing_at || '';
        const match = /T(\d{2}):/.exec(value);
        return match ? Number(match[1]) : null;
    }
    function matchesDeparture(offer, period) {
        if (!period) return true;
        const hour = departureHour(offer);
        const ranges = {early:[0,6],morning:[6,12],afternoon:[12,18],evening:[18,24]};
        const range = ranges[period];
        return hour !== null && range && hour >= range[0] && hour < range[1];
    }
    function priceCurrency() {
        return currencies.length === 1 ? currencies[0] : currency.value;
    }
    function updatePriceControls() {
        const code = priceCurrency();
        minPrice.disabled = maxPrice.disabled = !code;
        get('flightPriceCurrency').textContent = code ? '(' + code + ')' : '';
        get('flightBudgetHint').textContent = code
            ? tr('Total fare for all travelers.')
            : currencies.length > 1 ? tr('Select one currency to filter by price.') : tr('No prices available.');
    }
    function resetFilters() {
        airline.value = stops.value = maxDuration.value = departureTime.value = refund.value = '';
        currency.value = '';
        minPrice.value = maxPrice.value = '';
        sort.value = 'price';
        updatePriceControls();
        currentPage = 1;
    }
    function matchesFilters(offer, filters) {
        if (filters.airline && offer.airline !== filters.airline) return false;
        if (filters.currency && offer.total_currency !== filters.currency) return false;
        if (filters.stops !== '' && !offer.slices.every(s => stopCount(s) <= Number(filters.stops))) return false;
        if (filters.maxDuration && totalDuration(offer) > Number(filters.maxDuration) * 60) return false;
        if (!matchesDeparture(offer, filters.departure)) return false;
        if (filters.refund && offer.conditions.refund_allowed !== (filters.refund === 'yes')) return false;
        const amount = Number(offer.total_amount);
        if (filters.min !== '' && amount < Number(filters.min)) return false;
        if (filters.max !== '' && amount > Number(filters.max)) return false;
        return true;
    }
    function compareOffers(a, b, order) {
        if (order === 'duration') return totalDuration(a) - totalDuration(b);
        if (order === 'departure' || order === 'departure_desc') {
            const first = a.slices[0]?.segments[0]?.departing_at || '';
            const second = b.slices[0]?.segments[0]?.departing_at || '';
            return (order === 'departure_desc' ? -1 : 1) * first.localeCompare(second);
        }
        return a.total_currency.localeCompare(b.total_currency)
            || (order === 'price_desc' ? -1 : 1) * (Number(a.total_amount) - Number(b.total_amount));
    }
    function render() {
        const code = priceCurrency();
        const filters = {airline:airline.value, currency:currency.value, stops:stops.value,
            maxDuration:maxDuration.value, departure:departureTime.value, refund:refund.value,
            min:code ? minPrice.value : '', max:code ? maxPrice.value : ''};
        const invalidBudget = (filters.min !== '' && Number(filters.min) < 0) || (filters.max !== '' && Number(filters.max) < 0)
            || (filters.min !== '' && filters.max !== '' && Number(filters.min) > Number(filters.max));
        minPrice.setAttribute('aria-invalid', String(invalidBudget));
        maxPrice.setAttribute('aria-invalid', String(invalidBudget));
        const filtered = invalidBudget ? [] : offers.filter(o => matchesFilters(o, filters));
        filtered.sort((a,b) => compareOffers(a,b,sort.value));
        get('flightCount').textContent = String(filtered.length);
        get('flightTotalCount').textContent = String(offers.length);
        const totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
        currentPage = Math.max(1, Math.min(currentPage, totalPages));
        const start = (currentPage - 1) * pageSize;
        const end = Math.min(start + pageSize, filtered.length);
        cards.replaceChildren(...filtered.slice(start, end).map(card));
        if (!filtered.length) {
            const empty = node('div', null, 'flightEmpty');
            empty.append(node('p', invalidBudget ? tr('Enter a valid price range: minimum must not exceed maximum.') : tr('No matching flight offers. Try adjusting your filters.')));
            const reset = node('button',tr('Reset filters'),'flightResetFilters');
            reset.type = 'button'; reset.addEventListener('click', () => {resetFilters(); if (!results.hidden) render();});
            if (offers.length) empty.append(reset);
            cards.append(empty);
        }
        pagination.hidden = filtered.length === 0;
        pageSummary.textContent = filtered.length ? tr('Showing :start–:end of :total offers', {start: start + 1, end, total: filtered.length}) : '';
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
            addButton(tr('‹ Previous'), currentPage - 1, currentPage === 1);
            for (let p = 1; p <= totalPages; p++) {
                if (p === 1 || p === totalPages || Math.abs(p-currentPage) <= 2) {
                    addButton(String(p), p, false, p === currentPage);
                } else if (p === currentPage-3 || p === currentPage+3) {
                    const ellipsis = node('span', '…', 'flightPageEllipsis');
                    ellipsis.setAttribute('aria-hidden','true');
                    pageButtons.append(ellipsis);
                }
            }
            addButton(tr('Next ›'), currentPage + 1, currentPage === totalPages);
        }
    }
    function filtersChanged() { currentPage = 1; if (!results.hidden) render(); }
    [airline, stops, sort, maxDuration, departureTime, refund].forEach(el => el.addEventListener('change', filtersChanged));
    [minPrice, maxPrice].forEach(el => el.addEventListener('input', filtersChanged));
    currency.addEventListener('change', () => {
        minPrice.value = maxPrice.value = '';
        updatePriceControls(); filtersChanged();
    });
    updatePriceControls();
    get('flightResetFilters').addEventListener('click', () => {resetFilters(); if (!results.hidden) render();});
    form.addEventListener('submit', async e => {
        e.preventDefault();
        if (submit.disabled) return;
        const data = Object.fromEntries(new FormData(form));
        const outbound = data.direction === 'outbound';
        data.origin = (outbound ? data.jordan : data.world).toUpperCase();
        data.destination = (outbound ? data.world : data.jordan).toUpperCase();
        delete data.world; delete data.jordan;
        data.adults = Number(data.adults);
        const selectedAirline = airline.value;
        const selectedCurrency = currency.value;
        const selectedPriceCurrency = priceCurrency();
        submit.disabled = true; submit.textContent = tr('Searching…'); results.hidden = true; offers = []; cards.replaceChildren();
        feedback(tr('Searching for flight offers. This may take a moment.'));
        try {
            const response = await request(form.dataset.searchUrl, { method: 'POST', body: JSON.stringify({...data, include_local: true}), fullResponse: true });
            offers = response.data;
            airline.replaceChildren(new Option(tr('All airlines'), ''), ...[...new Set(offers.map(o => o.airline))].sort().map(name => new Option(name, name)));
            currencies = [...new Set(offers.map(o => o.total_currency))].sort();
            currency.replaceChildren(new Option(tr('All currencies'), ''), ...currencies.map(code => new Option(code,code)));
            get('flightCurrencyField').hidden = currencies.length < 2;
            if (!Array.from(airline.options).some(option => option.value === selectedAirline)) airline.value = '';
            else airline.value = selectedAirline;
            if (currencies.includes(selectedCurrency)) currency.value = selectedCurrency;
            if (selectedPriceCurrency && selectedPriceCurrency !== priceCurrency()) minPrice.value = maxPrice.value = '';
            updatePriceControls();
            currentPage = 1;
            render(); results.hidden = false; feedback(response.provider_unavailable ? tr('Some flight providers are temporarily unavailable.') : '');
        } catch (error) { feedback(error.message); }
        finally { submit.disabled = false; submit.textContent = tr('Search flights'); }
    });
})();
