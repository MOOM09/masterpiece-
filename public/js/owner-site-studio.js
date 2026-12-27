'use strict';

const copyButton = document.getElementById('copy-website-url');
const websiteUrl = document.getElementById('website-url');
const copyStatus = document.getElementById('copy-website-status');

if (copyButton && websiteUrl && copyStatus) {
    copyButton.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(websiteUrl.value);
            copyStatus.textContent = copyStatus.dataset.copied;
        } catch {
            websiteUrl.focus();
            websiteUrl.select();
            copyStatus.textContent = copyStatus.dataset.fallback;
        }
    });
}