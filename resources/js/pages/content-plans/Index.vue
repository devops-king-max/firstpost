<script setup lang="ts">
import { Head, Link, router, useHttp } from '@inertiajs/vue3';
import {
    IconBulb,
    IconCalendarCheck,
    IconCircleCheck,
    IconDownload,
    IconExternalLink,
    IconGripVertical,
    IconHistory,
    IconLayoutGrid,
    IconLoader2,
    IconLock,
    IconPencilBolt,
    IconPhoto,
    IconPlus,
    IconSearch,
    IconSend,
    IconSparkles,
    IconTable,
    IconTrash,
    IconUpload,
} from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { computed, onBeforeUnmount, reactive, ref, watch } from 'vue';

import BrandPicker from '@/components/content-plans/BrandPicker.vue';
import ContentPlansEmptyIllustration from '@/components/content-plans/ContentPlansEmptyIllustration.vue';
import PlanCard from '@/components/content-plans/PlanCard.vue';
import PlanImageReminder from '@/components/content-plans/PlanImageReminder.vue';
import PlanItemSheet from '@/components/content-plans/PlanItemSheet.vue';
import PlanOccasionStrip from '@/components/content-plans/PlanOccasionStrip.vue';
import PlanProposals from '@/components/content-plans/PlanProposals.vue';
import { STATUS_STYLE } from '@/components/content-plans/planStyles';
import EmptyState from '@/components/EmptyState.vue';
import HeaderTitle from '@/components/HeaderTitle.vue';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Badge, type BadgeVariants } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { confirmDialog, promptDialog } from '@/composables/useAppDialog';
import { useUserStorage } from '@/composables/useBrowserStorage';
import date from '@/date';
import AppLayout from '@/layouts/AppLayout.vue';
import { statusLocked } from '@/lib/contentPlanStatus';
import { filled, isString } from '@/lib/helpers';
import {
    destroy as destroyPlan,
    occasions as occasionsIndex,
} from '@/routes/app/content-plans';
import { index as imageLibrary } from '@/routes/app/content-plans/images';
import type {
    PlanBrand,
    PlanImageReminder as PlanImageReminderProps,
    PlanItem,
    PlanProps,
    PlanStatus,
} from '@/types/content-plan';
import type { MonthOccasion } from '@/types/plan-occasion';

const props = defineProps<{
    brands: { id: string; name: string }[];
    brand: PlanBrand | null;
    months: string[];
    month: string;
    occasions: MonthOccasion[];
    plan: PlanProps | null;
    imageReminder: PlanImageReminderProps | null;
    statuses: PlanStatus[];
    aiModel: string;
}>();

type Field = keyof PlanItem;
type Kind = 'text' | 'date' | 'pillar' | 'status' | 'hook' | 'link' | 'boss';

interface Column {
    field: Field;
    width: number;
    kind: Kind;
}

const COLUMNS: Column[] = [
    { field: 'code', width: 64, kind: 'text' },
    { field: 'publish_cell', width: 130, kind: 'date' },
    { field: 'pillar', width: 150, kind: 'pillar' },
    { field: 'status', width: 130, kind: 'status' },
    { field: 'angle', width: 180, kind: 'text' },
    { field: 'hook', width: 240, kind: 'hook' },
    { field: 'image_text', width: 200, kind: 'text' },
    { field: 'caption_points', width: 280, kind: 'text' },
    { field: 'cta', width: 180, kind: 'text' },
    { field: 'why_now', width: 200, kind: 'text' },
    { field: 'notes', width: 220, kind: 'text' },
    { field: 'post_url', width: 160, kind: 'link' },
    { field: 'boss_feedback', width: 220, kind: 'boss' },
];

const pillarMap = computed(() =>
    Object.fromEntries((props.brand?.pillars ?? []).map((p) => [p.code, p])),
);

// ---- filters
const filters = reactive<Record<string, string>>({});
const filtering = computed(() => Object.values(filters).some((v) => v !== ''));

const matches = (item: PlanItem): boolean =>
    COLUMNS.every((column) => {
        const wanted = (filters[column.field] ?? '').trim().toLowerCase();

        if (wanted === '') {
            return true;
        }

        if (column.kind === 'status' || column.kind === 'pillar') {
            return String(item[column.field] ?? '') === filters[column.field];
        }

        return String(item[column.field] ?? '')
            .toLowerCase()
            .includes(wanted);
    });

const groups = computed(() =>
    (props.plan?.groups ?? []).map((group) => ({
        ...group,
        items: group.items.filter(matches),
    })),
);

// ---- editing: a drawer for the whole post; status and pillar change in place
const view = useUserStorage('contentPlans.layout', 'table');
const openId = ref<string | null>(null);
const openItem = computed(
    () =>
        (props.plan?.groups ?? [])
            .flatMap((group) => group.items)
            .find((item) => item.id === openId.value) ?? null,
);
const errors = ref<string | null>(null);

const save = (item: PlanItem, field: Field, value: unknown): void => {
    if (String(item[field] ?? '') === String(value ?? '')) {
        return;
    }

    router.patch(
        `/content-plan-items/${item.id}`,
        { field, value: value as string },
        {
            preserveScroll: true,
            preserveState: true,
            only: ['plan'],
            onError: (bag) => {
                errors.value = Object.values(bag)[0] ?? null;
            },
            onSuccess: () => {
                errors.value = null;
            },
        },
    );
};

const counts = computed(() => {
    const items = (props.plan?.groups ?? []).flatMap((group) => group.items);

    return props.statuses
        .map((status) => ({
            ...status,
            count: items.filter((item) => item.status === status.value).length,
        }))
        .filter((status) => status.count > 0);
});

const percent = computed(() =>
    props.plan && props.plan.progress.total > 0
        ? Math.round(
              (props.plan.progress.approved / props.plan.progress.total) * 100,
          )
        : 0,
);

const toggleFilter = (field: 'pillar' | 'status', value: string): void => {
    filters[field] = filters[field] === value ? '' : value;
};

const titleParts = computed(() => {
    const [name, range] = (props.plan?.title ?? '').split(
        ' · SOCIAL CONTENT PLAN · ',
    );

    return { name, range: range ?? '' };
});

// "TUẦN 1 (01–07/12) — Chủ đề" -> title + theme
const weekParts = (label: string): { title: string; theme: string } => {
    const [title, ...rest] = label.split(/\s+[—–-]\s+/);

    return { title, theme: rest.join(' — ') };
};

const TABLE_HEADINGS = [
    'content_plans.table.columns.post',
    'content_plans.table.columns.hook',
    'content_plans.table.columns.pillar',
    'content_plans.table.columns.status',
    'content_plans.table.columns.image_text',
    'content_plans.table.columns.caption_cta',
    'content_plans.table.columns.why_notes',
    'content_plans.table.columns.link',
    'content_plans.table.columns.boss',
];

// "T3 08/12 · 20h" -> day + time
const dateParts = (cell: string | null): { day: string; time: string } => {
    const [day, time] = (cell ?? '').split(' · ');

    return { day: day ?? '', time: time ?? '' };
};

// ---- AI ideas: runs in the background, the page polls the plan until it is done
const aiOpen = ref(false);
const aiGuidance = ref('');
const aiSending = ref(false);
const aiStep = ref<'start' | 'topics'>('start');
const topics = ref<{ title: string; reason: string; on: boolean }[]>([]);
const newTopic = ref('');
const loadingTopics = ref(false);
const topicsError = ref<string | null>(null);
const topicsHttp = useHttp<
    { brand_id: string; month: string; guidance: string },
    { topics: { title: string; reason: string }[] }
