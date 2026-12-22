<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import {
    IconAlertTriangle,
    IconCalendarTime,
    IconChecks,
} from '@tabler/icons-vue';
import { computed, reactive, ref, watch } from 'vue';

import ApprovalsEmptyIllustration from '@/components/approvals/ApprovalsEmptyIllustration.vue';
import EmptyState from '@/components/EmptyState.vue';
import HeaderTitle from '@/components/HeaderTitle.vue';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge, approvalBadgeVariant } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { useViewTimezone } from '@/composables/useViewTimezone';
import date from '@/date';
import AppLayout from '@/layouts/AppLayout.vue';
import { filled } from '@/lib/helpers';
import { approveSelected as approveSelectedRoute } from '@/routes/app/approvals';
import { decide as decideIdea } from '@/routes/app/approvals/ideas';
import { decide as decidePlanPost } from '@/routes/app/approvals/plan-posts';
import { decide as decidePost } from '@/routes/app/approvals/posts';
import type { ApprovalChannel, ApprovalItem } from '@/types/approvals';

const props = defineProps<{
    isApprover: boolean;
    hasApprover: boolean;
    items: ApprovalItem[];
}>();

interface Draft {
    title: string;
    body: string;
    feedback: string;
}

type Decision = 'approve' | 'reject';

const drafts = reactive<Record<string, Draft>>({});

/** Something sent while the page is open gets its draft too; what the approver is typing stays. */
watch(
    () => props.items,
    (items) => {
        items.forEach((item) => {
            drafts[item.key] ??= {
                title: item.title ?? '',
                body: item.body,
                feedback: '',
            };
        });
    },
    { immediate: true },
);

const busy = ref<string | null>(null);
const approvingSelected = ref(false);
const errors = reactive<Record<string, string>>({});

const decisionUrl = (item: ApprovalItem, decision: Decision): string => {
    if (item.kind === 'idea') {
        return decideIdea.url({ idea: item.id, decision });
    }

    if (item.kind === 'plan') {
        return decidePlanPost.url({ item: item.id, decision });
    }

    return decidePost.url({ post: item.id, decision });
};

const decisionData = (item: ApprovalItem): Record<string, string> => {
    const draft = drafts[item.key];

    if (item.kind === 'idea') {
        return {
            title: draft.title,
            body: draft.body,
            feedback: draft.feedback,
        };
    }

    if (item.kind === 'plan') {
        return { feedback: draft.feedback };
    }

    return { content: draft.body, feedback: draft.feedback };
};

const decide = (item: ApprovalItem, decision: Decision): void => {
    busy.value = item.key;
    delete errors[item.key];

    router.post(decisionUrl(item, decision), decisionData(item), {
        preserveScroll: true,
        onError: (bag) => {
            errors[item.key] = Object.values(bag)[0] ?? '';
        },
        onFinish: () => {
            busy.value = null;
        },
    });
};

const isBusy = (item: ApprovalItem): boolean => {
    if (approvingSelected.value) {
        return true;
    }

    return busy.value === item.key;
};

const ALL_CHANNELS = 'all';
const pickedChannel = ref(ALL_CHANNELS);

/** Every channel something here is for, each once. */
const channelOptions = computed<ApprovalChannel[]>(() => {
    const channels = new Map<string, ApprovalChannel>();

    props.items.forEach((item) => {
        item.channels.forEach((channel) => channels.set(channel.id, channel));
    });

    return [...channels.values()];
});

/** The picked channel, or every channel once the picked one has nothing left. */
const channelFilter = computed({
    get: (): string => {
        const ids = channelOptions.value.map((channel) => channel.id);

        if (ids.includes(pickedChannel.value)) {
            return pickedChannel.value;
        }

        return ALL_CHANNELS;
    },
    set: (id: string) => {
        pickedChannel.value = id;
    },
});

const hasSeveralChannels = computed(() => channelOptions.value.length > 1);

const channelFilterLabel = (t: (key: string) => string): string => {
    const channel = channelOptions.value.find(
        (option) => option.id === channelFilter.value,
    );

    if (filled(channel)) {
        return channel.name;
    }

    return t('posts.publish.all_channels');
};

const visibleItems = computed<ApprovalItem[]>(() => {
    if (channelFilter.value === ALL_CHANNELS) {
        return props.items;
    }

    return props.items.filter((item) =>
        item.channels.some((channel) => channel.id === channelFilter.value),
    );
});

const selectedKeys = ref<string[]>([]);

const decidable = computed(() =>
    visibleItems.value.filter((item) => item.can_decide),
);

/** Only what is on screen: a filter never approves something the approver cannot see. */
const selectedItems = computed(() =>
    decidable.value.filter((item) => selectedKeys.value.includes(item.key)),
);

const canSelectSeveral = computed(() => decidable.value.length > 1);
const hasToolbar = computed(() => {
    if (hasSeveralChannels.value) {
        return true;
    }

    return canSelectSeveral.value;
});

