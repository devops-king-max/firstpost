<script setup lang="ts">
import { IconPlus } from '@tabler/icons-vue';
import { computed } from 'vue';

import ChannelAvatar from '@/components/ChannelAvatar.vue';
import CalendarPostChip from '@/components/publish/CalendarPostChip.vue';
import CalendarSlotChip from '@/components/publish/CalendarSlotChip.vue';
import {
    calendarTargetKey,
    useCalendarDragContext,
} from '@/composables/calendar/useCalendarDrag';
import date from '@/date';
import dayjs from '@/dayjs';
import { DRAFT_DAY_CLOCK, type CalendarDropTarget } from '@/lib/calendarDrop';
import { calendarItems } from '@/lib/calendarItems';
import type {
    CalendarPost,
    CalendarSlot,
    PublishSocialAccount,
} from '@/types/publish';

const props = defineProps<{
    days: dayjs.Dayjs[];
    posts: Record<string, CalendarPost[]>;
    slots: Record<string, CalendarSlot[]>;
    channels: Record<string, PublishSocialAccount>;
    timezone: string;
    now: dayjs.Dayjs;
    canCreatePost: boolean;
}>();

const emit = defineEmits<{
    compose: [at: string, channelId: string];
}>();

const { overTarget, draggingPostId, vCalendarTarget } =
    useCalendarDragContext();

const todayKey = computed(() =>
    props.now.tz(props.timezone).format('YYYY-MM-DD'),
);

const lanes = computed(() =>
    Object.values(props.channels).map((channel) => ({
        channel,
        cells: props.days.map((day) => {
            const key = day.format('YYYY-MM-DD');
            const target: CalendarDropTarget = {
                kind: 'lane',
                dayKey: key,
                channelId: channel.id,
            };

            return {
                key,
                target,
                targetKey: calendarTargetKey(target),
                items: calendarItems(
                    (props.posts[key] ?? []).filter(
                        (post) => post.social_account_id === channel.id,
                    ),
                    (props.slots[key] ?? []).filter(
                        (slot) => slot.channel_id === channel.id,
                    ),
                ),
            };
        }),
    })),
);

type Lane = (typeof lanes.value)[number];
type Cell = Lane['cells'][number];

const isOver = (cell: Cell): boolean => overTarget.value === cell.targetKey;

const cellClass = (cell: Cell): string => {
    if (isOver(cell)) {
        return 'bg-primary/15';
    }

    if (cell.key === todayKey.value) {
        return 'bg-primary-subtle';
    }

    if (cell.key < todayKey.value) {
        return 'bg-accent';
    }

    return '';
};

const canComposeIn = (cell: Cell): boolean => {
    if (!props.canCreatePost || draggingPostId.value) {
        return false;
    }

    return cell.key >= todayKey.value;
};

const cellInstant = (cell: Cell): string =>
    dayjs.tz(`${cell.key}T${DRAFT_DAY_CLOCK}`, props.timezone).utc().format();

const composeIn = (lane: Lane, cell: Cell): void =>
    emit('compose', cellInstant(cell), lane.channel.id);

/** The add button's name, with its day and channel, resolved with the template's `$t`. */
const addPostLabel = (
    translate: (key: string, replacements?: Record<string, string>) => string,
    lane: Lane,
    cell: Cell,
): string => {
    const label = translate('calendar.new_post_on', {
        date: date.formatWeekdayMonthDay(cellInstant(cell), props.timezone),
    });

    return `${label} (${lane.channel.display_label})`;
};
</script>

<template>
    <div
        class="flex-1 overflow-auto"
        data-calendar-scroller
        data-testid="calendar-channel-week"
    >
        <div
            class="grid min-w-[42rem] [--lane-column:7.5rem] sm:min-w-[56rem] sm:[--lane-column:12rem]"
            :style="{
                gridTemplateColumns:
                    'var(--lane-column) repeat(7, minmax(0, 1fr))',
            }"
        >
            <div
                class="sticky top-0 left-0 z-20 border-b border-border-strong bg-card"
            />
            <div
                v-for="day in days"
                :key="day.format('YYYY-MM-DD')"
                class="sticky top-0 z-10 flex flex-col items-center border-b border-l border-border-strong bg-card py-2 text-sm font-medium capitalize"
                :class="
                    day.format('YYYY-MM-DD') === todayKey
                        ? 'text-primary-text'
                        : 'text-muted-foreground'
                "
                :data-testid="`calendar-column-${day.format('YYYY-MM-DD')}`"
            >
                <span>{{ day.format('ddd') }}</span>
                <span
                    class="mt-0.5 flex size-7 items-center justify-center rounded-full text-base"
                    :class="
                        day.format('YYYY-MM-DD') === todayKey
                            ? 'bg-primary text-primary-foreground'
                            : 'text-foreground'
                    "
                    >{{ day.format('D') }}</span
                >
            </div>

            <template v-for="lane in lanes" :key="lane.channel.id">
                <div
                    class="sticky left-0 z-[5] flex items-center gap-2 border-b border-border-strong bg-card p-2 sm:p-3"
                    :data-testid="`calendar-lane-${lane.channel.id}`"
                >
                    <ChannelAvatar
                        :src="lane.channel.avatar_url"
                        :name="lane.channel.display_label"
                        :platform="lane.channel.platform"
                        :size="32"
                        shape="round"
                    />
                    <span class="min-w-0 truncate text-sm font-emphasis">{{
                        lane.channel.display_label
                    }}</span>
                </div>
                <div
                    v-for="cell in lane.cells"
                    :key="cell.key"
                    v-calendar-target="cell.target"
                    class="group flex min-h-24 min-w-0 flex-col gap-1.5 border-b border-l border-border-strong p-1.5"
                    :class="cellClass(cell)"
                    :data-drop-over="isOver(cell) || undefined"
                    :data-testid="`calendar-cell-${lane.channel.id}-${cell.key}`"
                >
                    <template v-for="item in cell.items" :key="item.key">
                        <CalendarPostChip
                            v-if="item.post"
                            :post="item.post"
                            :timezone="timezone"
                            class="w-full"
                        />
                        <CalendarSlotChip
                            v-else-if="item.slot"
                            :posting-slot="item.slot"
                            :channel="channels[item.slot.channel_id] ?? null"
                            :timezone="timezone"
                            :can-create-post="canCreatePost"
                            in-lane
                            class="w-full"
                        />
                    </template>
                    <button
                        v-if="canComposeIn(cell)"
                        type="button"
                        :aria-label="addPostLabel($t, lane, cell)"
                        class="flex min-h-6 flex-1 items-center justify-center rounded-md text-muted-foreground opacity-0 transition-opacity duration-100 ease-in-out group-hover:opacity-100 hover:bg-secondary hover:text-foreground focus-visible:opacity-100 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ring max-md:hidden [@media(hover:none)]:opacity-100"
                        :data-testid="`calendar-add-${lane.channel.id}-${cell.key}`"
                        @click="composeIn(lane, cell)"
                    >
                        <IconPlus class="size-3.5" />
                    </button>
                </div>
            </template>
        </div>
    </div>
</template>
