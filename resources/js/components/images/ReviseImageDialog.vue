<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';

import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Textarea } from '@/components/ui/textarea';
import { revise } from '@/routes/app/images';
import type { AiImage } from '@/types/ai-image';

const open = defineModel<boolean>('open', { default: false });

const props = defineProps<{
    image: AiImage | null;
}>();

const form = useForm({ prompt: '' });

watch(open, () => {
    form.reset();
    form.clearErrors();
});

const close = (): void => {
    open.value = false;
};

const submit = (): void => {
    if (props.image === null) {
        return;
    }

    form.post(revise.url(props.image.id), {
        reset: ['images'],
        onSuccess: close,
    });
};
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent class="sm:max-w-lg" data-testid="revise-image-dialog">
            <DialogHeader>
                <DialogTitle>{{ $t('images.revise_title') }}</DialogTitle>
                <DialogDescription>
                    {{ $t('images.revise_description') }}
                </DialogDescription>
            </DialogHeader>
            <form class="grid gap-4" @submit.prevent="submit">
                <div class="grid gap-2">
                    <Textarea
                        v-model="form.prompt"
                        class="min-h-24"
                        :aria-label="$t('images.revise_title')"
                        :placeholder="$t('images.revise_placeholder')"
                        data-testid="revise-image-prompt"
                    />
                    <InputError :message="form.errors.prompt" />
                </div>
                <DialogFooter>
                    <Button type="button" variant="outline" @click="close">
                        {{ $t('common.cancel') }}
                    </Button>
                    <Button
                        type="submit"
                        :loading="form.processing"
                        data-testid="revise-image-submit"
                    >
                        {{ $t('images.revise_submit') }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