>({ brand_id: '', month: '', guidance: '' });

const chosenTopics = computed(() =>
    topics.value.filter((t) => t.on && t.title.trim() !== ''),
);

const suggestTopics = async (): Promise<void> => {
    if (!props.brand) {
        return;
    }

    loadingTopics.value = true;
    topicsError.value = null;
    topicsHttp.brand_id = props.brand.id;
    topicsHttp.month = props.month;
    topicsHttp.guidance = aiGuidance.value;

    try {
        const response = await topicsHttp.post('/content-plans/topics');
        topics.value = response.topics.map((t) => ({ ...t, on: false }));
        aiStep.value = 'topics';
    } catch {
        topicsError.value =
            Object.values(topicsHttp.errors)[0] ??
            trans('content_plans.ai.topics_failed');
    } finally {
        loadingTopics.value = false;
    }
};

const addTopic = (): void => {
    const title = newTopic.value.trim();

    if (title !== '') {
        topics.value.push({ title, reason: '', on: true });
        newTopic.value = '';
    }
};

watch(aiOpen, (open) => {
    if (!open) {
        aiStep.value = 'start';
        topics.value = [];
        topicsError.value = null;
        newTopic.value = '';
    }
});

const startAi = (): void => {
    if (!props.brand) {
        return;
    }

    aiSending.value = true;
    const options = {
        preserveScroll: true,
        onFinish: () => {
            aiSending.value = false;
        },
        onSuccess: () => {
            aiOpen.value = false;
            aiGuidance.value = '';
        },
    };

    if (props.plan) {
        router.post(
            `/content-plans/${props.plan.id}/generate`,
            {
                guidance: aiGuidance.value,
                topics: chosenTopics.value.map((t) => t.title.trim()),
            },
            options,
        );
    } else {
        router.post(
            '/content-plans',
            {
                brand_id: props.brand.id,
                month: props.month,
                generate: true,
                guidance: aiGuidance.value,
                topics: chosenTopics.value.map((t) => t.title.trim()),
            },
            options,
        );
    }
};

let poll: ReturnType<typeof setInterval> | null = null;

watch(
    () =>
        (props.plan?.ai.generating ?? false) ||
        (props.plan?.writing.running ?? false),
    (generating) => {
        if (generating && poll === null) {
            poll = setInterval(() => router.reload({ only: ['plan'] }), 4000);
        } else if (!generating && poll !== null) {
            clearInterval(poll);
            poll = null;
        }
    },
    { immediate: true },
);

onBeforeUnmount(() => {
    if (poll !== null) {
        clearInterval(poll);
    }
});

// ---- AI captions for every approved post of the month without one, written in the background
const writingError = ref<string | null>(null);

const writeCaptions = async (): Promise<void> => {
    const plan = props.plan;

    if (!plan) {
        return;
    }

    const confirmed = await confirmDialog(
        trans('content_plans.caption.month_confirm', {
            count: String(plan.writing.missing),
        }),
    );

    if (!confirmed) {
        return;
    }

    writingError.value = null;
    router.post(
        `/content-plans/${plan.id}/captions`,
        {},
        {
            preserveScroll: true,
            only: ['plan', 'flash'],
            onError: (bag) => {
                writingError.value = Object.values(bag)[0] ?? null;
            },
        },
    );
};

// ---- the boss's review: each send is a round with only the posts not approved yet

/**
 * What the send button says on hover: why nothing can be sent while posts lack their caption or images, else who
 * gets the email.
 */
type ReviewTitle = { key: string; params: Record<string, string> };

const sendReviewTitle = computed((): ReviewTitle => {
    const review = props.plan?.review;

    if (!review) {
        return { key: 'content_plans.review.button', params: {} };
    }

    if (review.sendable === 0 && review.waiting > 0) {
        return { key: 'content_plans.review.not_ready', params: {} };
    }

    if (filled(review.approver)) {
        return {
            key: 'content_plans.review.to',
            params: { email: review.approver },
        };
    }

    return { key: 'content_plans.review.no_approver', params: {} };
});
const historyOpen = ref(false);
const sendingReview = ref(false);
const reviewError = ref<string | null>(null);
const ROUND_STATE_VARIANT: Record<string, BadgeVariants['variant']> = {
    waiting: 'warning',
    answered: 'success',
    expired: 'secondary',
    replaced: 'secondary',
};

const roundStateVariant = (state: string): BadgeVariants['variant'] =>
    ROUND_STATE_VARIANT[state];

const sendReview = async (): Promise<void> => {
    const plan = props.plan;

    if (!plan) {
        return;
    }

    if (!plan.review.approver) {
        reviewError.value = trans('content_plans.review.no_approver');

        return;
    }

    const confirmed = await confirmDialog(
        trans('content_plans.review.confirm', {
            count: String(plan.review.sendable),
            email: plan.review.approver,
        }),
    );

    if (!confirmed) {
        return;
    }

    sendingReview.value = true;
    reviewError.value = null;
    router.post(
        `/content-plans/${plan.id}/review`,
        {},
        {
            preserveScroll: true,
            onError: (bag) => {
                reviewError.value = Object.values(bag)[0] ?? null;
            },
            onFinish: () => {
                sendingReview.value = false;
            },
        },
    );
};

// ---- navigation
const visit = (query: Record<string, string | null | undefined>): void =>
    router.get('/content-plans', query as Record<string, string>, {
        preserveScroll: false,
    });

const otherMonth = ref(props.month);
const monthLabel = (value: string): string => {
    const [year, month] = value.split('-');

    return date.formatMonthYear(Number(month), Number(year));
};

/** The months in the picker: the ones with a plan, plus the one on screen. */
const monthOptions = computed((): string[] => {
    if (props.months.includes(props.month)) {
        return props.months;
    }

    return [...props.months, props.month].sort();
});

const selectMonth = (value: unknown): void => {
    if (!props.brand || !isString(value)) {
        return;
    }

    visit({ brand: props.brand.id, month: value });
};

const brandProfileHref = computed((): string => {
    if (props.brand) {
        return `/content-plans/brands?brand=${props.brand.id}`;
    }

    return '/content-plans/brands';
});

/** Reka's select refuses an empty value, so "no pillar" travels as this word. */
const NO_PILLAR = 'none';

const pillarValue = (item: PlanItem): string => {
    if (item.pillar) {
        return item.pillar;
    }

    return NO_PILLAR;
};

const savePillar = (item: PlanItem, value: unknown): void => {
    if (value === NO_PILLAR) {
        save(item, 'pillar', '');

        return;
    }

    save(item, 'pillar', value);
};

const pillarTriggerStyle = (item: PlanItem): Record<string, string> => {
    const pillar = item.pillar ? pillarMap.value[item.pillar] : null;

    if (pillar) {
        return { backgroundColor: pillar.color };
    }

    return { backgroundColor: 'var(--muted)' };
};

const deletePlanError = ref<string | null>(null);

/** Deletes the whole month once it is no longer needed; the page then shows the month empty. */
const deletePlan = async (): Promise<void> => {
    if (!props.plan || !props.brand) {
        return;
    }

    const confirmed = await confirmDialog(
        trans('content_plans.delete_month.confirm', {
            month: monthLabel(props.month),
            brand: props.brand.name,
        }),
        'delete',
    );

    if (!confirmed) {
        return;
    }

    deletePlanError.value = null;
    router.delete(destroyPlan(props.plan.id).url, {
        preserveScroll: true,
        onError: (bag) => {
            deletePlanError.value = Object.values(bag)[0] ?? null;
        },
    });
};

