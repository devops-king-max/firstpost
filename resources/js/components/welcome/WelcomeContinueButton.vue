<script setup lang="ts">
import { IconArrowRight } from '@tabler/icons-vue';
import { computed } from 'vue';

import { Button } from '@/components/ui/button';

const props = defineProps<{
    disabled: boolean;
    testid: string;
    label?: string;
    processing?: boolean;
}>();

/** A button that waits on its request stays disabled until it is done. */
const isBlocked = computed(
    (): boolean => props.disabled || props.processing === true,
);

const emit = defineEmits<{
    (event: 'continue'): void;
}>();

const proceed = (): void => {
    emit('continue');
};
</script>

<template>
    <Button
        type="button"
        size="lg"
        class="w-full"
        :disabled="isBlocked"
        :loading="processing"
        :data-testid="testid"
        @click="proceed"
    >
        {{ label ?? $t('welcome.continue') }}
        <IconArrowRight class="size-4 rtl:rotate-180" />
    </Button>
</template>
