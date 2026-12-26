(() => {
    const form = document.getElementById('tourist-ai');
    if (!form) return;
    const log = document.getElementById('ai-messages');
    const send = form.querySelector('[type="submit"]');
    const clear = document.getElementById('ai-clear');
    const headers = {'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content};
    function append(text) {
        const p = document.createElement('p');
        p.dir = 'auto';
        p.textContent = text;
        log.append(p);
        log.scrollTop = log.scrollHeight;
    }
    async function request(url, method, body) {
        const response = await fetch(url, {method, headers, body: body ? JSON.stringify(body) : undefined});
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || 'Request failed');
        return data;
    }
    form.addEventListener('submit', async event => {
        event.preventDefault();
        const data = Object.fromEntries(new FormData(form));
        append(data.message);
        send.disabled = clear.disabled = true;
        try {
            const result = await request(form.dataset.send, 'POST', data);
            append(result.reply);
            if (result.costs.length) {
                append(result.costs.map(c => `${c.label}: ${c.amount_jod} JOD`).join('\n') + `\nPartial estimated total: ${result.estimated_total_jod} JOD` + (result.remaining_jod === null ? '' : `\nEstimated remaining: ${result.remaining_jod} JOD`));
            }
            if (result.map_url) {
                const link = document.createElement('a');
                link.href = result.map_url;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                link.textContent = 'Open Google Maps route';
                log.append(link);
            }
            form.elements.message.value = '';
        } catch (error) {
            append(error.message);
        } finally {
            send.disabled = clear.disabled = false;
        }
    });
    clear.addEventListener('click', async () => {
        send.disabled = clear.disabled = true;
        try {
            await request(form.dataset.clear, 'DELETE');
            log.replaceChildren();
        } catch (error) {
            append(error.message);
        } finally {
            send.disabled = clear.disabled = false;
        }
    });
})();
