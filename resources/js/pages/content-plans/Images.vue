<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { IconPhoto, IconRefresh } from '@tabler/icons-vue';
import { computed, ref } from 'vue';

import ContentPlansEmptyIllustration from '@/components/content-plans/ContentPlansEmptyIllustration.vue';
import LibraryImageCard from '@/components/content-plans/LibraryImageCard.vue';
import {
    groupTitle,
    type LibraryCounts,
    type LibraryGroup,
    type LibraryPost,
} from '@/components/content-plans/libraryImages';
import LibraryUpload from '@/components/content-plans/LibraryUpload.vue';
import EmptyState from '@/components/EmptyState.vue';
import HeaderTitle from '@/components/HeaderTitle.vue';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import { index as plans } from '@/routes/app/content-plans';
import { rematch } from '@/routes/app/content-plans/images';

const props = defineProps<{
    groups: LibraryGroup[];
    posts: LibraryPost[];
    counts: LibraryCounts;
    maxMb: number;
}>();

const REFRESH = ['groups', 'posts', 'counts', 'flash'];

const matching = ref(false);

const isEmpty = computed(() => props.counts.total === 0);
const hasWaiting = computed(() => props.counts.waiting > 0);
const canRematch = computed(() => hasWaiting.value && !matching.value);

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

            <LibraryUpload :max-mb="maxMb" @uploaded="refresh" />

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

            <section
                v-for="group in groups"
                :key="group.key"
                class="flex flex-col gap-3"
                :data-testid="`library-group-${group.key}`"
            >
                <h2 class="text-sm font-semibold">
                    {{ groupTitle(group, $t) }}
                    <span class="font-normal text-muted-foreground"
                        >({{ group.images.length }})</span
                    >
                </h2>
                <ul
                    class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5"
                >
                    <LibraryImageCard
                        v-for="image in group.images"
                        :key="image.id"
                        :image="image"
                        :posts="posts"
                    />
                </ul>
            </section>
        </div>
    </AppLayout>
</template>
