<script setup lang="ts">
import {
    IconFolderOpen,
    IconFolderUp,
    IconLoader2,
    IconPhotoPlus,
} from '@tabler/icons-vue';
import { computed, ref } from 'vue';

import {
    attachedLine,
    mergeLibraryUpload,
    UPLOAD_CHUNK,
} from '@/components/content-plans/libraryImages';
import {
    fromDrop,
    fromInput,
    isImage,
    uploadLibraryImages,
    type ImageFile,
    type LibraryUploadResult,
} from '@/components/content-plans/planImages';
import { Button } from '@/components/ui/button';
import { filled } from '@/lib/helpers';
import {
    imageFileNameProblem,
    parseImageFileName,
    type ImageFileNameResult,
} from '@/lib/imageFileName';

/** An image whose name the server could not match to a post, with why. */
interface NameProblem {
    name: string;
    result: ImageFileNameResult;
}

const props = defineProps<{
    maxMb: number;
    /** How many images one post holds: the server's limit. */
    maxPerPost: number;
    /** The names already in the library: a file with one of them is not uploaded. */
    existingNames: string[];
}>();

const NAMES_SHOWN = 8;

const emit = defineEmits<{ uploaded: [] }>();

const images = ref<ImageFile[]>([]);
const skipped = ref(0);
const duplicates = ref<string[]>([]);
const nameProblems = ref<NameProblem[]>([]);
const over = ref(false);
const reading = ref(false);
const progress = ref<number | null>(null);
const result = ref<LibraryUploadResult | null>(null);
/** The names of the files whose upload failed, so the user knows which ones to send again. */
const failedNames = ref<string[]>([]);

const hasImages = computed(() => images.value.length > 0);
const isUploading = computed(() => progress.value !== null);
const isBusy = computed(() => isUploading.value || reading.value);
const canStart = computed(() => hasImages.value && !isUploading.value);
const showStart = computed(() => hasImages.value && !isUploading.value);
const showSkipped = computed(() => skipped.value > 0 && !isUploading.value);
const waitingNames = computed(
    () => result.value?.loose.slice(0, NAMES_SHOWN) ?? [],
);
const showDuplicates = computed(
    () => filled(duplicates.value) && !isUploading.value,
);
const duplicateNames = computed(() => duplicates.value.slice(0, NAMES_SHOWN));
const showNameProblems = computed(
    () => filled(nameProblems.value) && !isUploading.value,
);
const shownNameProblems = computed(() =>
    nameProblems.value.slice(0, NAMES_SHOWN),
);
const resultDuplicates = computed(() => result.value?.duplicates ?? []);
const hasResultDuplicates = computed(() => filled(resultDuplicates.value));
const resultDuplicateNames = computed(() =>
    resultDuplicates.value.slice(0, NAMES_SHOWN),
);

const dropClass = computed(() => {
    if (isBusy.value) {
        return 'border-border opacity-60';
    }

    if (over.value) {
        return 'border-teal-500 bg-teal-50 dark:bg-teal-500/10';
    }

    return 'border-border';
});

const attachedCount = computed(() =>
    (result.value?.attached ?? []).reduce((sum, row) => sum + row.count, 0),
);
const attachedPosts = computed(() => result.value?.attached.length ?? 0);
const waitingCount = computed(() => result.value?.loose.length ?? 0);
const fullCount = computed(() => result.value?.full.length ?? 0);
const shownFailedNames = computed(() =>
    failedNames.value.slice(0, NAMES_SHOWN),
);
const hasWaiting = computed(() => waitingCount.value > 0);
const hasFull = computed(() => fullCount.value > 0);
const hasFailed = computed(() => filled(failedNames.value));

const progressWidth = computed(() => {
    const done = progress.value ?? 0;

    return `${(done / Math.max(images.value.length, 1)) * 100}%`;
});

const pickerClass = computed(() => {
    if (isBusy.value) {
        return 'pointer-events-none';
    }

    return '';
});

const hasNameProblem = ({ result }: NameProblem): boolean => {
    if (result.failure === null) {
        return false;
    }

    return true;
};

/**
 * The folder a file sat in, so two "banner.png" of different post folders are not the same image.
 */
const folderOf = (image: ImageFile): string => {
    const path = image.path ?? '';

    return path.slice(0, Math.max(path.lastIndexOf('/'), 0)).toLowerCase();
};

/**
 * Keeps the images whose name is new, as the server decides it (names compare without case): a name in the library
 * format is used once in the library; any other name only repeats within the same folder of the pick, since the post a
 * folder belongs to is known by the server only.
 */
