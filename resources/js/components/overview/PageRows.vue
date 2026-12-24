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
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { useConnectChannelDialog } from '@/composables/useConnectChannelDialog';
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

        <div v-else class="overflow-x-auto rounded-lg border bg-card">
            <Table class="whitespace-nowrap">
                <TableHeader>
                    <TableRow>
                        <TableHead>{{
                            $t('overview.pages.columns.page')
                        }}</TableHead>
                        <TableHead>{{
                            $t('overview.pages.columns.connection')
                        }}</TableHead>
                        <TableHead>{{
                            $t('overview.pages.columns.week')
                        }}</TableHead>
                        <TableHead>{{
                            $t('overview.pages.columns.next')
                        }}</TableHead>
                        <TableHead>{{
                            $t('overview.pages.columns.until')
                        }}</TableHead>
                        <TableHead>{{
                            $t('overview.pages.columns.engagement')
                        }}</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow
                        v-for="channel in channels"
                        :key="channel.id"
                        :data-testid="`overview-page-${channel.id}`"
                    >
                        <TableCell>
                            <Link
                                :href="channelPublish.url(channel.id)"
                                class="flex items-center gap-2 font-medium text-foreground hover:underline"
                            >
                                <ChannelAvatar
                                    :platform="channel.platform"
                                    :name="channel.name"
                                    :src="channel.avatar_url"
                                    :size="28"
                                />
                                <span class="max-w-48 truncate">{{
                                    channel.name
                                }}</span>
                            </Link>
                        </TableCell>
                        <TableCell>
                            <span class="flex items-center gap-2">
                                <span
                                    class="size-2 rounded-full"
                                    :class="dotClass(channel)"
                                    aria-hidden="true"
                                />
                                {{ $t(connectionKey(channel)) }}
                            </span>
                        </TableCell>
                        <TableCell>{{ weekLabel(channel) }}</TableCell>
                        <TableCell>{{
                            nextPostLabel(channel.next_post_at, $t)
                        }}</TableCell>
                        <TableCell>{{
                            dayLabel(channel.scheduled_until)
                        }}</TableCell>
                        <TableCell>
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
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>
    </section>
</template>
