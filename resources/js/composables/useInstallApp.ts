import { computed, readonly, ref } from 'vue';

import { filled } from '@/lib/helpers';
import {
    installedInThisTab,
    installPrompt,
    isAppleMobile,
    isRunningInstalled,
} from '@/lib/pwaInstall';

const isGuideOpen = ref(false);

/** An iPhone or iPad whose page is not the installed app: it installs by hand, through the guide. */
const needsGuide = ref(false);

const refresh = (): void => {
    needsGuide.value = isAppleMobile() && !isRunningInstalled();
};

/** The button shows only where installing can start: a prompt the browser handed over, or the iPhone guide. */
const canInstall = computed((): boolean => {
    if (installedInThisTab.value) {
        return false;
    }

    if (filled(installPrompt.value)) {
        return true;
    }

    return needsGuide.value;
});

const openGuide = (): void => {
    isGuideOpen.value = true;
};

const closeGuide = (): void => {
    isGuideOpen.value = false;
};

/** Opens the browser's own install prompt where there is one, the "Add to Home Screen" guide on an iPhone. */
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
 * iPhone and iPad have none, so the button opens the steps to add it by hand.
 */
export const useInstallApp = () => ({
    canInstall,
    isGuideOpen: readonly(isGuideOpen),
    refresh,
    install,
    closeGuide,
});
