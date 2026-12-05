<script setup lang="ts">
import {
    IconAlertTriangle,
    IconBulb,
    IconCircleCheck,
} from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { computed } from 'vue';

import { BRAND } from '@/lib/brandColors';
import type { PerformanceInsight } from '@/types/performance';

const props = defineProps<{ insights: PerformanceInsight[] }>();

/** Words the figures of a finding: weekdays, formats and goals are named in the viewer's language. */
const sentence = (insight: PerformanceInsight): string => {
    const params: Record<string, string> = {};

    for (const [name, value] of Object.entries(insight.params)) {
        params[name] = String(
            typeof value === 'number'
                ? Number(value).toLocaleString(undefined, {
                      maximumFractionDigits: 1,
                  })
                : value,
        );
    }

    if ('weekday' in insight.params) {
        params.day = trans(
            `performance.charts.weekdays_long.${insight.params.weekday}`,
        );
    }

    if ('type' in insight.params) {
        const key = `performance.formats.${insight.params.type}`;
        const label = trans(key);
        params.format = label === key ? String(insight.params.type) : label;
    }

    if ('metric' in insight.params) {
        params.goal = trans(
            `performance.goals.metrics.${insight.params.metric}`,
        );
    }

    return trans(`performance.insights.${insight.key}`, params);
};

const tone = {
    good: { icon: IconCircleCheck, color: BRAND.emerald, bg: BRAND.bananaSoft },
    warn: { icon: IconAlertTriangle, color: BRAND.pink, bg: BRAND.pinkTint },
    info: { icon: IconBulb, color: BRAND.tealDark, bg: BRAND.tealSoft },
} as const;

const rows = computed(() =>
    props.insights.map((insight) => ({
        ...insight,
        text: sentence(insight),
        ...tone[insight.level],
    })),
);
</script>

<template>
    <ul class="grid gap-2 md:grid-cols-2" data-testid="performance-insights">
        <li
            v-for="row in rows"
            :key="row.key"
            class="flex items-start gap-3 rounded-lg px-3.5 py-3 text-sm"
            :style="{ background: row.bg }"
            :data-level="row.level"
        >
            <component
                :is="row.icon"
                class="mt-0.5 size-5 shrink-0"
                :style="{ color: row.color }"
            />
            <span class="text-foreground">{{ row.text }}</span>
        </li>
    </ul>
</template>
