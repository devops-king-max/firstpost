<script setup lang="ts">
import { computed } from 'vue';

import date from '@/date';
import { BRAND } from '@/lib/brandColors';
import { formatFullNumber, formatNumberCompact } from '@/lib/utils';
import type { PerformanceCadence } from '@/types/performance';

const props = defineProps<{ cadence: PerformanceCadence[]; daily: boolean }>();

type Bar = PerformanceCadence & {
    height: number;
    perPost: number | null;
    best: boolean;
};

const bars = computed((): Bar[] => {
    const max = Math.max(...props.cadence.map((slice) => slice.views), 1);
    const perPost = props.cadence.map((slice) =>
        slice.posts > 0 ? Math.round(slice.views / slice.posts) : null,
    );
    const top = Math.max(...perPost.map((value) => value ?? 0), 0);

    return props.cadence.map((slice, index) => ({
        ...slice,
        height: Math.max((slice.views / max) * 100, slice.views > 0 ? 4 : 0),
        perPost: perPost[index],
        best: top > 0 && perPost[index] === top,
    }));
});

const best = computed(
    (): Bar | null => bars.value.find((bar) => bar.best) ?? null,
);
</script>

<template>
    <div data-testid="performance-cadence">
        <div class="flex h-44 items-end gap-2">
            <div
                v-for="bar in bars"
                :key="bar.start"
                class="group flex h-full flex-1 flex-col justify-end"
                :title="`${date.formatMonthDay(bar.start)} · ${formatFullNumber(bar.views)} · ${bar.posts}`"
            >
                <span
                    class="mb-1 text-center text-[11px] font-medium text-muted-foreground"
                >
                    {{ formatNumberCompact(bar.views) }}
                </span>
                <div
                    class="w-full rounded-t-md transition-all"
                    :style="{
                        height: `${bar.height}%`,
                        background: bar.best
                            ? `linear-gradient(180deg, ${BRAND.pinkSoft}, ${BRAND.pink})`
                            : `linear-gradient(180deg, ${BRAND.turquoise}, ${BRAND.tealDark})`,
                    }"
                />
            </div>
        </div>
        <div class="mt-2 flex gap-2">
            <div
                v-for="bar in bars"
                :key="bar.start"
                class="flex-1 text-center"
            >
                <div
                    class="text-xs font-semibold"
                    :style="{ color: BRAND.pink }"
                >
                    {{
                        $t('performance.cadence.posts', {
                            count: String(bar.posts),
                        })
                    }}
                </div>
                <div class="text-[11px] text-muted-foreground">
                    {{ date.formatMonthDay(bar.start) }}
                </div>
            </div>
        </div>
        <p
            v-if="best && best.perPost !== null"
            class="mt-3 text-xs text-muted-foreground"
        >
            {{
                $t(
                    daily
                        ? 'performance.cadence.best_day'
                        : 'performance.cadence.best_week',
                    {
                        date: date.formatMonthDay(best.start),
                        value: formatFullNumber(best.perPost),
                    },
                )
            }}
        </p>
    </div>
</template>