const take = (files: ImageFile[]): void => {
    if (isUploading.value) {
        return;
    }

    const accepted = files.filter(({ file }) => isImage(file));
    const existing = new Set(
        props.existingNames.map((name) => name.toLowerCase()),
    );
    const seen = new Set<string>();
    const unique: ImageFile[] = [];
    const repeated: string[] = [];

    accepted.forEach((image) => {
        const name = image.file.name.toLowerCase();
        const inLibraryFormat =
            parseImageFileName(image.file.name).failure === null;
        const key = inLibraryFormat ? name : `${folderOf(image)}/${name}`;

        if ((inLibraryFormat && existing.has(name)) || seen.has(key)) {
            repeated.push(image.file.name);

            return;
        }

        seen.add(key);
        unique.push(image);
    });

    images.value = unique;
    duplicates.value = repeated;
    nameProblems.value = unique
        .map(({ file }) => ({
            name: file.name,
            result: parseImageFileName(file.name),
        }))
        .filter(hasNameProblem);
    skipped.value = files.length - accepted.length;
    result.value = null;
    failedNames.value = [];
};

/** Drops the images whose name does not follow the format from the pick; the rest can still be uploaded. */
const leaveOutBadNames = (): void => {
    const leftOut = new Set(nameProblems.value.map(({ name }) => name));

    images.value = images.value.filter(({ file }) => !leftOut.has(file.name));
    nameProblems.value = [];
};

const onPick = (event: Event): void => {
    const target = event.target as HTMLInputElement;
    take(fromInput(target.files));
    target.value = '';
};

const onDrop = async (event: DragEvent): Promise<void> => {
    over.value = false;

    if (isBusy.value) {
        return;
    }

    reading.value = true;

    try {
        take(await fromDrop(event.dataTransfer));
    } finally {
        reading.value = false;
    }
};

const markOver = (): void => {
    if (isBusy.value) {
        return;
    }

    over.value = true;
};

const markLeft = (): void => {
    over.value = false;
};

const start = async (): Promise<void> => {
    if (isUploading.value) {
        return;
    }

    const picked = images.value;
    const total: LibraryUploadResult = {
        attached: [],
        loose: [],
        full: [],
        duplicates: [],
        errors: [],
    };
    const failed: string[] = [];

    progress.value = 0;

    for (let offset = 0; offset < picked.length; offset += UPLOAD_CHUNK) {
        const chunk = picked.slice(offset, offset + UPLOAD_CHUNK);
        const part = await uploadLibraryImages(chunk, {
            onProgress: (done) => {
                progress.value = offset + done;
            },
        });

        mergeLibraryUpload(total, part);

        if (filled(part.errors)) {
            failed.push(...chunk.map(({ file }) => file.name));
        }
    }

    result.value = total;
    failedNames.value = failed;
    progress.value = null;
    images.value = [];
    duplicates.value = [];
    nameProblems.value = [];
    emit('uploaded');
};
</script>

