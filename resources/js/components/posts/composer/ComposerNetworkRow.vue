<script setup lang="ts">
import { IconAlertTriangle } from '@tabler/icons-vue';

import PlatformLogo from '@/components/PlatformLogo.vue';
import { Badge } from '@/components/ui/badge';

defineProps<{
    platform: string;
    anchorId: string;
    text: string;
    issueCount: number;
    issueLabel: string;
}>();

const emit = defineEmits<{ open: [] }>();
</script>

<template>
    <button
        type="button"
        :data-testid="`composer-expand-${anchorId}`"
        class="flex min-h-[50px] w-full items-center gap-3 rounded-xl border bg-card px-3 py-1 text-start transition-control hover:bg-accent"
        @click="emit('open')"
    >
        <PlatformLogo :platform="platform" :size="24" class="shrink-0" />
        <span class="min-w-0 flex-1 truncate text-sm text-muted-foreground">{{
            text
        }}</span>
        <Badge
            v-if="issueCount > 0"
            variant="warning"
            :data-testid="`composer-issues-${anchorId}`"
            :aria-label="issueLabel"
        >
            <IconAlertTriangle />
            {{ issueCount }}
        </Badge>
    </button>
</template>
