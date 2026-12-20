<script setup lang="ts">
import { computed } from 'vue';

import ChannelAvatar from '@/components/ChannelAvatar.vue';
import CalendarPostChip from '@/components/publish/CalendarPostChip.vue';
import CalendarSlotChip from '@/components/publish/CalendarSlotChip.vue';
import dayjs from '@/dayjs';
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

const todayKey = computed(() =>
    props.now.tz(props.timezone).format('YYYY-MM-DD'),
);

const lanes = computed(() =>
    Object.values(props.channels).map((channel) => ({
        channel,
        cells: props.days.map((day) => {
            const key = day.format('YYYY-MM-DD');

            return {
                key,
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
</script>

<template>
    <div class="flex-1 overflow-auto" data-testid="calendar-channel-week">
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
                    class="flex min-h-24 flex-col gap-1.5 border-b border-l border-border-strong p-1.5"
                    :class="{ 'bg-primary-subtle': cell.key === todayKey }"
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
                            class="w-full"
                        />
                    </template>
                </div>
            </template>
        </div>
    </div>
</template>
