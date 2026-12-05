<script setup lang="ts">
import { Head, router, usePoll } from '@inertiajs/vue3';
import { IconChartBar, IconInfoCircle, IconRefresh } from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { computed, ref } from 'vue';

import AudienceDonut from '@/components/analytics/performance/AudienceDonut.vue';
import CadenceChart from '@/components/analytics/performance/CadenceChart.vue';
import ChannelScoreboard from '@/components/analytics/performance/ChannelScoreboard.vue';
import FormatChart from '@/components/analytics/performance/FormatChart.vue';
import GoalsPanel from '@/components/analytics/performance/GoalsPanel.vue';
import InsightsPanel from '@/components/analytics/performance/InsightsPanel.vue';
import KpiCard from '@/components/analytics/performance/KpiCard.vue';
import SectionCard from '@/components/analytics/performance/SectionCard.vue';
import TopPostsTable from '@/components/analytics/performance/TopPostsTable.vue';
import TrendChart from '@/components/analytics/performance/TrendChart.vue';
import WeekdayChart from '@/components/analytics/performance/WeekdayChart.vue';
import HeaderTitle from '@/components/HeaderTitle.vue';
import { Button } from '@/components/ui/button';
import date from '@/date';
import AppLayout from '@/layouts/AppLayout.vue';
import { BRAND, BRAND_GRADIENT } from '@/lib/brandColors';
import { formatFullNumber } from '@/lib/utils';
import { performance as performanceRoute } from '@/routes/app/insights';
import { sync as syncRoute } from '@/routes/app/insights/performance';
import type {
    PerformanceChannel,
    PerformanceDashboard,
    PerformanceGoals,
    PerformanceInsight,
    PerformanceMetric,
    PerformanceScorecard,
} from '@/types/performance';

const barAccent = `linear-gradient(180deg, ${BRAND.turquoise}, ${BRAND.banana})`;

const props = defineProps<{
    facebookChannels: PerformanceChannel[];
    filters: { channel: string | null; days: number };
    ranges: number[];
    dashboard: PerformanceDashboard;
    scorecards: PerformanceScorecard[];
    goals: PerformanceGoals;
    insights: PerformanceInsight[];
}>();

/** Keeps the open page current while the background sync runs every 15 minutes. */
usePoll(60_000, { only: ['dashboard'] });

const syncing = ref(false);

const reload = (changes: Partial<typeof props.filters>): void => {
    router.get(
        performanceRoute.url(),
        { ...props.filters, ...changes },
        { preserveScroll: true, preserveState: true, replace: true },
    );
};

const sync = (): void => {
    syncing.value = true;
    router.post(
        syncRoute.url(),
        props.filters.channel ? { channel: props.filters.channel } : {},
        {
            preserveScroll: true,
            onFinish: () => {
                syncing.value = false;
            },
        },
    );
};

const kpis = computed(() => props.dashboard.kpis);
const series = computed(() => props.dashboard.series);
const spark = (key: keyof (typeof series.value)[number]): (number | null)[] =>
    series.value.map((point) => {
        const value = point[key];

        return typeof value === 'number' ? value : null;
    });

const pct = (value: number | null): string =>
    value === null
        ? '—'
        : `${value.toLocaleString(undefined, { maximumFractionDigits: 1 })}%`;
const duration = (seconds: number | null): string => {
    if (seconds === null) {
        return '—';
    }

    if (seconds < 60) {
        return `${seconds} ${trans('performance.seconds')}`;
    }

    const minutes = Math.floor(seconds / 60);

    return `${minutes}m ${seconds % 60}s`;
};
const empty: PerformanceMetric = { value: null, previous: null, change: null };

const rangeLabel = computed(() =>
    trans('performance.range_dates', {
        start: date.formatMonthDay(props.dashboard.range.start),
        end: date.formatMonthDayYear(props.dashboard.range.end),
    }),
);
</script>

