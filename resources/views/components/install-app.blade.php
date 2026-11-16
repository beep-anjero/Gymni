<div
    x-data="installApp()"
    x-show="showButton"
    x-cloak
    class="w-full"
>
    <button
        type="button"
        @click="install"
        class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
    >
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3v12" />
            <path d="m7 10 5 5 5-5" />
            <path d="M5 21h14" />
        </svg>
        <span x-text="isIOS ? 'Add Gymni to your home screen' : 'Download Gymni app'"></span>
    </button>

    <div
        x-show="open"
        x-cloak
        class="fixed inset-0 z-50 flex items-end justify-center bg-black/40 p-4 sm:items-center"
        @click.self="open = false"
    >
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
            <p class="text-base font-bold text-gray-900">Install Gymni</p>
            <p class="mt-1 text-sm text-gray-600" x-text="instructions"></p>
            <button
                type="button"
                @click="open = false"
                class="mt-4 w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700"
            >
                Got it
            </button>
        </div>
    </div>
</div>

<script>
    function installApp() {
        return {
            showButton: false,
            open: false,
            isIOS: false,
            instructions: '',

            init() {
                this.isIOS = /iphone|ipad|ipod/i.test(navigator.userAgent)
                    || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);

                if (this.isIOS) {
                    this.instructions = "In Safari, tap the Share button, then choose \"Add to Home Screen\".";
                    this.showButton = true;
                } else {
                    if (window.__gymniInstallPrompt) {
                        this.showButton = true;
                    }
                    document.addEventListener('gymni-installable', (e) => {
                        this.showButton = e.detail.available || this.isIOS;
                    });
                }
            },

            install() {
                if (this.isIOS) {
                    this.open = true;
                    return;
                }

                const prompt = window.__gymniInstallPrompt;
                if (prompt) {
                    prompt.prompt();
                    prompt.userChoice.then(() => {
                        window.__gymniInstallPrompt = null;
                        this.showButton = false;
                    });
                } else {
                    this.open = true;
                    this.instructions = "Use your browser menu and choose \"Install app\" or \"Add to Home Screen\".";
                }
            },
        };
    }
</script>
