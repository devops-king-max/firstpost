<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { IconSparkles } from '@tabler/icons-vue';

import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { store } from '@/routes/app/images';
import type { AiImageSize } from '@/types/ai-image';

const props = defineProps<{
    sizes: AiImageSize[];
}>();

const form = useForm({
    prompt: '',
    size: props.sizes[0].value,
});

const chooseSize = (size: AiImageSize): void => {
    form.size = size.value;
};

const isChosen = (size: AiImageSize): boolean => form.size === size.value;

const submit = (): void => {
    form.post(store.url(), {
        preserveScroll: true,
        reset: ['images'],
        onSuccess: () => {
            form.reset('prompt');
        },
    });
};
</script>

<template>
    <form
        class="grid gap-4 rounded-xl border bg-card p-4"
        data-testid="image-prompt-form"
        @submit.prevent="submit"
    >
        <div class="grid gap-2">
            <Label for="image-prompt">{{ $t('images.prompt_label') }}</Label>
            <Textarea
                id="image-prompt"
                v-model="form.prompt"
                class="min-h-24"
                :placeholder="$t('images.prompt_placeholder')"
                data-testid="image-prompt"
            />
            <InputError :message="form.errors.prompt" />
        </div>

        <div class="flex flex-wrap items-end justify-between gap-4">
            <div
                class="flex flex-wrap gap-2"
                role="radiogroup"
                :aria-label="$t('images.size_label')"
            >
                <button
                    v-for="size in sizes"
                    :key="size.value"
                    type="button"
                    role="radio"
                    :aria-checked="isChosen(size)"
                    :data-testid="`image-size-${size.value}`"
                    class="flex h-9 items-center gap-2 rounded-md border px-3 text-sm font-medium transition-control hover:bg-accent aria-checked:border-primary aria-checked:bg-primary-subtle aria-checked:text-primary-text"
                    @click="chooseSize(size)"
                >
                    <span
                        class="h-4 rounded-[2px] border border-current"
                        :style="{
                            aspectRatio: `${size.width} / ${size.height}`,
                        }"
                        aria-hidden="true"
                    />
                    {{ $t(`images.sizes.${size.value}`) }}
                </button>
            </div>

            <Button
                type="submit"
                :loading="form.processing"
                data-testid="image-submit"
            >
                <IconSparkles class="size-4" />
                {{ $t('images.submit') }}
            </Button>
        </div>
    </form>
</template>
