<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { IconPhoto, IconRefresh, IconTrash } from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { computed, ref, watch } from 'vue';

import ContentPlansEmptyIllustration from '@/components/content-plans/ContentPlansEmptyIllustration.vue';
import LibraryImageCard from '@/components/content-plans/LibraryImageCard.vue';
import {
    groupTitle,
    type LibraryCounts,
    type LibraryGroup,
    type LibraryPost,
    type Translate,
} from '@/components/content-plans/libraryImages';
import LibraryUpload from '@/components/content-plans/LibraryUpload.vue';
import EmptyState from '@/components/EmptyState.vue';
import HeaderTitle from '@/components/HeaderTitle.vue';
import SettingsSearch from '@/components/settings/SettingsSearch.vue';
import { Button } from '@/components/ui/button';
import { confirmDialog } from '@/composables/useAppDialog';
import AppLayout from '@/layouts/AppLayout.vue';
import { blank, filled } from '@/lib/helpers';
import { filterBySearch } from '@/lib/search';
import { index as plans } from '@/routes/app/content-plans';
import { destroyMany, rematch } from '@/routes/app/content-plans/images';

const props = defineProps<{
    groups: LibraryGroup[];
    posts: LibraryPost[];
    counts: LibraryCounts;
    maxMb: number;
}>();

const REFRESH = ['groups', 'posts', 'counts', 'flash'];

const matching = ref(false);
const deleting = ref(false);
const selected = ref<string[]>([]);
const query = ref('');

const isEmpty = computed(() => props.counts.total === 0);
const hasWaiting = computed(() => props.counts.waiting > 0);
const canRematch = computed(() => hasWaiting.value && !matching.value);
const hasSelection = computed(() => filled(selected.value));

/** The groups with only the images whose name matches the search; a group left empty is hidden. */
const visibleGroups = computed(() =>
    props.groups
        .map((group) => ({
            ...group,
            images: filterBySearch(group.images, query.value, (image) => [
                image.name,
            ]),
        }))
        .filter((group) => filled(group.images)),
);
const hasNoResults = computed(
    () => filled(query.value) && blank(visibleGroups.value),
);

const allImages = computed(() => props.groups.flatMap((group) => group.images));
const existingNames = computed(() =>
    allImages.value.map((image) => image.name),
);

/** Images of a published post stay as they went out, so they cannot be picked. */
const selectableIds = (group: LibraryGroup): string[] =>
    group.images.filter((image) => !image.locked).map((image) => image.id);

const isSelected = (id: string): boolean => selected.value.includes(id);

const hasSelectable = (group: LibraryGroup): boolean =>
    filled(selectableIds(group));

const isGroupSelected = (group: LibraryGroup): boolean => {
    const ids = selectableIds(group);

    if (blank(ids)) {
        return false;
    }

    return ids.every((id) => selected.value.includes(id));
};

const groupToggleLabel = (group: LibraryGroup, $t: Translate): string => {
    if (isGroupSelected(group)) {
        return $t('content_plans.library.clear_selection');
    }

    return $t('content_plans.library.select_group');
};

const toggleImage = (id: string): void => {
    if (isSelected(id)) {
        selected.value = selected.value.filter((picked) => picked !== id);

        return;
    }

    selected.value = [...selected.value, id];
};

const toggleGroup = (group: LibraryGroup): void => {
    const ids = selectableIds(group);

    if (isGroupSelected(group)) {
        selected.value = selected.value.filter((id) => !ids.includes(id));

        return;
    }

    selected.value = [...new Set([...selected.value, ...ids])];
};

const clearSelection = (): void => {
    selected.value = [];
};

/** A picked image that is gone or became locked after a reload is no longer picked. */
watch(
    () => props.groups,
    (groups) => {
        const available = groups.flatMap(selectableIds);
        selected.value = selected.value.filter((id) => available.includes(id));
    },
);

const deleteSelected = async (): Promise<void> => {
    const confirmed = await confirmDialog(
        trans('content_plans.library.confirm_delete_selected', {
            count: String(selected.value.length),
        }),
        'delete',
    );

    if (!confirmed) {
        return;
    }

    router.delete(destroyMany().url, {
        data: { ids: selected.value },
        preserveScroll: true,
        only: REFRESH,
        onStart: () => {
            deleting.value = true;
        },
        onSuccess: clearSelection,
        onFinish: () => {
            deleting.value = false;
        },
    });
};

