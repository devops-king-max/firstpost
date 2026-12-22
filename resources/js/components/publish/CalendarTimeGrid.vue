<script setup lang="ts">
import { IconPlus } from '@tabler/icons-vue';
import { computed, nextTick, onMounted, ref, watch } from 'vue';

import CalendarPostChip from '@/components/publish/CalendarPostChip.vue';
import CalendarSlotChip from '@/components/publish/CalendarSlotChip.vue';
import {
    calendarTargetKey,
    useCalendarDragContext,
} from '@/composables/calendar/useCalendarDrag';
import { useBelowBreakpoint } from '@/composables/useBreakpoint';
import date from '@/date';
import dayjs from '@/dayjs';
import { wallClockIn, type CalendarDropTarget } from '@/lib/calendarDrop';
import { calendarItems, type CalendarItem } from '@/lib/calendarItems';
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
    compose: [at: string];
}>();

const ROW_HEIGHT = 106;
const EMPTY_ROW_HEIGHT = 30;

const compact = useBelowBreakpoint('md');
const HOURS = Array.from({ length: 24 }, (_, hour) => hour);

const scroller = ref<HTMLElement | null>(null);

const nowInZone = computed(() => props.now.tz(props.timezone));
const todayKey = computed(() => nowInZone.value.format('YYYY-MM-DD'));

const columns = computed(() =>
    props.days.map((day) => {
        const key = day.format('YYYY-MM-DD');
        const byHour = new Map<number, CalendarItem[]>();

        for (const item of calendarItems(
            props.posts[key] ?? [],
            props.slots[key] ?? [],
        )) {
            const hour = dayjs.utc(item.at).tz(props.timezone).hour();
            byHour.set(hour, [...(byHour.get(hour) ?? []), item]);
        }

        return { day, key, byHour, isToday: key === todayKey.value };
    }),
);

const MAX_CHIPS = 3;

const expandedHours = ref<string[]>([]);

const isExpanded = (key: string, hour: number): boolean =>
    expandedHours.value.includes(`${key}-${hour}`);

const expandHour = (key: string, hour: number): void => {
    expandedHours.value = [...expandedHours.value, `${key}-${hour}`];
};

const isStacked = (
    column: { byHour: Map<number, CalendarItem[]> },
    hour: number,
): boolean => (column.byHour.get(hour)?.length ?? 0) > 1;

const iconOnly = computed(() => compact.value && props.days.length === 7);

const chipClass = (
    column: { byHour: Map<number, CalendarItem[]> },
    hour: number,
): string => {
    if (iconOnly.value) {
        return '';
    }

    return isStacked(column, hour) ? 'w-full shrink-0' : 'flex-1';
};

const visibleItems = (
    key: string,
    hour: number,
    items: CalendarItem[],
): CalendarItem[] =>
    items.length > MAX_CHIPS && !isExpanded(key, hour)
        ? items.slice(0, MAX_CHIPS - 1)
        : items;

const hourLabel = (hour: number): string => String(hour).padStart(2, '0');

const hourSlots = computed(() =>
    props.days.map((day) =>
        HOURS.map((hour) => {
            const start = dayjs.tz(
                `${day.format('YYYY-MM-DD')} ${hourLabel(hour)}:00`,
                props.timezone,
            );
            const target: CalendarDropTarget | null =
                wallClockIn(start, props.timezone).hour === hour
                    ? { kind: 'hour', at: start.utc().format() }
                    : null;

            return {
                start,
                target,
                key: target ? calendarTargetKey(target) : null,
            };
        }),
    ),
);

const pastHours = computed(() =>
    hourSlots.value.map((hours) =>
        hours.map(({ start }) => start.isBefore(props.now)),
    ),
);

const isPastSlot = (column: number, hour: number): boolean =>
    pastHours.value[column][hour];

const { overTarget, draggingPostId, vCalendarTarget } =
    useCalendarDragContext();

