<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import {
    IconAlertTriangle,
    IconChecks,
    IconPhoto,
    IconPlugConnectedX,
} from '@tabler/icons-vue';
import type { Component } from 'vue';

import { Button } from '@/components/ui/button';
import { useNetworkConnect } from '@/composables/useNetworkConnect';
import { blank, filled } from '@/lib/helpers';
import { index as approvalsIndex } from '@/routes/app/approvals';
import { index as contentPlansIndex } from '@/routes/app/content-plans';
import { index as postsIndex } from '@/routes/app/posts';
import { channels as channelSettings } from '@/routes/app/workspace';
import type { OverviewAction, OverviewActionKind } from '@/types/overview';

defineProps<{
    actions: OverviewAction[];
}>();

type Choice = (
    key: string,
    count: number,
    replacements?: Record<string, string>,
) => string;

type Translate = (key: string, replacements?: Record<string, string>) => string;

const ICONS: Record<OverviewActionKind, Component> = {
    approvals: IconChecks,
    disconnected: IconPlugConnectedX,
    failed: IconAlertTriangle,
    missing_images: IconPhoto,
};

const { startConnect } = useNetworkConnect([]);

const sentence = (
    row: OverviewAction,
    t: Translate,
    choice: Choice,
): string => {
    if (row.kind === 'approvals') {
        return choice(approvalKey(row), row.count);
    }

    if (row.kind === 'disconnected') {
        if (filled(row.channel)) {
            return t('overview.actions.disconnected_named', {
                name: row.channel.name,
            });
        }

        return choice('overview.actions.disconnected', row.count);
    }

    if (row.kind === 'failed') {
        return choice('overview.actions.failed', row.count);
    }

    return choice('overview.actions.missing_images', row.count);
};

const approvalKey = (row: OverviewAction): string => {
    if (row.can_act) {
        return 'overview.actions.approvals_decide';
    }

    return 'overview.actions.approvals_waiting';
};

const needsAdmin = (row: OverviewAction): boolean => {
    if (row.kind !== 'disconnected') {
        return false;
    }

    return !row.can_act;
};

const isReconnect = (row: OverviewAction): boolean => {
    if (row.kind !== 'disconnected') {
        return false;
    }

    return row.can_act;
};

const hasLink = (row: OverviewAction): boolean => {
    if (row.kind === 'disconnected') {
        return false;
    }

    return true;
};

const linkUrl = (row: OverviewAction): string => {
    if (row.kind === 'approvals') {
        return approvalsIndex.url();
    }

    if (row.kind === 'failed') {
        return failedUrl(row);
    }

    return imagesUrl(row);
};

const imagesUrl = (row: OverviewAction): string => {
    if (filled(row.plan)) {
        return contentPlansIndex.url({ query: row.plan });
    }

    return contentPlansIndex.url();
};

const failedUrl = (row: OverviewAction): string => {
    if (filled(row.post_id)) {
        return postsIndex.url({ query: { tab: 'sent', post: row.post_id } });
    }

    return postsIndex.url({ query: { tab: 'sent' } });
};

const buttonKey = (row: OverviewAction): string => {
    if (row.kind === 'approvals') {
        return approvalButtonKey(row);
    }

    if (row.kind === 'failed') {
        return 'overview.actions.buttons.view_posts';
    }

    return 'overview.actions.buttons.add_images';
};

const approvalButtonKey = (row: OverviewAction): string => {
    if (row.can_act) {
        return 'overview.actions.buttons.approve';
    }

    return 'overview.actions.buttons.view_waiting';
};

/** One channel reconnects from here; several are picked on the channels page. */
const reconnect = (row: OverviewAction): void => {
    if (filled(row.channel)) {
        startConnect(row.channel.platform, row.channel.id);
        return;
    }

    router.visit(channelSettings.url());
};
</script>

<template>
    <section class="flex flex-col gap-3" data-testid="overview-actions">
        <h2 class="text-base font-semibold text-foreground">
            {{ $t('overview.actions.title') }}
        </h2>

        <div
            v-if="blank(actions)"
            class="flex items-center gap-4 rounded-xl border bg-primary-subtle px-4 py-3"
            data-testid="overview-actions-empty"
        >
            <img
                src="/images/chatbot/mascot.png"
                alt=""
                class="size-14 shrink-0 rounded-full"
            />
            <p class="text-sm font-medium text-foreground">
                {{ $t('overview.actions.empty') }}
            </p>
        </div>

        <ul v-else class="flex flex-col gap-2">
            <li
                v-for="row in actions"
                :key="row.kind"
                class="flex flex-wrap items-center gap-3 rounded-xl border bg-card px-4 py-3"
                :data-testid="`overview-action-${row.kind}`"
            >
                <span
                    class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-primary-subtle text-primary-text"
                >
                    <component
                        :is="ICONS[row.kind]"
                        class="size-5"
                        aria-hidden="true"
                    />
                </span>
                <p class="min-w-0 flex-1 text-sm text-foreground">
                    {{ sentence(row, $t, $tChoice) }}
                    <span v-if="needsAdmin(row)" class="text-muted-foreground">
                        {{ $t('overview.actions.ask_admin') }}
                    </span>
                </p>
                <Button
                    v-if="isReconnect(row)"
                    size="sm"
                    :data-testid="`overview-action-button-${row.kind}`"
                    @click="reconnect(row)"
                >
                    {{ $t('channels.reconnect') }}
                </Button>
                <Button
                    v-if="hasLink(row)"
                    as-child
                    size="sm"
                    :data-testid="`overview-action-button-${row.kind}`"
                >
                    <Link :href="linkUrl(row)">{{ $t(buttonKey(row)) }}</Link>
                </Button>
            </li>
        </ul>
    </section>
</template>
