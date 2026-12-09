<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { IconFolderOpen, IconFolderUp, IconLoader2 } from '@tabler/icons-vue';
import { computed, ref, watch } from 'vue';

import {
    fromDrop,
    fromInput,
    IMAGE_MAX_MB,
    isImage,
    matchCode,
    uploadImages,
    type ImageFile,
    type UploadResult,
} from '@/components/content-plans/planImages';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import type { PlanItem } from '@/types/content-plan';

const props = defineProps<{ planId: string; items: PlanItem[] }>();

const open = defineModel<boolean>('open', { required: true });

const images = ref<ImageFile[]>([]);
const skipped = ref(0);
const over = ref(false);
const reading = ref(false);
const progress = ref<number | null>(null);
const result = ref<UploadResult | null>(null);

watch(open, (isOpen) => {
    if (isOpen) {
        images.value = [];
        skipped.value = 0;
        progress.value = null;
        result.value = null;
    }
});

const take = (files: ImageFile[]): void => {
    images.value = files.filter(({ file }) => isImage(file));
    skipped.value = files.length - images.value.length;
    result.value = null;
};

const onPick = (event: Event): void => {
    const target = event.target as HTMLInputElement;
    take(fromInput(target.files));
    target.value = '';
};

const onDrop = async (event: DragEvent): Promise<void> => {
    over.value = false;
    reading.value = true;

    try {
        take(await fromDrop(event.dataTransfer));
    } finally {
        reading.value = false;
    }
};

const attachable = computed(() =>
    props.items.filter((item) => item.can_attach),
);

/** What the server will do with each file, worked out the same way, before anything is sent. */
const preview = computed(() => {
    const codes = attachable.value.map((item) => item.code);
    const byCode = new Map<string, ImageFile[]>();
    const unmatched: ImageFile[] = [];

    images.value.forEach((image) => {
        const code = image.path ? matchCode(image.path, codes) : null;

        if (code) {
            byCode.set(code, [...(byCode.get(code) ?? []), image]);
        } else {
            unmatched.push(image);
        }
    });

    return {
        posts: attachable.value
            .filter((item) => byCode.has(item.code))
            .map((item) => ({ item, files: byCode.get(item.code) ?? [] })),
        unmatched,
    };
});

const folders = computed(
    () =>
        new Set(
            images.value.map(({ path }) =>
                (path ?? '').split('/').slice(0, -1).join('/'),
            ),
        ).size,
);

const attachedCount = computed(() =>
    Object.values(result.value?.attached ?? {}).reduce((sum, n) => sum + n, 0),
);

