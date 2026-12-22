<script setup lang="ts">
import { computed } from 'vue';

import PlatformBrandIcon from '@/components/PlatformBrandIcon.vue';
import {
    calendarTargetKey,
    useCalendarDragContext,
} from '@/composables/calendar/useCalendarDrag';
import { openPostComposer } from '@/composables/useGlobalPostComposer';
import { getPlatformLabel } from '@/composables/usePlatformLogo';
import date from '@/date';
import dayjs from '@/dayjs';
import type { CalendarDropTarget } from '@/lib/calendarDrop';
import type { CalendarSlot, PublishSocialAccount } from '@/types/publish';

const props = defineProps<{
    postingSlot: CalendarSlot;
    channel: PublishSocialAccount | null;
    timezone: string;
    canCreatePost: boolean;
    compact?: boolean;
    /** On a channel's own row, where only that channel's posts may land. */
    inLane?: boolean;
}>();

const time = computed(() =>
    date.formatTimeInTimezone(props.postingSlot.at, props.timezone),
);

const testKey = computed(
    () => `${props.postingSlot.channel_id}-${dayjs.utc(props.postingSlot.at).unix()}`,
);

const { overTarget, vCalendarTarget } = useCalendarDragContext();

const dropTarget = computed(
    (): CalendarDropTarget => ({
        kind: 'slot',
        at: props.postingSlot.at,
        channelId: props.postingSlot.channel_id,
        queueable: props.postingSlot.queueable,
        inLane: props.inLane,
    }),
);

const isOver = computed(
    () => overTarget.value === calendarTargetKey(dropTarget.value),
);

const newPost = (): void => {
    openPostComposer({
        socialAccountIds: [props.postingSlot.channel_id],
        queueSlot: props.postingSlot.at,
    });
};
</script>

<template>
    <component
        v-calendar-target="dropTarget"
        :is="canCreatePost ? 'button' : 'div'"
        :type="canCreatePost ? 'button' : undefined"
        class="group/slot flex shrink-0 items-center rounded-lg border border-dashed border-border-strong bg-[linear-gradient(135deg,transparent_45%,color-mix(in_srgb,var(--color-border)_60%,transparent)_45%_55%,transparent_55%)] bg-size-[8px_8px] text-xs font-medium text-subtle-foreground transition-control enabled:hover:bg-secondary enabled:hover:text-foreground enabled:focus-visible:bg-secondary enabled:focus-visible:text-foreground"
        :class="[
            compact
                ? 'size-7 justify-center'
                : 'h-7 w-full min-w-0 gap-1.5 px-1.5',
            { 'bg-accent': isOver },
        ]"
        :data-drop-over="isOver || undefined"
        :title="channel?.display_label"
        :aria-label="
            channel
                ? $t('posts.publish.slot_aria', {
                      channel: channel.display_label,
                      network: getPlatformLabel(channel.platform),
                      time,
                  })
                : undefined
        "
        :data-testid="`calendar-posting-slot-${testKey}`"
        @click="canCreatePost ? newPost() : undefined"
    >
        <PlatformBrandIcon
            v-if="channel"
            :platform="channel.platform"
            class="opacity-60"
            :class="compact ? 'size-3.5' : 'shrink-0'"
            :data-testid="`calendar-posting-slot-icon-${testKey}`"
        />
        <template v-if="!compact">
            <span
                :class="[
                    'truncate',
                    canCreatePost
                        ? 'group-hover/slot:hidden group-focus-visible/slot:hidden'
                        : '',
                ]"
                >{{ time }}</span
            >
            <span
                v-if="canCreatePost"
                class="hidden truncate group-hover/slot:inline group-focus-visible/slot:inline"
                >{{ $t('posts.publish.add_post_in_slot') }}</span
            >
        </template>
    </component>
</template>
