<script setup lang="ts">
import { Head, InfiniteScroll, Link } from '@inertiajs/vue3';
import {
    IconCalendarStar,
    IconPencil,
    IconPlus,
    IconTrash,
} from '@tabler/icons-vue';
import { ref } from 'vue';

import ConfirmDeleteModal from '@/components/ConfirmDeleteModal.vue';
import ContentPlansEmptyIllustration from '@/components/content-plans/ContentPlansEmptyIllustration.vue';
import OccasionDialog from '@/components/content-plans/OccasionDialog.vue';
import EmptyState from '@/components/EmptyState.vue';
import HeaderTitle from '@/components/HeaderTitle.vue';
import SettingsListRow from '@/components/settings/SettingsListRow.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { TableLoadMore } from '@/components/ui/table';
import date from '@/date';
import AppLayout from '@/layouts/AppLayout.vue';
import { filled } from '@/lib/helpers';
import { index as plansIndex } from '@/routes/app/content-plans';
import { destroy } from '@/routes/app/content-plans/occasions';
import type { PlanOccasion } from '@/types/plan-occasion';

const props = defineProps<{
    occasions: { data: PlanOccasion[] };
    hasData: boolean;
    brands: { id: string; name: string }[];
    builtins: { key: string; name: string; date: string }[];
}>();

const dialogOpen = ref(false);
const editing = ref<PlanOccasion | null>(null);
const deleteModal = ref<InstanceType<typeof ConfirmDeleteModal> | null>(null);
const deleting = ref('');

const openCreateDialog = (): void => {
    editing.value = null;
    dialogOpen.value = true;
};

const openEditDialog = (occasion: PlanOccasion): void => {
    editing.value = occasion;
    dialogOpen.value = true;
};

const openDeleteDialog = (occasion: PlanOccasion): void => {
    deleting.value = occasion.name;
    deleteModal.value?.open({ url: destroy.url(occasion.id) });
};

type Translate = (key: string, replace?: Record<string, string>) => string;

const brandName = (occasion: PlanOccasion, translate: Translate): string => {
    const brand = props.brands.find(
        (item) => item.id === occasion.brand_profile_id,
    );

    if (brand) {
        return brand.name;
    }

    return translate('occasions.every_brand');
};

const deleteDescription = (translate: Translate): string => {
    return translate('occasions.delete_description', { name: deleting.value });
};
</script>

<template>
    <AppLayout>
        <Head :title="$t('occasions.nav')" />
        <div class="mx-auto flex w-full max-w-4xl flex-col gap-6 px-4 py-6">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <HeaderTitle
                    :title="$t('occasions.nav')"
                    :icon="IconCalendarStar"
                />
                <div class="flex items-center gap-2">
                    <Button
                        v-if="hasData"
                        data-testid="occasion-new"
                        @click="openCreateDialog"
                    >
                        <IconPlus class="size-4" />
                        {{ $t('occasions.add') }}
                    </Button>
                    <Button as-child variant="link">
                        <Link :href="plansIndex().url">{{
                            $t('content_plans.nav')
                        }}</Link>
                    </Button>
                </div>
            </header>

            <EmptyState
                v-if="!hasData"
                :title="$t('occasions.empty_title')"
                :description="$t('occasions.empty_description')"
                data-testid="occasions-empty"
            >
                <template #illustration>
                    <ContentPlansEmptyIllustration />
                </template>
                <template #action>
                    <Button
                        data-testid="occasions-empty-create"
                        @click="openCreateDialog"
                    >
                        <IconPlus class="size-4" />
                        {{ $t('occasions.add') }}
                    </Button>
                </template>
            </EmptyState>

            <InfiniteScroll
                v-else
                data="occasions"
                items-element="#occasions-body"
                preserve-url
            >
                <ul id="occasions-body" class="flex flex-col gap-2">
                    <SettingsListRow
                        v-for="occasion in occasions.data"
                        :key="occasion.id"
                        :data-testid="`occasion-row-${occasion.id}`"
                    >
                        <div class="flex flex-wrap items-center gap-2 text-sm">
                            <span class="font-emphasis">{{
                                occasion.name
                            }}</span>
                            <span class="text-muted-foreground">{{
                                date.formatLocalDate(occasion.date)
                            }}</span>
                            <Badge
                                v-if="occasion.repeats_yearly"
                                variant="secondary"
                                >{{ $t('occasions.yearly') }}</Badge
                            >
                        </div>
                        <p class="text-xs text-muted-foreground">
                            {{ brandName(occasion, $t) }}
                        </p>
                        <p v-if="filled(occasion.note)" class="text-sm">
                            {{ occasion.note }}
                        </p>
                        <template #actions>
                            <Button
                                variant="ghost"
                                size="icon-sm"
                                :aria-label="$t('occasions.edit')"
                                :data-testid="`occasion-edit-${occasion.id}`"
                                @click="openEditDialog(occasion)"
                            >
                                <IconPencil class="size-4" />
                            </Button>
                            <Button
                                variant="ghost"
                                size="icon-sm"
                                :aria-label="$t('occasions.delete')"
                                :data-testid="`occasion-delete-${occasion.id}`"
                                @click="openDeleteDialog(occasion)"
                            >
                                <IconTrash class="size-4" />
                            </Button>
                        </template>
                    </SettingsListRow>
                </ul>
                <template #next="{ loading }">
                    <TableLoadMore v-if="loading" />
                </template>
            </InfiniteScroll>

            <section
                class="flex flex-col gap-2"
                data-testid="occasions-builtin"
            >
                <h2 class="text-sm font-emphasis">
                    {{ $t('occasions.builtin_title') }}
                </h2>
                <ul class="grid gap-1 text-sm sm:grid-cols-2">
                    <li
                        v-for="builtin in builtins"
                        :key="builtin.key"
                        class="flex gap-2"
                    >
                        <span
                            class="min-w-24 shrink-0 whitespace-nowrap text-muted-foreground"
                            >{{ date.formatDayMonthYear(builtin.date) }}</span
                        >
                        <span>{{ builtin.name }}</span>
                    </li>
                </ul>
            </section>
        </div>

        <OccasionDialog
            v-model:open="dialogOpen"
            :occasion="editing"
            :brands="brands"
        />
        <ConfirmDeleteModal
            ref="deleteModal"
            :title="$t('occasions.delete_title')"
            :description="deleteDescription($t)"
            :action="$t('occasions.delete')"
            :cancel="$t('occasions.cancel')"
        />
    </AppLayout>
</template>
