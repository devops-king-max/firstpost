<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import {
    IconLink,
    IconLinkOff,
    IconLock,
    IconPhotoOff,
    IconTrash,
} from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { computed, ref, watch } from 'vue';

import {
    attachedTo,
    postLabel,
    type LibraryImage,
    type LibraryPost,
} from '@/components/content-plans/libraryImages';
import { Checkbox } from '@/components/ui/checkbox';
import { confirmDialog } from '@/composables/useAppDialog';

import { destroy, move } from '@/routes/app/content-plans/images';

const props = defineProps<{
    image: LibraryImage;
    posts: LibraryPost[];
    /** Picked for a delete of several images at once. */
    selected: boolean;
    /** Another image is being dragged and may be dropped here, onto this image's post. */
    droppable: boolean;
}>();

const emit = defineEmits<{
    toggle: [id: string];
    open: [id: string];
    dragStart: [id: string];
    dragEnd: [];
    drop: [image: LibraryImage];
}>();

const REFRESH = ['images', 'names', 'posts', 'counts', 'flash'];

const choosing = ref(false);
const imageFailed = ref(false);

/** A different image in this card (the list reloaded under it) gets its own chance to load. */
watch(
    () => props.image.url,
    () => {
        imageFailed.value = false;
    },
);

const markImageFailed = (): void => {
    imageFailed.value = true;
};

const isAttached = computed(() => props.image.item !== null);

const isOver = ref(false);

const cardClass = computed(() => {
    if (isOver.value) {
        return 'border-teal-500 bg-teal-50 ring-2 ring-teal-500 dark:bg-teal-500/10';
    }

    if (props.selected) {
        return 'border-teal-500 ring-2 ring-teal-500/40';
    }

    return '';
});

const isDraggable = computed(() => !props.image.locked);

const openImage = (): void => {
    emit('open', props.image.id);
};

const onDragStart = (event: DragEvent): void => {
    event.dataTransfer?.setData('text/plain', props.image.id);
    emit('dragStart', props.image.id);
};

const onDragEnd = (): void => {
    isOver.value = false;
    emit('dragEnd');
};

const onDragOver = (event: DragEvent): void => {
    if (!props.droppable) {
        return;
    }

    event.preventDefault();
    isOver.value = true;
};

const onDragLeave = (): void => {
    isOver.value = false;
};

const onDrop = (event: DragEvent): void => {
    isOver.value = false;

    if (!props.droppable) {
        return;
    }

    event.preventDefault();
    emit('drop', props.image);
};

const toggleSelected = (): void => {
    emit('toggle', props.image.id);
};

const options = computed(() =>
    props.posts.map((post) => ({ id: post.id, label: postLabel(post) })),
);

const toggleChoosing = (): void => {
    choosing.value = !choosing.value;
};

const attach = (event: Event): void => {
    const itemId = (event.target as HTMLSelectElement).value;

    if (itemId === '') {
        return;
    }

    choosing.value = false;
    router.patch(
        move(props.image.id).url,
        { item_id: itemId },
        { preserveScroll: true, only: REFRESH },
    );
};

const detach = (): void => {
    router.patch(
        move(props.image.id).url,
        { item_id: null },
        { preserveScroll: true, only: REFRESH },
    );
};

const remove = async (): Promise<void> => {
    const confirmed = await confirmDialog(
        trans('content_plans.images.confirm_remove'),
        'delete',
    );

    if (confirmed) {
        router.delete(destroy(props.image.id).url, {
            preserveScroll: true,
            only: REFRESH,
        });
    }
};
</script>

