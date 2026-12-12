(() => {
    'use strict';

    const dialog = document.querySelector('[data-site-menu]');
    const openButton = document.querySelector('[data-menu-open]');
    const closeButton = document.querySelector('[data-menu-close]');

    if (!(dialog instanceof HTMLDialogElement)
        || !(openButton instanceof HTMLButtonElement)
        || !(closeButton instanceof HTMLButtonElement)
        || typeof dialog.showModal !== 'function') {
        return;
    }

    openButton.hidden = false;

    openButton.addEventListener('click', () => {
        if (!dialog.open) {
            dialog.showModal();
            openButton.setAttribute('aria-expanded', 'true');
            closeButton.focus();
        }
    });

    closeButton.addEventListener('click', () => dialog.close());

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    dialog.addEventListener('close', () => {
        openButton.setAttribute('aria-expanded', 'false');
        openButton.focus();
    });
})();
