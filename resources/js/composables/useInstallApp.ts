import { computed, readonly, ref } from 'vue';

import { filled } from '@/lib/helpers';
import {
    installedInThisTab,
    installPrompt,
    isAndroid,
    isAppleMobile,
    isRunningInstalled,
} from '@/lib/pwaInstall';
import type { InstallGuide } from '@/types/pwa';

const isGuideOpen = ref(false);

/**
 * The steps to show where the browser hands over no install prompt: the Share
 * menu on an iPhone or iPad, opening the page in Chrome on Android (an app's
 * built-in browser, like Zalo's or Facebook's, cannot install).
 */
const guide = ref<InstallGuide | null>(null);

const guideForThisDevice = (): InstallGuide | null => {
    if (isRunningInstalled()) {
        return null;
    }

    if (isAppleMobile()) {
        return 'apple';
    }

    if (isAndroid()) {
        return 'android';
    }

    return null;
};

const refresh = (): void => {
    guide.value = guideForThisDevice();
};

/** The button shows only where installing can start: a prompt the browser handed over, or a phone's guide. */
const canInstall = computed((): boolean => {
    if (installedInThisTab.value) {
        return false;
    }

    if (filled(installPrompt.value)) {
        return true;
    }

    return filled(guide.value);
});

const openGuide = (): void => {
    isGuideOpen.value = true;
};

const closeGuide = (): void => {
    isGuideOpen.value = false;
};

/** Opens the browser's own install prompt where there is one, the phone's guide otherwise. */
const install = async (): Promise<void> => {
    const prompt = installPrompt.value;

    if (prompt === null) {
        openGuide();

        return;
    }

    installPrompt.value = null;
    await prompt.prompt();
};

/**
 * Installing the app on the device (`InstallAppButton`, `InstallAppGuideDialog`).
 * Android and desktop Chromium hand over an install prompt (`lib/pwaInstall.ts`);
 * iPhone and iPad have none, and neither has an app's built-in browser on
 * Android, so there the button opens the steps to follow by hand.
 */
export const useInstallApp = () => ({
    canInstall,
    guide: readonly(guide),
    isGuideOpen: readonly(isGuideOpen),
    refresh,
    install,
    closeGuide,
});