const start = async (): Promise<void> => {
    progress.value = 0;
    result.value = await uploadImages(props.planId, images.value, {
        onProgress: (done) => {
            progress.value = done;
        },
    });
    progress.value = null;
    images.value = [];
    router.reload({ only: ['plan'] });
};
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent
            class="max-h-[85vh] overflow-y-auto sm:max-w-2xl"
            data-testid="plan-folder-dialog"
        >
            <DialogHeader>
                <DialogTitle class="flex items-center gap-2">
                    <IconFolderUp class="size-5 text-teal-600" />
                    {{ $t('content_plans.images.folder_title') }}
                </DialogTitle>
                <DialogDescription>{{
                    $t('content_plans.images.folder_intro')
                }}</DialogDescription>
            </DialogHeader>

            <label
                v-if="progress === null"
                class="flex cursor-pointer flex-col items-center gap-2 rounded-lg border-2 border-dashed px-4 py-6 text-center text-sm transition"
                :class="
                    over
                        ? 'border-teal-500 bg-teal-50 dark:bg-teal-500/10'
                        : 'border-border hover:border-teal-400'
                "
                data-testid="plan-folder-drop"
                @dragover.prevent="over = true"
                @dragleave="over = false"
                @drop.prevent="onDrop"
            >
                <IconLoader2
                    v-if="reading"
                    class="size-6 animate-spin text-teal-600"
                />
                <IconFolderOpen v-else class="size-6 text-teal-600" />
                <span class="font-medium text-teal-700 underline">{{
                    $t('content_plans.images.folder_pick')
                }}</span>
                <span class="text-muted-foreground">{{
                    $t('content_plans.images.folder_drop')
                }}</span>
                <input
                    type="file"
                    multiple
                    webkitdirectory
                    class="sr-only"
                    data-testid="plan-folder-input"
                    @change="onPick"
                />
            </label>

            <div
                v-if="progress !== null"
                class="flex flex-col gap-2 py-4"
                data-testid="plan-folder-progress"
            >
                <span class="text-sm">{{
                    $t('content_plans.images.uploading', {
                        done: String(progress),
                        total: String(images.length),
                    })
                }}</span>
                <div class="h-2 overflow-hidden rounded-full bg-muted">
                    <div
                        class="h-full rounded-full bg-teal-500 transition-all"
                        :style="{
                            width: `${(progress / Math.max(images.length, 1)) * 100}%`,
                        }"
                    />
                </div>
            </div>

            <div
                v-if="result"
                class="flex flex-col gap-1 rounded-lg border border-teal-200 bg-teal-50 p-3 text-sm text-teal-900 dark:border-teal-500/30 dark:bg-teal-500/10 dark:text-teal-100"
                data-testid="plan-folder-result"
            >
                <span>{{
                    $t('content_plans.images.folder_done', {
                        attached: String(attachedCount),
                        posts: String(Object.keys(result.attached).length),
                        loose: String(result.loose.length),
                    })
                }}</span>
                <span v-if="result.full.length" class="text-amber-700">{{
                    $t('content_plans.images.folder_full', {
                        count: String(result.full.length),
                        max: '30',
                    })
                }}</span>
                <span v-if="result.errors.length" class="text-red-600">{{
                    $t('content_plans.images.folder_failed', {
                        error: result.errors[0],
                    })
                }}</span>
            </div>

            <template v-if="images.length && progress === null">
                <p class="text-sm font-medium" data-testid="plan-folder-found">
                    {{
                        $t('content_plans.images.folder_found', {
                            images: String(images.length),
                            folders: String(folders),
                        })
                    }}
                </p>
                <p v-if="skipped" class="text-xs text-muted-foreground">
                    {{
                        $t('content_plans.images.folder_skipped', {
                            count: String(skipped),
                            mb: String(IMAGE_MAX_MB),
                        })
                    }}
                </p>
                <ul
                    class="flex flex-col divide-y rounded-lg border text-sm"
                    data-testid="plan-folder-preview"
                >
                    <li
                        v-for="{ item, files } in preview.posts"
                        :key="item.id"
                        class="flex items-center gap-3 px-3 py-2"
                        :data-testid="`plan-folder-post-${item.code}`"
                    >
                        <span
                            class="w-12 shrink-0 font-mono text-xs font-semibold"
                            >{{ item.code }}</span
                        >
                        <span class="min-w-0 flex-1 truncate">{{
                            item.hook ?? $t('content_plans.card.no_hook')
                        }}</span>
                        <span
                            class="shrink-0 rounded-full bg-teal-100 px-2 text-xs text-teal-800 dark:bg-teal-500/20 dark:text-teal-100"
                            >{{
                                $t('content_plans.images.count', {
                                    count: String(files.length),
                                })
                            }}</span
                        >
                    </li>
                    <li
                        v-if="preview.unmatched.length"
                        class="flex flex-col gap-1 bg-amber-50/70 px-3 py-2 dark:bg-amber-500/10"
                        data-testid="plan-folder-unmatched"
                    >
                        <span
                            class="font-medium text-amber-800 dark:text-amber-200"
                            >{{
                                $t('content_plans.images.folder_unmatched')
                            }}
                            ({{ preview.unmatched.length }})</span
                        >
                        <span
                            v-for="image in preview.unmatched.slice(0, 8)"
                            :key="image.path ?? image.file.name"
                            class="truncate text-xs text-muted-foreground"
                            >{{ image.path ?? image.file.name }}</span
                        >
                        <span
                            v-if="preview.unmatched.length > 8"
                            class="text-xs text-muted-foreground"
                            >…</span
                        >
                    </li>
                </ul>
            </template>

            <DialogFooter>
                <Button variant="outline" @click="open = false">{{
                    $t('content_plans.ai.cancel')
                }}</Button>
                <Button
                    class="bg-teal-600 text-white hover:bg-teal-700"
                    :disabled="!images.length || progress !== null"
                    data-testid="plan-folder-start"
                    @click="start"
                >
                    <IconLoader2
                        v-if="progress !== null"
                        class="size-4 animate-spin"
                    />
                    {{
                        $t('content_plans.images.folder_start', {
                            count: String(images.length),
                        })
                    }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
