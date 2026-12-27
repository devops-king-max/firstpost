<script setup lang="ts">
import { router, useHttp } from '@inertiajs/vue3';
import {
    IconAlertTriangle,
    IconDownload,
    IconPencil,
    IconSend,
    IconTrash,
} from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { computed, ref } from 'vue';
import { toast } from 'vue-sonner';

import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { openPostComposer } from '@/composables/useGlobalPostComposer';
import { copy, download, retry } from '@/routes/app/images';
import type { AiImage } from '@/types/ai-image';
import type { MediaItem } from '@/types/media';

const props = defineProps<{
    image: AiImage;
}>();

const emit = defineEmits<{
    revise: [image: AiImage];
    delete: [image: AiImage];
}>();

const copyHttp = useHttp<Record<string, never>, MediaItem>({});
const retrying = ref(false);

const isReady = computed((): boolean => props.image.status === 'ready');
const isFailed = computed((): boolean => props.image.status === 'failed');

const reviseImage = (): void => {
    emit('revise', props.image);
};

const deleteImage = (): void => {
    emit('delete', props.image);
};

const retryImage = (): void => {
    router.post(
        retry.url(props.image.id),
        {},
        {
            preserveScroll: true,
            reset: ['images'],
            onStart: () => {
                retrying.value = true;
            },
            onFinish: () => {
                retrying.value = false;
            },
        },
    );
};

const useInPost = async (): Promise<void> => {
    const answer = await copyHttp
        .post(copy.url(props.image.id))
        .catch(() => null);

    if (answer === null) {
        toast.error(trans('images.copy_failed'));

        return;
    }

    openPostComposer({
        draft: {
            content: '',
            media: [answer],
            scheduled_at: null,
            label_ids: [],
        },
    });
};
</script>

<template>
    <article
        class="flex min-w-0 flex-col overflow-hidden rounded-xl border bg-card"
        :data-testid="`ai-image-${image.id}`"
        :data-status="image.status"
    >
        <div class="flex aspect-square items-center justify-center bg-muted">
            <img
                v-if="isReady"
                :src="image.url ?? undefined"
                :alt="image.prompt"
                :width="image.width"
                :height="image.height"
                loading="lazy"
                class="size-full object-contain"
                data-testid="ai-image-picture"
            />
            <div
                v-else-if="isFailed"
                class="flex flex-col items-center gap-3 p-4 text-center text-sm text-muted-foreground"
                role="alert"
            >
                <IconAlertTriangle class="size-6 text-destructive" />
                {{ $t('images.failed') }}
                <Button
                    variant="outline"
                    size="sm"
                    :loading="retrying"
                    data-testid="ai-image-retry"
                    @click="retryImage"
                >
                    {{ $t('images.retry') }}
                </Button>
            </div>
            <div
                v-else
                class="flex flex-col items-center gap-3 p-4 text-center text-sm text-muted-foreground"
                role="status"
            >
                <Spinner class="size-6" />
                {{ $t('images.generating') }}
            </div>
        </div>

        <div class="flex flex-1 flex-col justify-between gap-3 p-3">
            <p class="line-clamp-2 text-sm" :title="image.prompt">
                {{ image.prompt }}
            </p>
            <div class="flex items-center gap-1">
                <template v-if="isReady">
                    <Button
                        size="sm"
                        :loading="copyHttp.processing"
                        data-testid="ai-image-use"
                        @click="useInPost"
                    >
                        <IconSend class="size-4" />
                        {{ $t('images.use_in_post') }}
                    </Button>
                    <Button
                        variant="ghost"
                        size="icon"
                        :title="$t('images.revise')"
                        :aria-label="$t('images.revise')"
                        data-testid="ai-image-revise"
                        @click="reviseImage"
                    >
                        <IconPencil class="size-4" />
                    </Button>
                    <Button
                        variant="ghost"
                        size="icon"
                        as-child
                        :title="$t('images.download')"
                    >
                        <a
                            :href="download.url(image.id)"
                            :aria-label="$t('images.download')"
                            data-testid="ai-image-download"
                        >
                            <IconDownload class="size-4" />
                        </a>
                    </Button>
                </template>
                <Button
                    v-if="image.can_delete"
                    variant="ghost"
                    size="icon"
                    class="ms-auto"
                    :title="$t('images.delete')"
                    :aria-label="$t('images.delete')"
                    data-testid="ai-image-delete"
                    @click="deleteImage"
                >
                    <IconTrash class="size-4" />
                </Button>
            </div>
        </div>
    </article>
</template>
