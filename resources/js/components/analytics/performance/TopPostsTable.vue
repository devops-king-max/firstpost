<script setup lang="ts">
import { Link, router, useHttp } from '@inertiajs/vue3';
import {
    IconArrowDown,
    IconArrowUp,
    IconExternalLink,
} from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import {
    computed,
    nextTick,
    onBeforeUnmount,
    onMounted,
    ref,
    watch,
} from 'vue';
import { toast } from 'vue-sonner';

import AnalyticsEmptyBox from '@/components/analytics/AnalyticsEmptyBox.vue';
import { Button } from '@/components/ui/button';
import date from '@/date';
import { BRAND, readableOn } from '@/lib/brandColors';
import { filled } from '@/lib/helpers';
import { formatFullNumber } from '@/lib/utils';
import { refresh } from '@/routes/app/insights/performance/top-posts';
import type { PerformanceTopPost } from '@/types/performance';

/** The top three get the brand's medals: pink, teal, banana green. */
const rankStyle = (index: number): Record<string, string> => {
    const medals = [
        `linear-gradient(135deg, ${BRAND.pinkSoft}, ${BRAND.pink})`,
        `linear-gradient(135deg, ${BRAND.turquoise}, ${BRAND.tealDark})`,
        `linear-gradient(135deg, ${BRAND.lime}, ${BRAND.banana})`,
    ];

    return index < medals.length
        ? { background: medals[index], color: '#ffffff' }
        : { background: BRAND.tealSoft, color: BRAND.tealDeep };
};

const props = defineProps<{ posts: PerformanceTopPost[] }>();

/** The numeric columns a reader can sort the table by, as Meta's content table does. */
type SortKey =
    | 'impressions'
    | 'reach'
    | 'reactions'
    | 'clicks'
    | 'engagements'
    | 'engagement_rate';

/** Content types with their own label under `performance.formats`; the rest read as "Other". */
const LABELLED_TYPES = [
    'image',
    'text',
    'video',
    'reel',
    'link',
    'carousel',
    'story',
];

const sortKey = ref<SortKey | null>(null);
const sortDescending = ref(true);
const typeFilter = ref<string | null>(null);

const typeKey = (post: PerformanceTopPost): string => {
    if (
        filled(post.content_type) &&
        LABELLED_TYPES.includes(post.content_type)
    ) {
        return post.content_type;
    }

    return 'other';
};

/** The content types present in the list, in the order they first appear. */
const contentTypes = computed<string[]>(() => [
    ...new Set(props.posts.map(typeKey)),
]);

const hasSeveralTypes = computed<boolean>(() => contentTypes.value.length > 1);

const sortValue = (post: PerformanceTopPost, key: SortKey): number => {
    const value = post[key];

    if (value === null) {
        return -1;
    }

    return value;
};

const visiblePosts = computed<PerformanceTopPost[]>(() => {
    const filtered = props.posts.filter((post) => {
        if (typeFilter.value === null) {
            return true;
        }

        return typeKey(post) === typeFilter.value;
    });
    const key = sortKey.value;

    if (key === null) {
        return filtered;
    }

    const direction = sortDescending.value ? -1 : 1;

    return [...filtered].sort(
        (a, b) => (sortValue(a, key) - sortValue(b, key)) * direction,
    );
});

const sortBy = (key: SortKey): void => {
    if (sortKey.value === key) {
        sortDescending.value = !sortDescending.value;

        return;
    }

    sortKey.value = key;
    sortDescending.value = true;
};

const isSortedBy = (key: SortKey): boolean => sortKey.value === key;

const filterByType = (type: string | null): void => {
    typeFilter.value = type;
};

const isTypeActive = (type: string | null): boolean =>
    typeFilter.value === type;

const typeLabel = (translate: (key: string) => string, type: string): string =>
    translate(`performance.formats.${type}`);

const chipClass = (type: string | null): string => {
    if (isTypeActive(type)) {
        return 'border-primary bg-primary-subtle text-primary-text';
    }

    return 'border-border text-muted-foreground hover:bg-muted';
};

/** How many posts show before the list scrolls. */
const VISIBLE = 5;

/** Images that failed to load show the empty tile instead of the browser's broken picture. */
const broken = ref<string[]>([]);