<template>
    <li
        class="flex min-w-0 flex-col overflow-hidden rounded-xl border bg-card"
        :class="cardClass"
        :draggable="isDraggable"
        :data-testid="`library-image-${image.id}`"
        @dragstart="onDragStart"
        @dragend="onDragEnd"
        @dragover="onDragOver"
        @dragleave="onDragLeave"
        @drop="onDrop"
    >
        <div class="relative">
            <button
                type="button"
                class="block aspect-square w-full bg-muted"
                :aria-label="image.name"
                data-testid="library-image-open"
                @click="openImage"
            >
                <span
                    v-if="imageFailed"
                    class="flex size-full flex-col items-center justify-center gap-1 px-2 text-center text-muted-foreground"
                    role="img"
                    :aria-label="image.name"
                    data-testid="library-image-failed"
                >
                    <IconPhotoOff class="size-6" />
                    <span class="text-xs">{{
                        $t('content_plans.library.image_unavailable')
                    }}</span>
                </span>
                <img
                    v-else
                    :src="image.url"
                    :alt="image.name"
                    loading="lazy"
                    class="size-full object-cover"
                    draggable="false"
                    @error="markImageFailed"
                />
            </button>
            <Checkbox
                :model-value="selected"
                :disabled="image.locked"
                :aria-label="$t('content_plans.library.select_image')"
                class="absolute top-2 left-2 size-5 bg-card shadow"
                data-testid="library-image-check"
                @update:model-value="toggleSelected"
            />
        </div>
        <div class="flex min-w-0 flex-1 flex-col gap-2 p-2 text-xs">
            <span class="truncate font-medium" :title="image.name">{{
                image.name
            }}</span>
            <span
                v-if="image.item"
                class="truncate rounded-full bg-teal-100 px-2 py-0.5 text-teal-800 dark:bg-teal-500/20 dark:text-teal-100"
                data-testid="library-image-post"
                >{{ attachedTo(image.item, $t) }}</span
            >
            <span
                v-else
                class="truncate rounded-full bg-amber-100 px-2 py-0.5 text-amber-800 dark:bg-amber-500/20 dark:text-amber-100"
                data-testid="library-image-waiting"
                >{{ $t('content_plans.library.waiting') }}</span
            >

            <select
                v-if="choosing"
                class="h-8 w-full min-w-0 rounded-md border bg-card px-1 text-xs"
                data-testid="library-image-select"
                @change="attach"
            >
                <option value="">
                    {{ $t('content_plans.images.attach_to') }}
                </option>
                <option
                    v-for="option in options"
                    :key="option.id"
                    :value="option.id"
                >
                    {{ option.label }}
                </option>
            </select>

            <span
                v-if="image.locked"
                class="flex items-center gap-1 text-muted-foreground"
                data-testid="library-image-locked"
            >
                <IconLock class="size-3.5 shrink-0" />
                {{ $t('content_plans.library.locked') }}
            </span>

            <div class="mt-auto flex items-center justify-between gap-1">
                <button
                    type="button"
                    class="inline-flex h-8 min-w-0 items-center gap-1 rounded-md px-2 text-muted-foreground hover:bg-muted disabled:opacity-40"
                    :disabled="image.locked"
                    :title="$t('content_plans.images.attach_to')"
                    :aria-label="$t('content_plans.images.attach_to')"
                    data-testid="library-image-attach"
                    @click="toggleChoosing"
                >
                    <IconLink class="size-4" />
                </button>
                <button
                    v-if="isAttached"
                    type="button"
                    class="inline-flex h-8 min-w-0 items-center gap-1 rounded-md px-2 text-muted-foreground hover:bg-muted disabled:opacity-40"
                    :disabled="image.locked"
                    :title="$t('content_plans.images.detach')"
                    :aria-label="$t('content_plans.images.detach')"
                    data-testid="library-image-detach"
                    @click="detach"
                >
                    <IconLinkOff class="size-4" />
                </button>
                <button
                    type="button"
                    class="inline-flex h-8 min-w-0 items-center gap-1 rounded-md px-2 text-red-600 hover:bg-red-50 disabled:opacity-40 dark:hover:bg-red-500/10"
                    :disabled="image.locked"
                    :title="$t('content_plans.images.remove')"
                    :aria-label="$t('content_plans.images.remove')"
                    data-testid="library-image-delete"
                    @click="remove"
                >
                    <IconTrash class="size-4" />
                </button>
            </div>
        </div>
    </li>
</template>
