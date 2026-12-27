<script setup lang="ts">
import { Head, InfiniteScroll } from '@inertiajs/vue3';
import { IconPhotoSpark } from '@tabler/icons-vue';
import { computed, ref } from 'vue';

import ConfirmDeleteModal from '@/components/ConfirmDeleteModal.vue';
import EmptyState from '@/components/EmptyState.vue';
import HeaderTitle from '@/components/HeaderTitle.vue';
import AiImageCard from '@/components/images/AiImageCard.vue';
import ImagePromptForm from '@/components/images/ImagePromptForm.vue';
import ReviseImageDialog from '@/components/images/ReviseImageDialog.vue';
import { TableLoadMore } from '@/components/ui/table';
import { useAiImages } from '@/composables/images/useAiImages';
import AppLayout from '@/layouts/AppLayout.vue';
import { filled } from '@/lib/helpers';
import { destroy } from '@/routes/app/images';
import type { AiImage, AiImageSize, ScrollAiImages } from '@/types/ai-image';

const props = defineProps<{
    images: ScrollAiImages;
    sizes: AiImageSize[];
}>();

const { images: shownImages } = useAiImages(() => props.images.data);

const hasImages = computed((): boolean => filled(shownImages.value));

const revisedImage = ref<AiImage | null>(null);
const isReviseOpen = ref(false);

const openRevise = (image: AiImage): void => {
    revisedImage.value = image;
    isReviseOpen.value = true;
};

const deleteModal = ref<InstanceType<typeof ConfirmDeleteModal> | null>(null);

const confirmDelete = (image: AiImage): void => {
    deleteModal.value?.open({
        url: destroy.url(image.id),
        visit: { reset: ['images'] },
    });
};
</script>

<template>
    <Head :title="$t('images.title')" />

    <AppLayout full-width>
        <template #header>
            <HeaderTitle :title="$t('images.title')" :icon="IconPhotoSpark" />
        </template>

        <div
            class="flex min-h-0 flex-1 flex-col gap-6 overflow-auto overscroll-contain px-4 pt-6 pb-12 md:px-8"
            data-testid="images-page"
        >
            <ImagePromptForm :sizes="sizes" />

            <InfiniteScroll v-if="hasImages" data="images">
                <div
                    class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4"
                    data-testid="images-grid"
                >
                    <AiImageCard
                        v-for="image in shownImages"
                        :key="image.id"
                        :image="image"
                        @revise="openRevise"
                        @delete="confirmDelete"
                    />
                </div>
                <template #next="{ loading }">
                    <TableLoadMore v-if="loading" />
                </template>
            </InfiniteScroll>

            <EmptyState
                v-else
                :icon="IconPhotoSpark"
                :title="$t('images.empty_title')"
                :description="$t('images.empty_description')"
            />
        </div>
    </AppLayout>

    <ReviseImageDialog v-model:open="isReviseOpen" :image="revisedImage" />

    <ConfirmDeleteModal
        ref="deleteModal"
        :title="$t('images.delete_title')"
        :description="$t('images.delete_description')"
        :action="$t('images.delete')"
        :cancel="$t('common.cancel')"
    />
</template>
