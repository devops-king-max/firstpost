<script setup lang="ts">
import { Deferred, Head, Link, router, useForm } from '@inertiajs/vue3';
import { IconBuildingStore, IconPlus, IconTrash } from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { computed } from 'vue';

import ContentPlansEmptyIllustration from '@/components/content-plans/ContentPlansEmptyIllustration.vue';
import ScheduleTimeScore from '@/components/content-plans/ScheduleTimeScore.vue';
import EmptyState from '@/components/EmptyState.vue';
import HeaderTitle from '@/components/HeaderTitle.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Skeleton } from '@/components/ui/skeleton';
import { Textarea } from '@/components/ui/textarea';
import { promptDialog } from '@/composables/useAppDialog';
import AppLayout from '@/layouts/AppLayout.vue';
import { filled, isString } from '@/lib/helpers';
import type { PlanPillar } from '@/types/content-plan';
import type { ScheduleScore, ScheduleTime } from '@/types/posting-times';

interface BrandForm {
    id: string;
    name: string;
    social_account_id: string | null;
    description: string | null;
    services: string | null;
    audience: string | null;
    pillars: PlanPillar[] | null;
    tone: string | null;
    taboos: string | null;
    hotline: string | null;
    website: string | null;
    contact_email: string | null;
    address: string | null;
    signature_style: 'vi' | 'en';
    hashtags: string | null;
    default_schedule: { day: number; time: string }[] | null;
    approver_email: string | null;
    sheet_url: string | null;
    timezone: string;
}

const props = defineProps<{
    brands: { id: string; name: string }[];
    brand: BrandForm | null;
    channels: { id: string; name: string }[];
    scheduleScores?: ScheduleScore[];
}>();

const DAYS = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];

const form = useForm({
    name: props.brand?.name ?? '',
    social_account_id: props.brand?.social_account_id ?? null,
    description: props.brand?.description ?? '',
    services: props.brand?.services ?? '',
    audience: props.brand?.audience ?? '',
    pillars: (props.brand?.pillars ?? []).map((p) => ({ ...p })),
    tone: props.brand?.tone ?? '',
    taboos: props.brand?.taboos ?? '',
    hotline: props.brand?.hotline ?? '',
    website: props.brand?.website ?? '',
    contact_email: props.brand?.contact_email ?? '',
    address: props.brand?.address ?? '',
    signature_style: props.brand?.signature_style ?? 'vi',
    hashtags: props.brand?.hashtags ?? '',
    default_schedule: (props.brand?.default_schedule ?? []).map((s) => ({
        ...s,
    })),
    approver_email: props.brand?.approver_email ?? '',
    sheet_url: props.brand?.sheet_url ?? '',
    timezone: props.brand?.timezone ?? 'Asia/Ho_Chi_Minh',
});

const save = (): void => {
    if (props.brand) {
        form.put(`/content-plans/brands/${props.brand.id}`, {
            preserveScroll: true,
        });
    }
};

const brandSwitcherLabel = computed((): string => {
    const current = props.brands.find((item) => item.id === props.brand?.id);

    return current?.name ?? '';
});

const selectBrand = (value: unknown): void => {
    if (isString(value)) {
        router.get('/content-plans/brands', { brand: value });
    }
};

const planHref = computed((): string => {
    if (props.brand) {
        return `/content-plans?brand=${props.brand.id}`;
    }

    return '/content-plans';
});

/** Reka's select refuses an empty value, so "no channel" travels as this word. */
const NO_CHANNEL = 'none';

const channelModel = computed({
    get: (): string => {
        if (form.social_account_id) {
            return form.social_account_id;
        }

        return NO_CHANNEL;
    },
    set: (value: string): void => {
        if (value === NO_CHANNEL) {
            form.social_account_id = null;

            return;
        }

        form.social_account_id = value;
    },
});

const setSlotDay = (slot: { day: number }, value: unknown): void => {
    slot.day = Number(value);
};

const pillarShareValue = (pillar: PlanPillar): number | string => {
    if (pillar.share === null || pillar.share === undefined) {
        return '';
    }

    return pillar.share;
};

/** An emptied field keeps sending '' (what v-model.number sent); the server turns it into null. */
const setPillarShare = (pillar: PlanPillar, value: unknown): void => {
    if (value === '') {
        pillar.share = '' as unknown as number;

        return;
    }

    pillar.share = Number(value);
};

const isSameHour = (first: ScheduleTime, second: ScheduleTime): boolean => {
    if (first.day !== second.day) {
        return false;
    }

    return first.time.slice(0, 2) === second.time.slice(0, 2);
};

/**
 * The saved score of a form row, as a list of none or one so the template decides nothing.
 * None once the row or the channel is edited; no suggestion for an hour the form already has.
 */
