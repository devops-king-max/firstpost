<script setup lang="ts">
import { computed } from 'vue';

import { Badge } from '@/components/ui/badge';
import {
    getPostStatusConfig,
    type PostDisplayStatus,
} from '@/composables/usePostStatus';

/**
 * A post's status as a badge: its color, icon and short label come from
 * `usePostStatus`. `compact` is the smaller badge of a dense card (the board);
 * the label is the same at both sizes.
 */
const props = withDefaults(
    defineProps<{
        status: PostDisplayStatus;
        compact?: boolean;
    }>(),
    { compact: false },
);

const config = computed(() => getPostStatusConfig(props.status));

/**
 * The status tag colours of the FirstPost look, laid over the badge variant:
 * draft muted, pending approval info, scheduled brand, published success,
 * failed critical. The in-flight statuses keep their variant's colour.
 */
const STATUS_TONES: Partial<Record<PostDisplayStatus, string>> = {
    draft: 'bg-secondary text-muted-foreground',
    pending_approval: 'bg-info-subtle text-info-text',
    scheduled: 'bg-primary-subtle text-primary-text',
    published: 'bg-success-subtle text-success-text',
    failed: 'bg-critical-subtle text-destructive-text dark:bg-critical-subtle',
    deleted_on_network:
        'bg-critical-subtle text-destructive-text dark:bg-critical-subtle',
};

const toneClass = computed((): string => STATUS_TONES[props.status] ?? '');

const sizeClass = computed((): string => {
    if (props.compact) {
        return 'h-5 gap-1 px-1.5 [&>svg]:size-3.5';
    }

    return 'h-6 gap-1 px-2 [&>svg]:size-4';
});
</script>

<template>
    <Badge :variant="config.variant" :class="[sizeClass, toneClass]">
        <component
            :is="config.icon"
            :class="config.iconClass"
            aria-hidden="true"
        />
        {{ $t(config.labelKey) }}
    </Badge>
</template>
