<script setup lang="ts">
import { router, useHttp } from '@inertiajs/vue3';
import { IconLoader2, IconSparkles } from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { ref, watch } from 'vue';

import { Button } from '@/components/ui/button';
import { useAiImages } from '@/composables/images/useAiImages';
import { extractErrorMessage } from '@/lib/httpError';
import type { AiImage } from '@/types/ai-image';
import type { PlanItem } from '@/types/content-plan';

const props = defineProps<{ item: PlanItem }>();

const SIZES = ['square', 'portrait', 'story', 'landscape'] as const;

const size = ref<(typeof SIZES)[number]>('square');
const drawn = ref<AiImage | null>(null);
const error = ref<string | null>(null);
const attaching = ref(false);

const http = useHttp<{ size: string }, AiImage>({ size: 'square' });
const { images } = useAiImages(() => (drawn.value ? [drawn.value] : []));

watch(
    () => props.item.id,
    () => {
        http.cancel();
        drawn.value = null;
        error.value = null;
    },
);

const generate = async (): Promise<void> => {
    const itemId = props.item.id;
    error.value = null;
    drawn.value = null;
    http.size = size.value;

    try {
        const image = await http.post(`/content-plan-items/${itemId}/ai-images`);

        if (itemId === props.item.id) {
            drawn.value = image;
        }
    } catch (exception) {
        error.value =
            extractErrorMessage(exception) ?? trans('images.failed');
    }
};

const use = (image: AiImage): void => {
    error.value = null;
    attaching.value = true;
    router.post(
        `/content-plan-items/${props.item.id}/ai-images/${image.id}`,
        {},
        {
            preserveScroll: true,
            preserveState: true,
            only: ['plan', 'flash'],
            onSuccess: () => {
                drawn.value = null;
            },
            onError: (bag) => {
                error.value = Object.values(bag)[0] ?? null;
            },
            onFinish: () => {
                attaching.value = false;
            },
        },
    );
};
</script>

<template>
    <div class="flex flex-col gap-2" data-testid="plan-item-ai-image">
        <div class="flex flex-wrap items-center gap-2">
            <Button
                type="button"
                size="sm"
                :disabled="http.processing || images[0]?.status === 'generating'"
                data-testid="plan-item-ai-image-generate"
                @click="generate"
            >
                <IconSparkles class="size-4" aria-hidden="true" />
                {{ $t('content_plans.images.ai_button') }}
            </Button>
            <select
                v-model="size"
                class="h-8 rounded-md border bg-card px-2 text-sm"
                :aria-label="$t('images.size_label')"
                data-testid="plan-item-ai-image-size"
            >
                <option v-for="value in SIZES" :key="value" :value="value">
                    {{ $t(`images.sizes.${value}`) }}
                </option>
            </select>
        </div>

        <template v-for="image in images" :key="image.id">
            <p
                v-if="image.status === 'generating'"
                class="flex items-center gap-2 text-sm text-muted-foreground"
            >
                <IconLoader2 class="size-4 animate-spin" aria-hidden="true" />
                {{ $t('images.generating') }}
            </p>
            <p
                v-else-if="image.status === 'failed'"
                class="text-sm text-red-600"
            >
                {{ $t('images.failed') }}
            </p>
            <div v-else-if="image.url" class="flex flex-col items-start gap-2">
                <img
                    :src="image.url"
                    alt=""
                    class="max-h-72 rounded-md border"
                />
                <Button
                    type="button"
                    size="sm"
                    variant="outline"
                    :disabled="attaching"
                    data-testid="plan-item-ai-image-use"
                    @click="use(image)"
                >
                    {{ $t('content_plans.images.ai_use') }}
                </Button>
            </div>
        </template>
        <p v-if="error" class="text-sm text-red-600">{{ error }}</p>
    </div>
</template>
