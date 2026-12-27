(() => {
    'use strict';
    document.querySelectorAll('.vj-language-picker').forEach(picker => {
        if (picker.dataset.ready) return;
        picker.dataset.ready = '1';
        document.addEventListener('click', event => {
            if (!picker.contains(event.target)) picker.open = false;
        });
        picker.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                picker.open = false;
                picker.querySelector('summary').focus();
            }
        });
    });
})();
