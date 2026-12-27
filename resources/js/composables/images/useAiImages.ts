import { useHttp } from '@inertiajs/vue3';
import { useIntervalFn } from '@vueuse/core';
import { computed, ref, watch, type ComputedRef } from 'vue';

import { blank, filled } from '@/lib/helpers';
import { status } from '@/routes/app/images';
import type { AiImage } from '@/types/ai-image';

const POLL_MILLISECONDS = 3000;

/** The most images one status request may ask for (`AiImageStatusRequest`). */
const MAX_IDS = 50;

/**
 * The page's images with their latest state: while some are being drawn, the server is asked
 * for those alone, so the pages already loaded by scrolling stay as they are.
 */
export const useAiImages = (
    loaded: () => AiImage[],
): { images: ComputedRef<AiImage[]> } => {
    const http = useHttp<Record<string, never>, AiImage[]>({});
    const updates = ref<Record<string, AiImage>>({});

    // The server's list is newer than anything asked for before it arrived.
    watch(loaded, () => {
        updates.value = {};
    });

    const images = computed((): AiImage[] =>
        loaded().map((image) => updates.value[image.id] ?? image),
    );

    const pendingIds = computed((): string[] =>
        images.value
            .filter((image) => image.status === 'generating')
            .map((image) => image.id)
            .slice(0, MAX_IDS),
    );

    const refresh = async (): Promise<void> => {
        if (http.processing || blank(pendingIds.value)) {
            return;
        }

        const answer = await http
            .get(status.url({ query: { ids: pendingIds.value } }))
            .catch(() => null);

        if (answer === null) {
            return;
        }

        const changed = answer.filter((image) => image.status !== 'generating');

        updates.value = {
            ...updates.value,
            ...Object.fromEntries(changed.map((image) => [image.id, image])),
        };
    };

    const { pause, resume } = useIntervalFn(refresh, POLL_MILLISECONDS, {
        immediate: false,
    });

    watch(
        () => filled(pendingIds.value),
        (waiting) => {
            if (waiting) {
                resume();

                return;
            }

            pause();
        },
        { immediate: true },
    );

    return { images };
};