const createPlan = (): void => {
    if (props.brand) {
        router.post('/content-plans', {
            brand_id: props.brand.id,
            month: props.month,
        });
    }
};

// ---- rows
const addItem = (weekId: string | null): void => {
    if (props.plan) {
        router.post(
            `/content-plans/${props.plan.id}/items`,
            { week_id: weekId },
            { preserveScroll: true, only: ['plan'] },
        );
    }
};

const addWeek = async (): Promise<void> => {
    const label = await promptDialog(trans('content_plans.table.week_prompt'));

    if (label && props.plan) {
        router.post(
            `/content-plans/${props.plan.id}/weeks`,
            { label },
            { preserveScroll: true, only: ['plan'] },
        );
    }
};

const renameWeek = async (week: {
    id: string;
    label: string;
}): Promise<void> => {
    const label = await promptDialog(
        trans('content_plans.table.week_prompt'),
        week.label,
    );

    if (label && label !== week.label) {
        router.patch(
            `/content-plan-weeks/${week.id}`,
            { label },
            { preserveScroll: true, only: ['plan'] },
        );
    }
};

const removeWeek = async (week: {
    id: string;
    label: string;
}): Promise<void> => {
    const confirmed = await confirmDialog(
        trans('content_plans.table.confirm_delete_week'),
        'delete',
    );

    if (confirmed) {
        router.delete(`/content-plan-weeks/${week.id}`, {
            preserveScroll: true,
            only: ['plan'],
        });
    }
};

// ---- drag to reorder (a post belongs to the week row above it)
type Row = { type: 'week' | 'item'; id: string };
const dragged = ref<Row | null>(null);

const flatRows = (): Row[] =>
    (props.plan?.groups ?? []).flatMap((group) => [
        ...(group.week ? [{ type: 'week' as const, id: group.week.id }] : []),
        ...group.items.map((item) => ({ type: 'item' as const, id: item.id })),
    ]);

const drop = (target: Row): void => {
    const source = dragged.value;
    dragged.value = null;

    if (!source || !props.plan || source.id === target.id) {
        return;
    }

    const rows = flatRows();
    const from = rows.findIndex((row) => row.id === source.id);
    const [moved] = rows.splice(from, 1);
    const to = rows.findIndex((row) => row.id === target.id);
    rows.splice(to + 1, 0, moved);

    router.put(
        `/content-plans/${props.plan.id}/order`,
        { rows },
        { preserveScroll: true, only: ['plan'] },
    );
};

// ---- import
// ---- one publishing time, one post
const takenTimes = computed((): string[] => {
    const seen = new Map<string, number>();

    for (const item of props.plan?.groups.flatMap((group) => group.items) ??
        []) {
        if (item.publish_local) {
            seen.set(
                item.publish_local,
                (seen.get(item.publish_local) ?? 0) + 1,
            );
        }
    }

    return [...seen].filter(([, count]) => count > 1).map(([time]) => time);
});

const inConflict = (item: PlanItem): boolean => {
    if (!item.publish_local) {
        return false;
    }

    return takenTimes.value.includes(item.publish_local);
};

// ---- the boss column is read only: it is filled by the boss review, from the link in the email
const bossIcon = (item: PlanItem) => {
    if (item.boss_approved) {
        return IconCircleCheck;
    }

    return IconLock;
};

const bossClass = (item: PlanItem): string => {
    if (item.boss_approved) {
        return 'text-emerald-700 dark:text-emerald-300';
    }

    return 'text-muted-foreground';
};

const bossLabelKey = (item: PlanItem): string => {
    if (item.boss_approved) {
        return 'content_plans.card.boss_ok';
    }

    return 'content_plans.card.boss_waiting';
};

// ---- publishing: schedule every ready post of the month
const scheduleError = ref<string | null>(null);
const scheduleMonth = async (): Promise<void> => {
    if (!props.plan) {
        return;
    }

    const confirmed = await confirmDialog(
        trans('content_plans.publish.month_confirm', {
            count: String(props.plan.publish.ready),
        }),
    );

    if (!confirmed) {
        return;
    }

    scheduleError.value = null;
    router.post(
        `/content-plans/${props.plan.id}/schedule`,
        {},
        {
            preserveScroll: true,
            onError: (bag) => {
                scheduleError.value = Object.values(bag)[0] ?? null;
            },
        },
    );
};

// ---- the posts of the plan, for the post sheet
const planItems = computed(() =>
    (props.plan?.groups ?? []).flatMap((group) => group.items),
);
const csvInput = ref<HTMLInputElement | null>(null);

const importSheet = (): void => {
    if (props.brand) {
        router.post('/content-plans/import', {
            brand_id: props.brand.id,
            source: 'sheet',
        });
    }
};

const importCsv = (event: Event): void => {
    const file = (event.target as HTMLInputElement).files?.[0];

    if (file && props.brand) {
        router.post(
            '/content-plans/import',
            { brand_id: props.brand.id, source: 'csv', file },
            { forceFormData: true },
        );
    }
};
</script>