const isHourOver = (column: number, hour: number): boolean =>
    hourSlots.value[column][hour].key !== null &&
    overTarget.value === hourSlots.value[column][hour].key;

const isDimmed = (column: number, hour: number, item: CalendarItem): boolean =>
    isHourOver(column, hour) && item.post?.id !== draggingPostId.value;

const itemClass = (
    column: { byHour: Map<number, CalendarItem[]> },
    index: number,
    hour: number,
    item: CalendarItem,
): string[] => [
    chipClass(column, hour),
    isDimmed(index, hour, item) ? 'opacity-50' : '',
];

const compose = (column: number, hour: number): void => {
    emit('compose', hourSlots.value[column][hour].start.utc().format());
};

/** The add button's name, with its day and hour ("New post on Dec 21, 9:00 AM"), resolved with the template's `$t`. */
const addPostLabel = (
    translate: (key: string, replacements?: Record<string, string>) => string,
    column: number,
    hour: number,
): string =>
    translate('calendar.new_post_on', {
        date: date.formatMonthDayTimeInTimezone(
            hourSlots.value[column][hour].start.utc().format(),
            props.timezone,
        ),
    });

/** What the hour's "+N" button reveals: the chips past the visible ones, plus the one it replaces. */
const hiddenCount = (
    column: { byHour: Map<number, CalendarItem[]> },
    hour: number,
): number => (column.byHour.get(hour)?.length ?? 0) - MAX_CHIPS + 1;

/** Hours holding at least one post or slot in any visible day; the rest shrink so the busy times show at once. */
const busyHours = computed(() => {
    const hours = new Set<number>();

    for (const column of columns.value) {
        for (const [hour, items] of column.byHour) {
            if (items.length > 0) {
                hours.add(hour);
            }
        }
    }

    return hours;
});

const rowHeight = (hour: number): number =>
    busyHours.value.has(hour) ? ROW_HEIGHT : EMPTY_ROW_HEIGHT;

const scrollToCurrentHour = (): void => {
    if (!scroller.value) {
        return;
    }

    const first = HOURS.find((hour) => busyHours.value.has(hour)) ?? null;
    const target = first ?? nowInZone.value.hour();

    scroller.value.scrollTop = HOURS.slice(0, target).reduce(
        (sum, hour) => sum + rowHeight(hour),
        0,
    );
};

onMounted(scrollToCurrentHour);

watch(
    () => props.days[0]?.format('YYYY-MM-DD'),
    () => {
        expandedHours.value = [];
        nextTick(scrollToCurrentHour);
    },
);
</script>

