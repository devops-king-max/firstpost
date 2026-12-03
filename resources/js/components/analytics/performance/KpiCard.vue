<script setup lang="ts">
import { VisArea, VisLine, VisXYContainer } from '@unovis/vue';
import { computed } from 'vue';

import MetricDelta from '@/components/analytics/performance/MetricDelta.vue';
import {
    Tooltip,
    TooltipContent,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import { BRAND } from '@/lib/brandColors';
import { formatFullNumber } from '@/lib/utils';
import type { PerformanceMetric } from '@/types/performance';

export type KpiRow = {
    label: string;
    value: string;
    change?: number | null;
    inverse?: boolean;
};

const props = defineProps<{
    title: string;
    hint?: string;
    metric: PerformanceMetric;
    format?: (value: number | null) => string;
    suffix?: string;
    rows?: KpiRow[];
    spark?: (number | null)[];
    /** The card's sweep, from and to; defaults to turquoise into banana green. */
    accent?: [string, string];
    testId?: string;
}>();

const display = computed((): string => {
    const formatter = props.format ?? formatFullNumber;

    return formatter(props.metric.value);
});

type SparkPoint = { index: number; value: number };

const sparkData = computed((): SparkPoint[] =>
    (props.spark ?? []).map((value, index) => ({ index, value: value ?? 0 })),
);
const hasSpark = computed(() =>
    sparkData.value.some((point) => point.value > 0),
);
const x = (point: SparkPoint): number => point.index;
const y = (point: SparkPoint): number => point.value;
const sweep = computed(
    (): [string, string] => props.accent ?? [BRAND.turquoise, BRAND.banana],
);
const gradientId = computed(
    () => `fp-spark-${props.testId ?? props.title.length}`,
);
const svgDefs = computed(
    () => `
    <linearGradient id="${gradientId.value}-line" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="100%" y2="0">
        <stop offset="0%" stop-color="${sweep.value[0]}"/><stop offset="100%" stop-color="${sweep.value[1]}"/>
    </linearGradient>
    <linearGradient id="${gradientId.value}-area" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0%" stop-color="${sweep.value[1]}" stop-opacity="0.35"/><stop offset="100%" stop-color="${sweep.value[0]}" stop-opacity="0"/>
    </linearGradient>`,
);
const strip = computed(
    () => `linear-gradient(90deg, ${sweep.value[0]}, ${sweep.value[1]})`,
);
</script>

<template>
    <div
        class="relative flex flex-col gap-3 overflow-hidden rounded-xl border border-border-strong bg-card p-5 pt-6 transition hover:-translate-y-0.5 hover:shadow-md"
        :data-testid="testId"
    >
        <span
            class="absolute inset-x-0 top-0 h-1"
            :style="{ background: strip }"
            aria-hidden="true"
        />
        <div class="flex items-center justify-between gap-2">
            <Tooltip v-if="hint">
                <TooltipTrigger as-child>
                    <h3
                        class="cursor-help text-base font-semibold decoration-dotted underline-offset-4 hover:underline"
                    >
                        {{ title }}
                    </h3>
                </TooltipTrigger>
                <TooltipContent class="max-w-64">{{ hint }}</TooltipContent>
            </Tooltip>
            <h3 v-else class="text-base font-semibold">{{ title }}</h3>
            <span
                class="size-2.5 shrink-0 rounded-full"
                :style="{ background: strip }"
                aria-hidden="true"
            />
        </div>
        <div class="flex items-end justify-between gap-4">
            <div class="flex items-baseline gap-2">
                <span
                    class="text-3xl font-semibold tabular-nums"
                    data-testid="kpi-value"
                >
                    {{ display
                    }}<span
                        v-if="suffix && metric.value !== null"
                        class="text-xl"
                        >{{ suffix }}</span
                    >
                </span>
                <MetricDelta :change="metric.change" />
            </div>
            <div v-if="hasSpark" class="h-10 w-28 shrink-0">
                <VisXYContainer
                    :data="sparkData"
                    :height="40"
                    :padding="{ top: 2, bottom: 2 }"
                    :svg-defs="svgDefs"
                >
                    <VisArea
                        :x="x"
                        :y="y"
                        :color="`url(#${gradientId}-area)`"
                        :opacity="1"
                    />
                    <VisLine
                        :x="x"
                        :y="y"
                        :color="`url(#${gradientId}-line)`"
                        :line-width="2"
                    />
                </VisXYContainer>
            </div>
        </div>
        <dl
            v-if="rows?.length"
            class="flex flex-col gap-1.5 border-t border-border pt-3 text-sm"
        >
            <div
                v-for="row in rows"
                :key="row.label"
                class="flex items-center justify-between gap-2"
            >
                <dt class="text-muted-foreground">{{ row.label }}</dt>
                <dd class="flex items-center gap-2 font-medium tabular-nums">
                    {{ row.value }}
                    <MetricDelta
                        v-if="row.change !== undefined"
                        :change="row.change"
                        :inverse="row.inverse"
                    />
                </dd>
            </div>
        </dl>
    </div>
</template>
