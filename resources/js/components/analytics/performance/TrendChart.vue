<script setup lang="ts">
import { CurveType } from '@unovis/ts';
import {
    VisArea,
    VisAxis,
    VisCrosshair,
    VisLine,
    VisScatter,
    VisTooltip,
    VisXYContainer,
} from '@unovis/vue';
import { trans } from 'laravel-vue-i18n';
import { computed, ref } from 'vue';

import date from '@/date';
import { BRAND } from '@/lib/brandColors';
import { formatFullNumber, formatNumberCompact } from '@/lib/utils';
import type { PerformancePoint } from '@/types/performance';

type MetricKey = 'views' | 'page_visits' | 'engagements' | 'follows';
type Metric = { key: MetricKey; label: string; from: string; to: string };

const props = defineProps<{ series: PerformancePoint[] }>();

/** Each metric draws as one of the banner's sweeps. */
const metrics: Metric[] = [
    {
        key: 'views',
        label: 'performance.charts.views',
        from: BRAND.turquoise,
        to: BRAND.banana,
    },
    {
        key: 'page_visits',
        label: 'performance.charts.page_visits',
        from: BRAND.pink,
        to: BRAND.pinkSoft,
    },
    {
        key: 'engagements',
        label: 'performance.charts.engagements',
        from: BRAND.emerald,
        to: BRAND.banana,
    },
    {
        key: 'follows',
        label: 'performance.charts.follows',
        from: BRAND.tealDark,
        to: BRAND.turquoise,
    },
];

const selected = ref<MetricKey>('views');
const active = computed(
    (): Metric =>
        metrics.find((metric) => metric.key === selected.value) ?? metrics[0],
);

/** The line runs left to right through the sweep; the fill fades out downwards. */
const svgDefs = computed(
    (): string => `
    <linearGradient id="fp-trend-line" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="100%" y2="0">
        <stop offset="0%" stop-color="${active.value.from}"/>
        <stop offset="100%" stop-color="${active.value.to}"/>
    </linearGradient>
    <linearGradient id="fp-trend-area" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0%" stop-color="${active.value.from}" stop-opacity="0.35"/>
        <stop offset="60%" stop-color="${active.value.to}" stop-opacity="0.12"/>
        <stop offset="100%" stop-color="${active.value.to}" stop-opacity="0"/>
    </linearGradient>`,
);

type Point = { index: number; date: string; value: number; posts: number };

const data = computed((): Point[] =>
    props.series.map((point, index) => ({
        index,
        date: point.date,
        value: point[selected.value] ?? 0,
        posts: point.posts,
    })),
);
const dotSize = (point: Point): number => (point.posts > 0 ? 12 : 0);

const x = (point: Point): number => point.index;
const y = (point: Point): number => point.value;
const tickFormat = (tick: number): string => {
    const point = data.value[Math.round(tick)];

    return point ? date.formatMonthDay(point.date) : '';
};
const yFormat = (tick: number): string => formatNumberCompact(tick);
const numTicks = computed(() => Math.min(data.value.length, 7));
const pillStyle = (metric: Metric): Record<string, string> => ({
    background: `linear-gradient(90deg, ${metric.from}, ${metric.to})`,
});

const tooltip = (point: Point): string => {
    const posts =
        point.posts > 0
            ? `<div style="color:${BRAND.pink};font-weight:600">● ${trans('performance.charts.posts')}: ${point.posts}</div>`
            : '';

    return `<div style="font-size:12px;line-height:1.6">
        <div style="font-weight:600">${date.formatMonthDayYear(point.date)}</div>
        <div><span style="display:inline-block;width:10px;height:10px;border-radius:9999px;background:linear-gradient(90deg,${active.value.from},${active.value.to});margin-right:6px"></span>${trans(active.value.label)}: <b>${formatFullNumber(point.value)}</b></div>
        ${posts}
    </div>`;
};
</script>

<template>
    <div class="flex flex-col gap-4" data-testid="performance-trend">
        <div class="flex flex-wrap gap-2" role="tablist">
            <button
                v-for="metric in metrics"
                :key="metric.key"
                type="button"
                role="tab"
                :aria-selected="selected === metric.key"
                :style="selected === metric.key ? pillStyle(metric) : undefined"
                class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-sm font-medium transition"
                :class="
                    selected === metric.key
                        ? 'border-transparent text-white shadow-sm'
                        : 'border-border-strong text-muted-foreground hover:border-transparent hover:bg-muted hover:text-foreground'
                "
                :data-testid="`trend-${metric.key}`"
                @click="selected = metric.key"
            >
                <span
                    class="size-2.5 rounded-full"
                    :class="
                        selected === metric.key ? 'ring-2 ring-white/80' : ''
                    "
                    :style="pillStyle(metric)"
                />
                {{ $t(metric.label) }}
            </button>
        </div>
        <div class="h-[22rem]">
            <VisXYContainer
                :data="data"
                :height="352"
                :padding="{ top: 16, right: 12 }"
                :svg-defs="svgDefs"
            >
                <VisArea
                    :curve-type="CurveType.MonotoneX"
                    :x="x"
                    :y="y"
                    color="url(#fp-trend-area)"
                    :opacity="1"
                />
                <VisLine
                    :curve-type="CurveType.MonotoneX"
                    :x="x"
                    :y="y"
                    color="url(#fp-trend-line)"
                    :line-width="3"
                />
                <VisScatter
                    :x="x"
                    :y="y"
                    :size="dotSize"
                    :color="BRAND.pink"
                    stroke-color="#ffffff"
                    :stroke-width="2.5"
                />
                <VisAxis
                    type="x"
                    :tick-format="tickFormat"
                    :num-ticks="numTicks"
                    :grid-line="false"
                    :domain-line="false"
                />
                <VisAxis
                    type="y"
                    :tick-format="yFormat"
                    :num-ticks="4"
                    :domain-line="false"
                />
                <VisCrosshair :template="tooltip" :color="active.from" />
                <VisTooltip />
            </VisXYContainer>
        </div>
        <p class="flex items-center gap-2 text-xs text-muted-foreground">
            <span
                class="inline-block size-3 rounded-full border-2 border-white shadow"
                :style="{ background: BRAND.pink }"
            />
            {{ $t('performance.charts.posts') }}
        </p>
    </div>
</template>