<template>
    <div
        ref="scroller"
        class="flex-1 overflow-y-auto overscroll-contain"
        data-calendar-scroller
        data-testid="calendar-time-grid"
    >
        <div
            class="sticky top-0 z-20 grid border-b border-border-strong bg-card"
            :style="{ gridTemplateColumns: `repeat(${days.length}, minmax(0, 1fr))` }"
        >
            <div
                v-for="(column, index) in columns"
                :key="column.key"
                class="-mb-px flex flex-col items-center justify-center border-b p-1.5 text-sm font-medium capitalize md:flex-row md:gap-3 md:p-2.5"
                :class="[
                    index > 0 ? 'border-l border-l-border-strong' : '',
                    column.isToday
                        ? 'border-b-primary-text bg-primary-subtle text-primary-text'
                        : 'border-b-transparent text-muted-foreground',
                ]"
                :data-testid="`calendar-column-${column.key}`"
            >
                <span>{{ column.day.format(compact ? 'ddd' : 'dddd') }}</span>
                <span>{{ column.day.format('D') }}</span>
            </div>
        </div>

        <div
            class="grid"
            :style="{ gridTemplateColumns: `repeat(${days.length}, minmax(0, 1fr))` }"
        >
            <div
                v-for="(column, index) in columns"
                :key="column.key"
                class="relative"
                :class="{ 'bg-primary-subtle': column.isToday }"
            >
                <div
                    v-for="hour in HOURS"
                    :key="hour"
                    v-calendar-target="hourSlots[index][hour].target"
                    class="group relative flex items-start justify-between gap-1 px-1 py-2 md:px-3"
                    :class="{
                        'bg-accent': isPastSlot(index, hour),
                        'bg-primary/15': isHourOver(index, hour),
                        'border-t border-border-strong': hour > 0,
                        'border-l border-border-strong': index > 0,
                    }"
                    :style="{ height: `${rowHeight(hour)}px` }"
                    :data-drop-over="isHourOver(index, hour) || undefined"
                    :data-testid="`calendar-slot-${column.key}-${hourLabel(hour)}`"
                >
                    <div
                        v-if="index === 0 && hour > 0"
                        class="pointer-events-none absolute inset-x-0 top-0 z-10 flex h-px items-center"
                        aria-hidden="true"
                    >
                        <span
                            class="px-2 text-xs leading-[15px] font-medium whitespace-nowrap text-muted-foreground max-sm:px-1"
                            >{{ date.formatHourOption(hourLabel(hour)) }}</span
                        >
                        <span class="h-px flex-1 bg-border-strong" />
                    </div>

                    <div
                        class="flex min-w-0 flex-1"
                        :class="
                            isStacked(column, hour)
                                ? [
                                      'flex-col gap-0.5',
                                      isExpanded(column.key, hour)
                                          ? 'max-h-full overflow-y-auto overscroll-contain'
                                          : '',
                                  ]
                                : 'flex-nowrap'
                        "
                    >
                        <template
                            v-for="item in visibleItems(
                                column.key,
                                hour,
                                column.byHour.get(hour) ?? [],
                            )"
                            :key="item.key"
                        >
                            <CalendarPostChip
                                v-if="item.post"
                                :post="item.post"
                                :timezone="timezone"
                                :compact="iconOnly"
                                :class="itemClass(column, index, hour, item)"
                            />
                            <CalendarSlotChip
                                v-else-if="item.slot"
                                :posting-slot="item.slot"
                                :channel="channels[item.slot.channel_id] ?? null"
                                :timezone="timezone"
                                :can-create-post="canCreatePost"
                                :compact="iconOnly"
                                :class="itemClass(column, index, hour, item)"
                            />
                        </template>
                        <button
                            v-if="
                                !isExpanded(column.key, hour) &&
                                (column.byHour.get(hour)?.length ?? 0) >
                                    MAX_CHIPS
                            "
                            type="button"
                            class="flex h-7 w-full shrink-0 items-center rounded-md px-1.5 text-xs font-medium text-muted-foreground transition-control hover:bg-secondary hover:text-foreground"
                            :aria-label="
                                $t('calendar.more', {
                                    count: String(hiddenCount(column, hour)),
                                })
                            "
                            :data-testid="`calendar-more-${column.key}-${hourLabel(hour)}`"
                            @click="expandHour(column.key, hour)"
                        >
                            +{{ hiddenCount(column, hour) }}
                        </button>
                    </div>

                    <button
                        v-if="
                            canCreatePost &&
                            hourSlots[index][hour].target &&
                            !isPastSlot(index, hour) &&
                            !draggingPostId
                        "
                        type="button"
                        :aria-label="addPostLabel($t, index, hour)"
                        class="flex size-7 shrink-0 items-center justify-center rounded-md border border-border-strong bg-card text-muted-foreground opacity-0 transition-opacity duration-100 ease-in-out group-hover:opacity-100 hover:text-foreground focus-visible:opacity-100 max-md:hidden [@media(hover:none)]:opacity-100"
                        :data-testid="`calendar-add-${column.key}-${hourLabel(hour)}`"
                        @click="compose(index, hour)"
                    >
                        <IconPlus class="size-3.5" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