const allSelected = computed(
    () => selectedItems.value.length === decidable.value.length,
);

const cannotApproveSelected = computed(() => {
    if (approvingSelected.value) {
        return true;
    }

    return !filled(selectedItems.value);
});

const isSelected = (item: ApprovalItem): boolean =>
    selectedKeys.value.includes(item.key);

const toggleItem = (item: ApprovalItem): void => {
    if (isSelected(item)) {
        selectedKeys.value = selectedKeys.value.filter(
            (key) => key !== item.key,
        );

        return;
    }

    selectedKeys.value = [...selectedKeys.value, item.key];
};

const toggleAll = (): void => {
    if (allSelected.value) {
        selectedKeys.value = [];

        return;
    }

    selectedKeys.value = decidable.value.map((item) => item.key);
};

const failedCount = ref(0);

const approveSelected = (): void => {
    const items = selectedItems.value.map((item) => {
        const picked = { kind: item.kind, id: item.id };
        const draft = drafts[item.key];

        if (item.kind === 'plan') {
            return { ...picked, feedback: draft.feedback };
        }

        if (item.kind === 'post') {
            return { ...picked, body: draft.body, feedback: draft.feedback };
        }

        return { ...picked, ...draft };
    });

    items.forEach((item) => delete errors[`${item.kind}-${item.id}`]);
    failedCount.value = 0;
    approvingSelected.value = true;

    router.post(
        approveSelectedRoute.url(),
        { items },
        {
            preserveScroll: true,
            onSuccess: () => {
                selectedKeys.value = [];
            },
            onError: (bag) => {
                showFailures(items, bag);
            },
            onFinish: () => {
                approvingSelected.value = false;
            },
        },
    );
};

