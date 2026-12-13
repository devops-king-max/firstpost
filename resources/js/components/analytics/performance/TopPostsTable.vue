<script setup lang="ts">
import { IconExternalLink } from '@tabler/icons-vue';
import { nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';

import date from '@/date';
import { BRAND, readableOn } from '@/lib/brandColors';
import { filled } from '@/lib/helpers';
import { formatFullNumber } from '@/lib/utils';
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
watch(
    () => props.posts,
    () => nextTick(measure),
);

const pct = (value: number | null): string =>
    value === null
        ? '—'
        : `${value.toLocaleString(undefined, { maximumFractionDigits: 1 })}%`;
const excerpt = (text: string | null): string =>
    (text ?? '').split('\n')[0].slice(0, 110);
</script>

<template>
    <div data-testid="top-posts">
        <p
            v-if="posts.length === 0"
            class="rounded-lg border border-dashed border-border-strong p-6 text-center text-sm text-muted-foreground"
        >
            {{ $t('performance.top_posts.empty') }}
        </p>
        <div
            v-else
            ref="box"
            class="overflow-auto"
            :style="maxHeight ? { maxHeight: `${maxHeight}px` } : undefined"
            data-testid="top-posts-scroll"
        >
            <table class="w-full min-w-[760px] text-sm">
                <thead class="sticky top-0 z-10 bg-card">
                    <tr
                        class="border-b-2 border-[#05C9C2]/40 text-left text-xs font-semibold text-[#0B6F72] dark:text-teal-200"
                    >
                        <th class="py-2 pr-3 font-medium">
                            {{ $t('performance.top_posts.post') }}
                        </th>
                        <th class="px-2 py-2 font-medium">
                            {{ $t('performance.top_posts.pillar') }}
                        </th>
                        <th class="px-2 py-2 text-right font-medium">
                            {{ $t('performance.top_posts.views') }}
                        </th>
                        <th class="px-2 py-2 text-right font-medium">
                            {{ $t('performance.top_posts.reach') }}
                        </th>
                        <th class="px-2 py-2 text-right font-medium">
                            {{ $t('performance.top_posts.reactions') }}
                        </th>
                        <th class="px-2 py-2 text-right font-medium">
                            {{ $t('performance.top_posts.clicks') }}
                        </th>
                        <th class="px-2 py-2 text-right font-medium">
                            {{ $t('performance.top_posts.engagements') }}
                        </th>
                        <th class="py-2 pl-2 text-right font-medium">
                            {{ $t('performance.top_posts.rate') }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="(post, index) in posts"
                        :key="post.id"
                        class="border-b border-border transition-colors last:border-0 hover:bg-[#E8F7F6]/60 dark:hover:bg-white/5"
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
                                                $t('performance.top_posts.open')
                                            }}
                                            <IconExternalLink class="size-3" />
                                        </a>
                                    </p>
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
                                    color: readableOn(label.color ?? '#e5e7eb'),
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
                            class="px-2 py-2.5 text-right font-bold text-[#DF0689] tabular-nums"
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
    </div>
</template>