<template>
    <AppLayout full-width>
        <Head :title="$t('content_plans.nav')" />
        <div class="flex min-h-full min-w-0 flex-col gap-4 px-4 py-6">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <HeaderTitle
                    :title="$t('content_plans.nav')"
                    :icon="IconBulb"
                />
                <div class="flex flex-wrap items-center gap-2">
                    <BrandPicker
                        v-if="brands.length"
                        :brands="brands"
                        :current="brand?.id ?? null"
                        @select="(id) => visit({ brand: id })"
                    />
                    <Select
                        v-if="brand"
                        :model-value="month"
                        @update:model-value="selectMonth"
                    >
                        <SelectTrigger data-testid="plan-month">
                            <SelectValue>{{ monthLabel(month) }}</SelectValue>
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="item in monthOptions"
                                :key="item"
                                :value="item"
                            >
                                {{ monthLabel(item) }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <Input
                        v-if="brand"
                        v-model="otherMonth"
                        type="month"
                        class="w-auto"
                        :title="$t('content_plans.month_other')"
                        @change="visit({ brand: brand.id, month: otherMonth })"
                    />
                    <Button
                        as-child
                        variant="outline"
                        data-testid="plan-brand-profile"
                    >
                        <Link :href="brandProfileHref">{{
                            $t('content_plans.brand.nav')
                        }}</Link>
                    </Button>
                    <Button
                        as-child
                        variant="outline"
                        data-testid="plan-manage-occasions"
                    >
                        <Link :href="occasionsIndex().url">{{
                            $t('occasions.nav')
                        }}</Link>
                    </Button>
                </div>
            </header>

            <EmptyState
                v-if="!brand"
                :title="$t('content_plans.no_brand')"
                data-testid="plans-no-brand"
            >
                <template #illustration>
                    <ContentPlansEmptyIllustration />
                </template>
                <template #action>
                    <Button as-child>
                        <Link href="/content-plans/brands">{{
                            $t('content_plans.brand.nav')
                        }}</Link>
                    </Button>
                </template>
            </EmptyState>

            <template v-else>
                <PlanImageReminder
                    v-if="imageReminder"
                    :reminder="imageReminder"
                />
                <PlanOccasionStrip :occasions="occasions" />
                <div class="flex flex-wrap items-center gap-2">
                    <Button
                        size="sm"
                        :loading="plan?.ai.generating"
                        :disabled="plan?.ai.generating"
                        data-testid="plan-ai"
                        @click="aiOpen = true"
                    >
                        <IconSparkles class="size-4" />
                        {{ $t('content_plans.ai.button') }}
                    </Button>
                    <template v-if="plan">
                        <Button
                            variant="outline"
                            size="sm"
                            :loading="plan.writing.running"
                            :disabled="
                                plan.writing.running ||
                                plan.writing.missing === 0
                            "
                            :title="
                                plan.writing.missing === 0
                                    ? $t('content_plans.caption.month_none')
                                    : ''
                            "
                            data-testid="plan-write-captions"
                            @click="writeCaptions"
                        >
                            <IconPencilBolt class="size-4" />
                            {{ $t('content_plans.caption.month_button') }}
                            <Badge
                                v-if="plan.writing.missing"
                                variant="secondary"
                                >{{ plan.writing.missing }}</Badge
                            >
                        </Button>
                        <Button
                            as-child
                            variant="outline"
                            size="sm"
                            data-testid="plan-open-library"
                        >
                            <Link :href="imageLibrary().url">
                                <IconPhoto class="size-4" />
                                {{ $t('content_plans.library.nav') }}
                            </Link>
                        </Button>
                        <Button
                            variant="outline"
                            size="sm"
                            :loading="sendingReview"
                            :disabled="
                                sendingReview || plan.review.sendable === 0
                            "
                            :title="
                                $t(sendReviewTitle.key, sendReviewTitle.params)
                            "
                            data-testid="plan-send-review"
                            @click="sendReview"
                        >
                            <IconSend class="size-4" />
                            {{
                                plan.review.rounds.length
                                    ? $t('content_plans.review.button_again')
                                    : $t('content_plans.review.button')
                            }}
                            <Badge
                                v-if="plan.review.sendable"
                                variant="secondary"
                                >{{ plan.review.sendable }}</Badge
                            >
                        </Button>
                        <Button
                            variant="ghost"
                            size="sm"
                            data-testid="plan-review-history"
                            @click="historyOpen = true"
                        >
                            <IconHistory class="size-4" />
                            {{ $t('content_plans.review.history') }}
                            <span
                                v-if="plan.review.rounds.length"
                                class="text-xs text-muted-foreground"
                                >{{ plan.review.rounds.length }}</span
                            >
                        </Button>
                        <Button
                            size="sm"
                            :disabled="plan.publish.ready === 0"
                            :title="
                                plan.publish.ready === 0
                                    ? $t('content_plans.publish.nothing_ready')
                                    : ''
                            "
                            data-testid="plan-schedule-month"
                            @click="scheduleMonth"
                        >
                            <IconCalendarCheck class="size-4" />
                            {{ $t('content_plans.publish.month_button') }}
                            <Badge
                                v-if="plan.publish.ready"
                                variant="secondary"
                                >{{ plan.publish.ready }}</Badge
                            >
                        </Button>
                    </template>
                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <Button
                                variant="outline"
                                size="sm"
                                data-testid="plan-import"
                            >
                                <IconUpload class="size-4" />
                                {{ $t('content_plans.import.button') }}
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="start" class="w-64">
                            <DropdownMenuItem
                                :disabled="!brand.has_sheet"
                                data-testid="plan-import-sheet"
                                @select="importSheet"
                            >
                                <span class="flex flex-col">
                                    {{ $t('content_plans.import.from_sheet') }}
                                    <span
                                        v-if="!brand.has_sheet"
                                        class="text-xs text-muted-foreground"
                                        >{{
                                            $t('content_plans.import.no_sheet')
                                        }}</span
                                    >
                                </span>
                            </DropdownMenuItem>
                            <DropdownMenuItem
                                data-testid="plan-import-csv"
                                @select="csvInput?.click()"
                            >
                                {{ $t('content_plans.import.from_csv') }}
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>
                    <input
                        ref="csvInput"
                        type="file"
                        accept=".csv,text/csv"
                        class="hidden"
                        @change="importCsv"
                    />
                    <template v-if="plan">
                        <Button as-child variant="outline" size="sm">
                            <a :href="`/content-plans/${plan.id}/export/csv`">
                                <IconDownload class="size-4" /> CSV
                            </a>
                        </Button>
                        <Button
                            as-child
                            variant="outline"
                            size="sm"
                            data-testid="plan-export-xlsx"
                        >
                            <a :href="`/content-plans/${plan.id}/export/xlsx`">
                                <IconDownload class="size-4" /> Excel
                            </a>
                        </Button>
                        <Button variant="outline" size="sm" @click="addWeek">
                            <IconPlus class="size-4" />
                            {{ $t('content_plans.table.add_week') }}
                        </Button>
                        <Button
                            variant="outline"
                            size="sm"
                            data-testid="plan-add-row"
                            @click="
                                addItem(plan.groups.at(-1)?.week?.id ?? null)
                            "
                        >
                            <IconPlus class="size-4" />
                            {{ $t('content_plans.table.add_row') }}
                        </Button>
                        <Button
                            variant="outline"
                            size="sm"
                            class="text-destructive-text hover:text-destructive-text"
                            data-testid="plan-delete-month"
                            @click="deletePlan"
                        >
                            <IconTrash class="size-4" />
                            {{ $t('content_plans.delete_month.button') }}
                        </Button>
                        <div class="ms-auto flex items-center gap-2">
                            <div class="relative">
                                <IconSearch
                                    class="pointer-events-none absolute top-1/2 left-2 size-4 -translate-y-1/2 text-muted-foreground"
                                />
                                <Input
                                    v-model="filters.hook"
                                    class="w-52 ps-8"
                                    :placeholder="
                                        $t('content_plans.view.search')
                                    "
                                    data-testid="plan-search"
                                />
                            </div>
                            <div
                                class="inline-flex rounded-md border bg-card p-0.5"
                                data-testid="plan-view"
                            >
                                <button
                                    v-for="option in [
                                        'cards',
                                        'table',
                                    ] as const"
                                    :key="option"
                                    type="button"
                                    class="inline-flex items-center gap-1 rounded px-2.5 py-1 text-sm"
                                    :class="
                                        view === option
                                            ? 'bg-muted font-medium'
                                            : 'text-muted-foreground'
                                    "
                                    @click="view = option"
                                >
                                    <IconLayoutGrid
                                        v-if="option === 'cards'"
                                        class="size-4"
                                    />
                                    <IconTable v-else class="size-4" />
                                    {{ $t(`content_plans.view.${option}`) }}
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <Alert v-if="reviewError" variant="destructive">
                    <AlertDescription>{{ reviewError }}</AlertDescription>
                </Alert>
                <Alert v-if="errors" variant="destructive">
                    <AlertDescription>{{ errors }}</AlertDescription>
                </Alert>

                <EmptyState
                    v-if="!plan"
                    :title="
                        $t('content_plans.empty', { month: monthLabel(month) })
                    "
                    data-testid="plan-empty"
                >
                    <template #illustration>
                        <ContentPlansEmptyIllustration />
                    </template>
                    <template #action>
                        <Button size="sm" @click="aiOpen = true">
                            <IconSparkles class="size-4" />
                            {{ $t('content_plans.ai.empty_ai') }}
                        </Button>
                        <Button
                            size="sm"
                            variant="outline"
                            @click="createPlan"
                            >{{ $t('content_plans.create') }}</Button
                        >
                    </template>
                </EmptyState>

                <template v-else>
                    <section
                        class="flex flex-col gap-4 rounded-xl border bg-card p-5"
                        data-testid="plan-overview"
                    >
                        <div
                            class="flex flex-wrap items-start justify-between gap-4"
                        >
                            <div class="flex flex-col gap-0.5">
                                <span
                                    class="text-xs font-semibold tracking-wide text-muted-foreground uppercase"
                                    >{{
                                        $t('content_plans.overview.eyebrow')
                                    }}</span
                                >
                                <h2
                                    class="text-xl font-bold"
                                    data-testid="plan-title"
                                >
                                    {{ titleParts.name }}
                                </h2>
                                <span class="text-sm text-muted-foreground">{{
                                    titleParts.range
                                }}</span>
                            </div>
                            <div
                                class="flex w-full max-w-xs flex-col gap-1.5"
                                data-testid="plan-progress"
                            >
                                <div
                                    class="flex items-baseline justify-between gap-2 text-sm"
                                >
                                    <span class="font-medium">{{
                                        $t('content_plans.progress', {
                                            approved: String(
                                                plan.progress.approved,
                                            ),
                                            total: String(plan.progress.total),
                                            published: String(
                                                plan.progress.published,
                                            ),
                                        })
                                    }}</span>
                                    <span class="text-muted-foreground"
                                        >{{ percent }}%</span
                                    >
                                </div>
                                <div
                                    class="h-2 overflow-hidden rounded-full bg-muted"
                                >
                                    <div
                                        class="h-full rounded-full bg-emerald-500 transition-all"
                                        :style="{ width: `${percent}%` }"
                                    />
                                </div>
                            </div>
                        </div>
                        <div
                            class="flex flex-wrap items-center gap-2"
                            data-testid="plan-pillars"
                        >
                            <button
                                v-for="pillar in brand.pillars"
                                :key="pillar.code"
                                type="button"
                                class="rounded-md outline-none focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ring"
                                @click="toggleFilter('pillar', pillar.code)"
                            >
                                <Badge
                                    class="font-semibold text-slate-800"
                                    :class="{
                                        'ring-2 ring-ring':
                                            filters.pillar === pillar.code,
                                    }"
                                    :style="{ backgroundColor: pillar.color }"
                                >
                                    {{ pillar.code }} · {{ pillar.name }}
                                </Badge>
                            </button>
                            <span
                                v-if="brand.pillars.length && counts.length"
                                class="mx-1 h-4 w-px bg-border"
                            />
                            <button
                                v-for="status in counts"
                                :key="status.value"
                                type="button"
                                class="rounded-md outline-none focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ring"
                                @click="toggleFilter('status', status.value)"
                            >
                                <Badge
                                    class="border-transparent"
                                    :class="[
                                        STATUS_STYLE[status.value],
                                        {
                                            'ring-2 ring-ring':
                                                filters.status === status.value,
                                        },
                                    ]"
                                >
                                    {{ status.label }} · {{ status.count }}
                                </Badge>
                            </button>
                        </div>
                    </section>

                    <Alert
                        v-if="plan.ai.generating"
                        variant="info"
                        data-testid="plan-ai-generating"
                    >
                        <IconLoader2 class="animate-spin" />
                        <AlertDescription>{{
                            $t('content_plans.ai.generating')
                        }}</AlertDescription>
                    </Alert>
                    <Alert
                        v-else-if="plan.ai.error"
                        variant="destructive"
                        data-testid="plan-ai-error"
                    >
                        <AlertDescription>{{
                            $t('content_plans.ai.failed', {
                                error: plan.ai.error,
                            })
                        }}</AlertDescription>
                    </Alert>
                    <Alert
                        v-if="plan.writing.running"
                        variant="info"
                        data-testid="plan-writing"
                    >
                        <IconLoader2 class="animate-spin" />
                        <AlertDescription>{{
                            $t('content_plans.caption.month_running')
                        }}</AlertDescription>
                    </Alert>
                    <Alert
                        v-else-if="plan.writing.error || writingError"
                        variant="destructive"
                        data-testid="plan-writing-error"
                    >
                        <AlertDescription>{{
                            writingError ?? plan.writing.error
                        }}</AlertDescription>
                    </Alert>
                    <Alert
                        v-if="plan.publish.dry_run"
                        variant="warning"
                        data-testid="plan-dry-run"
                    >
                        <AlertDescription>{{
                            $t('content_plans.publish.dry_run')
                        }}</AlertDescription>
                    </Alert>
                    <Alert
                        v-if="scheduleError"
                        variant="destructive"
                        data-testid="plan-schedule-error"
                    >
                        <AlertDescription>{{ scheduleError }}</AlertDescription>
                    </Alert>
                    <Alert
                        v-if="deletePlanError"
                        variant="destructive"
                        data-testid="plan-delete-error"
                    >
                        <AlertDescription>{{
                            deletePlanError
                        }}</AlertDescription>
                    </Alert>
                    <Alert
                        v-if="takenTimes.length"
                        variant="destructive"
                        data-testid="plan-time-conflicts"
                    >
                        <AlertDescription>{{
                            $t('content_plans.idea.conflicts', {
                                count: String(takenTimes.length),
                            })
                        }}</AlertDescription>
                    </Alert>
                    <PlanProposals
                        v-if="plan.proposals.length > 0 && !plan.ai.generating"
                        :plan-id="plan.id"
                        :proposals="plan.proposals"
                        :items="planItems"
                    />

                    <div
                        v-if="view === 'cards'"
                        class="flex flex-col gap-8"
                        data-testid="plan-cards"
                    >
                        <section
                            v-for="group in groups"
                            :key="group.week?.id ?? 'none'"
                            class="flex flex-col gap-3"
                        >
                            <header
                                v-if="group.week"
                                class="group/week flex items-center gap-3 rounded-xl bg-gradient-to-r from-emerald-50 via-emerald-50/40 to-transparent px-4 py-3 dark:from-emerald-500/10 dark:via-transparent"
                                :draggable="!filtering"
                                :data-testid="`plan-week-${group.week.id}`"
                                @dragstart="
                                    dragged = {
                                        type: 'week',
                                        id: group.week.id,
                                    }
                                "
                                @dragover.prevent
                                @drop="
                                    drop({ type: 'week', id: group.week.id })
                                "
                            >
                                <span
                                    class="h-9 w-1 shrink-0 rounded-full bg-emerald-500"
                                />
                                <button
                                    type="button"
                                    class="min-w-0 flex-1 text-left"
                                    @click="renameWeek(group.week)"
                                >
                                    <span
                                        class="block text-sm font-bold text-emerald-900 dark:text-emerald-200"
                                        >{{
                                            weekParts(group.week.label).title
                                        }}</span
                                    >
                                    <span
                                        v-if="weekParts(group.week.label).theme"
                                        class="block truncate text-xs text-emerald-900/70 dark:text-emerald-200/70"
                                        >{{
                                            weekParts(group.week.label).theme
                                        }}</span
                                    >
                                </button>
                                <Badge
                                    variant="outline"
                                    class="bg-background/80"
                                    >{{
                                        $t('content_plans.card.posts', {
                                            count: String(group.items.length),
                                        })
                                    }}</Badge
                                >
                                <button
                                    type="button"
                                    class="rounded-md p-1.5 text-muted-foreground opacity-0 group-hover/week:opacity-100 hover:bg-background hover:text-destructive focus-visible:opacity-100 pointer-coarse:opacity-100"
                                    :aria-label="
                                        $t('content_plans.table.delete')
                                    "
                                    @click="removeWeek(group.week)"
                                >
                                    <IconTrash class="size-4" />
                                </button>
                            </header>
                            <div
                                class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3"
                            >
                                <div
                                    v-for="item in group.items"
                                    :key="item.id"
                                    :draggable="!filtering"
                                    @dragstart="
                                        dragged = { type: 'item', id: item.id }
                                    "
                                    @dragover.prevent
                                    @drop="drop({ type: 'item', id: item.id })"
                                >
                                    <PlanCard
                                        class="h-full"
                                        :item="item"
                                        :pillar="
                                            item.pillar
                                                ? (pillarMap[item.pillar] ??
                                                  null)
                                                : null
                                        "
                                        :statuses="statuses"
                                        @open="openId = item.id"
                                    />
                                </div>
                                <button
                                    v-if="group.week && !filtering"
                                    type="button"
                                    class="flex min-h-28 items-center justify-center gap-1 rounded-xl border border-dashed text-sm text-muted-foreground transition hover:border-emerald-400 hover:bg-emerald-50/50 hover:text-emerald-800 dark:hover:bg-emerald-500/5"
                                    @click="addItem(group.week.id)"
                                >
                                    <IconPlus class="size-4" />
                                    {{ $t('content_plans.table.add_row') }}
                                </button>
                            </div>
                        </section>
                        <EmptyState
                            v-if="plan.groups.length === 0"
                            :title="$t('content_plans.table.no_rows')"
                            data-testid="plan-no-rows"
                        />
                    </div>

                    <div
                        v-else-if="view === 'table'"
                        class="overflow-auto rounded-xl border bg-card shadow-xs"
                        data-testid="plan-table"
                    >
                        <table
                            class="w-full table-fixed border-separate border-spacing-0 text-sm"
                            style="min-width: 1740px"
                        >
                            <colgroup>
                                <col style="width: 110px" />
                                <col style="width: 280px" />
                                <col style="width: 150px" />
                                <col style="width: 140px" />
                                <col style="width: 190px" />
                                <col style="width: 310px" />
                                <col style="width: 250px" />
                                <col style="width: 100px" />
                                <col style="width: 210px" />
                            </colgroup>
                            <thead>
                                <tr
                                    class="text-left text-[11px] font-semibold tracking-wide text-muted-foreground uppercase"
                                >
                                    <th
                                        v-for="(
                                            heading, index
                                        ) in TABLE_HEADINGS"
                                        :key="heading"
                                        class="sticky top-0 z-10 border-b bg-muted/70 px-3 py-2.5 backdrop-blur"
                                        :class="{
                                            'left-0 z-20': index === 0,
                                            'left-[110px] z-20 border-r':
                                                index === 1,
                                        }"
                                    >
                                        {{ $t(heading) }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <template
                                    v-for="group in groups"
                                    :key="group.week?.id ?? 'none'"
                                >
                                    <tr
                                        v-if="group.week"
                                        class="group/week"
                                        :draggable="!filtering"
                                        :data-testid="`plan-week-${group.week.id}`"
                                        @dragstart="
                                            dragged = {
                                                type: 'week',
                                                id: group.week.id,
                                            }
                                        "
                                        @dragover.prevent
                                        @drop="
                                            drop({
                                                type: 'week',
                                                id: group.week.id,
                                            })
                                        "
                                    >
                                        <td
                                            :colspan="TABLE_HEADINGS.length"
                                            class="border-b bg-emerald-50/70 p-0 dark:bg-emerald-500/10"
                                        >
                                            <div
                                                class="sticky left-0 flex w-max max-w-[calc(100vw-22rem)] items-center gap-3 px-3 py-2.5"
                                            >
                                                <span
                                                    class="size-2 shrink-0 rounded-full bg-emerald-500"
                                                />
                                                <button
                                                    type="button"
                                                    class="truncate text-left"
                                                    @click="
                                                        renameWeek(group.week)
                                                    "
                                                >
                                                    <span
                                                        class="font-semibold text-emerald-900 dark:text-emerald-200"
                                                        >{{
                                                            weekParts(
                                                                group.week
                                                                    .label,
                                                            ).title
                                                        }}</span
                                                    >
                                                    <span
                                                        v-if="
                                                            weekParts(
                                                                group.week
                                                                    .label,
                                                            ).theme
                                                        "
                                                        class="ms-2 text-xs text-emerald-900/60 dark:text-emerald-200/60"
                                                        >{{
                                                            weekParts(
                                                                group.week
                                                                    .label,
                                                            ).theme
                                                        }}</span
                                                    >
                                                </button>
                                                <span
                                                    class="shrink-0 text-xs text-muted-foreground"
                                                    >{{
                                                        $t(
                                                            'content_plans.card.posts',
                                                            {
                                                                count: String(
                                                                    group.items
                                                                        .length,
                                                                ),
                                                            },
                                                        )
                                                    }}</span
                                                >
                                                <button
                                                    type="button"
                                                    class="rounded p-1 text-muted-foreground hover:bg-background"
                                                    :aria-label="
                                                        $t(
                                                            'content_plans.table.add_row',
                                                        )
                                                    "
                                                    @click="
                                                        addItem(group.week.id)
                                                    "
                                                >
                                                    <IconPlus class="size-4" />
                                                </button>
                                                <button
                                                    type="button"
                                                    class="rounded p-1 text-muted-foreground opacity-0 group-hover/week:opacity-100 hover:bg-background hover:text-destructive focus-visible:opacity-100 pointer-coarse:opacity-100"
                                                    :aria-label="
                                                        $t(
                                                            'content_plans.table.delete',
                                                        )
                                                    "
                                                    @click="
                                                        removeWeek(group.week)
                                                    "
                                                >
                                                    <IconTrash class="size-4" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr
                                        v-for="item in group.items"
                                        :key="item.id"
                                        class="group/row cursor-pointer align-top transition-colors"
                                        :class="{
                                            'needs-changes':
                                                item.status === 'needs_changes',
                                        }"
                                        :draggable="!filtering"
                                        :data-testid="`plan-row-${item.code}`"
                                        @click="openId = item.id"
                                        @dragstart="
                                            dragged = {
                                                type: 'item',
                                                id: item.id,
                                            }
                                        "
                                        @dragover.prevent
                                        @drop="
                                            drop({ type: 'item', id: item.id })
                                        "
                                    >
                                        <td
                                            class="sticky left-0 z-[1] border-b bg-card px-3 py-3 group-hover/row:bg-muted"
                                        >
                                            <div
                                                class="flex items-start gap-1.5"
                                            >
                                                <IconGripVertical
                                                    v-if="!filtering"
                                                    class="mt-0.5 size-4 shrink-0 cursor-grab text-muted-foreground/40 group-hover/row:text-muted-foreground"
                                                />
                                                <div
                                                    class="flex flex-col gap-1"
                                                >
                                                    <span
                                                        class="w-fit rounded-md bg-slate-900 px-1.5 py-0.5 text-[11px] font-bold text-white dark:bg-slate-100 dark:text-slate-900"
                                                        >{{ item.code }}</span
                                                    >
                                                    <span
                                                        class="text-xs leading-tight font-medium"
                                                        >{{
                                                            dateParts(
                                                                item.publish_cell,
                                                            ).day
                                                        }}</span
                                                    >
                                                    <span
                                                        class="text-xs leading-tight text-muted-foreground"
                                                        >{{
                                                            dateParts(
                                                                item.publish_cell,
                                                            ).time
                                                        }}</span
                                                    >
                                                    <span
                                                        v-if="inConflict(item)"
                                                        class="w-fit rounded-md bg-red-100 px-1.5 py-0.5 text-[11px] font-semibold text-red-700 dark:bg-red-500/20 dark:text-red-200"
                                                        :data-testid="`plan-conflict-${item.code}`"
                                                        >{{
                                                            $t(
                                                                'content_plans.idea.conflict',
                                                            )
                                                        }}</span
                                                    >
                                                </div>
                                            </div>
                                        </td>
                                        <td
                                            class="sticky left-[110px] z-[1] border-r border-b bg-card px-3 py-3 group-hover/row:bg-muted"
                                            :style="{
                                                boxShadow: `inset 4px 0 0 ${item.pillar && pillarMap[item.pillar] ? pillarMap[item.pillar].color : 'transparent'}`,
                                            }"
                                        >
                                            <p
                                                class="line-clamp-3 font-semibold text-foreground"
                                            >
                                                {{
                                                    item.hook ||
                                                    $t(
                                                        'content_plans.card.no_hook',
                                                    )
                                                }}
                                            </p>
                                            <p
                                                v-if="item.angle"
                                                class="mt-1 line-clamp-2 text-xs text-muted-foreground"
                                            >
                                                {{ item.angle }}
                                            </p>
                                        </td>
                                        <td
                                            class="border-b px-3 py-3 group-hover/row:bg-muted/50"
                                            @click.stop
                                        >
                                            <Select
                                                :model-value="pillarValue(item)"
                                                @update:model-value="
                                                    savePillar(item, $event)
                                                "
                                            >
                                                <SelectTrigger
                                                    size="sm"
                                                    class="w-full rounded-md text-xs font-semibold text-slate-800"
                                                    :style="
                                                        pillarTriggerStyle(item)
                                                    "
                                                >
                                                    <SelectValue />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    <SelectItem
                                                        :value="NO_PILLAR"
                                                    >
                                                        —
                                                    </SelectItem>
                                                    <SelectItem
                                                        v-for="pillar in brand.pillars"
                                                        :key="pillar.code"
                                                        :value="pillar.code"
                                                    >
                                                        {{ pillar.code }} ·
                                                        {{ pillar.name }}
                                                    </SelectItem>
                                                </SelectContent>
                                            </Select>
                                        </td>
                                        <td
                                            class="border-b px-3 py-3 group-hover/row:bg-muted/50"
                                            @click.stop
                                        >
                                            <Select
                                                :model-value="item.status"
                                                @update:model-value="
                                                    save(item, 'status', $event)
                                                "
                                            >
                                                <SelectTrigger
                                                    size="sm"
                                                    class="w-full rounded-md border-transparent text-xs font-medium"
                                                    :class="
                                                        STATUS_STYLE[
                                                            item.status
                                                        ]
                                                    "
                                                >
                                                    <SelectValue />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    <SelectItem
                                                        v-for="status in statuses"
                                                        :key="status.value"
                                                        :value="status.value"
                                                        :disabled="
                                                            statusLocked(
                                                                item,
                                                                status.value,
                                                            )
                                                        "
                                                    >
                                                        {{ status.label }}
                                                    </SelectItem>
                                                </SelectContent>
                                            </Select>
                                        </td>
                                        <td
                                            class="border-b px-3 py-3 group-hover/row:bg-muted/50"
                                        >
                                            <p
                                                v-if="item.image_text"
                                                class="line-clamp-3 rounded-md bg-muted/60 px-2 py-1.5 text-xs font-medium"
                                            >
                                                {{ item.image_text }}
                                            </p>
                                        </td>
                                        <td
                                            class="border-b px-3 py-3 text-[13px] leading-relaxed text-foreground/80 group-hover/row:bg-muted/50"
                                        >
                                            <p class="line-clamp-3">
                                                {{ item.caption_points }}
                                            </p>
                                            <p
                                                v-if="item.cta"
                                                class="mt-1.5 line-clamp-2 text-xs font-medium text-emerald-800 dark:text-emerald-300"
                                            >
                                                → {{ item.cta }}
                                            </p>
                                        </td>
                                        <td
                                            class="border-b px-3 py-3 group-hover/row:bg-muted/50"
                                        >
                                            <p
                                                v-if="item.why_now"
                                                class="line-clamp-3 text-xs leading-relaxed text-muted-foreground"
                                            >
                                                {{ item.why_now }}
                                            </p>
                                            <p
                                                v-if="item.notes"
                                                class="mt-1.5 line-clamp-3 rounded-md bg-amber-50 px-2 py-1.5 text-xs text-amber-900 dark:bg-amber-500/10 dark:text-amber-200"
                                            >
                                                {{ item.notes }}
                                            </p>
                                        </td>
                                        <td
                                            class="border-b px-3 py-3 group-hover/row:bg-muted/50"
                                        >
                                            <a
                                                v-if="item.post_url"
                                                :href="item.post_url"
                                                target="_blank"
                                                rel="noopener"
                                                class="inline-flex items-center gap-1 text-xs font-medium text-blue-600 hover:underline"
                                                @click.stop
                                            >
                                                <IconExternalLink
                                                    class="size-3.5"
                                                />
                                                {{
                                                    $t(
                                                        'content_plans.card.view_post',
                                                    )
                                                }}
                                            </a>
                                        </td>
                                        <td
                                            class="border-b px-3 py-3 group-hover/row:bg-muted/50"
                                        >
                                            <p
                                                class="flex items-center gap-2 text-xs font-medium"
                                                :class="bossClass(item)"
                                                :data-testid="`plan-boss-approved-${item.code}`"
                                            >
                                                <component
                                                    :is="bossIcon(item)"
                                                    class="size-4"
                                                />
                                                {{ $t(bossLabelKey(item)) }}
                                            </p>
                                            <p
                                                v-if="item.boss_feedback"
                                                class="mt-2 text-xs whitespace-pre-line text-amber-800 dark:text-amber-200"
                                                :data-testid="`plan-boss-feedback-${item.code}`"
                                            >
                                                {{ item.boss_feedback }}
                                            </p>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-if="plan.groups.length === 0">
                                    <td
                                        :colspan="TABLE_HEADINGS.length"
                                        class="p-10 text-center text-muted-foreground"
                                    >
                                        {{ $t('content_plans.table.no_rows') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <PlanItemSheet
                        :plan-id="plan.id"
                        :publish="plan.publish"
                        :item="openItem"
                        :pillars="brand.pillars"
                        :statuses="statuses"
                        @close="openId = null"
                    />
                </template>
            </template>
        </div>

        <Dialog v-model:open="aiOpen">
            <DialogContent class="sm:max-w-lg">
                <DialogHeader>
                    <DialogTitle class="flex items-center gap-2">
                        <IconSparkles class="size-5 text-primary-text" />
                        {{
                            $t('content_plans.ai.title', {
                                month: monthLabel(month),
                            })
                        }}
                    </DialogTitle>
                    <DialogDescription>
                        {{ $t('content_plans.ai.topics_intro') }}
                    </DialogDescription>
                </DialogHeader>

                <template v-if="aiStep === 'start'">
                    <label class="flex flex-col gap-1.5 text-sm font-medium">
                        {{ $t('content_plans.ai.guidance') }}
                        <Textarea
                            v-model="aiGuidance"
                            rows="4"
                            maxlength="2000"
                            class="font-normal"
                            :placeholder="
                                $t('content_plans.ai.guidance_placeholder')
                            "
                            data-testid="plan-ai-guidance"
                        />
                    </label>
                    <Alert
                        v-if="topicsError"
                        variant="destructive"
                        data-testid="plan-ai-topics-error"
                    >
                        <AlertDescription>{{ topicsError }}</AlertDescription>
                    </Alert>
                    <p class="text-xs text-muted-foreground">
                        {{ $t('content_plans.ai.model', { model: aiModel }) }}
                    </p>
                    <DialogFooter>
                        <Button variant="outline" @click="aiOpen = false">
                            {{ $t('content_plans.ai.cancel') }}
                        </Button>
                        <Button
                            variant="outline"
                            :disabled="aiSending || loadingTopics"
                            data-testid="plan-ai-start"
                            @click="startAi"
                        >
                            {{ $t('content_plans.ai.skip_topics') }}
                        </Button>
                        <Button
                            :loading="loadingTopics"
                            :disabled="loadingTopics || aiSending"
                            data-testid="plan-ai-suggest"
                            @click="suggestTopics"
                        >
                            <IconSparkles class="size-4" />
                            {{
                                loadingTopics
                                    ? $t('content_plans.ai.suggesting')
                                    : $t('content_plans.ai.suggest_topics')
                            }}
                        </Button>
                    </DialogFooter>
                </template>

                <template v-else>
                    <div class="flex flex-col gap-2">
                        <p class="text-sm font-medium">
                            {{ $t('content_plans.ai.topics_title') }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            {{ $t('content_plans.ai.topics_hint') }}
                        </p>
                        <ul
                            class="flex max-h-[45vh] flex-col gap-2 overflow-y-auto"
                            data-testid="plan-ai-topics"
                        >
                            <li
                                v-for="(topic, index) in topics"
                                :key="index"
                                class="flex items-start gap-2 rounded-md border p-2"
                            >
                                <Checkbox
                                    v-model="topic.on"
                                    class="mt-1"
                                    :data-testid="`plan-ai-topic-${index}`"
                                />
                                <div class="flex min-w-0 flex-1 flex-col gap-1">
                                    <Input
                                        v-model="topic.title"
                                        maxlength="200"
                                        class="font-medium"
                                    />
                                    <p
                                        v-if="topic.reason"
                                        class="px-1 text-xs text-muted-foreground"
                                    >
                                        {{ topic.reason }}
                                    </p>
                                </div>
                            </li>
                        </ul>
                        <form class="flex gap-2" @submit.prevent="addTopic">
                            <Input
                                v-model="newTopic"
                                maxlength="200"
                                class="flex-1"
                                :placeholder="
                                    $t('content_plans.ai.topic_add_placeholder')
                                "
                                data-testid="plan-ai-topic-new"
                            />
                            <Button type="submit" variant="outline">
                                {{ $t('content_plans.ai.topic_add') }}
                            </Button>
                        </form>
                    </div>
                    <DialogFooter>
                        <Button variant="outline" @click="aiStep = 'start'">
                            {{ $t('content_plans.ai.back') }}
                        </Button>
                        <Button
                            variant="outline"
                            :disabled="loadingTopics"
                            @click="suggestTopics"
                        >
                            {{ $t('content_plans.ai.topics_again') }}
                        </Button>
                        <Button
                            :loading="aiSending"
                            :disabled="aiSending || chosenTopics.length === 0"
                            data-testid="plan-ai-build"
                            @click="startAi"
                        >
                            <IconSparkles class="size-4" />
                            {{
                                $t('content_plans.ai.build_table_count', {
                                    count: String(chosenTopics.length),
                                })
                            }}
                        </Button>
                    </DialogFooter>
                </template>
            </DialogContent>
        </Dialog>

        <Dialog v-model:open="historyOpen">
            <DialogContent class="max-h-[85vh] overflow-y-auto sm:max-w-2xl">
                <DialogHeader>
                    <DialogTitle class="flex items-center gap-2">
                        <IconHistory class="size-5" />
                        {{ $t('content_plans.review.history') }}
                    </DialogTitle>
                </DialogHeader>
                <p
                    v-if="!plan?.review.rounds.length"
                    class="text-sm text-muted-foreground"
                >
                    {{ $t('content_plans.review.history_empty') }}
                </p>
                <section
                    v-for="round in plan?.review.rounds ?? []"
                    :key="round.id"
                    class="rounded-xl border p-4"
                    data-testid="plan-review-round"
                >
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-semibold">{{
                            $t('content_plans.review.round', {
                                round: String(round.round),
                            })
                        }}</span>
                        <Badge :variant="roundStateVariant(round.state)">{{
                            $t(`content_plans.review.state_${round.state}`)
                        }}</Badge>
                        <span
                            v-if="round.submitted_at"
                            class="text-xs text-muted-foreground"
                            >{{
                                $t('content_plans.review.summary', {
                                    approved: String(
                                        round.items.filter((i) => i.approved)
                                            .length,
                                    ),
                                    total: String(round.items.length),
                                })
                            }}</span
                        >
                        <a
                            v-if="round.url"
                            :href="round.url"
                            target="_blank"
                            rel="noopener"
                            class="ms-auto text-xs font-medium text-blue-600 hover:underline"
                            >{{ $t('content_plans.review.open_link') }}</a
                        >
                    </div>
                    <p class="mt-1 text-xs text-muted-foreground">
                        {{
                            $t('content_plans.review.sent_at', {
                                date: round.sent_at,
                                email: round.approver,
                            })
                        }}
                        ·
                        {{
                            round.submitted_at
                                ? $t('content_plans.review.answered_at', {
                                      date: round.submitted_at,
                                  })
                                : $t('content_plans.review.expires_at', {
                                      date: round.expires_at,
                                  })
                        }}
                    </p>
                    <ul class="mt-3 flex flex-col gap-1.5 text-sm">
                        <li
                            v-for="post in round.items"
                            :key="post.code"
                            class="flex gap-2"
                        >
                            <span
                                class="w-10 shrink-0 font-semibold text-muted-foreground"
                                >{{ post.code }}</span
                            >
                            <span class="min-w-0 flex-1">
                                <span class="line-clamp-1">{{
                                    post.hook
                                }}</span>
                                <span
                                    v-if="post.feedback"
                                    class="block text-xs text-amber-800 dark:text-amber-200"
                                    >“{{ post.feedback }}”</span
                                >
                            </span>
                            <span
                                v-if="post.approved !== null"
                                class="shrink-0 text-xs font-medium"
                                :class="
                                    post.approved
                                        ? 'text-emerald-700'
                                        : 'text-amber-700'
                                "
                                >{{
                                    post.approved
                                        ? '✓ ' +
                                          $t('content_plans.review.approved')
                                        : $t(
                                              'content_plans.review.needs_changes',
                                          )
                                }}</span
                            >
                        </li>
                    </ul>
                </section>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>

<style scoped>
/* A post the boss sent back stands out, sticky cells included. */
tr.needs-changes > td {
    background-color: rgb(255 251 235);
}

:global(.dark) tr.needs-changes > td {
    background-color: rgb(120 53 15 / 0.18);
}
</style>
