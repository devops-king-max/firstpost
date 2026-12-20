<script setup lang="ts">
import {
    IconAlertTriangle,
    IconHelpCircle,
    IconPencil,
} from '@tabler/icons-vue';
import { computed, ref, watch, type Component } from 'vue';

import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { useAppDialogHost } from '@/composables/useAppDialog';
import { blank } from '@/lib/helpers';

const { current, answerConfirm, answerPrompt } = useAppDialogHost();

const promptValue = ref('');

watch(current, (request) => {
    if (request?.kind === 'prompt') {
        promptValue.value = request.initialValue;
    }
});

const isOpen = computed((): boolean => current.value !== null);

const isPrompt = computed((): boolean => current.value?.kind === 'prompt');

const isDestructive = computed((): boolean => {
    if (current.value === null) {
        return false;
    }

    return current.value.action === 'delete';
});

const message = computed((): string => {
    if (current.value === null) {
        return '';
    }

    return current.value.message;
});

const actionKey = computed((): string => {
    if (current.value === null) {
        return 'common.dialog.continue';
    }

    return `common.dialog.${current.value.action}`;
});

const icon = computed((): Component => {
    if (isPrompt.value) {
        return IconPencil;
    }

    if (isDestructive.value) {
        return IconAlertTriangle;
    }

    return IconHelpCircle;
});

const iconTileClass = computed((): string => {
    if (isDestructive.value) {
        return 'bg-critical/15 text-destructive ring-critical/25';
    }

    return 'bg-primary-subtle text-primary-text ring-primary/20';
});

const actionVariant = computed((): 'destructive' | 'default' => {
    if (isDestructive.value) {
        return 'destructive';
    }

    return 'default';
});

const isPromptEmpty = computed((): boolean => blank(promptValue.value));

/** A prompt cannot be saved empty; a confirmation always can. */
const isActionDisabled = computed((): boolean => {
    if (!isPrompt.value) {
        return false;
    }

    return isPromptEmpty.value;
});

const cancel = (): void => {
    if (isPrompt.value) {
        answerPrompt(null);

        return;
    }

    answerConfirm(false);
};

const accept = (): void => {
    if (!isPrompt.value) {
        answerConfirm(true);

        return;
    }

    if (isPromptEmpty.value) {
        return;
    }

    answerPrompt(promptValue.value.trim());
};

const onOpenChange = (open: boolean): void => {
    if (!open) {
        cancel();
    }
};
</script>

<template>
    <Dialog :open="isOpen" @update:open="onOpenChange">
        <DialogContent
            class="gap-5 sm:max-w-md"
            :show-close-button="false"
            data-testid="app-dialog"
        >
            <DialogHeader class="flex-row items-start gap-3 text-start">
                <span
                    class="flex size-10 shrink-0 items-center justify-center rounded-xl ring-4"
                    :class="iconTileClass"
                    aria-hidden="true"
                >
                    <component :is="icon" class="size-5" />
                </span>
                <DialogTitle
                    class="pt-2 text-base leading-snug font-medium whitespace-pre-line"
                    data-testid="app-dialog-message"
                >
                    {{ message }}
                </DialogTitle>
            </DialogHeader>

            <form
                v-if="isPrompt"
                class="ps-13"
                data-testid="app-dialog-form"
                @submit.prevent="accept"
            >
                <Input
                    v-model="promptValue"
                    autofocus
                    data-testid="app-dialog-input"
                />
            </form>

            <DialogFooter class="gap-2">
                <Button
                    variant="outline"
                    data-testid="app-dialog-cancel"
                    @click="cancel"
                >
                    {{ $t('common.cancel') }}
                </Button>
                <Button
                    :variant="actionVariant"
                    :disabled="isActionDisabled"
                    data-testid="app-dialog-confirm"
                    @click="accept"
                >
                    {{ $t(actionKey) }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
