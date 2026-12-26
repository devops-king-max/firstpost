<script setup lang="ts">
import {
    IconShare2,
    IconSquarePlus,
    IconSquareRoundedCheck,
} from '@tabler/icons-vue';

import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { useInstallApp } from '@/composables/useInstallApp';

const { isGuideOpen, closeGuide } = useInstallApp();

const steps = [
    { key: 'share', icon: IconShare2 },
    { key: 'add', icon: IconSquarePlus },
    { key: 'confirm', icon: IconSquareRoundedCheck },
];

const handleOpenChange = (opened: boolean): void => {
    if (!opened) {
        closeGuide();
    }
};
</script>

<template>
    <Dialog :open="isGuideOpen" @update:open="handleOpenChange">
        <DialogContent class="sm:max-w-md" data-testid="install-app-guide">
            <DialogHeader>
                <DialogTitle>{{ $t('install_app.guide.title') }}</DialogTitle>
                <DialogDescription>
                    {{ $t('install_app.guide.description') }}
                </DialogDescription>
            </DialogHeader>

            <ol class="flex flex-col gap-3">
                <li
                    v-for="step in steps"
                    :key="step.key"
                    class="flex items-center gap-3 text-sm"
                    :data-testid="`install-app-step-${step.key}`"
                >
                    <span
                        class="flex size-9 shrink-0 items-center justify-center rounded-md border border-border bg-muted"
                    >
                        <component :is="step.icon" class="size-5" />
                    </span>
                    {{ $t(`install_app.guide.steps.${step.key}`) }}
                </li>
            </ol>

            <p class="text-sm text-muted-foreground">
                {{ $t('install_app.guide.safari') }}
            </p>

            <DialogFooter>
                <Button
                    type="button"
                    data-testid="install-app-guide-close"
                    @click="closeGuide"
                >
                    {{ $t('common.close') }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
