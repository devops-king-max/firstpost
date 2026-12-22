<script setup lang="ts">
import { CurveType } from '@unovis/ts';
import {
    VisArea,
    VisAxis,
    VisCrosshair,
    VisLine,
    VisTooltip,
    VisXYContainer,
} from '@unovis/vue';
import { computed } from 'vue';

import MetricDelta from '@/components/analytics/performance/MetricDelta.vue';
import date from '@/date';
import { BRAND } from '@/lib/brandColors';
import { isNumber } from '@/lib/helpers';
import { formatFullNumber, formatNumberCompact } from '@/lib/utils';
import type {
    PerformanceChatChart,
    PerformanceChatChartRow,
} from '@/types/performance';

const props = defineProps<{ chart: PerformanceChatChart }>();

const PERCENT = '%';

const isPercent = computed((): boolean => props.chart.unit === PERCENT);

/** A percent sign sits next to each value; any other unit is named once, beside the title. */
const unitLabel = computed((): string | null => {
    if (isPercent.value) {
        return null;
    }

    return props.chart.unit;
});

/** The bar a full width stands for: 100 for shares and goals, else the biggest value. */
const barScale = computed((): number => {
    const largest = Math.max(...props.chart.rows.map((row) => row.value ?? 0));

    if (isPercent.value) {
        return Math.max(largest, 100);
    }

    return Math.max(largest, 1);
});

const width = (value: number | null | undefined, scale: number): string => {
    if (!isNumber(value) || value <= 0) {
        return '0%';
    }

    return `${Math.max((value / scale) * 100, 2)}%`;
};

const barWidth = (row: PerformanceChatChartRow): string =>
    width(row.value, barScale.value);

const compareScale = (row: PerformanceChatChartRow): number =>
    Math.max(row.value ?? 0, row.previous ?? 0, 1);

const currentWidth = (row: PerformanceChatChartRow): string =>
    width(row.value, compareScale(row));

const previousWidth = (row: PerformanceChatChartRow): string =>
    width(row.previous, compareScale(row));

const changeOf = (row: PerformanceChatChartRow): number | null => {
    if (!isNumber(row.change)) {
        return null;
    }

    return row.change;
};

const valueLabel = (row: PerformanceChatChartRow): string => {
    if (isPercent.value) {
        return `${formatFullNumber(row.value)}%`;
    }

    return formatFullNumber(row.value);
};

type Point = { index: number; date: string; value: number };

/** A day without a reading is left out, never drawn as zero. */
const points = computed((): Point[] =>
    props.chart.rows.flatMap((row, index) => {
        if (!isNumber(row.value)) {
            return [];
        }

        return [{ index, date: row.label, value: row.value }];
    }),
);

const x = (point: Point): number => point.index;
const y = (point: Point): number => point.value;

const dayTick = (tick: number): string => {
    const row = props.chart.rows[Math.round(tick)];

    if (!row) {
        return '';
    }

    return date.formatMonthDay(row.label);
};

const valueTick = (tick: number): string => formatNumberCompact(tick);

const tooltip = (point: Point): string =>
    `<div style="font-size:12px">${date.formatMonthDay(point.date)}: <b>${formatFullNumber(point.value)}</b></div>`;
</script>

<template>
    <figure
        class="flex flex-col gap-3 rounded-lg border border-border-strong bg-card p-3"
        :data-testid="`performance-chat-chart-${chart.type}`"
    >
        <figcaption class="flex items-baseline justify-between gap-2 text-xs">
            <span class="font-semibold">{{ chart.title }}</span>
            <span v-if="unitLabel" class="text-right text-muted-foreground">
                {{ unitLabel }}
            </span>
        </figcaption>

        <ul v-if="chart.kind === 'compare'" class="flex flex-col gap-3">
            <li v-for="row in chart.rows" :key="row.label">
                <div class="mb-1 flex items-center justify-between gap-2">
                    <span class="text-xs text-muted-foreground">
                        {{ row.label }}
                    </span>
                    <span class="flex items-center gap-1.5 text-sm">
                        <b>{{ formatFullNumber(row.value) }}</b>
                        <span class="text-xs text-muted-foreground">
                            / {{ formatFullNumber(row.previous) }}
                        </span>
                        <MetricDelta :change="changeOf(row)" />
                    </span>
                </div>
                <div
                    class="h-2 rounded-full"
                    :style="{
                        width: currentWidth(row),
                        background: BRAND.turquoise,
                    }"
                />
                <div
                    class="mt-1 h-1.5 rounded-full bg-muted-foreground/40"
                    :style="{ width: previousWidth(row) }"
                />
            </li>
        </ul>

        <VisXYContainer
            v-else-if="chart.kind === 'line'"
            :data="points"
            :height="140"
            :padding="{ top: 8, right: 8 }"
        >
            <VisArea
                :curve-type="CurveType.MonotoneX"
                :x="x"
                :y="y"
                :color="BRAND.turquoise"
                :opacity="0.15"
            />
            <VisLine
                :curve-type="CurveType.MonotoneX"
                :x="x"
                :y="y"
                :color="BRAND.turquoise"
                :line-width="2"
            />
            <VisAxis
                type="x"
                :tick-format="dayTick"
                :num-ticks="4"
                :grid-line="false"
                :domain-line="false"
            />
            <VisAxis
                type="y"
                :tick-format="valueTick"
                :num-ticks="3"
                :domain-line="false"
            />
            <VisCrosshair :template="tooltip" :color="BRAND.turquoise" />
            <VisTooltip />
        </VisXYContainer>

        <ul v-else class="flex flex-col gap-2">
            <li v-for="(row, index) in chart.rows" :key="index">
                <div class="mb-1 flex items-baseline justify-between gap-2">
                    <span class="min-w-0 truncate text-xs" :title="row.label">
                        {{ row.label }}
                    </span>
                    <b class="shrink-0 text-xs">{{ valueLabel(row) }}</b>
                </div>
                <div class="h-2 overflow-hidden rounded-full bg-muted">
                    <div
                        class="h-full rounded-full"
                        :style="{
                            width: barWidth(row),
                            background: BRAND.turquoise,
                        }"
                    />
                </div>
            </li>
        </ul>
    </figure>
</template>
