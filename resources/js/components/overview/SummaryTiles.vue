<script setup lang="ts">
import {
    IconCalendarClock,
    IconListCheck,
    IconPlugConnected,
    IconSend,
} from '@tabler/icons-vue';
import { computed } from 'vue';

import { nextPostLabel, NO_VALUE } from '@/components/overview/format';
import { blank, filled } from '@/lib/helpers';
import type { OverviewAction, OverviewChannel } from '@/types/overview';

const props = defineProps<{
    actions: OverviewAction[];
    channels: OverviewChannel[];
}>();

const todo = computed((): number =>
    props.actions.reduce((total, action) => total + action.count, 0),
);

/** Only channels with a posting goal count, so the two numbers compare like with like. */
const week = computed((): string => {
    const withGoal = props.channels.filter((channel) =>
        filled(channel.posting_goal),
    );

    if (blank(withGoal)) {
        return NO_VALUE;
    }

    const sent = withGoal.reduce((n, channel) => n + channel.sent_this_week, 0);
    const goal = withGoal.reduce(
        (n, channel) => n + (channel.posting_goal ?? 0),
        0,
    );

    return `${sent}/${goal}`;
});

const connected = computed((): string => {
    if (blank(props.channels)) {
        return NO_VALUE;
    }

    const count = props.channels.filter((channel) => channel.connected).length;

    return `${count}/${props.channels.length}`;
});

const nextChannel = computed(
    (): OverviewChannel | null =>
        props.channels
            .filter((channel) => filled(channel.next_post_at))
            .sort(
                (a, b) =>
                    Date.parse(a.next_post_at ?? '') -
                    Date.parse(b.next_post_at ?? ''),
            )[0] ?? null,
);
</script>

<template>
    <dl
        class="grid grid-cols-2 gap-3 lg:grid-cols-4"
        data-testid="overview-summary"
    >
        <div class="flex flex-col gap-2 rounded-xl border bg-card p-4">
            <dt
                class="flex items-center gap-2 text-sm text-muted-foreground"
            >
                <IconListCheck
                    class="size-4 text-primary-text"
                    aria-hidden="true"
                />
                {{ $t('overview.actions.title') }}
            </dt>
            <dd class="text-2xl font-semibold text-foreground">{{ todo }}</dd>
        </div>
        <div class="flex flex-col gap-2 rounded-xl border bg-card p-4">
            <dt
                class="flex items-center gap-2 text-sm text-muted-foreground"
            >
                <IconSend
                    class="size-4 text-primary-text"
                    aria-hidden="true"
                />
                {{ $t('overview.pages.columns.week') }}
            </dt>
            <dd class="text-2xl font-semibold text-foreground">{{ week }}</dd>
        </div>
        <div class="flex flex-col gap-2 rounded-xl border bg-card p-4">
            <dt
                class="flex items-center gap-2 text-sm text-muted-foreground"
            >
                <IconPlugConnected
                    class="size-4 text-primary-text"
                    aria-hidden="true"
                />
                {{ $t('overview.pages.columns.connection') }}
            </dt>
            <dd class="text-2xl font-semibold text-foreground">
                {{ connected }}
            </dd>
        </div>
        <div class="flex min-w-0 flex-col gap-2 rounded-xl border bg-card p-4">
            <dt
                class="flex items-center gap-2 text-sm text-muted-foreground"
            >
                <IconCalendarClock
                    class="size-4 text-primary-text"
                    aria-hidden="true"
                />
                {{ $t('overview.pages.columns.next') }}
            </dt>
            <dd class="min-w-0">
                <p class="text-lg leading-8 font-semibold text-foreground">
                    {{
                        nextPostLabel(nextChannel?.next_post_at ?? null, $t)
                    }}
                </p>
                <p
                    v-if="nextChannel"
                    class="truncate text-xs text-muted-foreground"
                >
                    {{ nextChannel.name }}
                </p>
            </dd>
        </div>
    </dl>
</template>
