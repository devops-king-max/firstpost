<script setup lang="ts">
import {
    IconAlertTriangle,
    IconArrowRight,
    IconCalendarTime,
    IconExternalLink,
    IconGripVertical,
    IconMessage,
    IconPhoto,
    IconPhotoEdit,
} from '@tabler/icons-vue';
import { computed } from 'vue';

import {
    STATUS_STYLE,
    strongColor,
} from '@/components/content-plans/planStyles';
import { Badge } from '@/components/ui/badge';
import type { PlanItem, PlanPillar, PlanStatus } from '@/types/content-plan';

const props = defineProps<{
    item: PlanItem;
    pillar: PlanPillar | null;
    statuses: PlanStatus[];
    draggable?: boolean;
}>();

defineEmits<{ open: [] }>();

const accent = computed(() =>
    props.pillar ? strongColor(props.pillar.color) : 'var(--border)',
);
const statusLabel = computed(
    () =>
        props.statuses.find((status) => status.value === props.item.status)
            ?.label ?? props.item.status,
);
</script>

<template>
    <article
        class="group relative flex cursor-pointer flex-col gap-3 rounded-xl border bg-card p-4 shadow-xs transition hover:-translate-y-0.5 hover:shadow-md"
        :style="{ borderLeft: `4px solid ${accent}` }"
        :data-testid="`plan-card-${item.code}`"
        @click="$emit('open')"
    >
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <IconGripVertical
                v-if="draggable ?? true"
                class="-ms-1 size-4 cursor-grab text-muted-foreground opacity-0 group-hover:opacity-100"
            />
            <Badge
                class="border-transparent bg-foreground font-bold text-background"
                >{{ item.code }}</Badge
            >
            <span
                v-if="item.publish_cell"
                class="inline-flex items-center gap-1 text-muted-foreground"
            >
                <IconCalendarTime class="size-3.5" /> {{ item.publish_cell }}
            </span>
            <span
                v-if="item.images.length"
                class="inline-flex items-center gap-0.5 text-teal-700 dark:text-teal-300"
                :title="
                    $t('content_plans.images.count', {
                        count: String(item.images.length),
                    })
                "
                data-testid="plan-card-images"
            >
                <IconPhoto class="size-3.5" /> {{ item.images.length }}
            </span>
            <Badge
                class="ms-auto border-transparent"
                :class="STATUS_STYLE[item.status]"
            >
                {{ statusLabel }}
            </Badge>
        </div>

        <Badge
            v-if="pillar"
            class="max-w-full self-start border-transparent font-semibold"
            :style="{ backgroundColor: pillar.color, color: accent }"
        >
            {{ pillar.code }} · {{ pillar.name }}
        </Badge>

        <div class="flex flex-col gap-1">
            <h3 class="text-[15px] leading-snug font-semibold text-foreground">
                {{ item.hook || $t('content_plans.card.no_hook') }}
            </h3>
            <p v-if="item.angle" class="text-xs text-muted-foreground">
                {{ item.angle }}
            </p>
        </div>

        <div
            v-if="item.image_text"
            class="flex gap-2 rounded-lg bg-muted/60 px-3 py-2 text-xs leading-relaxed"
        >
            <IconPhotoEdit
                class="mt-0.5 size-3.5 shrink-0 text-muted-foreground"
            />
            <span class="line-clamp-2">{{ item.image_text }}</span>
        </div>

        <p
            v-if="item.caption_points"
            class="line-clamp-3 text-sm leading-relaxed text-foreground/80"
        >
            {{ item.caption_points }}
        </p>

        <p
            v-if="item.cta"
            class="flex items-start gap-1.5 text-xs font-medium"
            :style="{ color: accent }"
        >
            <IconArrowRight class="mt-0.5 size-3.5 shrink-0" />
            <span class="line-clamp-2">{{ item.cta }}</span>
        </p>

        <p
            v-if="item.notes"
            class="flex items-start gap-1.5 rounded-lg bg-amber-50 px-2.5 py-1.5 text-xs text-amber-800 dark:bg-amber-500/10 dark:text-amber-200"
        >
            <IconAlertTriangle class="mt-0.5 size-3.5 shrink-0" />
            <span class="line-clamp-2">{{ item.notes }}</span>
        </p>

        <div
            v-if="item.boss_feedback || item.boss_approved"
            class="flex items-start gap-1.5 rounded-lg border px-2.5 py-1.5 text-xs"
            :class="
                item.boss_approved
                    ? 'border-emerald-300 bg-emerald-50 text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-200'
                    : 'border-red-200 bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-200'
            "
        >
            <IconMessage class="mt-0.5 size-3.5 shrink-0" />
            <span class="line-clamp-3">
                <strong v-if="item.boss_approved">{{
                    $t('content_plans.card.boss_ok')
                }}</strong>
                {{ item.boss_feedback }}
            </span>
        </div>

        <a
            v-if="item.post_url"
            :href="item.post_url"
            target="_blank"
            rel="noopener"
            class="inline-flex items-center gap-1 self-start text-xs text-info-text hover:underline"
            @click.stop
        >
            <IconExternalLink class="size-3.5" />
            {{ $t('content_plans.card.view_post') }}
        </a>
    </article>
</template>
