<script setup lang="ts">
import { Head, router, usePoll } from '@inertiajs/vue3';
import { IconRefresh, IconTrendingUp } from '@tabler/icons-vue';
import { computed, ref, watch } from 'vue';

import AnalyticsRangePresets from '@/components/analytics/AnalyticsRangePresets.vue';
import InsightsExportMenu from '@/components/analytics/InsightsExportMenu.vue';
import InsightsSyncStatus from '@/components/analytics/InsightsSyncStatus.vue';
import SectionCard from '@/components/analytics/performance/SectionCard.vue';
import TopPostsTable from '@/components/analytics/performance/TopPostsTable.vue';
import FollowersChart from '@/components/analytics/workspace/FollowersChart.vue';
import ImportCoverage from '@/components/analytics/workspace/ImportCoverage.vue';
import InsightsEmptyState from '@/components/analytics/workspace/InsightsEmptyState.vue';
import PerformanceTable from '@/components/analytics/workspace/PerformanceTable.vue';
import PostsChart from '@/components/analytics/workspace/PostsChart.vue';
import SummaryCards from '@/components/analytics/workspace/SummaryCards.vue';
import TopPosts from '@/components/analytics/workspace/TopPosts.vue';
import WeeklyRecapCard from '@/components/analytics/workspace/WeeklyRecap.vue';
import EmptyState from '@/components/EmptyState.vue';
import HeaderTitle from '@/components/HeaderTitle.vue';
import LabelFilter from '@/components/labels/LabelFilter.vue';
import PostChannelFilter from '@/components/posts/PostChannelFilter.vue';
import TourStep from '@/components/tours/TourStep.vue';
import { Button } from '@/components/ui/button';
import { useAnalyticsCoveragePoll } from '@/composables/useAnalyticsCoveragePoll';
import AppLayout from '@/layouts/AppLayout.vue';
import { accountColor } from '@/lib/analyticsColors';
import { filled } from '@/lib/helpers';
import { insights as insightsRoute } from '@/routes/app';
import { sync as insightsSync } from '@/routes/app/insights';
import type {
    AnalyticsChannelOption,
    InsightsSyncCadence,
    SummaryMetric,
    WorkspaceAnalyticsReport,
} from '@/types/analytics';
import type { PerformanceTopPost, WeeklyRecap } from '@/types/performance';
import type { PostCardLabel } from '@/types/publish';

const props = defineProps<{
    report: WorkspaceAnalyticsReport;
    channelOptions: AnalyticsChannelOption[];
    labels: PostCardLabel[];
    availableMetrics: SummaryMetric[] | null;
    sync: InsightsSyncCadence;
    topPosts: PerformanceTopPost[];
    weeklyRecap: WeeklyRecap | null;
}>();

const selectedChannelIds = ref<string[]>([...props.report.filters.channels]);
const selectedLabelIds = ref<string[]>([...props.report.filters.labels]);
const selectedUntagged = ref<boolean>(props.report.filters.untagged);

/** The channels and labels picked, as the page's query (an empty pick is left out). */
const filterQuery = computed((): Record<string, string | string[]> => {
    const query: Record<string, string | string[]> = {};

    if (filled(selectedChannelIds.value)) {
        query.channels = selectedChannelIds.value;
    }

    if (filled(selectedLabelIds.value)) {
        query.labels = selectedLabelIds.value;
    }

    if (selectedUntagged.value) {
        query.untagged = '1';
    }

    return query;
});

/** Followers follow the channels only: labels narrow the post metrics. */
const channelFiltered = computed(() => filled(props.report.filters.channels));

/** Whether the post metrics are narrowed, by channel or by label. */
const filtered = computed((): boolean => {
    if (channelFiltered.value) {
        return true;
    }

    if (props.report.filters.untagged) {
        return true;
    }

    return filled(props.report.filters.labels);
});

const sameIds = (left: string[], right: string[]): boolean =>
    left.length === right.length && left.every((id) => right.includes(id));

const selectionMatchesServer = (): boolean => {
    const { channels, labels, untagged } = props.report.filters;

    if (!sameIds(selectedChannelIds.value, channels)) {
        return false;
    }

    if (!sameIds(selectedLabelIds.value, labels)) {
        return false;
    }

    return selectedUntagged.value === untagged;
};

watch(
    () => props.report.filters,
    (filters) => {
        if (!sameIds(selectedChannelIds.value, filters.channels)) {
            selectedChannelIds.value = [...filters.channels];
        }

        if (!sameIds(selectedLabelIds.value, filters.labels)) {
            selectedLabelIds.value = [...filters.labels];
        }

        if (selectedUntagged.value !== filters.untagged) {
            selectedUntagged.value = filters.untagged;
        }
    },
);

const rangeQuery = (): Record<string, string> => {
    const { range, start, end } = props.report.filters;

    if (range === 'custom') {
        return { range, start, end };
    }

    return { range };
};

watch(
    [selectedChannelIds, selectedLabelIds, selectedUntagged],
    () => {
        if (selectionMatchesServer()) {
            return;
        }

        router.get(
            insightsRoute.url(),
            { ...rangeQuery(), ...filterQuery.value },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    },
    { deep: true },
);

useAnalyticsCoveragePoll(() => props.report.coverage);

/** Keeps the open page current: the numbers are re-read every 15 minutes in the background. */
usePoll(60_000, { only: ['report'] });

const syncing = ref(false);
const syncNow = (): void => {
    syncing.value = true;
    router.post(
        insightsSync.url(),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                syncing.value = false;
            },
        },
    );
};

