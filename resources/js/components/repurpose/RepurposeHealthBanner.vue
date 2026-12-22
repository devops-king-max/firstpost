<script setup lang="ts">
import { IconAlertTriangle, IconRefresh } from '@tabler/icons-vue';
import { computed } from 'vue';

import { Alert, AlertDescription } from '@/components/ui/alert';
import type { ChannelAccount } from '@/types/channel';
import type { Repurpose } from '@/types/repurpose';
import { RepurposeHealth, type RepurposeHealthValue, RepurposeStatus } from '@/types/repurpose-status';
import { SocialAccountStatus } from '@/types/social-account-status';

const props = defineProps<{
    repurpose: Repurpose;
    accounts: ChannelAccount[];
}>();

const state = computed<RepurposeHealthValue | null>(() => {
    if (props.repurpose.status !== RepurposeStatus.Paused || props.repurpose.paused_reason === null) {
        return null;
    }

    if (!props.repurpose.source_social_account_id) {
        return RepurposeHealth.SourceMissing;
    }

    const source = props.accounts.find((account) => account.id === props.repurpose.source_social_account_id);

    if (!source || source.status !== SocialAccountStatus.Connected) {
        return RepurposeHealth.SourceUnusable;
    }

    const usable = props.repurpose.destinations.filter((destination) => {
        const account = props.accounts.find((item) => item.id === destination.social_account_id);

        return account !== undefined;
    });

    return usable.length === 0 ? RepurposeHealth.NoDestinations : RepurposeHealth.Ready;
});

const isReady = computed((): boolean => state.value === RepurposeHealth.Ready);

const bannerVariant = computed((): 'success' | 'warning' => {
    if (isReady.value) {
        return 'success';
    }

    return 'warning';
});
</script>

<template>
    <Alert v-if="state" :variant="bannerVariant" data-testid="repurpose-health-banner">
        <IconRefresh v-if="isReady" />
        <IconAlertTriangle v-else />

        <AlertDescription class="leading-relaxed">
            {{ $t(`repurposes.health.${state}`) }}
        </AlertDescription>
    </Alert>
</template>
