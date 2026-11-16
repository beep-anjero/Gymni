import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Service worker registration (PWA)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}

// Install prompt handling (Android / desktop Chrome)
window.__gymniInstallPrompt = null;

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    window.__gymniInstallPrompt = event;
    document.dispatchEvent(new CustomEvent('gymni-installable', { detail: { available: true } }));
});

window.addEventListener('appinstalled', () => {
    window.__gymniInstallPrompt = null;
    document.dispatchEvent(new CustomEvent('gymni-installable', { detail: { available: false } }));
});