const scoresOf = (slot: ScheduleTime): ScheduleScore[] => {
    const scores = props.scheduleScores;

    if (!filled(scores)) {
        return [];
    }

    if (form.social_account_id !== props.brand?.social_account_id) {
        return [];
    }

    const score = scores.find(
        (item) => item.day === slot.day && item.time === slot.time,
    );

    if (!filled(score)) {
        return [];
    }

    if (score.state === 'no_channel') {
        return [];
    }

    const suggestion = score.suggestion;

    if (!filled(suggestion)) {
        return [score];
    }

    if (form.default_schedule.some((row) => isSameHour(row, suggestion))) {
        return [{ ...score, suggestion: null }];
    }

    return [score];
};

/** Said once for the whole schedule: without a Page no row has a score. */
const needsPage = computed((): boolean => {
    const scores = props.scheduleScores;

    if (!filled(scores)) {
        return false;
    }

    return scores.some((score) => score.state === 'no_channel');
});

const applySuggestion = (
    slot: ScheduleTime,
    suggestion: ScheduleTime,
): void => {
    slot.day = suggestion.day;
    slot.time = suggestion.time;
};

const addSlot = (): void => {
    form.default_schedule.push({ day: 2, time: '20:00' });
};

const addBrand = async (): Promise<void> => {
    const name = await promptDialog(trans('content_plans.brand.new_prompt'));

    if (name) {
        router.post('/content-plans/brands', { name });
    }
};

const addPillar = (): void => {
    form.pillars.push({
        code: `C${form.pillars.length + 1}`,
        name: '',
        color: '#DBEAFE',
        share: null,
    });
};

const TEXT_FIELDS = [
    'description',
    'services',
    'audience',
    'tone',
    'taboos',
    'hashtags',
] as const;
</script>

