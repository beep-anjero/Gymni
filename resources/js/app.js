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

// Workout set "Done" / "Undo": submit via fetch so the page doesn't reload
// and lose scroll position, then swap in the updated row.
document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-set-form]');
    if (!form) return;

    event.preventDefault();

    const button = form.querySelector('button[type="submit"]');
    const token = form.querySelector('input[name="_token"]');

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': token ? token.value : '',
            },
            body: new FormData(form),
        });

        if (!response.ok) throw new Error('Request failed');

        const data = await response.json();

        if (data.ok) {
            const row = document.getElementById('set-' + data.setId);
            if (row && data.html) row.outerHTML = data.html;

            if (data.progress) {
                const bar = document.getElementById('progress-bar');
                if (bar) bar.style.width = data.progress.percent + '%';

                const count = document.getElementById('progress-count');
                if (count) count.textContent = `${data.progress.completed}/${data.progress.total} sets`;

                const finish = document.getElementById('finish-count');
                if (finish) finish.textContent = `${data.progress.completed}/${data.progress.total} sets logged. You can finish even if some sets are incomplete.`;
            }
        }
    } catch {
        // Fall back to a normal form submit if the request fails.
        form.submit();
    }
});
