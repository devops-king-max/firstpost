<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { IconBuildingStore, IconPlus, IconTrash } from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';

import HeaderTitle from '@/components/HeaderTitle.vue';
import { Button } from '@/components/ui/button';
import { promptDialog } from '@/composables/useAppDialog';
import AppLayout from '@/layouts/AppLayout.vue';
import type { PlanPillar } from '@/types/content-plan';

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
        <div class="mx-auto flex w-full max-w-3xl flex-col gap-6 px-4 py-6">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <HeaderTitle
                    :title="$t('content_plans.brand.nav')"
                    :icon="IconBuildingStore"
                />
                <div class="flex items-center gap-2">
                    <select
                        v-if="brands.length"
                        :value="brand?.id"
                        class="h-9 rounded-md border bg-card px-3 text-sm"
                        @change="
                            router.get('/content-plans/brands', {
                                brand: ($event.target as HTMLSelectElement)
                                    .value,
                            })
                        "
                    >
                        <option
                            v-for="item in brands"
                            :key="item.id"
                            :value="item.id"
                        >
                            {{ item.name }}
                        </option>
                    </select>
                    <Button
                        variant="outline"
                        size="sm"
                        data-testid="brand-new"
                        @click="addBrand"
                    >
                        <IconPlus class="size-4" />
                        {{ $t('content_plans.brand.new') }}
                    </Button>
                    <Link
                        :href="
                            brand
                                ? `/content-plans?brand=${brand.id}`
                                : '/content-plans'
                        "
                        class="text-sm underline"
                    >
                        {{ $t('content_plans.nav') }}
                    </Link>
                </div>
            </header>

            <p
                v-if="!brand"
                class="rounded-md border border-dashed p-8 text-center text-sm text-muted-foreground"
            >
                {{ $t('content_plans.no_brand') }}
            </p>

            <form v-else class="flex flex-col gap-4" @submit.prevent="save">
                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('content_plans.brand.fields.name')
                    }}</span>
                    <input
                        v-model="form.name"
                        class="h-9 rounded-md border bg-background px-3"
                        required
                    />
                </label>

                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('content_plans.brand.fields.channel')
                    }}</span>
                    <select
                        v-model="form.social_account_id"
                        class="h-9 rounded-md border bg-background px-3"
                    >
                        <option :value="null">—</option>
                        <option
                            v-for="channel in channels"
                            :key="channel.id"
                            :value="channel.id"
                        >
                            {{ channel.name }}
                        </option>
                    </select>
                </label>

                <label
                    v-for="field in TEXT_FIELDS"
                    :key="field"
                    class="flex flex-col gap-1 text-sm"
                >
                    <span class="font-emphasis">{{
                        $t(`content_plans.brand.fields.${field}`)
                    }}</span>
                    <textarea
                        v-model="form[field]"
                        rows="3"
                        class="rounded-md border bg-background p-2"
                    />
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
                        <input
                            v-model="pillar.code"
                            class="h-8 w-14 rounded border bg-background px-2"
                        />
                        <input
                            v-model="pillar.name"
                            class="h-8 flex-1 rounded border bg-background px-2"
                            :placeholder="
                                $t('content_plans.brand.fields.pillar_name')
                            "
                        />
                        <input
                            v-model="pillar.color"
                            type="color"
                            class="h-8 w-10 rounded border"
                        />
                        <input
                            v-model.number="pillar.share"
                            type="number"
                            min="0"
                            max="100"
                            class="h-8 w-16 rounded border bg-background px-2"
                            placeholder="%"
                        />
                        <button
                            type="button"
                            class="p-1 text-muted-foreground hover:text-destructive"
                            @click="form.pillars.splice(index, 1)"
                        >
                            <IconTrash class="size-4" />
                        </button>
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
                            @click="
                                form.default_schedule.push({
                                    day: 2,
                                    time: '20:00',
                                })
                            "
                            ><IconPlus class="size-4"
                        /></Button>
                    </div>
                    <div
                        v-for="(slot, index) in form.default_schedule"
                        :key="index"
                        class="flex items-center gap-2"
                    >
                        <select
                            v-model.number="slot.day"
                            class="h-8 rounded border bg-background px-2"
                        >
                            <option
                                v-for="(day, value) in DAYS"
                                :key="value"
                                :value="value"
                            >
                                {{ day }}
                            </option>
                        </select>
                        <input
                            v-model="slot.time"
                            type="time"
                            class="h-8 rounded border bg-background px-2"
                        />
                        <button
                            type="button"
                            class="p-1 text-muted-foreground hover:text-destructive"
                            @click="form.default_schedule.splice(index, 1)"
                        >
                            <IconTrash class="size-4" />
                        </button>
                    </div>
                </section>

                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('content_plans.brand.fields.hotline')
                    }}</span>
                    <input
                        v-model="form.hotline"
                        class="h-9 rounded-md border bg-background px-3"
                    />
                </label>
                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('content_plans.brand.fields.website')
                    }}</span>
                    <input
                        v-model="form.website"
                        type="url"
                        class="h-9 rounded-md border bg-background px-3"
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
                    <input
                        v-model="form.contact_email"
                        type="email"
                        class="h-9 rounded-md border bg-background px-3"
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
                    <input
                        v-model="form.address"
                        class="h-9 rounded-md border bg-background px-3"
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
                    <select
                        v-model="form.signature_style"
                        class="h-9 rounded-md border bg-background px-3"
                        data-testid="brand-signature_style"
                    >
                        <option value="vi">
                            {{ $t('content_plans.brand.signature_styles.vi') }}
                        </option>
                        <option value="en">
                            {{ $t('content_plans.brand.signature_styles.en') }}
                        </option>
                    </select>
                </label>
                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('content_plans.brand.fields.approver_email')
                    }}</span>
                    <input
                        v-model="form.approver_email"
                        type="email"
                        class="h-9 rounded-md border bg-background px-3"
                    />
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
                    <input
                        v-model="form.sheet_url"
                        class="h-9 rounded-md border bg-background px-3"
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
                        :disabled="form.processing"
                        data-testid="brand-save"
                        >{{ $t('content_plans.brand.save') }}</Button
                    >
                </div>
            </form>
        </div>
    </AppLayout>
</template>
