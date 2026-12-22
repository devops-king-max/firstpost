<script setup lang="ts">
import { router, useHttp } from '@inertiajs/vue3';
import { IconChevronDown, IconSparkles, IconTrash } from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { computed, reactive, ref, watch } from 'vue';

import PlanItemImages from '@/components/content-plans/PlanItemImages.vue';
import PlanItemPublish from '@/components/content-plans/PlanItemPublish.vue';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
} from '@/components/ui/sheet';
import { Textarea } from '@/components/ui/textarea';
import { confirmDialog } from '@/composables/useAppDialog';
import { statusLocked } from '@/lib/contentPlanStatus';
import type {
    PlanItem,
    PlanPillar,
    PlanProps,
    PlanStatus,
} from '@/types/content-plan';

const props = defineProps<{
    planId: string;
    publish: PlanProps['publish'];
    item: PlanItem | null;
    pillars: PlanPillar[];
    statuses: PlanStatus[];
}>();

const emit = defineEmits<{ close: [] }>();

const TEXT_FIELDS = [
    { field: 'hook', labelKey: 'content_plans.table.columns.hook', rows: 2 },
    { field: 'angle', labelKey: 'content_plans.table.columns.angle', rows: 2 },
    {
        field: 'image_text',
        labelKey: 'content_plans.table.columns.image_text_hint',
        rows: 2,
    },
    {
        field: 'caption_points',
        labelKey: 'content_plans.table.columns.caption_points',
        rows: 4,
    },
    { field: 'cta', labelKey: 'content_plans.table.columns.cta', rows: 2 },
    {
        field: 'why_now',
        labelKey: 'content_plans.table.columns.why_now',
        rows: 2,
    },
    { field: 'notes', labelKey: 'content_plans.table.columns.notes', rows: 2 },
] as const;

type Draft = Record<string, string | boolean>;

const draft = reactive<Draft>({});
/** The values the drawer opened with: only what the user changed from these is saved. */
const baseline = reactive<Draft>({});
const saving = ref(false);
const error = ref<string | null>(null);
const revised = ref(false);

const fill = (item: PlanItem | null): void => {
    Object.keys(draft).forEach((key) => delete draft[key]);
    Object.keys(baseline).forEach((key) => delete baseline[key]);

    if (item) {
        Object.assign(draft, {
            code: item.code,
            publish_at: item.publish_local ?? '',
            pillar: item.pillar ?? '',
            status: item.status,
            post_url: item.post_url ?? '',
            ...Object.fromEntries(
                TEXT_FIELDS.map(({ field }) => [field, item[field] ?? '']),
            ),
        });
        Object.assign(baseline, { ...draft });
    }

    error.value = null;
    revised.value = false;
};

// Refill only when another post is opened: saving reloads the plan, and the fields still to
// save must not be replaced by the reloaded values.
watch(
    () => props.item?.id,
    () => fill(props.item),
    { immediate: true },
);

// The server moves the status on its own (a caption saved makes it "written"): follow it unless the user picked one.
watch(
    () => props.item?.status,
    (status) => {
        if (status && draft.status === baseline.status) {
            draft.status = status;
            baseline.status = status;
        }
    },
);

// ---- the finished caption of an approved post: written by the AI or by hand, every save kept as a version
/** Reka's select refuses an empty value, so "no pillar" travels as this word. */
const NO_PILLAR = 'none';

const pillarModel = computed({
    get: (): string => {
        if (draft.pillar) {
            return String(draft.pillar);
        }

        return NO_PILLAR;
    },
    set: (value: string): void => {
        if (value === NO_PILLAR) {
            draft.pillar = '';

            return;
        }

        draft.pillar = value;
    },
});

const content = reactive({ caption: '', hashtags: '' });
const guidance = ref('');
const writing = ref(false);
const contentError = ref<string | null>(null);
const versionsOpen = ref(false);

watch(
    () => [props.item?.id, props.item?.caption, props.item?.hashtags],
    () => {
        content.caption = props.item?.caption ?? '';
        content.hashtags = props.item?.hashtags ?? '';
        contentError.value = null;
    },
    { immediate: true },
);
watch(
    () => props.item?.id,
    () => {
        guidance.value = '';
        versionsOpen.value = false;
    },
);

const contentDirty = computed(
    () =>
        props.item !== null &&
        (content.caption.trim() !== (props.item.caption ?? '') ||
            content.hashtags.trim() !== (props.item.hashtags ?? '')),
);

