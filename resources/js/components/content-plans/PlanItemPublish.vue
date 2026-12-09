<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import {
    IconAlertTriangle,
    IconBrandFacebook,
    IconCalendarCheck,
    IconCalendarOff,
    IconCheck,
    IconExternalLink,
    IconLoader2,
    IconRefresh,
} from '@tabler/icons-vue';
import { ref } from 'vue';

import { Button } from '@/components/ui/button';
import type { PlanItem, PlanProps } from '@/types/content-plan';

const props = defineProps<{
    item: PlanItem;
    publish: PlanProps['publish'];
}>();

const busy = ref(false);
const error = ref<string | null>(null);

const act = (method: 'post' | 'delete', url: string): void => {
    busy.value = true;
    error.value = null;

    router[method](
        url,
        {},
        {
            preserveScroll: true,
            preserveState: true,
            only: ['plan', 'flash'],
            onError: (bag) => {
                error.value = Object.values(bag)[0] ?? null;
            },
            onFinish: () => {
                busy.value = false;
            },
        },
    );
};

const schedule = (): void =>
    act('post', `/content-plan-items/${props.item.id}/schedule`);
const cancel = (): void =>
    act('delete', `/content-plan-items/${props.item.id}/schedule`);
const retry = (): void =>
    act('post', `/content-plan-items/${props.item.id}/retry`);
</script>

<template>
    <section
        class="flex flex-col gap-3 rounded-lg border border-indigo-200 bg-indigo-50/60 p-3 dark:border-indigo-500/30 dark:bg-indigo-500/10"
        data-testid="plan-item-publish"
    >
        <span
            class="flex items-center gap-1.5 text-xs font-semibold text-indigo-900 uppercase dark:text-indigo-100"
        >
            <IconBrandFacebook class="size-4" />
            {{ $t('content_plans.publish.section') }}
        </span>

        <!-- published -->
        <template v-if="item.status === 'published'">
            <p
                class="flex items-center gap-1.5 text-sm text-emerald-700 dark:text-emerald-300"
            >
                <IconCheck class="size-4" />
                {{
                    $t('content_plans.publish.published_at', {
                        date: item.publish.published_at ?? '',
                    })
                }}
            </p>
            <a
                v-if="item.post_url"
                :href="item.post_url"
                target="_blank"
                rel="noopener"
                class="inline-flex w-fit items-center gap-1 text-sm font-medium text-indigo-700 underline"
                data-testid="plan-item-post-link"
            >
                <IconExternalLink class="size-4" />
                {{ $t('content_plans.publish.view_post') }}
            </a>
        </template>

        <!-- scheduled -->
        <template v-else-if="item.status === 'scheduled'">
            <p
                class="flex items-center gap-1.5 text-sm"
                data-testid="plan-item-scheduled"
            >
                <IconCalendarCheck class="size-4 text-indigo-600" />
                {{
                    $t('content_plans.publish.will_post', {
                        date: item.publish_cell,
                        tz: publish.timezone,
                        page: publish.page ?? '',
                    })
                }}
            </p>
            <p
                v-if="item.publish.attempts > 0"
                class="text-xs text-amber-700 dark:text-amber-300"
            >
                {{
                    $t('content_plans.publish.attempts', {
                        attempts: String(item.publish.attempts),
                        max: String(item.publish.max_attempts),
                    })
                }}
                <template v-if="item.publish.next_attempt">
                    ·
                    {{
                        $t('content_plans.publish.next_attempt', {
                            date: item.publish.next_attempt,
                        })
                    }}
                </template>
                <br />{{ item.publish.error }}
            </p>
            <Button
                type="button"
                size="sm"
                variant="outline"
                class="w-fit"
                :disabled="busy"
                data-testid="plan-item-unschedule"
                @click="cancel"
            >
                <IconCalendarOff class="size-4" />
                {{ $t('content_plans.publish.cancel') }}
            </Button>
        </template>

        <!-- failed after every try -->
        <template v-else-if="item.status === 'failed'">
            <div
                class="flex flex-col gap-1 rounded-md border border-red-200 bg-red-50 p-2 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-200"
                data-testid="plan-item-publish-error"
            >
                <span class="flex items-center gap-1.5 font-medium">
                    <IconAlertTriangle class="size-4" />
                    {{ $t('content_plans.publish.failed_title') }} ·
                    {{
                        $t('content_plans.publish.attempts', {
                            attempts: String(item.publish.attempts),
                            max: String(item.publish.max_attempts),
                        })
                    }}
                </span>
                <span>{{ item.publish.error }}</span>
            </div>
            <Button
                type="button"
                size="sm"
                class="w-fit bg-indigo-600 text-white hover:bg-indigo-700"
                :disabled="busy"
                data-testid="plan-item-retry"
                @click="retry"
            >
                <IconRefresh class="size-4" />
                {{ $t('content_plans.publish.retry') }}
            </Button>
        </template>

        <!-- not scheduled yet -->
        <template v-else>
            <template v-if="item.publish.problems.length">
                <p class="text-sm text-muted-foreground">
                    {{ $t('content_plans.publish.needs') }}
                </p>
                <ul
                    class="list-disc ps-5 text-sm text-muted-foreground"
                    data-testid="plan-item-publish-problems"
                >
                    <li v-for="problem in item.publish.problems" :key="problem">
                        {{ problem }}
                    </li>
                </ul>
            </template>
            <p v-else class="text-sm">
                {{
                    $t('content_plans.publish.will_post', {
                        date: item.publish_cell,
                        tz: publish.timezone,
                        page: publish.page ?? '',
                    })
                }}
            </p>
            <Button
                type="button"
                size="sm"
                class="w-fit bg-indigo-600 text-white hover:bg-indigo-700"
                :disabled="busy || item.publish.problems.length > 0"
                data-testid="plan-item-schedule"
                @click="schedule"
            >
                <IconLoader2 v-if="busy" class="size-4 animate-spin" />
                <IconCalendarCheck v-else class="size-4" />
                {{ $t('content_plans.publish.schedule') }}
            </Button>
        </template>

        <p v-if="error" class="text-sm text-red-600">{{ error }}</p>
    </section>
</template>
