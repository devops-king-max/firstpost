/** What the user answered to the browser's install prompt. */
export type InstallPromptOutcome = 'accepted' | 'dismissed';

/**
 * Chromium's `beforeinstallprompt` event (Android, desktop Chrome and Edge),
 * which is not in TypeScript's DOM types. Safari on iPhone never sends it.
 */
export interface BeforeInstallPromptEvent extends Event {
    prompt: () => Promise<void>;
    userChoice: Promise<{ outcome: InstallPromptOutcome }>;
}
