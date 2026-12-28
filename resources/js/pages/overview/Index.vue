<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { IconLayoutDashboard } from '@tabler/icons-vue';

import HeaderTitle from '@/components/HeaderTitle.vue';
import PageRows from '@/components/overview/PageRows.vue';
import SummaryTiles from '@/components/overview/SummaryTiles.vue';
import ThingsToActOn from '@/components/overview/ThingsToActOn.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type {
    OverviewAction,
    OverviewChannel,
    OverviewEngagement,
} from '@/types/overview';

defineProps<{
    actions: OverviewAction[];
    overviewChannels: OverviewChannel[];
    canConnectChannels: boolean;
    engagement?: OverviewEngagement;
}>();
</script>

<template>
    <AppLayout>
        <Head :title="$t('overview.title')" />
        <div
            class="mx-auto flex w-full max-w-5xl flex-col gap-6 px-4 py-6 md:px-8"
        >
            <HeaderTitle
                :title="$t('overview.title')"
                :icon="IconLayoutDashboard"
            />
            <SummaryTiles :actions="actions" :channels="overviewChannels" />
            <ThingsToActOn :actions="actions" />
            <PageRows
                :channels="overviewChannels"
                :engagement="engagement"
                :can-connect="canConnectChannels"
            />
        </div>
    </AppLayout>
</template>
