<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import {
    IconAlertTriangle,
    IconCalendarTime,
    IconChecks,
} from '@tabler/icons-vue';
import { reactive, ref } from 'vue';

import ApprovalsEmptyIllustration from '@/components/approvals/ApprovalsEmptyIllustration.vue';
import EmptyState from '@/components/EmptyState.vue';
import HeaderTitle from '@/components/HeaderTitle.vue';
import { Button } from '@/components/ui/button';
import { useViewTimezone } from '@/composables/useViewTimezone';
import date from '@/date';
import AppLayout from '@/layouts/AppLayout.vue';
import { filled } from '@/lib/helpers';
import type { ApprovalItem, ApprovalItemStatus } from '@/types/approvals';

const props = defineProps<{
    isApprover: boolean;
    hasApprover: boolean;
    items: ApprovalItem[];
    feedbackMax: number;
}>();

const BADGE: Record<ApprovalItemStatus, string> = {
    pending: 'bg-amber-500/15 text-amber-700 dark:text-amber-300',
    approved: 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300',
    rejected: 'bg-red-500/15 text-red-700 dark:text-red-300',
};

interface Draft {
    title: string;
    body: string;
    feedback: string;
}

const drafts = reactive<Record<string, Draft>>(
    Object.fromEntries(
        props.items.map((item) => [
            item.key,
            { title: item.title ?? '', body: item.body, feedback: '' },
        ]),
    ),
);
const busy = ref<string | null>(null);
const errors = reactive<Record<string, string>>({});

const decide = (item: ApprovalItem, decision: 'approve' | 'reject'): void => {
    const draft = drafts[item.key];
    const url = `/approvals/${item.kind === 'idea' ? 'ideas' : 'posts'}/${item.id}/${decision}`;
    const data =
        item.kind === 'idea'
            ? { title: draft.title, body: draft.body, feedback: draft.feedback }
            : { content: draft.body, feedback: draft.feedback };

    busy.value = item.key;
    delete errors[item.key];

    router.post(url, data, {
        preserveScroll: true,
        onError: (bag) => {
            errors[item.key] = Object.values(bag)[0] ?? '';
        },
        onFinish: () => {
            busy.value = null;
        },
    });
};

type Translate = (key: string, replacements: Record<string, string>) => string;

const viewTimezone = useViewTimezone();

/** A content plan idea carries the time its plan asked for. */
const hasPlannedTime = (item: ApprovalItem): boolean => {
    return filled(item.planned_publish_at);
};

const plannedLabel = (translate: Translate, item: ApprovalItem): string => {
    if (!filled(item.planned_publish_at)) {
        return '';
    }

    return translate('approvals.planned_for', {
        time: date.formatMonthDayTimeInTimezone(
            item.planned_publish_at,
            viewTimezone.value,
        ),
    });
};

/** Only a request still waiting says what approving it now will do. */
const showsPlannedPassed = (item: ApprovalItem): boolean => {
    if (item.status !== 'pending') {
        return false;
    }

    return item.planned_time_passed === true;
};

const emptyTitle = (t: (key: string) => string): string => {
    if (props.isApprover) {
        return t('approvals.empty_approver');
    }

    return t('approvals.empty_staff');
};

const pending = () => props.items.filter((item) => item.status === 'pending');
const decided = () => props.items.filter((item) => item.status !== 'pending');
const when = (iso: string | null): string =>
    iso ? new Date(iso).toLocaleString() : '';
</script>