<template>
    <section
        class="flex flex-col gap-3 rounded-xl border bg-card p-4"
        data-testid="library-upload"
    >
        <p class="text-sm text-muted-foreground">
            {{ $t('content_plans.library.intro') }}
        </p>

        <div
            class="flex flex-col items-center gap-3 rounded-lg border-2 border-dashed px-4 py-6 text-center text-sm transition"
            :class="dropClass"
            data-testid="library-drop"
            @dragover.prevent="markOver"
            @dragleave="markLeft"
            @drop.prevent="onDrop"
        >
            <IconLoader2
                v-if="reading"
                class="size-6 animate-spin text-teal-600"
            />
            <IconFolderOpen v-else class="size-6 text-teal-600" />
            <div class="flex flex-wrap items-center justify-center gap-2">
                <Button
                    as-child
                    variant="outline"
                    size="sm"
                    class="cursor-pointer"
                >
                    <label
                        :class="pickerClass"
                        data-testid="library-pick-folder"
                    >
                        <IconFolderUp class="size-4" />
                        {{ $t('content_plans.library.pick_folder') }}
                        <input
                            type="file"
                            multiple
                            webkitdirectory
                            class="sr-only"
                            :disabled="isBusy"
                            data-testid="library-folder-input"
                            @change="onPick"
                        />
                    </label>
                </Button>
                <Button
                    as-child
                    variant="outline"
                    size="sm"
                    class="cursor-pointer"
                >
                    <label
                        :class="pickerClass"
                        data-testid="library-pick-files"
                    >
                        <IconPhotoPlus class="size-4" />
                        {{ $t('content_plans.library.pick_files') }}
                        <input
                            type="file"
                            multiple
                            accept="image/jpeg,image/png,image/webp,image/gif"
                            class="sr-only"
                            :disabled="isBusy"
                            data-testid="library-files-input"
                            @change="onPick"
                        />
                    </label>
                </Button>
            </div>
            <span class="text-muted-foreground">{{
                $t('content_plans.library.drop')
            }}</span>
            <span class="text-xs text-muted-foreground">{{
                $t('content_plans.library.file_hint', { mb: String(maxMb) })
            }}</span>
        </div>

        <div
            v-if="isUploading"
            class="flex flex-col gap-2"
            data-testid="library-progress"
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
                    :style="{ width: progressWidth }"
                />
            </div>
        </div>

        <div
            v-if="showStart"
            class="flex flex-wrap items-center justify-between gap-2"
        >
            <span class="text-sm font-medium" data-testid="library-found">{{
                $t('content_plans.library.found', {
                    count: String(images.length),
                })
            }}</span>
            <Button
                size="sm"
                class="bg-teal-600 text-white hover:bg-teal-700"
                :disabled="!canStart"
                data-testid="library-start"
                @click="start"
            >
                {{
                    $t('content_plans.library.start', {
                        count: String(images.length),
                    })
                }}
            </Button>
        </div>
        <p v-if="showSkipped" class="text-xs text-muted-foreground">
            {{
                $t('content_plans.images.folder_skipped', {
                    count: String(skipped),
                    mb: String(maxMb),
                })
            }}
        </p>

        <div
            v-if="showDuplicates"
            class="flex flex-col gap-0.5 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-100"
            data-testid="library-duplicates"
        >
            <span>{{
                $t('content_plans.library.duplicates_found', {
                    count: String(duplicates.length),
                })
            }}</span>
            <span
                v-for="name in duplicateNames"
                :key="name"
                class="truncate text-xs"
                >{{ name }}</span
            >
        </div>

        <div
            v-if="showNameProblems"
            class="flex flex-col gap-1 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-100"
            data-testid="library-name-problems"
        >
            <span>{{
                $t('content_plans.library.name_problems_found', {
                    count: String(nameProblems.length),
                })
            }}</span>
            <span
                v-for="problem in shownNameProblems"
                :key="problem.name"
                class="flex flex-col text-xs"
                data-testid="library-name-problem"
            >
                <span class="truncate font-medium">{{ problem.name }}</span>
                <span>{{ imageFileNameProblem(problem.result, $t) }}</span>
            </span>
            <Button
                size="sm"
                variant="outline"
                class="mt-1 self-start"
                data-testid="library-leave-out"
                @click="leaveOutBadNames"
            >
                {{ $t('content_plans.library.leave_out') }}
            </Button>
        </div>

        <div
            v-if="result"
            class="flex flex-col gap-1.5 rounded-lg border border-teal-200 bg-teal-50 p-3 text-sm text-teal-900 dark:border-teal-500/30 dark:bg-teal-500/10 dark:text-teal-100"
            data-testid="library-result"
        >
            <span class="font-medium">{{
                $t('content_plans.library.result_title')
            }}</span>
            <span data-testid="library-result-attached">{{
                $t('content_plans.library.result_attached', {
                    count: String(attachedCount),
                    posts: String(attachedPosts),
                })
            }}</span>
            <ul class="flex flex-col gap-0.5 text-xs">
                <li v-for="row in result.attached" :key="row.item_id">
                    {{ attachedLine(row, $t) }}
                </li>
            </ul>
            <div
                v-if="hasWaiting"
                class="flex flex-col gap-0.5 text-amber-800 dark:text-amber-200"
                data-testid="library-result-waiting"
            >
                <span>{{
                    $t('content_plans.library.result_waiting', {
                        count: String(waitingCount),
                    })
                }}</span>
                <span
                    v-for="name in waitingNames"
                    :key="name"
                    class="truncate text-xs"
                    >{{ name }}</span
                >
            </div>
            <div
                v-if="hasResultDuplicates"
                class="flex flex-col gap-0.5 text-amber-800 dark:text-amber-200"
                data-testid="library-result-duplicates"
            >
                <span>{{
                    $t('content_plans.library.result_duplicates', {
                        count: String(resultDuplicates.length),
                    })
                }}</span>
                <span
                    v-for="name in resultDuplicateNames"
                    :key="name"
                    class="truncate text-xs"
                    >{{ name }}</span
                >
            </div>
            <span v-if="hasFull" class="text-amber-700">{{
                $t('content_plans.images.folder_full', {
                    count: String(fullCount),
                    max: String(maxPerPost),
                })
            }}</span>
            <div
                v-if="hasFailed"
                class="flex flex-col gap-0.5 text-red-600"
                data-testid="library-result-failed"
            >
                <span>{{
                    $t('content_plans.library.upload_failed', {
                        count: String(failedNames.length),
                    })
                }}</span>
                <span
                    v-for="name in shownFailedNames"
                    :key="name"
                    class="truncate text-xs"
                    >{{ name }}</span
                >
            </div>
        </div>
    </section>
</template>
