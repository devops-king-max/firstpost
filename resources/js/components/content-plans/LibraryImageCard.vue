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
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import { confirmDialog } from '@/composables/useAppDialog';
import { isString } from '@/lib/helpers';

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
        return 'border-primary bg-primary/10 ring-2 ring-primary';
    }

    if (props.selected) {
        return 'border-primary ring-2 ring-primary/40';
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

const attach = (itemId: unknown): void => {
    if (!isString(itemId)) {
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
        trans('content_plans.library.confirm_delete_image'),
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
            <Badge
                v-if="image.item"
                variant="success"
                class="max-w-full"
                data-testid="library-image-post"
                ><span class="truncate">{{
                    attachedTo(image.item, $t)
                }}</span></Badge
            >
            <Badge
                v-else
                variant="warning"
                class="max-w-full"
                data-testid="library-image-waiting"
                ><span class="truncate">{{
                    $t('content_plans.library.waiting')
                }}</span></Badge
            >

            <Select v-if="choosing" model-value="" @update:model-value="attach">
                <SelectTrigger
                    size="sm"
                    class="w-full min-w-0"
                    :aria-label="$t('content_plans.images.attach_to')"
                    data-testid="library-image-select"
                >
                    <SelectValue
                        :placeholder="$t('content_plans.images.attach_to')"
                    />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem
                        v-for="option in options"
                        :key="option.id"
                        :value="option.id"
                    >
                        {{ option.label }}
                    </SelectItem>
                </SelectContent>
            </Select>

            <span
                v-if="image.locked"
                class="flex items-center gap-1 text-muted-foreground"
                data-testid="library-image-locked"
            >
                <IconLock class="size-3.5 shrink-0" />
                {{ $t('content_plans.library.locked') }}
            </span>

            <TooltipProvider :delay-duration="200">
                <div class="mt-auto flex items-center justify-between gap-1">
                    <Tooltip>
                        <TooltipTrigger as-child>
                            <span class="inline-flex">
                                <Button
                                    variant="ghost"
                                    size="icon-sm"
                                    :disabled="image.locked"
                                    :aria-label="
                                        $t('content_plans.images.attach_to')
                                    "
                                    data-testid="library-image-attach"
                                    @click="toggleChoosing"
                                >
                                    <IconLink />
                                </Button>
                            </span>
                        </TooltipTrigger>
                        <TooltipContent>
                            {{ $t('content_plans.images.attach_to') }}
                        </TooltipContent>
                    </Tooltip>
                    <Tooltip v-if="isAttached">
                        <TooltipTrigger as-child>
                            <span class="inline-flex">
                                <Button
                                    variant="ghost"
                                    size="icon-sm"
                                    :disabled="image.locked"
                                    :aria-label="
                                        $t('content_plans.images.detach')
                                    "
                                    data-testid="library-image-detach"
                                    @click="detach"
                                >
                                    <IconLinkOff />
                                </Button>
                            </span>
                        </TooltipTrigger>
                        <TooltipContent>
                            {{ $t('content_plans.images.detach') }}
                        </TooltipContent>
                    </Tooltip>
                    <Tooltip>
                        <TooltipTrigger as-child>
                            <span class="inline-flex">
                                <Button
                                    variant="ghost"
                                    size="icon-sm"
                                    class="text-destructive-text hover:text-destructive-text"
                                    :disabled="image.locked"
                                    :aria-label="
                                        $t('content_plans.library.delete_image')
                                    "
                                    data-testid="library-image-delete"
                                    @click="remove"
                                >
                                    <IconTrash />
                                </Button>
                            </span>
                        </TooltipTrigger>
                        <TooltipContent>
                            {{ $t('content_plans.library.delete_image') }}
                        </TooltipContent>
                    </Tooltip>
                </div>
            </TooltipProvider>
        </div>
    </li>
</template>
