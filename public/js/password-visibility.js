(() => {
    const labels = document.currentScript.dataset;
    const eye = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>';
    const off = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9 5.5a10 10 0 0 1 3-.5c6.4 0 10 7 10 7a16 16 0 0 1-3 3.8M6 6.5A17 17 0 0 0 2 12s3.6 7 10 7a10 10 0 0 0 4-.8"/></svg>';
    document.querySelectorAll('input[type="password"]').forEach(input => {
        const wrapper = document.createElement('span');
        wrapper.className = 'vj-password-field';
        input.before(wrapper);
        wrapper.append(input);
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'vj-password-toggle';
        const render = () => {
            const visible = input.type === 'text';
            button.innerHTML = visible ? off : eye;
            button.setAttribute('aria-label', visible ? labels.hide : labels.show);
            button.title = visible ? labels.hide : labels.show;
        };
        button.addEventListener('click', () => {
            input.type = input.type === 'password' ? 'text' : 'password';
            render();
        });
        wrapper.append(button);
        render();
    });
})();
