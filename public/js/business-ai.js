'use strict';

(() => {
    const root = document.getElementById('business-ai');

    if (!root) return;

    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const form = document.getElementById('chat-form');
    const input = document.getElementById('chat-message');
    const output = document.getElementById('chat-output');
    const status = document.getElementById('chat-status');
    const sendButton = document.getElementById('send-message');
    const clearButton = document.getElementById('clear-chat');
    const statsOutput = document.getElementById('statistics-output');
    const refreshButton = document.getElementById('refresh-statistics');

    let busy = false;

    async function request(url, method = 'GET', data = null) {
        const options = {
            method,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf
            }
        };

        if (data !== null) {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);
        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(result.message || 'Request failed.');
        }

        return result;
    }

    function addMessage(role, message) {
        const article = document.createElement('article');
        const heading = document.createElement('strong');
        const paragraph = document.createElement('p');

        heading.textContent = role;
        paragraph.textContent = message;
        paragraph.dir = 'auto';
        paragraph.style.whiteSpace = 'pre-wrap';

        article.append(heading, paragraph);
        output.appendChild(article);
    }

    function setBusy(value) {
        busy = value;
        sendButton.disabled = value;
        clearButton.disabled = value;
        input.disabled = value;
    }

    async function send() {
        const message = input.value.trim();

        if (!message || busy) return;

        setBusy(true);
        status.textContent = 'Analyzing statistics...';

        addMessage('You', message);
        input.value = '';

        try {
            const result = await request(
                root.dataset.send,
                'POST',
                { message }
            );

            addMessage('AI Assistant', result.reply);
            status.textContent = '';
        } catch (error) {
            status.textContent = error.message;
            input.value = message;
        } finally {
            setBusy(false);
            input.focus();
        }
    }

    function renderStatistics(data) {
        statsOutput.replaceChildren();

        for (const [key, label] of [
            ['accounts', 'Accounts'],
            ['websites', 'AI websites']
        ]) {
            if (!data[key]) continue;

            const section = document.createElement('section');
            const title = document.createElement('h3');

            title.textContent = label;
            section.appendChild(title);

            for (const [name, value] of Object.entries(data[key])) {
                const line = document.createElement('p');
                line.textContent = `${name.replaceAll('_', ' ')}: ${value}`;
                section.appendChild(line);
            }

            statsOutput.appendChild(section);
        }

        const periods = {
            today: 'Today',
            current_month: 'Current month',
            previous_month: 'Previous month',
            current_year: 'Current year'
        };

        for (const [key, label] of Object.entries(periods)) {
            const period = data[key];

            if (!period) continue;

            const section = document.createElement('section');
            const title = document.createElement('h3');
            const bookings = document.createElement('p');

            title.textContent = label;
            bookings.textContent = `Bookings: ${period.booking_count}`;

            section.append(title, bookings);

            const revenues = Object.entries(
                period.revenue_by_currency || period.all_payments_by_currency || {}
            );

            if (!revenues.length) {
                const empty = document.createElement('p');
                empty.textContent = 'No recorded revenue.';
                section.appendChild(empty);
            }

            for (const [currency, totals] of revenues) {
                for (const [name, amount] of Object.entries(totals)) {
                    const line = document.createElement('p');

                    line.textContent =
                        `${name}: ${Number(amount).toFixed(3)} ${currency}`;

                    section.appendChild(line);
                }
            }

            if (typeof period !== 'undefined' && period.local_partner_finances_by_currency) {
                const heading = document.createElement('h4');
                heading.textContent = 'Local partner finances';
                section.appendChild(heading);

                for (const [currency, totals] of Object.entries(
                    period.local_partner_finances_by_currency
                )) {
                    for (const [name, amount] of Object.entries(totals)) {
                        const line = document.createElement('p');

                        line.textContent =
                            `${name.replaceAll('_', ' ')}: ${Number(amount).toFixed(3)} ${currency}`;

                        section.appendChild(line);
                    }
                }
            }

            statsOutput.appendChild(section);
        }
    }

    async function loadStatistics() {
        refreshButton.disabled = true;

        try {
            const result = await request(root.dataset.statistics);
            renderStatistics(result);
        } catch (error) {
            statsOutput.textContent = error.message;
        } finally {
            refreshButton.disabled = false;
        }
    }

    form.addEventListener('submit', event => {
        event.preventDefault();
        send();
    });

    document.querySelectorAll('[data-question]').forEach(button => {
        button.addEventListener('click', () => {
            if (busy) return;

            input.value = button.dataset.question;
            send();
        });
    });

    clearButton.addEventListener('click', async () => {
        if (busy) return;

        setBusy(true);

        try {
            await request(root.dataset.clear, 'DELETE');
            output.replaceChildren();
            input.value = '';
            status.textContent = 'Conversation cleared.';
        } catch (error) {
            status.textContent = error.message;
        } finally {
            setBusy(false);
        }
    });

    refreshButton.addEventListener('click', loadStatistics);

    loadStatistics();
})();