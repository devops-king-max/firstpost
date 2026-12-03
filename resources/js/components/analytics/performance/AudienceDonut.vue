<script setup lang="ts">
import { VisDonut, VisSingleContainer } from '@unovis/vue';
import { computed } from 'vue';

import { BRAND, svgGradient } from '@/lib/brandColors';

const props = defineProps<{
    followers: number | null;
    nonFollowers: number | null;
}>();

/** Followers in the turquoise sweep, new people in the pink accent. */
const COLORS = ['url(#fp-donut-followers)', 'url(#fp-donut-new)'];
const SWATCHES = [
    `linear-gradient(135deg, ${BRAND.turquoise}, ${BRAND.tealDark})`,
    `linear-gradient(135deg, ${BRAND.pinkSoft}, ${BRAND.pink})`,
];
const svgDefs =
    svgGradient('fp-donut-followers', BRAND.turquoise, BRAND.tealDark) +
    svgGradient('fp-donut-new', BRAND.pinkSoft, BRAND.pink);

const data = computed(() => [props.followers ?? 0, props.nonFollowers ?? 0]);
const hasData = computed(() => data.value.some((value) => value > 0));
const value = (item: number): number => item;
const color = (_: number, index: number): string => COLORS[index] ?? '#cbd5e1';
const pct = (value: number | null): string =>
    value === null
        ? '—'
        : `${value.toLocaleString(undefined, { maximumFractionDigits: 1 })}%`;
</script>

<template>
    <div class="flex items-center gap-6" data-testid="performance-audience">
        <div class="relative size-36 shrink-0">
            <VisSingleContainer
                v-if="hasData"
                :data="data"
                :height="144"
                :svg-defs="svgDefs"
            >
                <VisDonut
                    :value="value"
                    :color="color"
                    :arc-width="22"
                    :pad-angle="0.02"
                    :corner-radius="3"
                />
            </VisSingleContainer>
            <div
                v-else
                class="size-36 rounded-full border-[22px] border-muted"
            />
            <div
                class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center"
            >
                <span class="text-xl font-semibold tabular-nums">{{
                    pct(followers)
                }}</span>
                <span class="text-[11px] text-muted-foreground">{{
                    $t('performance.charts.followers')
                }}</span>
            </div>
        </div>
        <ul class="flex flex-col gap-3 text-sm">
            <li class="flex items-center gap-2">
                <span
                    class="size-3 rounded-sm"
                    :style="{ background: SWATCHES[0] }"
                />
                <span class="text-muted-foreground">{{
                    $t('performance.charts.followers')
                }}</span>
                <b class="tabular-nums">{{ pct(followers) }}</b>
            </li>
            <li class="flex items-center gap-2">
                <span
                    class="size-3 rounded-sm"
                    :style="{ background: SWATCHES[1] }"
                />
                <span class="text-muted-foreground">{{
                    $t('performance.charts.non_followers')
                }}</span>
                <b class="tabular-nums">{{ pct(nonFollowers) }}</b>
            </li>
        </ul>
    </div>
</template>
