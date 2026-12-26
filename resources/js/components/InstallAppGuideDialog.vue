<script setup lang="ts">
import {
    IconBrandChrome,
    IconDotsVertical,
    IconDownload,
    IconShare2,
    IconSquarePlus,
    IconSquareRoundedCheck,
} from '@tabler/icons-vue';
import { computed } from 'vue';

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

const { guide, isGuideOpen, closeGuide } = useInstallApp();

/** The lang keys stay keys here and are resolved by `$t` in the template (see `.ai/rules/js.md`). */
const GUIDES = {
    apple: {
        title: 'install_app.guide.title',
        description: 'install_app.guide.description',
        hint: 'install_app.guide.safari',
        steps: [
            {
                key: 'share',
                icon: IconShare2,
                label: 'install_app.guide.steps.share',
            },
            {
                key: 'add',
                icon: IconSquarePlus,
                label: 'install_app.guide.steps.add',
            },
            {
                key: 'confirm',
                icon: IconSquareRoundedCheck,
                label: 'install_app.guide.steps.confirm',
            },
        ],
    },
    android: {
        title: 'install_app.android_guide.title',
        description: 'install_app.android_guide.description',
        hint: 'install_app.android_guide.installed',
        steps: [
            {
                key: 'menu',
                icon: IconDotsVertical,
                label: 'install_app.android_guide.steps.menu',
            },
            {
                key: 'chrome',
                icon: IconBrandChrome,
                label: 'install_app.android_guide.steps.chrome',
            },
            {
                key: 'install',
                icon: IconDownload,
                label: 'install_app.android_guide.steps.install',
            },
        ],
    },
};

const content = computed(() => {
    if (guide.value === 'android') {
        return GUIDES.android;
    }

    return GUIDES.apple;
});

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
                <DialogTitle>{{ $t(content.title) }}</DialogTitle>
                <DialogDescription>
                    {{ $t(content.description) }}
                </DialogDescription>
            </DialogHeader>

            <ol class="flex flex-col gap-3">
                <li
                    v-for="step in content.steps"
                    :key="step.key"
                    class="flex items-center gap-3 text-sm"
                    :data-testid="`install-app-step-${step.key}`"
                >
                    <span
                        class="flex size-9 shrink-0 items-center justify-center rounded-md border border-border bg-muted"
                    >
                        <component :is="step.icon" class="size-5" />
                    </span>
                    {{ $t(step.label) }}
                </li>
            </ol>

            <p class="text-sm text-muted-foreground">
                {{ $t(content.hint) }}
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
