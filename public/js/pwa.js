(function () {
    'use strict';

    window.daPwaState = {
        deferredPrompt: null,
        isStandalone: window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true,
    };

    window.addEventListener('beforeinstallprompt', function (event) {
        event.preventDefault();
        window.daPwaState.deferredPrompt = event;
        window.dispatchEvent(new CustomEvent('da-pwa-ready'));
    });

    window.addEventListener('appinstalled', function () {
        window.daPwaState.deferredPrompt = null;
        window.daPwaState.isStandalone = true;
        window.dispatchEvent(new CustomEvent('da-pwa-installed'));
    });

    window.daTriggerPwaInstall = async function () {
        const promptEvent = window.daPwaState.deferredPrompt;
        if (!promptEvent) {
            return 'manual';
        }
        promptEvent.prompt();
        const choice = await promptEvent.userChoice;
        window.daPwaState.deferredPrompt = null;
        return choice && choice.outcome === 'accepted' ? 'accepted' : 'dismissed';
    };

    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/sw.js').catch(function () {});
        });
    }
})();
