<script setup lang="ts">
import { computed } from 'vue';

import { BRAND } from '@/lib/brandColors';
import { formatFullNumber } from '@/lib/utils';
import type { LinkSourceKey, LinkSources } from '@/types/performance';

const props = defineProps<{ data: LinkSources }>();

/** Only the Facebook source is shown; the server still counts the others. */
const order: LinkSourceKey[] = ['facebook'];

const colors: Record<LinkSourceKey, string> = {
    facebook: BRAND.blue,
    messenger: BRAND.turquoise,
    instagram: BRAND.pink,
    zalo: BRAND.tealDark,
    google: BRAND.gold,
    other_site: BRAND.green,
    direct: BRAND.emerald,
};

/** Each shown source is listed, with zero where nobody has clicked yet. */
const rows = computed(() =>
    order.map((source) => {
        const found = props.data.sources.find((row) => row.source === source);

        return { source, count: found?.count ?? 0, pct: found?.pct ?? 0 };
    }),
);
</script>

<template>
    <div class="flex w-full min-w-0 flex-col gap-4" data-testid="link-sources">
        <p v-if="data.total > 0" class="text-sm">
            <b class="text-xl font-bold">{{ formatFullNumber(data.total) }}</b>
            {{ $t('performance.link_sources.total') }}
        </p>

        <ul class="grid gap-y-3">
            <li
                v-for="row in rows"
                :key="row.source"
                class="flex flex-col gap-1"
            >
                <div class="flex items-baseline justify-between gap-2 text-sm">
                    <span class="font-medium">
                        {{ $t(`performance.link_sources.names.${row.source}`) }}
                    </span>
                    <span class="font-semibold">
                        {{ formatFullNumber(row.count) }}
                        <span class="text-xs font-normal text-muted-foreground">
                            ·
                            {{
                                row.pct.toLocaleString(undefined, {
                                    maximumFractionDigits: 1,
                                })
                            }}%
                        </span>
                    </span>
                </div>
                <div class="h-2 overflow-hidden rounded-full bg-muted">
                    <div
                        class="h-full rounded-full"
                        :style="{
                            width: `${row.pct}%`,
                            background: colors[row.source],
                        }"
                    />
                </div>
                <p class="text-xs text-muted-foreground">
                    {{ $t(`performance.link_sources.hints.${row.source}`) }}
                </p>
            </li>
        </ul>

        <div
            v-if="data.links.length > 0"
            class="border-t border-border-strong pt-3"
        >
            <p class="mb-1 text-xs font-medium text-muted-foreground">
                {{ $t('performance.link_sources.top_links') }}
            </p>
            <ul class="flex flex-col gap-1 text-xs">
                <li
                    v-for="link in data.links"
                    :key="link.url"
                    class="flex items-baseline justify-between gap-3"
                >
                    <span class="min-w-0 truncate">
                        {{ link.post ?? link.url }}
                    </span>
                    <b class="shrink-0">{{ formatFullNumber(link.clicks) }}</b>
                </li>
            </ul>
        </div>
    </div>
</template>