<template>
    <AppLayout full-width>
        <Head :title="$t('performance.title')" />
        <div
            class="flex min-h-full min-w-0 flex-col gap-6 px-4 pt-6 pb-10 md:px-8"
        >
            <header
                class="sticky top-0 z-20 -mx-4 -mt-6 flex flex-col gap-2 bg-card px-4 pt-6 pb-3 md:-mx-8 md:px-8"
            >
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-col gap-1">
                        <HeaderTitle
                            :title="$t('performance.title')"
                            :icon="IconChartBar"
                        />
                        <p class="text-sm text-muted-foreground">
                            {{ $t('performance.subtitle') }}
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <select
                            v-if="facebookChannels.length > 0"
                            :value="filters.channel ?? ''"
                            class="h-9 rounded-md border border-border-strong bg-card px-3 text-sm"
                            data-testid="performance-channel"
                            @change="
                                reload({
                                    channel:
                                        ($event.target as HTMLSelectElement)
                                            .value || null,
                                })
                            "
                        >
                            <option value="">
                                {{ $t('performance.all_channels') }}
                            </option>
                            <option
                                v-for="channel in facebookChannels"
                                :key="channel.id"
                                :value="channel.id"
                            >
                                {{ channel.name }}
                            </option>
                        </select>
                        <div
                            class="flex rounded-md border border-border-strong p-0.5"
                            role="group"
                        >
                            <button
                                v-for="days in ranges"
                                :key="days"
                                type="button"
                                class="rounded px-3 py-1 text-sm transition"
                                :class="
                                    filters.days === days
                                        ? 'text-white'
                                        : 'text-muted-foreground hover:text-foreground'
                                "
                                :style="
                                    filters.days === days
                                        ? { background: BRAND.tealDark }
                                        : undefined
                                "
                                :data-testid="`performance-range-${days}`"
                                @click="reload({ days })"
                            >
                                {{
                                    $t('performance.range', {
                                        days: String(days),
                                    })
                                }}
                            </button>
                        </div>
                        <Button
                            v-if="facebookChannels.length > 0"
                            variant="outline"
                            size="sm"
                            :disabled="syncing"
                            data-testid="performance-sync"
                            @click="sync"
                        >
                            <IconRefresh
                                class="size-4"
                                :class="{ 'animate-spin': syncing }"
                            />
                            {{ $t('performance.sync') }}
                        </Button>
                    </div>
                </div>
                <p class="text-xs text-muted-foreground">
                    {{ rangeLabel }} ·
                    {{
                        $t('performance.compare', {
                            days: String(dashboard.range.days),
                        })
                    }}
                    ·
                    {{
                        dashboard.synced_at
                            ? $t('performance.synced_at', {
                                  time: date.formatDateTime(
                                      dashboard.synced_at,
                                  ),
                              })
                            : $t('performance.never_synced')
                    }}
                </p>
                <span
                    class="absolute inset-x-0 bottom-0 h-[3px]"
                    :style="{ background: BRAND_GRADIENT }"
                    aria-hidden="true"
                />
            </header>

            <div
                v-if="facebookChannels.length === 0"
                class="rounded-xl border border-dashed border-border-strong p-10 text-center"
            >
                <p class="font-semibold">
                    {{ $t('performance.no_channel_title') }}
                </p>
                <p class="text-sm text-muted-foreground">
                    {{ $t('performance.no_channel_body') }}
                </p>
            </div>

            <template v-else>
                <div
                    v-if="!kpis?.has_data"
                    class="rounded-xl border border-dashed border-border-strong p-10 text-center"
                    data-testid="performance-no-data"
                >
                    <p class="font-semibold">
                        {{ $t('performance.no_data_title') }}
                    </p>
                    <p class="text-sm text-muted-foreground">
                        {{ $t('performance.no_data_body') }}
                    </p>
                </div>

                <SectionCard
                    v-if="kpis?.has_data && insights.length > 0"
                    :title="$t('performance.insights.title')"
                    :hint="$t('performance.insights.hint')"
                >
                    <InsightsPanel :insights="insights" />
                </SectionCard>

                <SectionCard
                    v-if="kpis?.has_data"
                    :title="$t('performance.goals.title')"
                    :hint="
                        $t('performance.goals.hint', {
                            days: String(filters.days),
                            channels: String(goals.channels),
                        })
                    "
                >
                    <GoalsPanel :goals="goals" :days="filters.days" />
                </SectionCard>

                <SectionCard
                    v-if="kpis?.has_data && scorecards.length > 1"
                    :title="$t('performance.scoreboard.title')"
                    :hint="$t('performance.scoreboard.hint')"
                >
                    <ChannelScoreboard
                        :cards="scorecards"
                        :selected="filters.channel"
                        @select="(id) => reload({ channel: id })"
                    />
                </SectionCard>

                <section
                    v-if="kpis?.has_data"
                    class="grid gap-4 md:grid-cols-2 xl:grid-cols-3"
                    data-testid="performance-kpis"
                >
                    <KpiCard
                        :title="$t('performance.kpi.views')"
                        :hint="$t('performance.kpi.views_hint')"
                        :metric="kpis.views"
                        :spark="spark('views')"
                        :accent="[BRAND.turquoise, BRAND.banana]"
                        test-id="kpi-views"
                        :rows="[
                            {
                                label: $t('performance.kpi.from_followers'),
                                value: pct(kpis.views_from_followers_pct),
                            },
                            {
                                label: $t('performance.kpi.from_non_followers'),
                                value: pct(kpis.views_from_non_followers_pct),
                            },
                            {
                                label: kpis.viewers_estimated
                                    ? `${$t('performance.kpi.viewers')} (${$t('performance.estimated')})`
                                    : $t('performance.kpi.viewers'),
                                value: formatFullNumber(kpis.viewers.value),
                                change: kpis.viewers.change,
                            },
                        ]"
                    />
                    <KpiCard
                        :title="$t('performance.kpi.follows')"
                        :metric="kpis.follows"
                        :spark="spark('follows')"
                        :accent="[BRAND.tealDark, BRAND.turquoise]"
                        test-id="kpi-follows"
                        :rows="[
                            {
                                label: $t('performance.kpi.unfollows'),
                                value: formatFullNumber(kpis.unfollows.value),
                                change: kpis.unfollows.change,
                                inverse: true,
                            },
                            {
                                label: $t('performance.kpi.net_follows'),
                                value: formatFullNumber(kpis.net_follows.value),
                                change: kpis.net_follows.change,
                            },
                            {
                                label: $t('performance.kpi.followers_total'),
                                value: formatFullNumber(kpis.followers),
                            },
                        ]"
                    />
                    <KpiCard
                        :title="$t('performance.kpi.page_visits')"
                        :hint="$t('performance.kpi.page_visits_hint')"
                        :metric="kpis.page_visits"
                        :spark="spark('page_visits')"
                        :accent="[BRAND.pink, BRAND.pinkSoft]"
                        test-id="kpi-visits"
                    />
                    <KpiCard
                        :title="$t('performance.kpi.engagements')"
                        :hint="$t('performance.kpi.engagements_hint')"
                        :metric="kpis.engagements"
                        :spark="spark('engagements')"
                        :accent="[BRAND.emerald, BRAND.banana]"
                        test-id="kpi-engagements"
                        :rows="[
                            {
                                label: $t('performance.kpi.reactions'),
                                value: formatFullNumber(kpis.reactions.value),
                                change: kpis.reactions.change,
                            },
                            {
                                label: $t('performance.kpi.engagement_rate'),
                                value: pct(kpis.engagement_rate.value),
                                change: kpis.engagement_rate.change,
                            },
                        ]"
                    />
                    <KpiCard
                        :title="$t('performance.kpi.video')"
                        :metric="kpis.video_views ?? empty"
                        :accent="[BRAND.blue, BRAND.turquoise]"
                        test-id="kpi-video"
                        :rows="[
                            {
                                label: $t('performance.kpi.watch_time'),
                                value: duration(kpis.video_watch_seconds.value),
                                change: kpis.video_watch_seconds.change,
                            },
                        ]"
                    />
                    <KpiCard
                        :title="$t('performance.kpi.conversations')"
                        :metric="kpis.new_conversations ?? empty"
                        :accent="[BRAND.banana, BRAND.pink]"
                        test-id="kpi-conversations"
                        :rows="[
                            {
                                label: $t('performance.kpi.new_conversations'),
                                value: formatFullNumber(
                                    kpis.new_conversations.value,
                                ),
                            },
                        ]"
                    />
                </section>

                <section
                    v-if="kpis?.has_data"
                    class="grid gap-4 xl:grid-cols-3"
                >
                    <div
                        class="rounded-xl border border-border-strong bg-card p-5 xl:col-span-2"
                    >
                        <h2
                            class="flex items-center gap-2 text-base font-semibold"
                        >
                            <span
                                class="h-4 w-1 rounded-full"
                                :style="{ background: barAccent }"
                                aria-hidden="true"
                            />
                            {{ $t('performance.charts.trend') }}
                        </h2>
                        <p class="mb-4 text-xs text-muted-foreground">
                            {{ $t('performance.charts.trend_hint') }}
                        </p>
                        <TrendChart
                            :series="series"
                            :previous="dashboard.previous_series"
                        />
                    </div>
                    <div class="flex flex-col gap-4">
                        <div
                            class="rounded-xl border border-border-strong bg-card p-5"
                        >
                            <h2
                                class="flex items-center gap-2 text-base font-semibold"
                            >
                                <span
                                    class="h-4 w-1 rounded-full"
                                    :style="{ background: barAccent }"
                                    aria-hidden="true"
                                />
                                {{ $t('performance.charts.audience') }}
                            </h2>
                            <p class="mb-4 text-xs text-muted-foreground">
                                {{ $t('performance.charts.audience_hint') }}
                            </p>
                            <AudienceDonut
                                :followers="kpis.views_from_followers_pct"
                                :non-followers="
                                    kpis.views_from_non_followers_pct
                                "
                            />
                        </div>
                        <div
                            class="rounded-xl border border-border-strong bg-card p-5"
                        >
                            <h2
                                class="flex items-center gap-2 text-base font-semibold"
                            >
                                <span
                                    class="h-4 w-1 rounded-full"
                                    :style="{ background: barAccent }"
                                    aria-hidden="true"
                                />
                                {{ $t('performance.charts.weekday') }}
                            </h2>
                            <p class="mb-3 text-xs text-muted-foreground">
                                {{ $t('performance.charts.weekday_hint') }}
                            </p>
                            <WeekdayChart :weekdays="dashboard.weekdays" />
                        </div>
                    </div>
                </section>

                <section
                    v-if="kpis?.has_data"
                    class="grid gap-4 xl:grid-cols-2"
                >
                    <SectionCard
                        :title="$t('performance.cadence.title')"
                        :hint="$t('performance.cadence.hint')"
                    >
                        <CadenceChart
                            :cadence="dashboard.cadence"
                            :daily="dashboard.range.days <= 7"
                        />
                    </SectionCard>
                    <SectionCard
                        :title="$t('performance.formats.title')"
                        :hint="$t('performance.formats.hint')"
                    >
                        <FormatChart
                            v-if="dashboard.formats.length > 0"
                            :formats="dashboard.formats"
                        />
                        <p v-else class="text-sm text-muted-foreground">
                            {{ $t('performance.formats.empty') }}
                        </p>
                    </SectionCard>
                </section>
            </template>

            <section
                v-if="kpis?.has_data"
                class="rounded-xl border border-border-strong bg-card p-5"
            >
                <h2 class="flex items-center gap-2 text-base font-semibold">
                    <span
                        class="h-4 w-1 rounded-full"
                        :style="{ background: barAccent }"
                        aria-hidden="true"
                    />
                    {{ $t('performance.top_posts.title') }}
                </h2>
                <p class="mb-4 text-xs text-muted-foreground">
                    {{ $t('performance.top_posts.hint') }}
                </p>
                <TopPostsTable :posts="dashboard.top_posts" />
            </section>

            <p
                v-if="kpis?.has_data"
                class="flex items-start gap-2 text-xs text-muted-foreground"
            >
                <IconInfoCircle class="mt-0.5 size-4 shrink-0" />
                {{ $t('performance.notes.engagements') }}
            </p>
        </div>
    </AppLayout>
</template>