const accountColors = computed<Record<string, string>>(() => {
    const keys = [
        ...new Set([
            ...props.channelOptions.map((channel) => channel.analytics_key),
            ...[
                ...props.report.followers.accounts,
                ...props.report.posts.accounts,
            ].map((account) => account.social_account_key),
        ]),
    ];

    return Object.fromEntries(
        keys.map((key, index) => [key, accountColor(index)]),
    );
});
</script>

<template>
    <AppLayout full-width>
        <Head :title="$t('analytics.title')" />
        <div
            class="flex min-h-full min-w-0 shrink-0 flex-col gap-6 px-4 pt-6 pb-10 md:px-8"
        >
            <header
                class="sticky top-0 z-20 -mx-4 -mt-6 flex min-w-0 flex-col gap-2 bg-card px-4 pt-6 md:-mx-8 md:px-8"
                data-testid="analytics-page-header"
            >
                <div class="flex min-w-0 items-center justify-between gap-4">
                    <HeaderTitle
                        :title="$t('analytics.title')"
                        :icon="IconTrendingUp"
                    />
                    <div class="flex shrink-0 items-center gap-2">
                        <Button
                            variant="outline"
                            size="sm"
                            :disabled="syncing"
                            data-testid="insights-sync-now"
                            @click="syncNow"
                        >
                            <IconRefresh
                                class="size-4"
                                :class="{ 'animate-spin': syncing }"
                            />
                            {{ $t('performance.sync') }}
                        </Button>
                        <InsightsSyncStatus
                            :cadence="sync"
                            :coverage="report.coverage"
                        />
                        <InsightsExportMenu
                            :query="{ ...rangeQuery(), ...filterQuery }"
                        />
                    </div>
                </div>
                <div
                    class="flex min-h-12 min-w-0 flex-wrap items-center justify-between gap-2 border-b border-border-strong pt-2 pb-3"
                    data-testid="analytics-toolbar"
                >
                    <TourStep
                        tour="insights.filters"
                        step="range"
                        align="start"
                    >
                        <AnalyticsRangePresets
                            :filters="report.filters"
                            :bounds="report.bounds"
                            :url="insightsRoute.url()"
                            :range="report.range"
                            :keep="filterQuery"
                        />
                    </TourStep>
                    <div
                        class="flex min-w-0 flex-wrap items-center gap-2"
                        data-testid="analytics-filters"
                    >
                        <TourStep tour="insights.filters" step="channels">
                            <PostChannelFilter
                                v-model="selectedChannelIds"
                                :channels="channelOptions"
                                test-id="analytics-channel"
                                sheet-below-sm
                            />
                        </TourStep>
                        <TourStep tour="insights.filters" step="labels">
                            <LabelFilter
                                v-model="selectedLabelIds"
                                v-model:untagged="selectedUntagged"
                                :labels="labels"
                                test-id="analytics-label"
                                sheet-below-sm
                            />
                        </TourStep>
                    </div>
                </div>
            </header>

            <ImportCoverage :coverage="report.coverage" />

            <EmptyState
                v-if="!report.bounds.min && channelFiltered"
                data-testid="analytics-filtered-empty-state"
                :icon="IconTrendingUp"
                :title="$t('analytics.dashboard.filtered_no_data_title')"
                :description="$t('analytics.dashboard.filtered_no_data_body')"
            />
            <InsightsEmptyState
                v-else-if="!report.bounds.min"
                :has-channels="channelOptions.length > 0"
            />

            <template v-else>
                <WeeklyRecapCard v-if="weeklyRecap" :recap="weeklyRecap" />
                <SummaryCards
                    :report="report"
                    :available-metrics="availableMetrics ?? undefined"
                    subtitle-testid="insights-range-caption"
                />
                <TopPosts
                    :top-posts="report.top_posts"
                    :range="report.range"
                    :filtered="filtered"
                />
                <SectionCard
                    :title="$t('performance.top_posts.title')"
                    :hint="$t('performance.top_posts.hint')"
                    test-id="insights-top-posts-detail"
                >
                    <TopPostsTable :posts="topPosts" />
                </SectionCard>
                <PerformanceTable
                    :rows="report.performance"
                    :range="report.range"
                    :previous-range="report.previous_range"
                    :filtered="filtered"
                />
                <div
                    class="grid grid-cols-1 gap-6 lg:grid-cols-2 [&>*]:min-w-0"
                >
                    <FollowersChart
                        :followers="report.followers"
                        :range="report.range"
                        :colors="accountColors"
                        :filtered="channelFiltered"
                        :channel-filtered="channelFiltered"
                        :total-channels="channelOptions.length"
                    />
                    <PostsChart
                        :posts="report.posts"
                        :range="report.range"
                        :colors="accountColors"
                        :filtered="filtered"
                        :channel-filtered="channelFiltered"
                        :total-channels="channelOptions.length"
                    />
                </div>
            </template>
        </div>
    </AppLayout>
</template>
