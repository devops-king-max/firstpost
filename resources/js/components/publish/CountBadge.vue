<script setup lang="ts">
import { computed } from 'vue';

import { Badge } from '@/components/ui/badge';
import { formatNumberCompact } from '@/lib/utils';

const props = defineProps<{
    count: number;
    /** The open tab's or the note thread's count wears the primary tint. */
    selected?: boolean;
    /** Shows the number as typed once it passes this ("99+"), instead of compacting it. */
    max?: number;
}>();

const label = computed((): string => {
    if (props.max !== undefined && props.count > props.max) {
        return `${props.max}+`;
    }

    return formatNumberCompact(props.count);
});

const tint = computed((): string => {
    if (props.selected) {
        return 'bg-primary-selected text-primary-text';
    }

    return 'text-foreground';
});
</script>

<template>
    <Badge
        variant="secondary"
        class="min-w-4.5 rounded-full px-1 tabular-nums"
        :class="tint"
        >{{ label }}</Badge
    >
</template>
