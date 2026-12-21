<script setup lang="ts">
import { router, useHttp } from '@inertiajs/vue3';
import {
    IconChevronDown,
    IconLoader2,
    IconSparkles,
    IconTrash,
} from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { computed, reactive, ref, watch } from 'vue';

import PlanItemImages from '@/components/content-plans/PlanItemImages.vue';
import PlanItemPublish from '@/components/content-plans/PlanItemPublish.vue';
import { Button } from '@/components/ui/button';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
} from '@/components/ui/sheet';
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
                    class="flex flex-col gap-2 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-100"
                    data-testid="plan-item-feedback"
                >
                    <span class="text-xs font-semibold uppercase">{{
                        $t('content_plans.review.boss_feedback')
                    }}</span>
                    <p class="whitespace-pre-line">{{ item.boss_feedback }}</p>
                    <Button
                        type="button"
                        size="sm"
                        class="w-fit bg-violet-600 text-white hover:bg-violet-700"
                        :disabled="revising"
                        data-testid="plan-item-revise"
                        @click="reviseWithAi"
                    >
                        <IconLoader2
                            v-if="revising"
                            class="size-4 animate-spin"
                        />
                        <IconSparkles v-else class="size-4" />
                        {{
                            revising
                                ? $t('content_plans.review.ai_revising')
                                : $t('content_plans.review.ai_revise')
                        }}
                    </Button>
                    <p
                        v-if="revised"
                        class="text-xs text-violet-800 dark:text-violet-200"
                    >
                        {{ $t('content_plans.review.ai_revised') }}
                    </p>
                </div>

                <section
                    class="flex flex-col gap-3 rounded-lg border border-sky-200 bg-sky-50/60 p-3 dark:border-sky-500/30 dark:bg-sky-500/10"
                    data-testid="plan-item-content"
                >
                    <div class="flex items-center justify-between gap-2">
                        <span
                            class="text-xs font-semibold text-sky-900 uppercase dark:text-sky-100"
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
                            <textarea
                                v-model="content.caption"
                                rows="10"
                                class="rounded-md border bg-background p-2 leading-relaxed"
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
                            <input
                                v-model="content.hashtags"
                                class="h-9 rounded-md border bg-background px-3"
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
                            <input
                                v-model="guidance"
                                class="h-9 rounded-md border bg-background px-3"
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
                                class="bg-violet-600 text-white hover:bg-violet-700"
                                :disabled="writing"
                                data-testid="plan-item-write-caption"
                                @click="writeCaption"
                            >
                                <IconLoader2
                                    v-if="writing"
                                    class="size-4 animate-spin"
                                />
                                <IconSparkles v-else class="size-4" />
                                {{
                                    writing
                                        ? $t('content_plans.caption.writing')
                                        : item.caption
                                          ? $t('content_plans.caption.rewrite')
                                          : $t('content_plans.caption.write')
                                }}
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
                                class="text-xs text-amber-700 dark:text-amber-300"
                                >{{ $t('content_plans.caption.unsaved') }}</span
                            >
                        </div>
                        <p v-if="contentError" class="text-sm text-destructive">
                            {{ contentError }}
                        </p>

                        <div v-if="item.captions.length" class="text-sm">
                            <button
                                type="button"
                                class="flex items-center gap-1 text-xs font-medium text-sky-900 dark:text-sky-100"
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
                                        <span
                                            class="rounded-full px-1.5"
                                            :class="
                                                version.source === 'ai'
                                                    ? 'bg-violet-100 text-violet-800'
                                                    : 'bg-slate-100 text-slate-700'
                                            "
                                            >{{
                                                $t(
                                                    `content_plans.caption.source_${version.source}`,
                                                )
                                            }}</span
                                        >
                                        <span>{{ version.created_at }}</span>
                                        <span
                                            v-if="
                                                version.caption ===
                                                    item.caption &&
                                                (version.hashtags ?? '') ===
                                                    (item.hashtags ?? '')
                                            "
                                            class="ms-auto rounded-full bg-emerald-100 px-1.5 text-emerald-800"
                                            >{{
                                                $t(
                                                    'content_plans.caption.current',
                                                )
                                            }}</span
                                        >
                                        <button
                                            v-else
                                            type="button"
                                            class="ms-auto font-medium text-sky-700 hover:underline dark:text-sky-300"
                                            @click="useVersion(version.id)"
                                        >
                                            {{
                                                $t('content_plans.caption.use')
                                            }}
                                        </button>
                                    </div>
                                    <p
                                        v-if="version.guidance"
                                        class="mb-1 text-xs text-violet-800 italic dark:text-violet-200"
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
                        <input
                            v-model="draft.code"
                            class="h-9 rounded-md border bg-background px-3"
                        />
                    </label>
                    <label class="flex flex-col gap-1">
                        <span
                            class="text-xs font-medium text-muted-foreground"
                            >{{
                                $t('content_plans.table.columns.publish_date')
                            }}</span
                        >
                        <input
                            v-model="draft.publish_at"
                            type="datetime-local"
                            class="h-9 rounded-md border bg-background px-2"
                        />
                    </label>
                    <label class="flex flex-col gap-1">
                        <span
                            class="text-xs font-medium text-muted-foreground"
                            >{{
                                $t('content_plans.table.columns.pillar')
                            }}</span
                        >
                        <select
                            v-model="draft.pillar"
                            class="h-9 rounded-md border bg-background px-2"
                        >
                            <option value="">—</option>
                            <option
                                v-for="pillar in pillars"
                                :key="pillar.code"
                                :value="pillar.code"
                            >
                                {{ pillar.code }} · {{ pillar.name }}
                            </option>
                        </select>
                    </label>
                    <label class="flex flex-col gap-1">
                        <span
                            class="text-xs font-medium text-muted-foreground"
                            >{{
                                $t('content_plans.table.columns.status')
                            }}</span
                        >
                        <select
                            v-model="draft.status"
                            class="h-9 rounded-md border bg-background px-2"
                        >
                            <option
                                v-for="status in statuses"
                                :key="status.value"
                                :value="status.value"
                                :disabled="statusLocked(item, status.value)"
                            >
                                {{ status.label }}
                            </option>
                        </select>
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
                    <textarea
                        v-model="draft[text.field] as string"
                        :rows="text.rows"
                        class="rounded-md border bg-background p-2 leading-relaxed"
                        :data-testid="`plan-item-${text.field}`"
                    />
                </label>

                <label class="flex flex-col gap-1 text-sm">
                    <span class="text-xs font-medium text-muted-foreground">{{
                        $t('content_plans.table.columns.post_url')
                    }}</span>
                    <input
                        v-model="draft.post_url"
                        class="h-9 rounded-md border bg-background px-3"
                    />
                </label>

                <p v-if="error" class="text-sm text-destructive">{{ error }}</p>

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
                        :disabled="saving"
                        data-testid="plan-item-save"
                        >{{ $t('content_plans.card.save') }}</Button
                    >
                </div>
            </form>
        </SheetContent>
    </Sheet>
</template>
