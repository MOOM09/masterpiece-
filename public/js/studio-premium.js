(() => {
  const root = document.querySelector('[data-premium-studio]');
  if (!root) return;
  const panel = root.querySelector('.studio-preview-panel');
  if (!panel) return;
  const buttons = [...panel.querySelectorAll('[data-device], [data-premium-tablet]')];
  buttons.forEach(button => button.addEventListener('click', () => {
    const device = button.hasAttribute('data-premium-tablet') ? 'tablet' : button.dataset.device;
    panel.dataset.premiumDevice = device;
    panel.querySelector('.studio-preview-viewport')?.classList.toggle('is-mobile', device === 'mobile');
    buttons.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
  }));
})();
