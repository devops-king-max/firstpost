import { readonly, ref } from 'vue';

const isOpen = ref(false);

const open = (): void => {
    isOpen.value = true;
};

const close = (): void => {
    isOpen.value = false;
};

/** The video guide's dialog (`GuideVideoDialog`), opened from the Help menu or by itself for a new user. */
export const useGuideVideo = () => ({
    isOpen: readonly(isOpen),
    open,
    close,
});