const showsThumbnail = (post: PerformanceTopPost): boolean => {
    if (broken.value.includes(post.id)) {
        return false;
    }

    return filled(post.thumbnail);
};

const markBroken = (id: string): void => {
    broken.value = [...broken.value, id];
};

type Refreshed = { publish_at: string; timezone: string; plan_url: string };

const http = useHttp<Record<string, never>, Refreshed>({});

/** The row being rewritten; the others wait, since one request runs at a time. */
const refreshingId = ref<string | null>(null);

/** Plan links of the rows rewritten since the page loaded. */
const addedPlanUrls = ref<Record<string, string>>({});

const planUrl = (post: PerformanceTopPost): string => {
    if (filled(addedPlanUrls.value[post.id])) {
        return addedPlanUrls.value[post.id];
    }

    if (filled(post.refresh_url)) {
        return post.refresh_url;
    }

    return '';
};

const isInPlan = (post: PerformanceTopPost): boolean => filled(planUrl(post));

const isRefreshing = (post: PerformanceTopPost): boolean => {
    return refreshingId.value === post.id;
};

const isWaiting = (): boolean => filled(refreshingId.value);

const rememberPlan = (id: string, url: string): void => {
    addedPlanUrls.value = { ...addedPlanUrls.value, [id]: url };
};

const showAdded = (id: string, added: Refreshed): void => {
    rememberPlan(id, added.plan_url);
    toast.success(
        trans('post_refresh.added_toast', {
            time: date.formatDateTimeInTimezone(
                added.publish_at,
                added.timezone,
            ),
        }),
        {
            action: {
                label: trans('post_refresh.open_plan'),
                onClick: () => router.visit(added.plan_url),
            },
        },
    );
};

const showRefusal = (id: string, errors: Record<string, string>): void => {
    if (filled(errors.plan_url)) {
        rememberPlan(id, errors.plan_url);
    }

    toast.error(errors.publication);
};

const refreshPost = async (post: PerformanceTopPost): Promise<void> => {
    if (isWaiting()) {
        return;
    }

    refreshingId.value = post.id;

    try {
        const added = await http.post(refresh.url(post.id), {
            onError: (errors) =>
                showRefusal(post.id, errors as Record<string, string>),
        });

        // a refused request resolves with nothing; its message is shown by onError
        if (filled(added)) {
            showAdded(post.id, added);
        }
    } catch {
        toast.error(trans('post_refresh.errors.failed'));
    } finally {
        refreshingId.value = null;
    }
};

const box = ref<HTMLElement | null>(null);
const maxHeight = ref<number | null>(null);
let observer: ResizeObserver | null = null;

/** Sizes the box to the header plus the first five rows, whatever the width makes of each row's height. */
const measure = (): void => {
    const el = box.value;

    if (!el) {
        return;
    }

    const rows = el.querySelectorAll('tbody tr');

    if (rows.length <= VISIBLE) {
        maxHeight.value = null;

        return;
    }

    let height = el.querySelector('thead')?.getBoundingClientRect().height ?? 0;

    for (let i = 0; i < VISIBLE; i += 1) {
        height += rows[i].getBoundingClientRect().height;
    }

    maxHeight.value = Math.floor(height) - 2;
};

onMounted(() => {
    measure();
    const table = box.value?.querySelector('table');

    if (table && typeof ResizeObserver !== 'undefined') {
        observer = new ResizeObserver(measure);
        observer.observe(table);
    }
});

onBeforeUnmount(() => observer?.disconnect());
watch(visiblePosts, () => nextTick(measure));

const pct = (value: number | null): string =>
    value === null
        ? '—'
        : `${value.toLocaleString(undefined, { maximumFractionDigits: 1 })}%`;
const excerpt = (text: string | null): string =>
    (text ?? '').split('\n')[0].slice(0, 110);
</script>

