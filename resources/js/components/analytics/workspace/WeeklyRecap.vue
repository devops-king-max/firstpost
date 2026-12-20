<script setup lang="ts">
import { computed } from 'vue';

import date from '@/date';
import { formatFullNumber } from '@/lib/utils';
import type { WeeklyRecap } from '@/types/performance';

const props = defineProps<{ recap: WeeklyRecap }>();

const SPARK_WIDTH = 96;
const SPARK_HEIGHT = 28;

const startLabel = computed<string>(() =>
    date.formatDateShort(props.recap.start),
);
const endLabel = computed<string>(() => date.formatDateShort(props.recap.end));
const postsLabel = computed<string>(() => formatFullNumber(props.recap.posts));
const viewersLabel = computed<string>(() =>
    formatFullNumber(props.recap.viewers),
);
const newContactsLabel = computed<string>(() =>
    formatFullNumber(props.recap.new_contacts),
);

/** The daily viewers as a small line, a missing day drawn at zero. */
const sparkPoints = computed<string>(() => {
    const values = props.recap.series.map((day) => day.viewers ?? 0);
    const highest = Math.max(...values, 1);
    const step = SPARK_WIDTH / Math.max(values.length - 1, 1);

    return values
        .map((value, index) => {
            const x = Math.round(index * step);
            const y = Math.round(
                SPARK_HEIGHT - (value / highest) * SPARK_HEIGHT,
            );

            return `${x},${y}`;
        })
        .join(' ');
});

const hasSeries = computed<boolean>(() =>
    props.recap.series.some((day) => day.viewers !== null),
);
</script>

<template>
    <section
        class="rounded-xl border border-border bg-card p-4"
        data-testid="insights-weekly-recap"
    >
        <div class="mb-3 flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="text-sm font-semibold">
                {{ $t('analytics.weekly_recap.title') }}
            </h2>
            <p class="text-xs text-muted-foreground">
                {{
                    $t('analytics.weekly_recap.period', {
                        start: startLabel,
                        end: endLabel,
                    })
                }}
            </p>
        </div>
        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <p class="text-xs text-muted-foreground">
                    {{ $t('analytics.weekly_recap.posts') }}
                </p>
                <p
                    class="text-2xl font-semibold tabular-nums"
                    data-testid="insights-weekly-recap-posts"
                >
                    {{ postsLabel }}
                </p>
            </div>
            <div :title="$t('analytics.weekly_recap.viewers_help')">
                <p class="text-xs text-muted-foreground">
                    {{ $t('analytics.weekly_recap.viewers') }}
                </p>
                <div class="flex items-end gap-3">
                    <p
                        class="text-2xl font-semibold tabular-nums"
                        data-testid="insights-weekly-recap-viewers"
                    >
                        {{ viewersLabel }}
                    </p>
                    <svg
                        v-if="hasSeries"
                        :width="SPARK_WIDTH"
                        :height="SPARK_HEIGHT"
                        class="mb-1 text-[#05C9C2]"
                        aria-hidden="true"
                    >
                        <polyline
                            :points="sparkPoints"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>
            </div>
            <div :title="$t('analytics.weekly_recap.new_contacts_help')">
                <p class="text-xs text-muted-foreground">
                    {{ $t('analytics.weekly_recap.new_contacts') }}
                </p>
                <p
                    class="text-2xl font-semibold tabular-nums"
                    data-testid="insights-weekly-recap-new-contacts"
                >
                    {{ newContactsLabel }}
                </p>
            </div>
        </div>
    </section>
</template>
