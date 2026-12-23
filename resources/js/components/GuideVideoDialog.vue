<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { IconPlayerPlay } from '@tabler/icons-vue';
import {
    computed,
    nextTick,
    onBeforeUnmount,
    onMounted,
    ref,
    useTemplateRef,
    watch,
} from 'vue';

import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { isDialogBlockingTours } from '@/composables/tours/useTourWaitsForDialogs';
import { useUserStorage } from '@/composables/useBrowserStorage';
import { isPostComposerOpen } from '@/composables/useGlobalPostComposer';
import { useGuideVideo } from '@/composables/useGuideVideo';
import { filled } from '@/lib/helpers';
import type { SharedData } from '@/types';

const page = usePage<SharedData>();
const { isOpen, open, close } = useGuideVideo();
const seen = useUserStorage('guideVideo.seen', false);

const player = useTemplateRef<HTMLVideoElement>('player');
const started = ref(false);

const guideVideo = computed(() => page.props.guideVideo);

/** The composer or another dialog goes first: the video opens once the page is free. */
const isPageBusy = computed((): boolean => {
    if (isPostComposerOpen.value) {
        return true;
    }

    return isDialogBlockingTours.value;
});

const openForNewUser = (): void => {
    if (guideVideo.value?.for_new_user !== true) {
        return;
    }

    if (seen.value) {
        return;
    }

    if (isPageBusy.value) {
        return;
    }

    open();
};

/** Watched, skipped or closed: it never opens by itself again in this browser. */
const dismiss = (): void => {
    seen.value = true;
    close();
};

const handleOpenChange = (opened: boolean): void => {
    if (!opened) {
        dismiss();
    }
};

const markStarted = (): void => {
    started.value = true;
};

/** A browser that refuses to play leaves the player's own controls to try again. */
const play = (): void => {
    markStarted();
    player.value?.play().catch(() => {});
};

watch(isOpen, () => {
    started.value = false;
});

watch(isPageBusy, openForNewUser);

onMounted(() => {
    nextTick(openForNewUser);
});

/** Leaving the page closes it without a record, so a new user finds it on the next one. */
onBeforeUnmount(close);
</script>

<template>
    <Dialog
        v-if="filled(guideVideo)"
        :open="isOpen"
        @update:open="handleOpenChange"
    >
        <DialogContent class="sm:max-w-3xl" data-testid="guide-video-dialog">
            <DialogHeader>
                <DialogTitle>{{ $t('guide_video.title') }}</DialogTitle>
                <DialogDescription>
                    {{ $t('guide_video.description') }}
                </DialogDescription>
            </DialogHeader>

            <video
                ref="player"
                :src="guideVideo.url"
                poster="/images/firstpost/guide-video-poster.jpg"
                class="aspect-video w-full rounded-lg border border-border bg-black"
                preload="none"
                controls
                playsinline
                data-testid="guide-video-player"
                @play="markStarted"
            />

            <DialogFooter>
                <Button
                    v-if="started"
                    type="button"
                    data-testid="guide-video-close"
                    @click="dismiss"
                >
                    {{ $t('common.close') }}
                </Button>
                <template v-else>
                    <Button
                        type="button"
                        variant="ghost"
                        data-testid="guide-video-skip"
                        @click="dismiss"
                    >
                        {{ $t('guide_video.skip') }}
                    </Button>
                    <Button
                        type="button"
                        data-testid="guide-video-watch"
                        @click="play"
                    >
                        <IconPlayerPlay />
                        {{ $t('guide_video.watch') }}
                    </Button>
                </template>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
