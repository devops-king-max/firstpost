import { shallowRef } from 'vue';

/** The button label of a dialog's primary action, a key under `common.dialog`. */
export type AppDialogAction = 'continue' | 'delete' | 'discard' | 'save';

type ConfirmRequest = {
    kind: 'confirm';
    message: string;
    action: AppDialogAction;
    resolve: (confirmed: boolean) => void;
};

type PromptRequest = {
    kind: 'prompt';
    message: string;
    action: AppDialogAction;
    initialValue: string;
    resolve: (value: string | null) => void;
};

export type AppDialogRequest = ConfirmRequest | PromptRequest;

/**
 * The dialog on screen, shown by `AppDialogHost` (mounted once in the app layout).
 * One at a time: asking again while one is open answers the open one with "no".
 */
const current = shallowRef<AppDialogRequest | null>(null);

const settleOpenRequest = (): void => {
    const open = current.value;

    if (open === null) {
        return;
    }

    current.value = null;

    if (open.kind === 'confirm') {
        open.resolve(false);

        return;
    }

    open.resolve(null);
};

/**
 * Asks the user to confirm in the app's own dialog, in place of `window.confirm`.
 * Resolves `true` when they pick the action, `false` on Cancel, Escape or a click outside.
 */
export const confirmDialog = (
    message: string,
    action: AppDialogAction = 'continue',
): Promise<boolean> => {
    settleOpenRequest();

    return new Promise((resolve) => {
        current.value = { kind: 'confirm', message, action, resolve };
    });
};

/**
 * Asks the user for a line of text in the app's own dialog, in place of `window.prompt`.
 * Resolves the trimmed text, or `null` when they cancel or leave it empty.
 */
export const promptDialog = (
    message: string,
    initialValue = '',
    action: AppDialogAction = 'save',
): Promise<string | null> => {
    settleOpenRequest();

    return new Promise((resolve) => {
        current.value = {
            kind: 'prompt',
            message,
            action,
            initialValue,
            resolve,
        };
    });
};

/** For `AppDialogHost`: the open request, and how to answer it. */
export const useAppDialogHost = () => {
    const answerConfirm = (confirmed: boolean): void => {
        const open = current.value;

        if (open?.kind !== 'confirm') {
            return;
        }

        current.value = null;
        open.resolve(confirmed);
    };

    const answerPrompt = (value: string | null): void => {
        const open = current.value;

        if (open?.kind !== 'prompt') {
            return;
        }

        current.value = null;
        open.resolve(value);
    };

    return { current, answerConfirm, answerPrompt };
};
