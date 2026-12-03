<script setup lang="ts">
import { GroupedBar } from '@unovis/ts';
import {
    VisAxis,
    VisGroupedBar,
    VisTooltip,
    VisXYContainer,
} from '@unovis/vue';
import { trans } from 'laravel-vue-i18n';
import { computed } from 'vue';

import { BRAND, svgGradient } from '@/lib/brandColors';
import { formatNumberCompact } from '@/lib/utils';
import type { PerformanceWeekday } from '@/types/performance';

const props = defineProps<{ weekdays: PerformanceWeekday[] }>();

/** Views in the turquoise sweep, interactions in banana green; the best day's views bar turns pink. */
const svgDefs =
    svgGradient('fp-bar-views', BRAND.turquoise, BRAND.tealDark) +
    svgGradient('fp-bar-engagements', BRAND.lime, BRAND.banana) +
    svgGradient('fp-bar-best', BRAND.pinkSoft, BRAND.pink);
const SWATCHES = [
    `linear-gradient(180deg, ${BRAND.turquoise}, ${BRAND.tealDark})`,
    `linear-gradient(180deg, ${BRAND.lime}, ${BRAND.banana})`,
    `linear-gradient(180deg, ${BRAND.pinkSoft}, ${BRAND.pink})`,
];
const dayName = (weekday: number, full = false): string =>
    weekday > 0
        ? trans(
              `performance.charts.${full ? 'weekdays_long' : 'weekdays'}.${weekday}`,
          )
        : '';

type Row = PerformanceWeekday & { index: number };
const data = computed((): Row[] =>
    props.weekdays.map((row, index) => ({ ...row, index })),
);
const x = (row: Row): number => row.index;
const ys = [
    (row: Row): number => row.views,
    (row: Row): number => row.engagements,
];
const color = (row: Row, index: number): string => {
    if (index === 1) {
        return 'url(#fp-bar-engagements)';
    }

    return best.value?.weekday === row.weekday
        ? 'url(#fp-bar-best)'
        : 'url(#fp-bar-views)';
};
const tickFormat = (tick: number): string =>
    dayName(data.value[Math.round(tick)]?.weekday ?? 0);

const best = computed((): Row | null => {
    const withData = data.value.filter((row) => row.days > 0 && row.views > 0);

    if (withData.length === 0) {
        return null;
    }

    return withData.reduce((top, row) => (row.views > top.views ? row : top));
});

const triggers = {
    [GroupedBar.selectors.bar]: (row: Row): string =>
        `<div style="font-size:12px;line-height:1.5"><b>${dayName(row.weekday, true)}</b><br>${trans('performance.charts.avg_views')}: <b>${formatNumberCompact(row.views)}</b><br>${trans('performance.charts.avg_engagements')}: <b>${formatNumberCompact(row.engagements)}</b></div>`,
};
</script>

<template>
    <div class="flex flex-col gap-3" data-testid="performance-weekdays">
        <div class="h-52">
            <VisXYContainer
                :data="data"
                :height="208"
                :padding="{ top: 8 }"
                :svg-defs="svgDefs"
            >
                <VisGroupedBar
                    :x="x"
                    :y="ys"
                    :color="color"
                    :rounded-corners="6"
                    :bar-padding="0.25"
                    :group-padding="0.1"
                />
                <VisAxis
                    type="x"
                    :tick-format="tickFormat"
                    :num-ticks="7"
                    :grid-line="false"
                />
                <VisAxis
                    type="y"
                    :tick-format="(tick: number) => formatNumberCompact(tick)"
                    :num-ticks="4"
                />
                <VisTooltip :triggers="triggers" />
            </VisXYContainer>
        </div>
        <div
            class="flex flex-wrap items-center justify-between gap-2 text-xs text-muted-foreground"
        >
            <div class="flex items-center gap-4">
                <span class="flex items-center gap-1.5"
                    ><span
                        class="size-2.5 rounded-sm"
                        :style="{ background: SWATCHES[0] }"
                    />{{ $t('performance.charts.avg_views') }}</span
                >
                <span class="flex items-center gap-1.5"
                    ><span
                        class="size-2.5 rounded-sm"
                        :style="{ background: SWATCHES[1] }"
                    />{{ $t('performance.charts.avg_engagements') }}</span
                >
            </div>
            <span
                v-if="best"
                class="flex items-center gap-1.5 rounded-full px-2.5 py-1 font-semibold"
                :style="{ background: BRAND.pinkTint, color: BRAND.pink }"
                data-testid="best-weekday"
            >
                {{
                    $t('performance.charts.best_day', {
                        day: dayName(best.weekday, true),
                    })
                }}
            </span>
        </div>
    </div>
</template>
