<script setup lang="ts">
import {
    IconChevronLeft,
    IconChevronRight,
    IconPhotoOff,
} from '@tabler/icons-vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';

import {
    attachedTo,
    type LibraryImage,
} from '@/components/content-plans/libraryImages';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogTitle,
} from '@/components/ui/dialog';

const props = defineProps<{
    /** The loaded images that pass the filters, in the order the page lists them. */
    images: LibraryImage[];
    /** The id of the image shown. */
    imageId: string;
}>();

const emit = defineEmits<{ close: []; show: [id: string] }>();

const index = computed(() =>
    props.images.findIndex((image) => image.id === props.imageId),
);
const image = computed(() => props.images[index.value] ?? null);
const hasPrevious = computed(() => index.value > 0);
const hasNext = computed(() => index.value < props.images.length - 1);
const isOpen = computed(() => image.value !== null);
const position = computed(() => ({
    current: String(index.value + 1),
    total: String(props.images.length),
}));

const imageFailed = ref(false);

/** Moving to another image gives it its own chance to load. */
watch(
    () => props.imageId,
    () => {
        imageFailed.value = false;
    },
);

const markImageFailed = (): void => {
    imageFailed.value = true;
};

const showPrevious = (): void => {
    if (hasPrevious.value) {
        emit('show', props.images[index.value - 1].id);
    }
};

const showNext = (): void => {
    if (hasNext.value) {
        emit('show', props.images[index.value + 1].id);
    }
};

const onKeydown = (event: KeyboardEvent): void => {
    if (event.key === 'ArrowLeft') {
        event.preventDefault();
        showPrevious();
    }

    if (event.key === 'ArrowRight') {
        event.preventDefault();
        showNext();
    }
};

const onOpenChange = (open: boolean): void => {
    if (!open) {
        emit('close');
    }
};

onMounted(() => {
    window.addEventListener('keydown', onKeydown);
});

onBeforeUnmount(() => {
    window.removeEventListener('keydown', onKeydown);
});
</script>

<template>
    <Dialog :open="isOpen" @update:open="onOpenChange">
        <DialogContent
            v-if="image"
            class="sm:max-w-4xl"
            data-testid="library-lightbox"
        >
            <DialogTitle
                class="truncate pe-10"
                data-testid="library-lightbox-name"
                >{{ image.name }}</DialogTitle
            >
            <DialogDescription
                class="text-sm text-muted-foreground"
                data-testid="library-lightbox-post"
            >
                <template v-if="image.item">{{
                    attachedTo(image.item, $t)
                }}</template>
                <template v-else>{{
                    $t('content_plans.library.waiting')
                }}</template>
            </DialogDescription>

            <div class="relative flex min-h-0 items-center justify-center">
                <div
                    v-if="imageFailed"
                    class="flex h-[40dvh] w-full flex-col items-center justify-center gap-2 rounded-lg bg-muted text-muted-foreground"
                    role="img"
                    :aria-label="image.name"
                    data-testid="library-lightbox-failed"
                >
                    <IconPhotoOff class="size-10" />
                    <span class="text-sm">{{
                        $t('content_plans.library.image_unavailable')
                    }}</span>
                </div>
                <img
                    v-else
                    :src="image.url"
                    :alt="image.name"
                    class="max-h-[65dvh] max-w-full rounded-lg object-contain"
                    data-testid="library-lightbox-image"
                    @error="markImageFailed"
                />
                <button
                    v-if="hasPrevious"
                    type="button"
                    class="absolute start-1 top-1/2 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-card/90 shadow hover:bg-card"
                    :aria-label="$t('content_plans.library.lightbox_previous')"
                    data-testid="library-lightbox-previous"
                    @click="showPrevious"
                >
                    <IconChevronLeft class="size-5 rtl:rotate-180" />
                </button>
                <button
                    v-if="hasNext"
                    type="button"
                    class="absolute end-1 top-1/2 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-card/90 shadow hover:bg-card"
                    :aria-label="$t('content_plans.library.lightbox_next')"
                    data-testid="library-lightbox-next"
                    @click="showNext"
                >
                    <IconChevronRight class="size-5 rtl:rotate-180" />
                </button>
            </div>

            <span
                class="text-center text-xs text-muted-foreground"
                data-testid="library-lightbox-position"
                >{{
                    $t('content_plans.library.lightbox_position', position)
                }}</span
            >
        </DialogContent>
    </Dialog>
</template>
