<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { IconPhotoQuestion, IconTrash } from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';

import type { PlanImage, PlanItem } from '@/types/content-plan';

defineProps<{ images: PlanImage[]; items: PlanItem[] }>();

const attach = (image: PlanImage, event: Event): void => {
    const itemId = (event.target as HTMLSelectElement).value;

    if (itemId) {
        router.patch(
            `/content-plan-images/${image.id}`,
            { item_id: itemId },
            { preserveScroll: true, only: ['plan', 'flash'] },
        );
    }
};

const remove = (image: PlanImage): void => {
    if (window.confirm(trans('content_plans.images.confirm_remove'))) {
        router.delete(`/content-plan-images/${image.id}`, {
            preserveScroll: true,
            only: ['plan'],
        });
    }
};
</script>

<template>
    <section
        class="flex flex-col gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-100"
        data-testid="plan-loose-images"
    >
        <div class="flex items-start gap-2">
            <IconPhotoQuestion class="mt-0.5 size-4 shrink-0" />
            <div>
                <p class="font-medium">
                    {{
                        $t('content_plans.images.loose_title', {
                            count: String(images.length),
                        })
                    }}
                </p>
                <p class="text-xs opacity-80">
                    {{ $t('content_plans.images.loose_intro') }}
                </p>
            </div>
        </div>
        <div class="flex flex-wrap gap-3">
            <div
                v-for="image in images"
                :key="image.id"
                class="flex w-40 flex-col gap-1.5 rounded-lg border border-amber-200 bg-card p-1.5 text-foreground dark:border-amber-500/30"
                :data-testid="`plan-loose-image-${image.id}`"
            >
                <img
                    :src="image.url"
                    :alt="image.name"
                    class="aspect-square w-full rounded object-cover"
                    loading="lazy"
                />
                <span
                    class="truncate text-xs text-muted-foreground"
                    :title="image.path ?? image.name"
                    >{{ image.path ?? image.name }}</span
                >
                <div class="flex items-center gap-1">
                    <select
                        class="h-7 min-w-0 flex-1 rounded border bg-background px-1 text-xs"
                        :aria-label="$t('content_plans.images.attach_to')"
                        data-testid="plan-loose-attach"
                        @change="attach(image, $event)"
                    >
                        <option value="">
                            {{ $t('content_plans.images.attach_to') }}
                        </option>
                        <option
                            v-for="item in items.filter((i) => i.can_attach)"
                            :key="item.id"
                            :value="item.id"
                        >
                            {{ item.code }} · {{ item.hook ?? '' }}
                        </option>
                    </select>
                    <button
                        type="button"
                        class="rounded p-1 text-muted-foreground hover:bg-red-50 hover:text-red-600"
                        :aria-label="$t('content_plans.images.remove')"
                        @click="remove(image)"
                    >
                        <IconTrash class="size-4" />
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>
