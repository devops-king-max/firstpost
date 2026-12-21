<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { IconPhotoExclamation, IconX } from '@tabler/icons-vue';
import { computed } from 'vue';

import { useImageReminderDismissal } from '@/composables/contentPlan/useImageReminderDismissal';
import { index as imageLibrary } from '@/routes/app/content-plans/images';
import type { PlanImageReminder } from '@/types/content-plan';

type Translate = (key: string, replacements?: Record<string, string>) => string;

const props = defineProps<{
    reminder: PlanImageReminder;
}>();

const { dismissed, dismiss } = useImageReminderDismissal();

const hasWaitingImages = computed(() => props.reminder.waiting_images > 0);

const waitingLibraryUrl = computed(
    () => imageLibrary({ query: { status: 'waiting' } }).url,
);

const titleLine = ($t: Translate): string =>
    $t('content_plans.image_reminder.title', {
        count: String(props.reminder.count),
    });

const soonestLine = ($t: Translate): string =>
    $t('content_plans.image_reminder.soonest', {
        code: props.reminder.soonest.code,
        brand: props.reminder.soonest.brand,
        when: props.reminder.soonest.publish_cell,
    });

const waitingLine = ($t: Translate): string =>
    $t('content_plans.image_reminder.waiting', {
        count: String(props.reminder.waiting_images),
    });
</script>

<template>
    <div
        v-if="!dismissed"
        class="flex items-start gap-3 rounded-lg border border-border-strong bg-card px-4 py-3 text-sm"
        data-testid="plan-image-reminder"
    >
        <IconPhotoExclamation class="mt-0.5 size-4 shrink-0" />
        <div class="min-w-0 flex-1 space-y-1">
            <p class="font-medium" data-testid="plan-image-reminder-title">
                {{ titleLine($t) }}
            </p>
            <p class="text-muted-foreground">{{ soonestLine($t) }}</p>
            <template v-if="hasWaitingImages">
                <p
                    class="text-muted-foreground"
                    data-testid="plan-image-reminder-waiting"
                >
                    {{ waitingLine($t) }}
                </p>
                <Link
                    :href="waitingLibraryUrl"
                    class="inline-flex h-8 items-center rounded-md border border-border-strong px-3 text-sm font-medium"
                    data-testid="plan-image-reminder-library"
                >
                    {{ $t('content_plans.image_reminder.open_library') }}
                </Link>
            </template>
        </div>
        <button
            type="button"
            class="shrink-0 rounded-md p-1 text-muted-foreground hover:bg-muted"
            :aria-label="$t('content_plans.image_reminder.dismiss')"
            data-testid="plan-image-reminder-dismiss"
            @click="dismiss"
        >
            <IconX class="size-4" />
        </button>
    </div>
</template>