const writeCaption = async (): Promise<void> => {
    const item = props.item;

    if (!item) {
        return;
    }

    if (
        contentDirty.value &&
        !(await confirmDialog(
            trans('content_plans.caption.discard_unsaved'),
            'discard',
        ))
    ) {
        return;
    }

    writing.value = true;
    contentError.value = null;
    router.post(
        `/content-plan-items/${item.id}/caption/write`,
        { guidance: guidance.value },
        {
            preserveScroll: true,
            preserveState: true,
            only: ['plan', 'flash'],
            onError: (bag) => {
                contentError.value = Object.values(bag)[0] ?? null;
            },
            onFinish: () => {
                writing.value = false;
            },
        },
    );
};

const saveContent = (): Promise<boolean> =>
    new Promise((resolve) => {
        const item = props.item;

        if (!item || !contentDirty.value) {
            resolve(true);

            return;
        }

        contentError.value = null;
        router.put(
            `/content-plan-items/${item.id}/caption`,
            { caption: content.caption, hashtags: content.hashtags },
            {
                preserveScroll: true,
                preserveState: true,
                only: ['plan', 'flash'],
                onError: (bag) => {
                    contentError.value = Object.values(bag)[0] ?? null;
                    resolve(false);
                },
                onSuccess: () => resolve(true),
            },
        );
    });

const useVersion = (id: string): void => {
    router.post(
        `/content-plan-captions/${id}/restore`,
        {},
        { preserveScroll: true, preserveState: true, only: ['plan', 'flash'] },
    );
};

// ---- AI rewrite after the boss's feedback; nothing is saved until Save is pressed
const revising = ref(false);

const reviseLabelKey = computed((): string => {
    if (revising.value) {
        return 'content_plans.review.ai_revising';
    }

    return 'content_plans.review.ai_revise';
});

const writeCaptionLabelKey = computed((): string => {
    if (writing.value) {
        return 'content_plans.caption.writing';
    }

    if (props.item?.caption) {
        return 'content_plans.caption.rewrite';
    }

    return 'content_plans.caption.write';
});

const versionIsCurrent = (version: {
    caption: string | null;
    hashtags?: string | null;
}): boolean =>
    version.caption === props.item?.caption &&
    (version.hashtags ?? '') === (props.item?.hashtags ?? '');
const reviseHttp = useHttp<
    { feedback: string },
    { fields: Record<string, string> }
>({ feedback: '' });

const reviseWithAi = async (): Promise<void> => {
    if (!props.item) {
        return;
    }

    revising.value = true;
    error.value = null;
    reviseHttp.feedback = props.item.boss_feedback ?? '';

    try {
        const response = await reviseHttp.post(
            `/content-plan-items/${props.item.id}/revise`,
        );
        Object.assign(draft, response.fields);
        revised.value = true;
    } catch {
        error.value =
            Object.values(reviseHttp.errors)[0] ??
            trans('content_plans.ai.bad_answer');
    } finally {
        revising.value = false;
    }
};

/** Saves the changed fields one by one (the same endpoint the table uses), then closes. */
const save = async (): Promise<void> => {
    const item = props.item;

    if (!item) {
        return;
    }

    const changed = Object.fromEntries(
        Object.keys(draft)
            .filter((field) => draft[field] !== baseline[field])
            .map((field) => [field, draft[field]]),
    );
    saving.value = true;
    error.value = null;

    if (!(await saveContent())) {
        saving.value = false;

        return;
    }

    for (const [field, value] of Object.entries(changed)) {
        const ok = await new Promise<boolean>((resolve) => {
            router.patch(
                `/content-plan-items/${item.id}`,
                { field, value: value as string },
                {
                    preserveScroll: true,
                    preserveState: true,
                    only: ['plan'],
                    onError: (bag) => {
                        error.value = Object.values(bag)[0] ?? null;
                        resolve(false);
                    },
                    onSuccess: () => resolve(true),
                },
            );
        });

        if (!ok) {
            saving.value = false;

            return;
        }
    }

    saving.value = false;
    emit('close');
};

const remove = async (): Promise<void> => {
    const item = props.item;

    if (!item) {
        return;
    }

    const confirmed = await confirmDialog(
        trans('content_plans.table.confirm_delete', { code: item.code }),
        'delete',
    );

    if (confirmed) {
        router.delete(`/content-plan-items/${item.id}`, {
            preserveScroll: true,
            only: ['plan'],
            onSuccess: () => emit('close'),
        });
    }
};
</script>

