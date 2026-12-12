(() => {
    'use strict';

    const video = document.querySelector('[data-home-video]');
    const toggle = document.querySelector('[data-video-toggle]');
    const hero = document.querySelector('[data-home-hero]');
    const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!(video instanceof HTMLVideoElement)
        || !(toggle instanceof HTMLButtonElement)
        || !(hero instanceof HTMLElement)
        || motionPreference.matches) {
        return;
    }

    video.muted = true;

    video.play().then(() => {
        video.classList.add('is-playing');
        toggle.hidden = false;
        toggle.textContent = toggle.dataset.pauseLabel || '';
        toggle.setAttribute('aria-pressed', 'true');
    }).catch(() => {
        // Il fondo CSS della hero resta visibile se autoplay o codec non sono disponibili.
    });

    toggle.addEventListener('click', () => {
        if (video.paused) {
            video.play().then(() => {
                toggle.textContent = toggle.dataset.pauseLabel || '';
                toggle.setAttribute('aria-pressed', 'true');
            }).catch(() => {});
            return;
        }

        video.pause();
        toggle.textContent = toggle.dataset.playLabel || '';
        toggle.setAttribute('aria-pressed', 'false');
    });

    motionPreference.addEventListener('change', (event) => {
        if (event.matches) {
            video.pause();
            video.classList.remove('is-playing');
            toggle.hidden = true;
        }
    });
})();
