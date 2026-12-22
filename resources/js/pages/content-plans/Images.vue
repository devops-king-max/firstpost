<script setup lang="ts">
import { Head, InfiniteScroll, Link, router } from '@inertiajs/vue3';
import {
    IconLink,
    IconLinkOff,
    IconPhoto,
    IconRefresh,
    IconTrash,
} from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { computed, ref, watch, type Ref } from 'vue';

import ContentPlansEmptyIllustration from '@/components/content-plans/ContentPlansEmptyIllustration.vue';
import LibraryAttachDialog from '@/components/content-plans/LibraryAttachDialog.vue';
import LibraryImageCard from '@/components/content-plans/LibraryImageCard.vue';
import {
    BRAND_NONE,
    groupImages,
    groupTitle,
    monthLabel,
    STATUS_ATTACHED,
    STATUS_WAITING,
    type LibraryBrand,
    type LibraryCounts,
    type LibraryFilters,
    type LibraryGroup,
    type LibraryImage,
    type LibraryImagePage,
    type LibraryPost,
    type Translate,
} from '@/components/content-plans/libraryImages';
import LibraryLightbox from '@/components/content-plans/LibraryLightbox.vue';
import LibraryUpload from '@/components/content-plans/LibraryUpload.vue';
import EmptyState from '@/components/EmptyState.vue';
import HeaderTitle from '@/components/HeaderTitle.vue';
import SettingsSearch from '@/components/settings/SettingsSearch.vue';
import { Button } from '@/components/ui/button';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { TableLoadMore } from '@/components/ui/table';
import { confirmDialog } from '@/composables/useAppDialog';
import debounce from '@/debounce';
import AppLayout from '@/layouts/AppLayout.vue';
import { filled } from '@/lib/helpers';

import { index as plans } from '@/routes/app/content-plans';
import {
    destroyMany,
    index as library,
    moveMany,
    rematch,
} from '@/routes/app/content-plans/images';

const props = defineProps<{
    images: LibraryImagePage;
    /** Every image name in the library, for the upload's duplicate check. */
    names: string[];
    posts: LibraryPost[];
    counts: LibraryCounts;
    filters: LibraryFilters;
    brands: LibraryBrand[];
    months: string[];
    maxMb: number;
    maxPerPost: number;
}>();

const REFRESH = ['images', 'names', 'posts', 'counts', 'flash'];

const matching = ref(false);
const deleting = ref(false);
const moving = ref(false);
const attachOpen = ref(false);
const selected = ref<string[]>([]);
const query = ref(props.filters.q);
const brand = ref(props.filters.brand);
const month = ref(props.filters.month);
const status = ref(props.filters.status);

/** Reka's select refuses an empty item value, so "no filter" travels as this token. */
const ALL = '__all__';

/** Binds a filter that is '' when off to a select that cannot hold ''. */
const filterModel = (source: Ref<string>) =>
    computed<string>({
        get: () => {
            if (source.value === '') {
                return ALL;
            }

            return source.value;
        },
        set: (value) => {
            if (value === ALL) {
                source.value = '';

                return;
            }

            source.value = value;
        },
    });

const brandModel = filterModel(brand);
const monthModel = filterModel(month);
const statusModel = filterModel(status);
const draggingId = ref<string | null>(null);
const lightboxId = ref<string | null>(null);

const loaded = computed(() => props.images.data);
const groups = computed(() => groupImages(loaded.value));
const isEmpty = computed(() => props.counts.total === 0);
const hasNoResults = computed(() => !isEmpty.value && !filled(loaded.value));
const hasWaiting = computed(() => props.counts.waiting > 0);
const canRematch = computed(() => hasWaiting.value && !matching.value);
const hasSelection = computed(() => filled(selected.value));
const hasFilters = computed(
    () =>
        filled(query.value) ||
        filled(brand.value) ||
        filled(month.value) ||
        filled(status.value),
);

const draggedImage = computed(
    () => loaded.value.find((image) => image.id === draggingId.value) ?? null,
);

/** Another image can be dropped on one that sits in a post other than its own, unless that post is published. */
const isDroppable = (image: LibraryImage): boolean => {
    const dragged = draggedImage.value;

    if (dragged === null || image.item === null || image.locked) {
        return false;
    }

    return image.item.id !== dragged.item?.id;
};

/** Images of a published post stay as they went out, so they cannot be picked. */
const selectableIds = (group: LibraryGroup): string[] =>
    group.images.filter((image) => !image.locked).map((image) => image.id);

const isSelected = (id: string): boolean => selected.value.includes(id);

const hasSelectable = (group: LibraryGroup): boolean =>
    filled(selectableIds(group));

