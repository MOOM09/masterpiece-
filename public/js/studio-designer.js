(() => {
    const root = document.querySelector('[data-studio-designer]');
    if (!root) return;
    const canvas = root.querySelector('[data-site-canvas]');
    const viewport = root.querySelector('.studio-preview-viewport');
    const urls = new Map();
    const update = (field) => {
        const section = field.closest('[data-edit-section]');
        const target = section ? Array.from(canvas.querySelectorAll('[data-preview-section]')).find(el => el.dataset.previewSection === section.dataset.editSection) : canvas;
        if (!target) return;
        const name = field.name;
        if (name === 'theme' || name === 'template') {
            const classes = name === 'theme' ? ['forest','sand','ocean','orange','midnight'] : ['template-luxury','template-modern','template-elegant','template-traditional'];
            canvas.classList.remove(...classes);
            const value = name === 'theme' ? field.value : `template-${field.value}`;
            if (classes.includes(value)) canvas.classList.add(value);
            return;
        }
        if (!['name','tagline','intro','title','description','logo','hero'].includes(name)) return;
        const el = target.querySelector(`[data-live="${name}"]`);
        if (!el) return;
        if (field.type === 'file') {
            const file = field.files[0];
            if (!file || !['image/jpeg','image/png','image/webp'].includes(file.type)) return;
            if (urls.has(el)) URL.revokeObjectURL(urls.get(el));
            const url = URL.createObjectURL(file);
            urls.set(el,url); el.src = url; el.hidden = false;
        } else el.textContent = field.value;
    };
    root.addEventListener('input', e => update(e.target));
    root.addEventListener('change', e => update(e.target));
    root.querySelectorAll('input:not([type=file]),textarea,select').forEach(update);
    root.querySelectorAll('[data-device]').forEach(button => button.addEventListener('click', () => {
        viewport.classList.toggle('is-mobile', button.dataset.device === 'mobile');
        root.querySelectorAll('[data-device]').forEach(b => b.setAttribute('aria-pressed', String(b === button)));
    }));
    canvas.addEventListener('click', e => { if (e.target.closest('a')) e.preventDefault(); });
})();
