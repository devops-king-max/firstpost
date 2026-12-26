import { ref, shallowRef } from 'vue';

import type { BeforeInstallPromptEvent } from '@/types/pwa';

/** The browser's install prompt, kept until the user asks for it. One event opens one prompt. */
export const installPrompt = shallowRef<BeforeInstallPromptEvent | null>(null);

/** The app was installed from this tab. */
export const installedInThisTab = ref(false);

/**
 * Keeps the browser's install prompt for the "Install app" button. Called once
 * when the app boots (`app.ts`): the event can fire before any component mounts.
 */
export const listenForInstallPrompt = (): void => {
    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        installPrompt.value = event as BeforeInstallPromptEvent;
    });

    window.addEventListener('appinstalled', () => {
        installPrompt.value = null;
        installedInThisTab.value = true;
    });
};

/** The page already runs as the installed app, opened from the home screen. */
export const isRunningInstalled = (): boolean => {
    if (window.matchMedia('(display-mode: standalone)').matches) {
        return true;
    }

    return (
        (navigator as Navigator & { standalone?: boolean }).standalone === true
    );
};

/**
 * An iPhone or iPad, where no browser can open an install prompt: the user
 * adds the app from the Share menu. An iPad reports itself as a Mac with touch.
 */
export const isAppleMobile = (): boolean => {
    if (/iPhone|iPad|iPod/.test(navigator.userAgent)) {
        return true;
    }

    if (!navigator.userAgent.includes('Macintosh')) {
        return false;
    }

    return navigator.maxTouchPoints > 1;
};

/** An Android phone or tablet. */
export const isAndroid = (): boolean => navigator.userAgent.includes('Android');