<template>
    <AppLayout>
        <Head :title="$t('content_plans.brand.nav')" />
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 px-4 py-6">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <HeaderTitle
                    :title="$t('content_plans.brand.nav')"
                    :icon="IconBuildingStore"
                />
                <div class="flex items-center gap-2">
                    <Select
                        v-if="brands.length"
                        :model-value="brand?.id"
                        @update:model-value="selectBrand"
                    >
                        <SelectTrigger>
                            <SelectValue>{{ brandSwitcherLabel }}</SelectValue>
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="item in brands"
                                :key="item.id"
                                :value="item.id"
                            >
                                {{ item.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <Button
                        variant="outline"
                        size="sm"
                        data-testid="brand-new"
                        @click="addBrand"
                    >
                        <IconPlus class="size-4" />
                        {{ $t('content_plans.brand.new') }}
                    </Button>
                    <Button as-child variant="link">
                        <Link :href="planHref">{{
                            $t('content_plans.nav')
                        }}</Link>
                    </Button>
                </div>
            </header>

            <EmptyState v-if="!brand" :title="$t('content_plans.no_brand')">
                <template #illustration>
                    <ContentPlansEmptyIllustration />
                </template>
            </EmptyState>

            <form v-else class="flex flex-col gap-4" @submit.prevent="save">
                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('content_plans.brand.fields.name')
                    }}</span>
                    <Input v-model="form.name" required />
                </label>

                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('content_plans.brand.fields.channel')
                    }}</span>
                    <Select v-model="channelModel">
                        <SelectTrigger class="w-full">
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem :value="NO_CHANNEL">—</SelectItem>
                            <SelectItem
                                v-for="channel in channels"
                                :key="channel.id"
                                :value="channel.id"
                            >
                                {{ channel.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </label>

                <label
                    v-for="field in TEXT_FIELDS"
                    :key="field"
                    class="flex flex-col gap-1 text-sm"
                >
                    <span class="font-emphasis">{{
                        $t(`content_plans.brand.fields.${field}`)
                    }}</span>
                    <Textarea v-model="form[field]" rows="3" />
                    <span v-if="form.errors[field]" class="text-destructive">{{
                        form.errors[field]
                    }}</span>
                </label>

                <section class="flex flex-col gap-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-emphasis">{{
                            $t('content_plans.brand.fields.pillars')
                        }}</span>
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            @click="addPillar"
                            ><IconPlus class="size-4"
                        /></Button>
                    </div>
                    <div
                        v-for="(pillar, index) in form.pillars"
                        :key="index"
                        class="flex items-center gap-2"
                    >
                        <Input v-model="pillar.code" class="w-16" />
                        <Input
                            v-model="pillar.name"
                            class="flex-1"
                            :placeholder="
                                $t('content_plans.brand.fields.pillar_name')
                            "
                        />
                        <Input
                            v-model="pillar.color"
                            type="color"
                            class="w-12 p-1"
                        />
                        <Input
                            :model-value="pillarShareValue(pillar)"
                            type="number"
                            min="0"
                            max="100"
                            class="w-20"
                            placeholder="%"
                            @update:model-value="setPillarShare(pillar, $event)"
                        />
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon-sm"
                            :aria-label="$t('content_plans.table.delete')"
                            @click="form.pillars.splice(index, 1)"
                        >
                            <IconTrash class="size-4" />
                        </Button>
                    </div>
                </section>

                <section class="flex flex-col gap-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="font-emphasis">{{
                            $t('content_plans.brand.fields.default_schedule')
                        }}</span>
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            @click="addSlot"
                            ><IconPlus class="size-4"
                        /></Button>
                    </div>
                    <p class="text-muted-foreground">
                        {{ $t('posting_times.notice') }}
                    </p>
                    <p
                        v-if="needsPage"
                        class="text-muted-foreground"
                        data-testid="schedule-needs-page"
                    >
                        {{ $t('posting_times.no_channel') }}
                    </p>
                    <div
                        v-for="(slot, index) in form.default_schedule"
                        :key="index"
                        class="flex flex-wrap items-center gap-2"
                    >
                        <Select
                            :model-value="String(slot.day)"
                            @update:model-value="setSlotDay(slot, $event)"
                        >
                            <SelectTrigger>
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="(day, value) in DAYS"
                                    :key="value"
                                    :value="String(value)"
                                >
                                    {{ day }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <Input v-model="slot.time" type="time" class="w-auto" />
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon-sm"
                            :aria-label="$t('content_plans.table.delete')"
                            @click="form.default_schedule.splice(index, 1)"
                        >
                            <IconTrash class="size-4" />
                        </Button>
                        <Deferred data="scheduleScores">
                            <template #fallback>
                                <Skeleton
                                    class="h-4 w-56"
                                    data-testid="schedule-score-skeleton"
                                />
                            </template>
                            <ScheduleTimeScore
                                v-for="score in scoresOf(slot)"
                                :key="score.time"
                                :score="score"
                                @apply="applySuggestion(slot, $event)"
                            />
                        </Deferred>
                    </div>
                </section>

                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('content_plans.brand.fields.hotline')
                    }}</span>
                    <Input v-model="form.hotline" />
                </label>
                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('content_plans.brand.fields.website')
                    }}</span>
                    <Input
                        v-model="form.website"
                        type="url"
                        :data-testid="'brand-website'"
                    />
                    <span v-if="form.errors.website" class="text-destructive">{{
                        form.errors.website
                    }}</span>
                </label>
                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('content_plans.brand.fields.contact_email')
                    }}</span>
                    <Input
                        v-model="form.contact_email"
                        type="email"
                        :data-testid="'brand-contact_email'"
                    />
                    <span
                        v-if="form.errors.contact_email"
                        class="text-destructive"
                        >{{ form.errors.contact_email }}</span
                    >
                </label>
                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('content_plans.brand.fields.address')
                    }}</span>
                    <Input
                        v-model="form.address"
                        :data-testid="'brand-address'"
                    />
                    <span v-if="form.errors.address" class="text-destructive">{{
                        form.errors.address
                    }}</span>
                </label>
                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('content_plans.brand.fields.signature_style')
                    }}</span>
                    <Select v-model="form.signature_style">
                        <SelectTrigger
                            class="w-full"
                            data-testid="brand-signature_style"
                        >
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="vi">
                                {{
                                    $t(
                                        'content_plans.brand.signature_styles.vi',
                                    )
                                }}
                            </SelectItem>
                            <SelectItem value="en">
                                {{
                                    $t(
                                        'content_plans.brand.signature_styles.en',
                                    )
                                }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </label>
                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('content_plans.brand.fields.approver_email')
                    }}</span>
                    <Input v-model="form.approver_email" type="email" />
                    <span
                        v-if="form.errors.approver_email"
                        class="text-destructive"
                        >{{ form.errors.approver_email }}</span
                    >
                </label>
                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('content_plans.brand.fields.sheet_url')
                    }}</span>
                    <Input
                        v-model="form.sheet_url"
                        placeholder="https://docs.google.com/spreadsheets/d/…/edit?gid=…"
                    />
                    <span
                        v-if="form.errors.sheet_url"
                        class="text-destructive"
                        >{{ form.errors.sheet_url }}</span
                    >
                </label>

                <div>
                    <Button
                        type="submit"
                        :loading="form.processing"
                        :disabled="form.processing"
                        data-testid="brand-save"
                        >{{ $t('content_plans.brand.save') }}</Button
                    >
                </div>
            </form>
        </div>
    </AppLayout>
</template>
