<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import {
    IconChevronLeft,
    IconChevronRight,
    IconLoader2,
    IconPhotoPlus,
    IconX,
} from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { ref, watch } from 'vue';

import {
    IMAGE_MAX_MB,
    isImage,
    uploadImages,
} from '@/components/content-plans/planImages';
import PlanItemAiImage from '@/components/content-plans/PlanItemAiImage.vue';
import { confirmDialog } from '@/composables/useAppDialog';
import type { PlanImage, PlanItem } from '@/types/content-plan';

const props = defineProps<{ planId: string; item: PlanItem }>();

const page = usePage();

/** Shown in the order they will be posted; reordered here first, then saved. */
const images = ref<PlanImage[]>([]);
const uploading = ref<{ done: number; total: number } | null>(null);
const error = ref<string | null>(null);
const over = ref(false);
const dragging = ref<number | null>(null);
const input = ref<HTMLInputElement | null>(null);

watch(
    () => props.item.images,
    (list) => {
        images.value = [...list];
    },
    { immediate: true },
);
watch(
    () => props.item.id,
    () => {
        error.value = null;
    },
);

const add = async (files: File[]): Promise<void> => {
    const accepted = files.filter(isImage);
    error.value =
        accepted.length < files.length
            ? trans('content_plans.images.folder_skipped', {
                  count: String(files.length - accepted.length),
                  mb: String(IMAGE_MAX_MB),
              })
            : null;

    if (accepted.length === 0) {
        return;
    }

    uploading.value = { done: 0, total: accepted.length };
    const result = await uploadImages(
        props.planId,
        accepted.map((file) => ({ file, path: null })),
        {
            itemId: props.item.id,
            onProgress: (done) => {
                if (uploading.value) {
                    uploading.value.done = done;
                }
            },
        },
    );
    uploading.value = null;

    if (result.errors.length) {
        error.value = result.errors[0];
    } else if (result.full.length) {
        error.value = trans('content_plans.images.folder_full', {
            count: String(result.full.length),
            max: '30',
        });
    } else if (result.duplicates.length) {
        error.value = trans('content_plans.library.result_duplicates', {
            count: String(result.duplicates.length),
        });
    }

    router.reload({ only: ['plan'] });
};

const onPick = (event: Event): void => {
    const target = event.target as HTMLInputElement;
    void add(Array.from(target.files ?? []));
    target.value = '';
};

const onDrop = (event: DragEvent): void => {
    over.value = false;

    // a thumbnail being moved is not an upload
    if (dragging.value !== null) {
        return;
    }

    void add(Array.from(event.dataTransfer?.files ?? []));
};

const saveOrder = (): void => {
    router.put(
        `/content-plan-items/${props.item.id}/images/order`,
        { ids: images.value.map((image) => image.id) },
        { preserveScroll: true, preserveState: true, only: ['plan'] },
    );
};

const move = (from: number, to: number): void => {
    if (to < 0 || to >= images.value.length || from === to) {
        return;
    }

    const list = [...images.value];
    const [moved] = list.splice(from, 1);
    list.splice(to, 0, moved);
    images.value = list;
    saveOrder();
};

const onThumbDrop = (to: number): void => {
    if (dragging.value !== null) {
        move(dragging.value, to);
    }

    dragging.value = null;
};

const remove = async (image: PlanImage): Promise<void> => {
    const confirmed = await confirmDialog(
        trans('content_plans.images.confirm_remove'),
        'delete',
    );

    if (!confirmed) {
        return;
    }

    images.value = images.value.filter((other) => other.id !== image.id);
    router.delete(`/content-plan-images/${image.id}`, {
        preserveScroll: true,
        preserveState: true,
        only: ['plan'],
    });
};
</script>