const isGroupSelected = (group: LibraryGroup): boolean => {
    const ids = selectableIds(group);

    if (!filled(ids)) {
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

/** The select shows the picked option's label, or the filter's own name while it is off. */
const brandLabel = ($t: Translate): string => {
    if (brand.value === '') {
        return $t('content_plans.library.filter_brand');
    }

    if (brand.value === BRAND_NONE) {
        return $t('content_plans.library.unsorted');
    }

    return props.brands.find((b) => b.id === brand.value)?.name ?? '';
};

const monthFilterLabel = ($t: Translate): string => {
    if (month.value === '') {
        return $t('content_plans.library.filter_month');
    }

    return monthLabel(month.value);
};

const statusFilterLabel = ($t: Translate): string => {
    if (status.value === STATUS_ATTACHED) {
        return $t('content_plans.library.filter_attached');
    }

    if (status.value === STATUS_WAITING) {
        return $t('content_plans.library.waiting');
    }

    return $t('content_plans.library.filter_status');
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
    () => props.images.data,
    (images) => {
        const available = images
            .filter((image) => !image.locked)
            .map((image) => image.id);
        selected.value = selected.value.filter((id) => available.includes(id));
    },
);

/** The search and filters go to the server as the query string, which also resets the paging. */
const applyFilters = (): void => {
    const params: Record<string, string> = {};

    if (filled(query.value)) {
        params.q = query.value;
    }

    if (filled(brand.value)) {
        params.brand = brand.value;
    }

    if (filled(month.value)) {
        params.month = month.value;
    }

    if (filled(status.value)) {
        params.status = status.value;
    }

    router.get(library().url, params, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        only: ['images', 'filters'],
        reset: ['images'],
    });
};

const searchLater = debounce(applyFilters, 300);

watch(query, () => searchLater());
watch([brand, month, status], () => applyFilters());

const clearFilters = (): void => {
    searchLater.cancel();
    query.value = '';
    brand.value = '';
    month.value = '';
    status.value = '';
};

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

/** Attaches the given images to a post, or detaches them when no post is given. */
const moveImages = (
    ids: string[],
    itemId: string | null,
    onDone: () => void,
): void => {
    router.patch(
        moveMany().url,
        { ids, item_id: itemId },
        {
            preserveScroll: true,
            only: REFRESH,
            onStart: () => {
                moving.value = true;
            },
            onSuccess: onDone,
            onFinish: () => {
                moving.value = false;
            },
        },
    );
};

const openAttach = (): void => {
    attachOpen.value = true;
};

const closeAttach = (): void => {
    attachOpen.value = false;
};

const attachSelected = (itemId: string): void => {
    moveImages(selected.value, itemId, () => {
        closeAttach();
        clearSelection();
    });
};

const detachSelected = async (): Promise<void> => {
    const confirmed = await confirmDialog(
        trans('content_plans.library.confirm_detach_selected', {
            count: String(selected.value.length),
        }),
        'continue',
    );

    if (!confirmed) {
        return;
    }

    moveImages(selected.value, null, clearSelection);
};

const startDrag = (id: string): void => {
    draggingId.value = id;
};

const endDrag = (): void => {
    draggingId.value = null;
};

/** Dropping an image on a card moves it to the post of that card. */
const dropOn = (target: LibraryImage): void => {
    const dragged = draggedImage.value;
    draggingId.value = null;

    if (dragged === null || target.item === null) {
        return;
    }

    moveImages([dragged.id], target.item.id, () => undefined);
};

const openLightbox = (id: string): void => {
    lightboxId.value = id;
};

const closeLightbox = (): void => {
    lightboxId.value = null;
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
                    <Button
                        as-child
                        variant="outline"
                        size="sm"
                        data-testid="library-back"
                    >
                        <Link :href="plans().url">
                            {{ $t('content_plans.nav') }}
                        </Link>
                    </Button>
                </div>
            </header>

            <LibraryUpload
                :max-mb="maxMb"
                :max-per-post="maxPerPost"
                :existing-names="names"
                @uploaded="refresh"
            />

            <div
                v-if="hasSelection"
                class="sticky top-2 z-10 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-primary/30 bg-card/95 px-4 py-2 shadow-sm backdrop-blur"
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
                        variant="outline"
                        size="sm"
                        data-testid="library-selection-attach"
                        @click="openAttach"
                    >
                        <IconLink class="size-4" />
                        {{ $t('content_plans.library.attach_selected') }}
                    </Button>
                    <Button
                        variant="outline"
                        size="sm"
                        :loading="moving"
                        data-testid="library-selection-detach"
                        @click="detachSelected"
                    >
                        <IconLinkOff class="size-4" />
                        {{ $t('content_plans.library.detach_selected') }}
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

            <div
                v-if="!isEmpty"
                class="flex flex-wrap items-center gap-2"
                data-testid="library-filters"
            >
                <SettingsSearch
                    v-model="query"
                    :placeholder="$t('content_plans.library.search')"
                    class="w-full sm:w-72"
                />
                <Select v-model="brandModel">
                    <SelectTrigger
                        class="min-w-0"
                        :aria-label="$t('content_plans.library.filter_brand')"
                        data-testid="library-filter-brand"
                    >
                        <SelectValue>{{ brandLabel($t) }}</SelectValue>
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem :value="ALL">
                            {{ $t('content_plans.library.filter_brand') }}
                        </SelectItem>
                        <SelectItem :value="BRAND_NONE">
                            {{ $t('content_plans.library.unsorted') }}
                        </SelectItem>
                        <SelectItem
                            v-for="option in brands"
                            :key="option.id"
                            :value="option.id"
                        >
                            {{ option.name }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <Select v-model="monthModel">
                    <SelectTrigger
                        class="min-w-0"
                        :aria-label="$t('content_plans.library.filter_month')"
                        data-testid="library-filter-month"
                    >
                        <SelectValue>{{ monthFilterLabel($t) }}</SelectValue>
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem :value="ALL">
                            {{ $t('content_plans.library.filter_month') }}
                        </SelectItem>
                        <SelectItem
                            v-for="value in months"
                            :key="value"
                            :value="value"
                        >
                            {{ monthLabel(value) }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <Select v-model="statusModel">
                    <SelectTrigger
                        class="min-w-0"
                        :aria-label="$t('content_plans.library.filter_status')"
                        data-testid="library-filter-status"
                    >
                        <SelectValue>{{ statusFilterLabel($t) }}</SelectValue>
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem :value="ALL">
                            {{ $t('content_plans.library.filter_status') }}
                        </SelectItem>
                        <SelectItem :value="STATUS_ATTACHED">
                            {{ $t('content_plans.library.filter_attached') }}
                        </SelectItem>
                        <SelectItem :value="STATUS_WAITING">
                            {{ $t('content_plans.library.waiting') }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <Button
                    v-if="hasFilters"
                    variant="link"
                    size="sm"
                    data-testid="library-filters-clear"
                    @click="clearFilters"
                >
                    {{ $t('content_plans.library.clear_filters') }}
                </Button>
            </div>

            <EmptyState
                v-if="hasNoResults"
                :title="$t('content_plans.library.no_results_title')"
                :description="
                    $t('content_plans.library.no_results_description')
                "
                data-testid="library-no-results"
            >
                <template #illustration>
                    <ContentPlansEmptyIllustration />
                </template>
                <template v-if="hasFilters" #action>
                    <Button
                        variant="outline"
                        size="sm"
                        data-testid="library-no-results-clear"
                        @click="clearFilters"
                    >
                        {{ $t('content_plans.library.clear_filters') }}
                    </Button>
                </template>
            </EmptyState>

            <InfiniteScroll
                v-if="!hasNoResults"
                data="images"
                items-element="#library-groups"
                preserve-url
            >
                <div id="library-groups" class="flex flex-col gap-6">
                    <section
                        v-for="group in groups"
                        :key="group.key"
                        class="flex flex-col gap-3"
                        :data-testid="`library-group-${group.key}`"
                    >
                        <div
                            class="flex flex-wrap items-center justify-between gap-2"
                        >
                            <h2 class="text-sm font-semibold">
                                {{ groupTitle(group, $t) }}
                                <span class="font-normal text-muted-foreground"
                                    >({{ group.images.length }})</span
                                >
                            </h2>
                            <Button
                                v-if="hasSelectable(group)"
                                variant="link"
                                size="sm"
                                :data-testid="`library-group-toggle-${group.key}`"
                                @click="toggleGroup(group)"
                            >
                                {{ groupToggleLabel(group, $t) }}
                            </Button>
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
                                :droppable="isDroppable(image)"
                                @toggle="toggleImage"
                                @open="openLightbox"
                                @drag-start="startDrag"
                                @drag-end="endDrag"
                                @drop="dropOn"
                            />
                        </ul>
                    </section>
                </div>
                <template #next="{ loading }">
                    <TableLoadMore v-if="loading" />
                </template>
            </InfiniteScroll>

            <LibraryAttachDialog
                :open="attachOpen"
                :count="selected.length"
                :posts="posts"
                :loading="moving"
                @cancel="closeAttach"
                @confirm="attachSelected"
            />

            <LibraryLightbox
                v-if="lightboxId"
                :images="loaded"
                :image-id="lightboxId"
                @close="closeLightbox"
                @show="openLightbox"
            />
        </div>
    </AppLayout>
</template>
