<script setup lang="ts">
import { trans } from 'laravel-vue-i18n';
import { computed } from 'vue';

import { BRAND } from '@/lib/brandColors';
import { formatFullNumber } from '@/lib/utils';
import type { PerformanceFormat } from '@/types/performance';

const props = defineProps<{ formats: PerformanceFormat[] }>();

const label = (type: string): string => {
    const key = `performance.formats.${type}`;
    const text = trans(key);

    return text === key ? type : text;
};

const rows = computed(() => {
    const max = Math.max(
        ...props.formats.map((format) => format.avg_engagements),
        1,
    );

    return props.formats.map((format, index) => ({
        ...format,
        label: label(format.type),
        width: Math.max(
            (format.avg_engagements / max) * 100,
            format.avg_engagements > 0 ? 4 : 0,
        ),
        winner:
            index === 0 &&
            props.formats.length > 1 &&
            format.avg_engagements > 0,
    }));
});
</script>

<template>
    <ul class="flex flex-col gap-4" data-testid="performance-formats">
        <li v-for="row in rows" :key="row.type">
            <div class="mb-1 flex items-baseline justify-between gap-2 text-sm">
                <span class="font-medium">
                    {{ row.label }}
                    <span class="text-xs font-normal text-muted-foreground">
                        ·
                        {{
                            $t('performance.formats.posts', {
                                count: String(row.posts),
                            })
                        }}
                    </span>
                </span>
                <span class="font-semibold">
                    {{ formatFullNumber(row.avg_engagements) }}
                    <span class="text-xs font-normal text-muted-foreground">
                        {{ $t('performance.formats.per_post') }}
                    </span>
                </span>
            </div>
            <div
                class="h-3 overflow-hidden rounded-full"
                :style="{ background: BRAND.tealSoft }"
            >
                <div
                    class="h-full rounded-full"
                    :style="{
                        width: `${row.width}%`,
                        background: row.winner
                            ? `linear-gradient(90deg, ${BRAND.pink}, ${BRAND.pinkSoft})`
                            : `linear-gradient(90deg, ${BRAND.turquoise}, ${BRAND.banana})`,
                    }"
                />
            </div>
            <p
                v-if="row.engagement_rate !== null"
                class="mt-1 text-xs text-muted-foreground"
            >
                {{
                    $t('performance.formats.rate', {
                        rate: String(row.engagement_rate),
                    })
                }}
            </p>
        </li>
    </ul>
</template>
