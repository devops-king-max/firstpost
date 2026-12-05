<script setup lang="ts">
import MetricDelta from '@/components/analytics/performance/MetricDelta.vue';
import { BRAND } from '@/lib/brandColors';
import { formatFullNumber } from '@/lib/utils';
import type { PerformanceScorecard } from '@/types/performance';

defineProps<{ cards: PerformanceScorecard[]; selected: string | null }>();
defineEmits<{ select: [id: string] }>();

const pct = (value: number | null): string =>
    value === null
        ? '—'
        : `${value.toLocaleString(undefined, { maximumFractionDigits: 1 })}%`;

const scoreColor = (score: number | null): string => {
    if (score === null) {
        return BRAND.tealDark;
    }

    return score >= 90
        ? BRAND.emerald
        : score >= 60
          ? BRAND.tealDark
          : BRAND.pink;
};
</script>

<template>
    <div class="overflow-x-auto" data-testid="performance-scoreboard">
        <table class="w-full min-w-[44rem] text-sm">
            <thead>
                <tr
                    class="border-b border-border-strong text-left text-xs text-muted-foreground"
                >
                    <th class="py-2 pr-3 font-medium">
                        {{ $t('performance.scoreboard.channel') }}
                    </th>
                    <th class="px-3 py-2 text-right font-medium">
                        {{ $t('performance.goals.metrics.posts') }}
                    </th>
                    <th class="px-3 py-2 text-right font-medium">
                        {{ $t('performance.goals.metrics.views') }}
                    </th>
                    <th class="px-3 py-2 text-right font-medium">
                        {{ $t('performance.goals.metrics.engagements') }}
                    </th>
                    <th class="px-3 py-2 text-right font-medium">
                        {{ $t('performance.kpi.engagement_rate') }}
                    </th>
                    <th class="px-3 py-2 text-right font-medium">
                        {{ $t('performance.goals.metrics.follows') }}
                    </th>
                    <th class="py-2 pl-3 text-right font-medium">
                        {{ $t('performance.scoreboard.kpi') }}
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr
                    v-for="card in cards"
                    :key="card.id"
                    class="cursor-pointer border-b border-border-strong/60 transition last:border-0 hover:bg-muted/50"
                    :class="{
                        'bg-[#E8F7F6] dark:bg-teal-950/40':
                            selected === card.id,
                    }"
                    :data-testid="`scoreboard-${card.id}`"
                    @click="$emit('select', card.id)"
                >
                    <td class="py-3 pr-3">
                        <span class="flex items-center gap-2 font-medium">
                            <img
                                v-if="card.avatar_url"
                                :src="card.avatar_url"
                                alt=""
                                class="size-6 rounded-full"
                            />
                            {{ card.name }}
                        </span>
                    </td>
                    <td class="px-3 py-3 text-right">
                        <div class="font-semibold">
                            {{ formatFullNumber(card.posts) }}
                        </div>
                    </td>
                    <td class="px-3 py-3 text-right">
                        <div class="font-semibold">
                            {{ formatFullNumber(card.views) }}
                        </div>
                        <MetricDelta :change="card.changes.views" />
                    </td>
                    <td class="px-3 py-3 text-right">
                        <div class="font-semibold">
                            {{ formatFullNumber(card.engagements) }}
                        </div>
                        <MetricDelta :change="card.changes.engagements" />
                    </td>
                    <td class="px-3 py-3 text-right font-semibold">
                        {{ pct(card.engagement_rate) }}
                    </td>
                    <td class="px-3 py-3 text-right">
                        <div class="font-semibold">
                            {{ formatFullNumber(card.follows) }}
                        </div>
                        <div class="text-xs text-muted-foreground">
                            {{
                                $t('performance.scoreboard.followers', {
                                    count: formatFullNumber(card.followers),
                                })
                            }}
                        </div>
                    </td>
                    <td class="py-3 pl-3 text-right">
                        <template v-if="card.score !== null">
                            <div
                                class="text-base font-bold"
                                :style="{ color: scoreColor(card.score) }"
                            >
                                {{ card.score }}%
                            </div>
                            <div class="text-xs text-muted-foreground">
                                {{
                                    $t(
                                        `performance.goals.status.${card.status}`,
                                    )
                                }}
                            </div>
                        </template>
                        <span v-else class="text-xs text-muted-foreground">{{
                            $t('performance.scoreboard.no_goals')
                        }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
