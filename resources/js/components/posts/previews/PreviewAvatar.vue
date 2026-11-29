<script setup lang="ts">
import { computed, ref } from 'vue';

import type { PreviewAccount } from '@/components/posts/previews/types';
import { getInitials } from '@/composables/useInitials';

const props = withDefaults(
    defineProps<{
        account: PreviewAccount;
        square?: boolean;
    }>(),
    { square: false },
);

/**
 * A stored avatar can stop resolving (a file missing from the disk, an expired
 * network CDN link), so a failed load falls back to the initials instead of the
 * browser's broken-image icon. A new avatar gets a fresh attempt.
 */
const failedSrc = ref<string | null>(null);

const showImage = computed(
    () =>
        Boolean(props.account.avatar_url) &&
        failedSrc.value !== props.account.avatar_url,
);

const handleImageError = () => {
    failedSrc.value = props.account.avatar_url;
};
</script>

<template>
    <span
        class="flex shrink-0 items-center justify-center overflow-hidden bg-primary-strong text-sm font-medium text-primary-strong-foreground"
        :class="square ? 'rounded-md' : 'rounded-full'"
    >
        <img
            v-if="showImage"
            :src="account.avatar_url ?? undefined"
            :alt="account.display_label"
            class="size-full object-cover"
            data-testid="preview-avatar-image"
            @error="handleImageError"
        />
        <span v-else data-testid="preview-avatar-fallback">{{
            getInitials(account.display_label)
        }}</span>
    </span>
</template>
