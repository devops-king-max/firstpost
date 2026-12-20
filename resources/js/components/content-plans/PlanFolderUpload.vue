<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { IconFolderOpen, IconFolderUp, IconLoader2 } from '@tabler/icons-vue';
import { computed, ref, watch } from 'vue';

import {
    fromDrop,
    fromInput,
    IMAGE_MAX_MB,
    isImage,
    matchBrand,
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
import type { OtherBrandPlan, PlanItem } from '@/types/content-plan';

const props = defineProps<{
    planId: string;
    items: PlanItem[];
    /** The brand of the page the dialog was opened on, whose plan takes every file that names no brand. */
    brandName: string;
    /** Every brand of the workspace, to read which one a folder names. */
    brandNames: string[];
    /** The same month's plan of the other brands. */
    others: OtherBrandPlan[];
}>();

interface UploadTarget {
    planId: string;
    brand: string;
    items: { code: string; hook: string | null; can_attach: boolean }[];
}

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

const targets = computed<UploadTarget[]>(() => [
    { planId: props.planId, brand: props.brandName, items: props.items },
    ...props.others.map((other) => ({
        planId: other.id,
        brand: other.brand,
        items: other.items,
    })),
]);

/** The plan a file goes to: the brand its folders name, else the page's own brand; null when that brand has no plan this month. */
const targetOf = (image: ImageFile): UploadTarget | null => {
    const named = image.path ? matchBrand(image.path, props.brandNames) : null;

    if (named === null) {
        return targets.value[0];
    }

    return targets.value.find((target) => target.brand === named) ?? null;
};

/** What the server will do with each file, worked out the same way, before anything is sent. */
const preview = computed(() => {
    const posts: {
        key: string;
        brand: string;
        code: string;
        hook: string | null;
        files: ImageFile[];
    }[] = [];
    const unmatched: ImageFile[] = [];
    const noPlan: ImageFile[] = [];
    const routed = new Map<string, ImageFile[]>();

    images.value.forEach((image) => {
        const target = targetOf(image);

        if (target === null) {
            noPlan.push(image);

            return;
        }

        routed.set(target.planId, [
            ...(routed.get(target.planId) ?? []),
            image,
        ]);

        const attachable = target.items.filter((item) => item.can_attach);
        const code = image.path
            ? matchCode(
                  image.path,
                  attachable.map((item) => item.code),
              )
            : null;

        if (code === null) {
            unmatched.push(image);

            return;
        }

        const key = `${target.planId}:${code}`;
        const row = posts.find((post) => post.key === key);

        if (row) {
            row.files.push(image);

            return;
        }

        posts.push({
            key,
            brand: target.brand,
            code,
            hook: attachable.find((item) => item.code === code)?.hook ?? null,
            files: [image],
        });
    });

    return { posts, unmatched, noPlan, routed };
});

const showBrand = computed(
    () => new Set(preview.value.posts.map((post) => post.brand)).size > 1,
);

const noPlanBrands = computed(() =>
    [
        ...new Set(
            preview.value.noPlan.map((image) =>
                matchBrand(image.path ?? '', props.brandNames),
            ),
        ),
    ].join(', '),
);

const toUpload = computed(() =>
    [...preview.value.routed.values()].reduce(
        (sum, files) => sum + files.length,
        0,
    ),
);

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
    const total: UploadResult = {
        attached: {},
        loose: [],
        full: [],
        errors: [],
    };
    let finished = 0;

    progress.value = 0;

    for (const [planId, files] of preview.value.routed) {
        const brand =
            targets.value.find((target) => target.planId === planId)?.brand ??
            '';
        const part = await uploadImages(planId, files, {
            onProgress: (done) => {
                progress.value = finished + done;
            },
        });

        finished += files.length;
        Object.entries(part.attached).forEach(([code, count]) => {
            const key = `${brand} ${code}`;

            total.attached[key] = (total.attached[key] ?? 0) + count;
        });
        total.loose.push(...part.loose);
        total.full.push(...part.full);
        total.errors.push(...part.errors);
    }

    result.value = total;
    progress.value = null;
    images.value = [];
    router.reload({ only: ['plan', 'otherBrandPlans'] });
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
                        total: String(toUpload),
                    })
                }}</span>
                <div class="h-2 overflow-hidden rounded-full bg-muted">
                    <div
                        class="h-full rounded-full bg-teal-500 transition-all"
                        :style="{
                            width: `${(progress / Math.max(toUpload, 1)) * 100}%`,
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
                        v-for="post in preview.posts"
                        :key="post.key"
                        class="flex items-center gap-3 px-3 py-2"
                        :data-testid="`plan-folder-post-${post.code}`"
                    >
                        <span
                            v-if="showBrand"
                            class="shrink-0 rounded bg-muted px-1.5 text-xs font-medium"
                            data-testid="plan-folder-brand"
                            >{{ post.brand }}</span
                        >
                        <span
                            class="w-12 shrink-0 font-mono text-xs font-semibold"
                            >{{ post.code }}</span
                        >
                        <span class="min-w-0 flex-1 truncate">{{
                            post.hook ?? $t('content_plans.card.no_hook')
                        }}</span>
                        <span
                            class="shrink-0 rounded-full bg-teal-100 px-2 text-xs text-teal-800 dark:bg-teal-500/20 dark:text-teal-100"
                            >{{
                                $t('content_plans.images.count', {
                                    count: String(post.files.length),
                                })
                            }}</span
                        >
                    </li>
                    <li
                        v-if="preview.noPlan.length"
                        class="bg-red-50/70 px-3 py-2 text-xs text-red-700 dark:bg-red-500/10"
                        data-testid="plan-folder-no-plan"
                    >
                        {{
                            $t('content_plans.images.folder_no_plan', {
                                brand: noPlanBrands,
                                count: String(preview.noPlan.length),
                            })
                        }}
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
                    :disabled="toUpload === 0 || progress !== null"
                    data-testid="plan-folder-start"
                    @click="start"
                >
                    <IconLoader2
                        v-if="progress !== null"
                        class="size-4 animate-spin"
                    />
                    {{
                        $t('content_plans.images.folder_start', {
                            count: String(toUpload),
                        })
                    }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