<template>
    <div data-testid="top-posts">
        <AnalyticsEmptyBox v-if="posts.length === 0">
            {{ $t('performance.top_posts.empty') }}
        </AnalyticsEmptyBox>
        <template v-else>
            <div
                v-if="hasSeveralTypes"
                class="mb-3 flex flex-wrap gap-1.5"
                data-testid="top-posts-type-filter"
            >
                <button
                    type="button"
                    class="rounded-full border px-3 py-1 text-xs font-medium"
                    :class="chipClass(null)"
                    data-testid="top-posts-type-all"
                    @click="filterByType(null)"
                >
                    {{ $t('performance.top_posts.all_types') }}
                </button>
                <button
                    v-for="type in contentTypes"
                    :key="type"
                    type="button"
                    class="rounded-full border px-3 py-1 text-xs font-medium"
                    :class="chipClass(type)"
                    :data-testid="`top-posts-type-${type}`"
                    @click="filterByType(type)"
                >
                    {{ typeLabel($t, type) }}
                </button>
            </div>
            <div
                ref="box"
                class="overflow-auto"
                :style="maxHeight ? { maxHeight: `${maxHeight}px` } : undefined"
                data-testid="top-posts-scroll"
            >
                <table class="w-full min-w-[760px] text-sm">
                    <thead class="sticky top-0 z-10 bg-card">
                        <tr
                            class="border-b-2 border-primary/40 text-left text-xs font-semibold text-primary-text"
                        >
                            <th class="py-2 pr-3 font-medium">
                                {{ $t('performance.top_posts.post') }}
                            </th>
                            <th class="px-2 py-2 font-medium">
                                {{ $t('performance.top_posts.pillar') }}
                            </th>
                            <th class="px-2 py-2 text-right font-medium">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1 hover:underline"
                                    data-testid="top-posts-sort-impressions"
                                    @click="sortBy('impressions')"
                                >
                                    {{ $t('performance.top_posts.views') }}
                                    <template v-if="isSortedBy('impressions')">
                                        <IconArrowDown
                                            v-if="sortDescending"
                                            class="size-3"
                                        />
                                        <IconArrowUp v-else class="size-3" />
                                    </template>
                                </button>
                            </th>
                            <th class="px-2 py-2 text-right font-medium">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1 hover:underline"
                                    data-testid="top-posts-sort-reach"
                                    @click="sortBy('reach')"
                                >
                                    {{ $t('performance.top_posts.reach') }}
                                    <template v-if="isSortedBy('reach')">
                                        <IconArrowDown
                                            v-if="sortDescending"
                                            class="size-3"
                                        />
                                        <IconArrowUp v-else class="size-3" />
                                    </template>
                                </button>
                            </th>
                            <th class="px-2 py-2 text-right font-medium">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1 hover:underline"
                                    data-testid="top-posts-sort-reactions"
                                    @click="sortBy('reactions')"
                                >
                                    {{ $t('performance.top_posts.reactions') }}
                                    <template v-if="isSortedBy('reactions')">
                                        <IconArrowDown
                                            v-if="sortDescending"
                                            class="size-3"
                                        />
                                        <IconArrowUp v-else class="size-3" />
                                    </template>
                                </button>
                            </th>
                            <th class="px-2 py-2 text-right font-medium">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1 hover:underline"
                                    data-testid="top-posts-sort-clicks"
                                    @click="sortBy('clicks')"
                                >
                                    {{ $t('performance.top_posts.clicks') }}
                                    <template v-if="isSortedBy('clicks')">
                                        <IconArrowDown
                                            v-if="sortDescending"
                                            class="size-3"
                                        />
                                        <IconArrowUp v-else class="size-3" />
                                    </template>
                                </button>
                            </th>
                            <th class="px-2 py-2 text-right font-medium">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1 hover:underline"
                                    data-testid="top-posts-sort-engagements"
                                    @click="sortBy('engagements')"
                                >
                                    {{
                                        $t('performance.top_posts.engagements')
                                    }}
                                    <template v-if="isSortedBy('engagements')">
                                        <IconArrowDown
                                            v-if="sortDescending"
                                            class="size-3"
                                        />
                                        <IconArrowUp v-else class="size-3" />
                                    </template>
                                </button>
                            </th>
                            <th class="py-2 pl-2 text-right font-medium">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1 hover:underline"
                                    data-testid="top-posts-sort-engagement_rate"
                                    @click="sortBy('engagement_rate')"
                                >
                                    {{ $t('performance.top_posts.rate') }}
                                    <template
                                        v-if="isSortedBy('engagement_rate')"
                                    >
                                        <IconArrowDown
                                            v-if="sortDescending"
                                            class="size-3"
                                        />
                                        <IconArrowUp v-else class="size-3" />
                                    </template>
                                </button>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(post, index) in visiblePosts"
                            :key="post.id"
                            class="border-b border-border transition-colors last:border-0 hover:bg-primary-subtle"
                            data-testid="top-post-row"
                        >
                            <td class="py-2.5 pr-3">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex size-6 shrink-0 items-center justify-center rounded-full text-xs font-bold"
                                        :style="rankStyle(index)"
                                        >{{ index + 1 }}</span
                                    >
                                    <img
                                        v-if="showsThumbnail(post)"
                                        :src="post.thumbnail ?? undefined"
                                        alt=""
                                        class="size-11 shrink-0 rounded-md object-cover"
                                        loading="lazy"
                                        referrerpolicy="no-referrer"
                                        @error="markBroken(post.id)"
                                    />
                                    <div
                                        v-else
                                        class="size-11 shrink-0 rounded-md bg-muted"
                                    />
                                    <div class="min-w-0">
                                        <p
                                            class="line-clamp-2 max-w-md font-medium"
                                        >
                                            {{ excerpt(post.excerpt) || '—' }}
                                        </p>
                                        <p
                                            class="flex items-center gap-2 text-xs text-muted-foreground"
                                        >
                                            <span v-if="post.published_at">{{
                                                date.formatDateTime(
                                                    post.published_at,
                                                )
                                            }}</span>
                                            <a
                                                v-if="post.permalink"
                                                :href="post.permalink"
                                                target="_blank"
                                                rel="noopener"
                                                class="inline-flex items-center gap-0.5 hover:text-foreground"
                                            >
                                                {{
                                                    $t(
                                                        'performance.top_posts.open',
                                                    )
                                                }}
                                                <IconExternalLink
                                                    class="size-3"
                                                />
                                            </a>
                                        </p>
                                        <Link
                                            v-if="isInPlan(post)"
                                            :href="planUrl(post)"
                                            class="mt-1 inline-block text-xs font-medium text-primary-text hover:underline"
                                            data-testid="top-post-in-plan"
                                        >
                                            {{ $t('post_refresh.added') }}
                                        </Link>
                                        <Button
                                            v-else-if="post.can_refresh"
                                            variant="outline"
                                            size="sm"
                                            class="mt-1"
                                            :loading="isRefreshing(post)"
                                            :disabled="isWaiting()"
                                            data-testid="top-post-refresh"
                                            @click="refreshPost(post)"
                                        >
                                            {{ $t('post_refresh.button') }}
                                        </Button>
                                    </div>
                                </div>
                            </td>
                            <td class="px-2 py-2.5">
                                <span
                                    v-for="label in post.labels"
                                    :key="label.name"
                                    class="mr-1 inline-block rounded-full px-2 py-0.5 text-xs font-medium"
                                    :style="{
                                        background: label.color ?? '#e5e7eb',
                                        color: readableOn(
                                            label.color ?? '#e5e7eb',
                                        ),
                                    }"
                                    >{{ label.code ?? label.name }}</span
                                >
                                <span
                                    v-if="post.labels.length === 0"
                                    class="text-muted-foreground"
                                    >—</span
                                >
                            </td>
                            <td class="px-2 py-2.5 text-right tabular-nums">
                                {{ formatFullNumber(post.impressions) }}
                            </td>
                            <td class="px-2 py-2.5 text-right tabular-nums">
                                {{ formatFullNumber(post.reach) }}
                            </td>
                            <td class="px-2 py-2.5 text-right tabular-nums">
                                {{ formatFullNumber(post.reactions) }}
                            </td>
                            <td class="px-2 py-2.5 text-right tabular-nums">
                                {{ formatFullNumber(post.clicks) }}
                            </td>
                            <td
                                class="px-2 py-2.5 text-right font-bold text-primary-text tabular-nums"
                            >
                                {{ formatFullNumber(post.engagements) }}
                            </td>
                            <td class="py-2.5 pl-2 text-right tabular-nums">
                                {{ pct(post.engagement_rate) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </template>
    </div>
</template>
