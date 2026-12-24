<script setup lang="ts">
import { IconCalendarStar } from '@tabler/icons-vue';

import {
    Tooltip,
    TooltipContent,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import date from '@/date';
import { filled } from '@/lib/helpers';
import type { MonthOccasion } from '@/types/plan-occasion';

defineProps<{ occasions: MonthOccasion[] }>();

const occasionKey = (occasion: MonthOccasion): string =>
    `${occasion.date} ${occasion.name}`;
</script>

<template>
    <ul
        v-if="filled(occasions)"
        class="flex flex-wrap items-center gap-2 text-sm"
        :aria-label="$t('occasions.strip_label')"
        data-testid="plan-occasions"
    >
        <li aria-hidden="true">
            <IconCalendarStar class="size-4 text-muted-foreground" />
        </li>
        <li v-for="occasion in occasions" :key="occasionKey(occasion)">
            <Tooltip v-if="filled(occasion.note)">
                <TooltipTrigger as-child>
                    <button
                        type="button"
                        class="rounded-full border border-dashed border-border bg-card px-3 py-1"
                        data-testid="plan-occasion"
                    >
                        <span class="font-emphasis">{{
                            date.formatMonthDay(occasion.date)
                        }}</span>
                        {{ occasion.name }}
                    </button>
                </TooltipTrigger>
                <TooltipContent>{{ occasion.note }}</TooltipContent>
            </Tooltip>
            <span
                v-else
                class="inline-block rounded-full border border-border bg-card px-3 py-1"
                data-testid="plan-occasion"
            >
                <span class="font-emphasis">{{
                    date.formatMonthDay(occasion.date)
                }}</span>
                {{ occasion.name }}
            </span>
        </li>
    </ul>
</template>
