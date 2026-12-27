(() => {
    const filter = document.getElementById('hotelRateFilter');
    const checkout = document.getElementById('hotelCheckout');
    if (!filter || !checkout) return;

    const price = document.getElementById('hotelRateMax');
    const currency = document.getElementById('hotelRateCurrency');
    const reset = document.getElementById('hotelRateReset');
    const count = document.getElementById('hotelRateCount');
    const empty = document.getElementById('hotelRateEmpty');
    const submit = checkout.querySelector('button[type="submit"]');
    const options = Array.from(checkout.querySelectorAll('.vj-hotel-rate-option')).map(card => ({
        card,
        radio: card.querySelector('input[name="rate"]'),
        amount: Number(card.dataset.rateAmount),
        currency: card.dataset.rateCurrency
    }));

    const refresh = () => {
        const selectedCurrency = currency?.value || '';
        price.disabled = Boolean(currency && !selectedCurrency);
        if (price.disabled) price.value = '';
        const hasLimit = !price.disabled && price.value !== '' && price.validity.valid;
        const maximum = hasLimit ? price.valueAsNumber : Infinity;
        const visible = options.filter(option =>
            (!selectedCurrency || option.currency === selectedCurrency) &&
            Number.isFinite(option.amount) && option.amount <= maximum);
        const visibleSet = new Set(visible);
        options.forEach(option => {
            const show = visibleSet.has(option);
            option.card.hidden = !show;
            option.radio.disabled = !show;
            if (!show) option.radio.checked = false;
        });
        if (visible.length && !visible.some(option => option.radio.checked)) {
            visible[0].radio.checked = true;
        }
        count.textContent = `${visible.length} / ${options.length}`;
        empty.hidden = visible.length > 0;
        if (submit) submit.disabled = visible.length === 0;
    };

    price.addEventListener('input', refresh);
    currency?.addEventListener('change', refresh);
    reset.addEventListener('click', () => {
        price.value = '';
        if (currency) currency.value = '';
        refresh();
    });
    filter.hidden = false;
    refresh();
})();
