<script setup lang="ts">
import { Deferred, Link } from '@inertiajs/vue3';

import ChannelAvatar from '@/components/ChannelAvatar.vue';
import {
    dayLabel,
    engagementClass,
    engagementLabel,
    nextPostLabel,
    NO_VALUE,
} from '@/components/overview/format';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { useConnectChannelDialog } from '@/composables/useConnectChannelDialog';
import { BRAND_GRADIENT } from '@/lib/brandColors';
import { blank, filled } from '@/lib/helpers';
import { publish as channelPublish } from '@/routes/app/channels';
import type { OverviewChannel, OverviewEngagement } from '@/types/overview';

const props = defineProps<{
    channels: OverviewChannel[];
    engagement?: OverviewEngagement;
    canConnect: boolean;
}>();

const { open: openConnectDialog } = useConnectChannelDialog();

const changeOf = (channel: OverviewChannel): number | null => {
    if (blank(props.engagement)) {
        return null;
    }

    const change = props.engagement?.[channel.id];

    if (!filled(change)) {
        return null;
    }

    return change;
};

const weekLabel = (channel: OverviewChannel): string => {
    if (!filled(channel.posting_goal)) {
        return NO_VALUE;
    }

    return `${channel.sent_this_week}/${channel.posting_goal}`;
};

const connectionKey = (channel: OverviewChannel): string => {
    if (channel.connected) {
        return 'overview.pages.connected';
    }

    return 'overview.pages.lost';
};

const weekPercent = (channel: OverviewChannel): number => {
    if (!filled(channel.posting_goal) || !channel.posting_goal) {
        return 0;
    }

    return Math.min(
        100,
        (channel.sent_this_week / channel.posting_goal) * 100,
    );
};

const dotClass = (channel: OverviewChannel): string => {
    if (channel.connected) {
        return 'bg-success';
    }

    return 'bg-destructive';
};
</script>

<template>
    <section class="flex flex-col gap-3" data-testid="overview-pages">
        <div class="flex flex-col gap-1">
            <h2 class="text-base font-semibold text-foreground">
                {{ $t('overview.pages.title') }}
            </h2>
            <p class="text-sm text-muted-foreground">
                {{ $t('overview.pages.engagement_hint') }}
            </p>
        </div>

        <div
            v-if="blank(channels)"
            class="flex flex-wrap items-center justify-between gap-3 rounded-lg border bg-card px-4 py-4 text-sm text-muted-foreground"
            data-testid="overview-pages-empty"
        >
            <p>{{ $t('overview.pages.empty') }}</p>
            <Button
                v-if="canConnect"
                size="sm"
                data-testid="overview-pages-connect"
                @click="openConnectDialog"
            >
                {{ $t('channels.connect') }}
            </Button>
            <p v-else data-testid="overview-pages-ask-admin">
                {{ $t('overview.pages.empty_ask_admin') }}
            </p>
        </div>

        <ul v-else class="grid gap-3 md:grid-cols-2">
            <li
                v-for="channel in channels"
                :key="channel.id"
                class="flex min-w-0 flex-col gap-4 rounded-xl border bg-card p-4 transition hover:border-primary"
                :data-testid="`overview-page-${channel.id}`"
            >
                <div class="flex items-center justify-between gap-3">
                    <Link
                        :href="channelPublish.url(channel.id)"
                        class="flex min-w-0 items-center gap-3 font-semibold text-foreground hover:underline"
                    >
                        <ChannelAvatar
                            :platform="channel.platform"
                            :name="channel.name"
                            :src="channel.avatar_url"
                            :size="40"
                        />
                        <span class="truncate">{{ channel.name }}</span>
                    </Link>
                    <span
                        class="flex shrink-0 items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs"
                    >
                        <span
                            class="size-2 rounded-full"
                            :class="dotClass(channel)"
                            aria-hidden="true"
                        />
                        {{ $t(connectionKey(channel)) }}
                    </span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <div class="flex justify-between text-sm">
                        <span class="text-muted-foreground">{{
                            $t('overview.pages.columns.week')
                        }}</span>
                        <span class="font-medium">{{ weekLabel(channel) }}</span>
                    </div>
                    <div
                        class="h-2 overflow-hidden rounded-full bg-muted"
                        aria-hidden="true"
                    >
                        <div
                            class="h-full rounded-full"
                            :style="{
                                width: `${weekPercent(channel)}%`,
                                background: BRAND_GRADIENT,
                            }"
                        />
                    </div>
                </div>

                <dl class="grid grid-cols-3 gap-2 border-t pt-3 text-sm">
                    <div>
                        <dt class="text-xs text-muted-foreground">
                            {{ $t('overview.pages.columns.next') }}
                        </dt>
                        <dd class="mt-1 font-medium">
                            {{ nextPostLabel(channel.next_post_at, $t) }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted-foreground">
                            {{ $t('overview.pages.columns.until') }}
                        </dt>
                        <dd class="mt-1 font-medium">
                            {{ dayLabel(channel.scheduled_until) }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted-foreground">
                            {{ $t('overview.pages.columns.engagement') }}
                        </dt>
                        <dd class="mt-1 font-medium">
                            <Deferred data="engagement">
                                <template #fallback>
                                    <Skeleton class="h-4 w-14" />
                                </template>
                                <span
                                    :class="engagementClass(changeOf(channel))"
                                    >{{
                                        engagementLabel(changeOf(channel))
                                    }}</span
                                >
                            </Deferred>
                        </dd>
                    </div>
                </dl>
            </li>
        </ul>
    </section>
</template>
