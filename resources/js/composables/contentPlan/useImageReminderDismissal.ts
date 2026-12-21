import { ref } from 'vue';

/**
 * Kept at module level so it lasts while the app stays open (across Inertia visits) and starts again on a reload:
 * the reminder is dismissed for the session only, never stored.
 */
const dismissed = ref(false);

export const useImageReminderDismissal = () => {
    const dismiss = (): void => {
        dismissed.value = true;
    };

    return { dismissed, dismiss };
};
