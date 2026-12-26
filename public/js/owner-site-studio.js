'use strict';

const copyButton = document.getElementById('copy-website-url');
const websiteUrl = document.getElementById('website-url');
const copyStatus = document.getElementById('copy-website-status');

if (copyButton && websiteUrl && copyStatus) {
    copyButton.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(websiteUrl.value);
            copyStatus.textContent = 'Website link copied!';
        } catch {
            websiteUrl.focus();
            websiteUrl.select();
            copyStatus.textContent = 'Press Ctrl+C to copy your link.';
        }
    });
}