<template>
    <AppLayout>
        <Head :title="$t('approvals.nav')" />
        <div class="mx-auto flex w-full max-w-3xl flex-col gap-6 px-4 py-6">
            <header class="flex flex-col gap-1">
                <HeaderTitle
                    :title="
                        isApprover
                            ? $t('approvals.title_approver')
                            : $t('approvals.title_staff')
                    "
                    :icon="IconChecks"
                />
                <p class="text-sm text-muted-foreground">
                    {{
                        isApprover
                            ? $t('approvals.subtitle_approver')
                            : $t('approvals.subtitle_staff')
                    }}
                </p>
            </header>

            <p
                v-if="!hasApprover"
                class="rounded-md border border-amber-500/30 bg-amber-500/10 p-3 text-sm"
                data-testid="approvals-no-approver"
            >
                {{ $t('approvals.no_approver') }}
            </p>

            <EmptyState
                v-if="items.length === 0"
                :title="emptyTitle($t)"
                data-testid="approvals-empty"
            >
                <template #illustration>
                    <ApprovalsEmptyIllustration />
                </template>
            </EmptyState>

            <template
                v-for="group in [
                    { id: 'pending', list: pending() },
                    { id: 'decided', list: decided() },
                ]"
                :key="group.id"
            >
                <section
                    v-if="group.list.length > 0"
                    class="flex flex-col gap-3"
                >
                    <h2 class="text-sm font-emphasis text-muted-foreground">
                        {{ $t(`approvals.group.${group.id}`) }}
                    </h2>

                    <article
                        v-for="item in group.list"
                        :key="item.key"
                        class="flex flex-col gap-3 rounded-lg border bg-card p-4"
                        :data-testid="`approval-${item.key}`"
                    >
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span
                                class="rounded-full px-2 py-0.5 font-emphasis"
                                :class="BADGE[item.status]"
                                >{{
                                    $t(`approvals.status.${item.status}`)
                                }}</span
                            >
                            <span class="text-muted-foreground">{{
                                $t(`approvals.kind.${item.kind}`)
                            }}</span>
                            <span
                                v-for="channel in item.channels"
                                :key="channel"
                                class="rounded bg-muted px-1.5 py-0.5"
                                >{{ channel }}</span
                            >
                            <span class="ms-auto text-muted-foreground">
                                {{ item.requester }} ·
                                {{ when(item.requested_at) }}
                            </span>
                        </div>

                        <img
                            v-if="item.images[0]"
                            :src="item.images[0]"
                            alt=""
                            class="max-h-64 w-full rounded-md object-cover"
                        />

                        <p
                            v-if="hasPlannedTime(item)"
                            class="flex items-center gap-1.5 text-sm text-muted-foreground"
                            :data-testid="`approval-planned-${item.key}`"
                        >
                            <IconCalendarTime class="size-4 shrink-0" />
                            {{ plannedLabel($t, item) }}
                        </p>
                        <p
                            v-if="showsPlannedPassed(item)"
                            class="flex items-start gap-1.5 rounded-md border border-amber-500/30 bg-amber-500/10 p-3 text-sm"
                            :data-testid="`approval-planned-passed-${item.key}`"
                        >
                            <IconAlertTriangle
                                class="mt-0.5 size-4 shrink-0 text-amber-600"
                            />
                            {{ $t('approvals.planned_passed') }}
                        </p>

                        <template
                            v-if="isApprover && item.status === 'pending'"
                        >
                            <input
                                v-if="item.kind === 'idea'"
                                v-model="drafts[item.key].title"
                                class="h-9 rounded-md border bg-background px-3 text-sm"
                                :placeholder="$t('approvals.title_placeholder')"
                            />
                            <textarea
                                v-model="drafts[item.key].body"
                                rows="6"
                                class="rounded-md border bg-background p-3 text-sm"
                                :data-testid="`approval-body-${item.key}`"
                            />
                            <textarea
                                v-model="drafts[item.key].feedback"
                                rows="3"
                                :maxlength="feedbackMax"
                                class="rounded-md border bg-background p-3 text-sm"
                                :placeholder="
                                    $t('approvals.feedback_placeholder')
                                "
                                :data-testid="`approval-feedback-${item.key}`"
                            />
                            <p
                                v-if="errors[item.key]"
                                class="text-sm text-destructive"
                            >
                                {{ errors[item.key] }}
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <Button
                                    :disabled="busy === item.key"
                                    :data-testid="`approval-approve-${item.key}`"
                                    @click="decide(item, 'approve')"
                                >
                                    {{ $t('approvals.approve') }}
                                </Button>
                                <Button
                                    variant="outline"
                                    :disabled="busy === item.key"
                                    :data-testid="`approval-reject-${item.key}`"
                                    @click="decide(item, 'reject')"
                                >
                                    {{ $t('approvals.reject') }}
                                </Button>
                            </div>
                        </template>

                        <template v-else>
                            <p
                                v-if="item.title"
                                class="font-emphasis break-words"
                            >
                                {{ item.title }}
                            </p>
                            <p
                                class="line-clamp-6 text-sm break-words whitespace-pre-line"
                            >
                                {{ item.body }}
                            </p>
                            <p
                                v-if="item.edited"
                                class="text-xs text-muted-foreground"
                            >
                                ✎ {{ $t('approvals.edited') }}
                            </p>
                            <div
                                v-if="item.feedback"
                                class="rounded-md border border-amber-500/30 bg-amber-500/10 p-3 text-sm"
                                :data-testid="`approval-result-feedback-${item.key}`"
                            >
                                <p class="font-emphasis">
                                    {{ $t('approvals.feedback_label') }}
                                </p>
                                <p class="whitespace-pre-line">
                                    {{ item.feedback }}
                                </p>
                            </div>
                        </template>
                    </article>
                </section>
            </template>
        </div>
    </AppLayout>
</template>
