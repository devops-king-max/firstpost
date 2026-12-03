<script setup lang="ts">
import { IconArrowDownRight, IconArrowUpRight } from '@tabler/icons-vue';
import { computed } from 'vue';

const props = defineProps<{
    change: number | null;
    /** For metrics where going down is good (unfollows). */
    inverse?: boolean;
}>();

const tone = computed((): 'up' | 'down' | 'flat' => {
    if (props.change === null || props.change === 0) {
        return 'flat';
    }

    const good = props.change > 0 !== Boolean(props.inverse);

    return good ? 'up' : 'down';
});

const label = computed((): string => {
    if (props.change === null) {
        return '--';
    }

    return `${Math.abs(props.change).toLocaleString(undefined, { maximumFractionDigits: 1 })}%`;
});
</script>

<template>
    <span
        class="inline-flex items-center gap-0.5 rounded-full px-1.5 py-0.5 text-xs font-semibold"
        :class="{
            'bg-[#F3F9DD] text-[#01A36C] dark:bg-lime-950 dark:text-lime-300':
                tone === 'up',
            'bg-[#FDEAF4] text-[#DF0689] dark:bg-pink-950 dark:text-pink-300':
                tone === 'down',
            'text-muted-foreground': tone === 'flat',
        }"
        data-testid="metric-delta"
    >
        <IconArrowUpRight v-if="change !== null && change > 0" class="size-4" />
        <IconArrowDownRight
            v-else-if="change !== null && change < 0"
            class="size-4"
        />
        {{ label }}
    </span>
</template>