const refresh = (): void => {
    router.reload({ only: REFRESH });
};

const matchAgain = (): void => {
    router.post(
        rematch().url,
        {},
        {
            preserveScroll: true,
            only: REFRESH,
            onStart: () => {
                matching.value = true;
            },
            onFinish: () => {
                matching.value = false;
            },
        },
    );
};
</script>

<template>
    <AppLayout>
        <Head :title="$t('content_plans.library.nav')" />
        <div
            class="mx-auto flex w-full max-w-6xl flex-col gap-6 px-4 py-6"
            data-testid="image-library"
        >
            <header class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex min-w-0 flex-col gap-1">
                    <HeaderTitle
                        :title="$t('content_plans.library.nav')"
                        :icon="IconPhoto"
                    />
                    <span
                        class="text-sm text-muted-foreground"
                        data-testid="library-summary"
                        >{{
                            $t('content_plans.library.summary', {
                                total: String(counts.total),
                                waiting: String(counts.waiting),
                            })
                        }}</span
                    >
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <Button
                        variant="outline"
                        size="sm"
                        :loading="matching"
                        :disabled="!canRematch"
                        data-testid="library-rematch"
                        @click="matchAgain"
                    >
                        <IconRefresh class="size-4" />
                        {{ $t('content_plans.library.rematch') }}
                    </Button>
                    <Link
                        :href="plans().url"
                        class="inline-flex h-9 items-center rounded-md border border-border-strong px-3 text-sm"
                        data-testid="library-back"
                    >
                        {{ $t('content_plans.nav') }}
                    </Link>
                </div>
            </header>

            <LibraryUpload
                :max-mb="maxMb"
                :existing-names="existingNames"
                @uploaded="refresh"
            />

            <div
                v-if="hasSelection"
                class="sticky top-2 z-10 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-teal-200 bg-card/95 px-4 py-2 shadow-sm backdrop-blur dark:border-teal-500/30"
                data-testid="library-selection"
            >
                <span class="text-sm font-medium">{{
                    $t('content_plans.library.selected', {
                        count: String(selected.length),
                    })
                }}</span>
                <div class="flex items-center gap-2">
                    <Button
                        variant="outline"
                        size="sm"
                        data-testid="library-selection-clear"
                        @click="clearSelection"
                    >
                        {{ $t('content_plans.library.clear_selection') }}
                    </Button>
                    <Button
                        variant="destructive"
                        size="sm"
                        :loading="deleting"
                        data-testid="library-selection-delete"
                        @click="deleteSelected"
                    >
                        <IconTrash class="size-4" />
                        {{ $t('content_plans.library.delete_selected') }}
                    </Button>
                </div>
            </div>

            <EmptyState
                v-if="isEmpty"
                :title="$t('content_plans.library.empty_title')"
                :description="$t('content_plans.library.empty_description')"
                data-testid="library-empty"
            >
                <template #illustration>
                    <ContentPlansEmptyIllustration />
                </template>
            </EmptyState>

            <SettingsSearch
                v-if="!isEmpty"
                v-model="query"
                :placeholder="$t('content_plans.library.search')"
                class="sm:max-w-sm"
            />

            <p
                v-if="hasNoResults"
                class="rounded-xl border border-dashed px-4 py-8 text-center text-sm text-muted-foreground"
                data-testid="library-no-results"
            >
                {{ $t('content_plans.library.no_results') }}
            </p>

            <section
                v-for="group in visibleGroups"
                :key="group.key"
                class="flex flex-col gap-3"
                :data-testid="`library-group-${group.key}`"
            >
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm font-semibold">
                        {{ groupTitle(group, $t) }}
                        <span class="font-normal text-muted-foreground"
                            >({{ group.images.length }})</span
                        >
                    </h2>
                    <button
                        v-if="hasSelectable(group)"
                        type="button"
                        class="text-xs font-medium text-teal-700 hover:underline dark:text-teal-300"
                        :data-testid="`library-group-toggle-${group.key}`"
                        @click="toggleGroup(group)"
                    >
                        {{ groupToggleLabel(group, $t) }}
                    </button>
                </div>
                <ul
                    class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5"
                >
                    <LibraryImageCard
                        v-for="image in group.images"
                        :key="image.id"
                        :image="image"
                        :posts="posts"
                        :selected="isSelected(image.id)"
                        @toggle="toggleImage"
                    />
                </ul>
            </section>
        </div>
    </AppLayout>
</template>