<template>
    <Sheet
        :open="item !== null"
        @update:open="(open) => !open && emit('close')"
    >
        <SheetContent class="w-full overflow-y-auto sm:max-w-xl">
            <SheetHeader>
                <SheetTitle>{{
                    $t('content_plans.card.edit_title', {
                        code: String(draft.code ?? ''),
                    })
                }}</SheetTitle>
                <SheetDescription>{{
                    $t('content_plans.card.edit_hint')
                }}</SheetDescription>
            </SheetHeader>

            <form
                v-if="item"
                class="flex flex-col gap-4 px-4 pb-6"
                data-testid="plan-item-form"
                @submit.prevent="save"
            >
                <div
                    v-if="item.boss_feedback"
                    class="flex flex-col gap-2 rounded-lg border border-warning/30 bg-warning-subtle p-3 text-sm text-warning-text"
                    data-testid="plan-item-feedback"
                >
                    <span class="text-xs font-semibold uppercase">{{
                        $t('content_plans.review.boss_feedback')
                    }}</span>
                    <p class="whitespace-pre-line">{{ item.boss_feedback }}</p>
                    <Button
                        type="button"
                        size="sm"
                        class="w-fit"
                        :loading="revising"
                        :disabled="revising"
                        data-testid="plan-item-revise"
                        @click="reviseWithAi"
                    >
                        <IconSparkles class="size-4" />
                        {{ $t(reviseLabelKey) }}
                    </Button>
                    <p v-if="revised" class="text-xs text-primary-text">
                        {{ $t('content_plans.review.ai_revised') }}
                    </p>
                </div>

                <section
                    class="flex flex-col gap-3 rounded-lg border border-info/30 bg-info-subtle p-3"
                    data-testid="plan-item-content"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span
                            class="text-xs font-semibold text-info-text uppercase"
                            >{{ $t('content_plans.caption.section') }}</span
                        >
                        <span
                            v-if="content.caption"
                            class="text-xs text-muted-foreground"
                            >{{
                                $t('content_plans.caption.chars', {
                                    count: String(content.caption.length),
                                })
                            }}</span
                        >
                    </div>

                    <p
                        v-if="!item.writable"
                        class="text-sm text-muted-foreground"
                    >
                        {{ $t('content_plans.caption.only_approved') }}
                    </p>
                    <template v-else>
                        <label class="flex flex-col gap-1 text-sm">
                            <span
                                class="text-xs font-medium text-muted-foreground"
                                >{{ $t('content_plans.caption.caption') }}</span
                            >
                            <Textarea
                                v-model="content.caption"
                                rows="10"
                                class="leading-relaxed"
                                data-testid="plan-item-caption"
                            />
                        </label>
                        <label class="flex flex-col gap-1 text-sm">
                            <span
                                class="text-xs font-medium text-muted-foreground"
                                >{{
                                    $t('content_plans.caption.hashtags')
                                }}</span
                            >
                            <Input
                                v-model="content.hashtags"
                                placeholder="#firstpost #marketing"
                                data-testid="plan-item-hashtags"
                            />
                        </label>
                        <label class="flex flex-col gap-1 text-sm">
                            <span
                                class="text-xs font-medium text-muted-foreground"
                                >{{
                                    $t('content_plans.caption.guidance')
                                }}</span
                            >
                            <Input
                                v-model="guidance"
                                :placeholder="
                                    $t(
                                        'content_plans.caption.guidance_placeholder',
                                    )
                                "
                                data-testid="plan-item-guidance"
                            />
                        </label>
                        <div class="flex flex-wrap items-center gap-2">
                            <Button
                                type="button"
                                size="sm"
                                :loading="writing"
                                :disabled="writing"
                                data-testid="plan-item-write-caption"
                                @click="writeCaption"
                            >
                                <IconSparkles class="size-4" />
                                {{ $t(writeCaptionLabelKey) }}
                            </Button>
                            <Button
                                type="button"
                                size="sm"
                                variant="outline"
                                :disabled="!contentDirty || writing"
                                data-testid="plan-item-save-caption"
                                @click="saveContent"
                            >
                                {{ $t('content_plans.caption.save') }}
                            </Button>
                            <span
                                v-if="contentDirty"
                                class="text-xs text-warning-text"
                                >{{ $t('content_plans.caption.unsaved') }}</span
                            >
                        </div>
                        <Alert v-if="contentError" variant="destructive">
                            <AlertDescription>{{
                                contentError
                            }}</AlertDescription>
                        </Alert>

                        <div v-if="item.captions.length" class="text-sm">
                            <button
                                type="button"
                                class="flex items-center gap-1 text-xs font-medium text-info-text"
                                data-testid="plan-item-versions"
                                @click="versionsOpen = !versionsOpen"
                            >
                                <IconChevronDown
                                    class="size-4 transition-transform"
                                    :class="{ 'rotate-180': versionsOpen }"
                                />
                                {{
                                    $t('content_plans.caption.versions', {
                                        count: String(item.captions.length),
                                    })
                                }}
                            </button>
                            <ol
                                v-if="versionsOpen"
                                class="mt-2 flex flex-col gap-2"
                            >
                                <li
                                    v-for="version in item.captions"
                                    :key="version.id"
                                    class="rounded-md border bg-background p-2"
                                    :data-testid="`plan-item-version-${version.version}`"
                                >
                                    <div
                                        class="mb-1 flex flex-wrap items-center gap-2 text-xs text-muted-foreground"
                                    >
                                        <span
                                            class="font-semibold text-foreground"
                                            >{{
                                                $t(
                                                    'content_plans.caption.version',
                                                    {
                                                        version: String(
                                                            version.version,
                                                        ),
                                                    },
                                                )
                                            }}</span
                                        >
                                        <Badge variant="secondary">{{
                                            $t(
                                                `content_plans.caption.source_${version.source}`,
                                            )
                                        }}</Badge>
                                        <span>{{ version.created_at }}</span>
                                        <Badge
                                            v-if="versionIsCurrent(version)"
                                            variant="success"
                                            class="ms-auto"
                                            >{{
                                                $t(
                                                    'content_plans.caption.current',
                                                )
                                            }}</Badge
                                        >
                                        <button
                                            v-else
                                            type="button"
                                            class="ms-auto font-medium text-info-text hover:underline"
                                            @click="useVersion(version.id)"
                                        >
                                            {{
                                                $t('content_plans.caption.use')
                                            }}
                                        </button>
                                    </div>
                                    <p
                                        v-if="version.guidance"
                                        class="mb-1 text-xs text-primary-text italic"
                                    >
                                        “{{ version.guidance }}”
                                    </p>
                                    <p
                                        class="line-clamp-4 whitespace-pre-line text-muted-foreground"
                                    >
                                        {{ version.caption }}
                                    </p>
                                </li>
                            </ol>
                        </div>
                    </template>
                </section>

                <PlanItemImages :plan-id="planId" :item="item" />

                <PlanItemPublish :item="item" :publish="publish" />

                <div class="grid grid-cols-2 gap-3 text-sm">
                    <label class="flex flex-col gap-1">
                        <span
                            class="text-xs font-medium text-muted-foreground"
                            >{{ $t('content_plans.table.columns.code') }}</span
                        >
                        <Input v-model="draft.code as string" />
                    </label>
                    <label class="flex flex-col gap-1">
                        <span
                            class="text-xs font-medium text-muted-foreground"
                            >{{
                                $t('content_plans.table.columns.publish_date')
                            }}</span
                        >
                        <Input
                            v-model="draft.publish_at as string"
                            type="datetime-local"
                        />
                    </label>
                    <label class="flex flex-col gap-1">
                        <span
                            class="text-xs font-medium text-muted-foreground"
                            >{{
                                $t('content_plans.table.columns.pillar')
                            }}</span
                        >
                        <Select v-model="pillarModel">
                            <SelectTrigger class="w-full">
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem :value="NO_PILLAR">—</SelectItem>
                                <SelectItem
                                    v-for="pillar in pillars"
                                    :key="pillar.code"
                                    :value="pillar.code"
                                >
                                    {{ pillar.code }} · {{ pillar.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </label>
                    <label class="flex flex-col gap-1">
                        <span
                            class="text-xs font-medium text-muted-foreground"
                            >{{
                                $t('content_plans.table.columns.status')
                            }}</span
                        >
                        <Select v-model="draft.status as string">
                            <SelectTrigger class="w-full">
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="status in statuses"
                                    :key="status.value"
                                    :value="status.value"
                                    :disabled="statusLocked(item, status.value)"
                                >
                                    {{ status.label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </label>
                </div>

                <label
                    v-for="text in TEXT_FIELDS"
                    :key="text.field"
                    class="flex flex-col gap-1 text-sm"
                >
                    <span class="text-xs font-medium text-muted-foreground">{{
                        $t(text.labelKey)
                    }}</span>
                    <Textarea
                        v-model="draft[text.field] as string"
                        :rows="text.rows"
                        class="leading-relaxed"
                        :data-testid="`plan-item-${text.field}`"
                    />
                </label>

                <label class="flex flex-col gap-1 text-sm">
                    <span class="text-xs font-medium text-muted-foreground">{{
                        $t('content_plans.table.columns.post_url')
                    }}</span>
                    <Input v-model="draft.post_url as string" />
                </label>

                <Alert v-if="error" variant="destructive">
                    <AlertDescription>{{ error }}</AlertDescription>
                </Alert>

                <div class="flex items-center gap-2">
                    <Button
                        type="button"
                        variant="ghost"
                        @click="emit('close')"
                        >{{ $t('content_plans.card.cancel') }}</Button
                    >
                    <Button
                        type="button"
                        variant="ghost"
                        class="text-destructive"
                        @click="remove"
                    >
                        <IconTrash class="size-4" />
                        {{ $t('content_plans.table.delete') }}
                    </Button>
                    <Button
                        type="submit"
                        class="ms-auto"
                        :loading="saving"
                        :disabled="saving"
                        data-testid="plan-item-save"
                        >{{ $t('content_plans.card.save') }}</Button
                    >
                </div>
            </form>
        </SheetContent>
    </Sheet>
</template>