<template>
    <section
        class="flex flex-col gap-3 rounded-lg border border-teal-200 bg-teal-50/60 p-3 dark:border-teal-500/30 dark:bg-teal-500/10"
        data-testid="plan-item-images"
    >
        <div class="flex items-center justify-between gap-2">
            <span
                class="text-xs font-semibold text-teal-900 uppercase dark:text-teal-100"
                >{{ $t('content_plans.images.section') }}</span
            >
            <span v-if="images.length" class="text-xs text-muted-foreground">{{
                $t('content_plans.images.count', {
                    count: String(images.length),
                })
            }}</span>
        </div>

        <div
            v-if="images.length"
            class="grid grid-cols-3 gap-2 sm:grid-cols-4"
            data-testid="plan-item-image-list"
        >
            <div
                v-for="(image, index) in images"
                :key="image.id"
                class="group relative aspect-square overflow-hidden rounded-md border bg-card"
                :class="{ 'opacity-40': dragging === index }"
                :draggable="item.can_attach"
                :data-testid="`plan-item-image-${index}`"
                @dragstart="dragging = index"
                @dragend="dragging = null"
                @dragover.prevent
                @drop.prevent.stop="onThumbDrop(index)"
            >
                <img
                    :src="image.url"
                    :alt="image.name"
                    :title="image.name"
                    class="size-full object-cover"
                    loading="lazy"
                />
                <span
                    class="absolute top-1 left-1 rounded bg-black/60 px-1.5 text-[10px] font-semibold text-white"
                    >{{
                        index === 0
                            ? $t('content_plans.images.cover')
                            : index + 1
                    }}</span
                >
                <div
                    v-if="item.can_attach"
                    class="absolute inset-x-0 bottom-0 flex justify-between bg-black/50 p-0.5 opacity-0 transition group-hover:opacity-100 focus-within:opacity-100"
                >
                    <button
                        type="button"
                        class="rounded p-0.5 text-white hover:bg-white/20 disabled:opacity-30"
                        :disabled="index === 0"
                        :aria-label="$t('content_plans.images.move_left')"
                        @click="move(index, index - 1)"
                    >
                        <IconChevronLeft class="size-4" />
                    </button>
                    <button
                        type="button"
                        class="rounded p-0.5 text-white hover:bg-red-500/80"
                        :aria-label="$t('content_plans.images.remove')"
                        :data-testid="`plan-item-image-remove-${index}`"
                        @click="remove(image)"
                    >
                        <IconX class="size-4" />
                    </button>
                    <button
                        type="button"
                        class="rounded p-0.5 text-white hover:bg-white/20 disabled:opacity-30"
                        :disabled="index === images.length - 1"
                        :aria-label="$t('content_plans.images.move_right')"
                        @click="move(index, index + 1)"
                    >
                        <IconChevronRight class="size-4" />
                    </button>
                </div>
            </div>
        </div>

        <PlanItemAiImage
            v-if="item.can_attach && page.props.imageStudioEnabled"
            :item="item"
        />

        <label
            v-if="item.can_attach"
            class="flex cursor-pointer flex-col items-center gap-1 rounded-md border-2 border-dashed px-3 py-4 text-center text-sm transition"
            :class="
                over
                    ? 'border-teal-500 bg-teal-100/60 dark:bg-teal-500/20'
                    : 'border-teal-200 hover:border-teal-400 dark:border-teal-500/30'
            "
            data-testid="plan-item-image-drop"
            @dragover.prevent="dragging === null && (over = true)"
            @dragleave="over = false"
            @drop.prevent="onDrop"
        >
            <IconLoader2
                v-if="uploading"
                class="size-5 animate-spin text-teal-700"
            />
            <IconPhotoPlus v-else class="size-5 text-teal-700" />
            <span v-if="uploading">{{
                $t('content_plans.images.uploading', {
                    done: String(uploading.done),
                    total: String(uploading.total),
                })
            }}</span>
            <span v-else
                >{{ $t('content_plans.images.drop') }}
                <span class="font-medium text-teal-700 underline">{{
                    $t('content_plans.images.choose')
                }}</span></span
            >
            <span class="text-xs text-muted-foreground">{{
                $t('content_plans.images.hint', { mb: String(IMAGE_MAX_MB) })
            }}</span>
            <input
                ref="input"
                type="file"
                multiple
                accept="image/jpeg,image/png,image/webp,image/gif"
                class="sr-only"
                data-testid="plan-item-image-input"
                :disabled="uploading !== null"
                @change="onPick"
            />
        </label>
        <p v-else-if="!images.length" class="text-sm text-muted-foreground">
            {{ $t('content_plans.images.empty') }}
        </p>
        <p
            v-if="error"
            class="text-sm text-red-600"
            data-testid="plan-item-image-error"
        >
            {{ error }}
        </p>
    </section>
</template>