/** A reason comes keyed by the item ("post-<id>"), or by its place in the list when a field is not valid. */
const showFailures = (
    items: { kind: string; id: string }[],
    bag: Record<string, string>,
): void => {
    const failed = new Set<string>();

    Object.entries(bag).forEach(([key, message]) => {
        const position = key.match(/^items\.(\d+)\./);

        if (position === null) {
            errors[key] = message;
            failed.add(key);

            return;
        }

        const item = items[Number(position[1])];
        errors[`${item.kind}-${item.id}`] = message;
        failed.add(`${item.kind}-${item.id}`);
    });

    failedCount.value = failed.size;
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

const plannedPassedKey = (item: ApprovalItem): string => {
    if (item.kind === 'plan') {
        return 'approvals.plan_time_passed';
    }

    return 'approvals.planned_passed';
};

const isTextEditable = (item: ApprovalItem): boolean => item.kind !== 'plan';

const emptyTitle = (t: (key: string) => string): string => {
    if (props.isApprover) {
        return t('approvals.empty_approver');
    }

    return t('approvals.empty_staff');
};

const pending = () =>
    visibleItems.value.filter((item) => item.status === 'pending');
const decided = () =>
    visibleItems.value.filter((item) => item.status !== 'pending');
const when = (iso: string | null): string =>
    iso ? new Date(iso).toLocaleString() : '';
</script>

<template>
    <AppLayout>
        <Head :title="$t('approvals.nav')" />
        <div
            class="mx-auto flex w-full max-w-3xl flex-col gap-6 px-4 py-6 md:px-8"
        >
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

            <Alert
                v-if="!hasApprover"
                variant="warning"
                data-testid="approvals-no-approver"
            >
                <AlertDescription>{{
                    $t('approvals.no_approver')
                }}</AlertDescription>
            </Alert>

            <EmptyState
                v-if="items.length === 0"
                :title="emptyTitle($t)"
                data-testid="approvals-empty"
            >
                <template #illustration>
                    <ApprovalsEmptyIllustration />
                </template>
            </EmptyState>

            <div
                v-if="hasToolbar"
                class="sticky top-0 z-10 flex flex-wrap items-center gap-3 border-b bg-background py-3"
                data-testid="approvals-toolbar"
            >
                <template v-if="canSelectSeveral">
                    <label class="flex items-center gap-2 text-sm">
                        <Checkbox
                            :model-value="allSelected"
                            data-testid="approvals-select-all"
                            @update:model-value="toggleAll"
                        />
                        {{ $t('approvals.select_all') }}
                    </label>
                    <Button
                        size="sm"
                        :loading="approvingSelected"
                        :disabled="cannotApproveSelected"
                        data-testid="approvals-approve-selected"
                        @click="approveSelected"
                    >
                        {{
                            $t('approvals.approve_selected', {
                                count: String(selectedItems.length),
                            })
                        }}
                    </Button>
                </template>
                <Select v-if="hasSeveralChannels" v-model="channelFilter">
                    <SelectTrigger
                        class="ms-auto w-48"
                        :aria-label="$t('posts.publish.all_channels')"
                        data-testid="approvals-channel-filter"
                    >
                        <SelectValue>{{ channelFilterLabel($t) }}</SelectValue>
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem :value="ALL_CHANNELS">{{
                            $t('posts.publish.all_channels')
                        }}</SelectItem>
                        <SelectItem
                            v-for="channel in channelOptions"
                            :key="channel.id"
                            :value="channel.id"
                            :data-testid="`approvals-channel-${channel.id}`"
                            >{{ channel.name }}</SelectItem
                        >
                    </SelectContent>
                </Select>
            </div>

            <Alert
                v-if="failedCount > 0"
                variant="warning"
                data-testid="approvals-bulk-failed"
            >
                <AlertDescription>{{
                    $t('approvals.bulk_failed', { count: String(failedCount) })
                }}</AlertDescription>
            </Alert>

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
                            <Checkbox
                                v-if="item.can_decide && canSelectSeveral"
                                :model-value="isSelected(item)"
                                :aria-label="$t('approvals.select')"
                                :data-testid="`approval-select-${item.key}`"
                                @update:model-value="toggleItem(item)"
                            />
                            <Badge
                                :variant="approvalBadgeVariant(item.status)"
                                >{{
                                    $t(`approvals.status.${item.status}`)
                                }}</Badge
                            >
                            <span class="text-muted-foreground">{{
                                $t(`approvals.kind.${item.kind}`)
                            }}</span>
                            <span
                                v-for="channel in item.channels"
                                :key="channel.id"
                                class="rounded bg-muted px-1.5 py-0.5"
                                >{{ channel.name }}</span
                            >
                            <span class="ms-auto text-muted-foreground">
                                {{ item.requester }} ·
                                {{ when(item.requested_at) }}
                            </span>
                        </div>

                        <div
                            v-if="filled(item.images)"
                            class="flex gap-2 overflow-x-auto"
                        >
                            <img
                                v-for="image in item.images"
                                :key="image"
                                :src="image"
                                alt=""
                                loading="lazy"
                                class="h-64 max-w-full shrink-0 rounded-md object-contain"
                            />
                        </div>

                        <p
                            v-if="hasPlannedTime(item)"
                            class="flex items-center gap-1.5 text-sm text-muted-foreground"
                            :data-testid="`approval-planned-${item.key}`"
                        >
                            <IconCalendarTime class="size-4 shrink-0" />
                            {{ plannedLabel($t, item) }}
                        </p>
                        <Alert
                            v-if="showsPlannedPassed(item)"
                            variant="warning"
                            :data-testid="`approval-planned-passed-${item.key}`"
                        >
                            <IconAlertTriangle />
                            <AlertDescription>{{
                                $t(plannedPassedKey(item))
                            }}</AlertDescription>
                        </Alert>

                        <template v-if="item.can_decide">
                            <template v-if="!isTextEditable(item)">
                                <p class="font-emphasis break-words">
                                    {{ item.title }}
                                </p>
                                <p
                                    class="text-sm break-words whitespace-pre-line"
                                    :data-testid="`approval-text-${item.key}`"
                                >
                                    {{ item.body }}
                                </p>
                                <Alert v-if="item.feedback" variant="warning">
                                    <AlertTitle>{{
                                        $t(
                                            'content_plans.review.previous_feedback',
                                        )
                                    }}</AlertTitle>
                                    <AlertDescription
                                        class="whitespace-pre-line"
                                        >{{ item.feedback }}</AlertDescription
                                    >
                                </Alert>
                            </template>
                            <input
                                v-if="item.kind === 'idea'"
                                v-model="drafts[item.key].title"
                                class="h-9 rounded-md border bg-background px-3 text-sm"
                                :placeholder="$t('approvals.title_placeholder')"
                            />
                            <textarea
                                v-if="isTextEditable(item)"
                                v-model="drafts[item.key].body"
                                rows="6"
                                class="rounded-md border bg-background p-3 text-sm"
                                :data-testid="`approval-body-${item.key}`"
                            />
                            <textarea
                                v-model="drafts[item.key].feedback"
                                rows="3"
                                :maxlength="item.feedback_max"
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
                                    :disabled="isBusy(item)"
                                    :data-testid="`approval-approve-${item.key}`"
                                    @click="decide(item, 'approve')"
                                >
                                    {{ $t('approvals.approve') }}
                                </Button>
                                <Button
                                    variant="outline"
                                    :disabled="isBusy(item)"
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
                            <Alert
                                v-if="item.feedback"
                                variant="warning"
                                :data-testid="`approval-result-feedback-${item.key}`"
                            >
                                <AlertTitle>{{
                                    $t('approvals.feedback_label')
                                }}</AlertTitle>
                                <AlertDescription class="whitespace-pre-line">{{
                                    item.feedback
                                }}</AlertDescription>
                            </Alert>
                        </template>
                    </article>
                </section>
            </template>
        </div>
    </AppLayout>
</template>
