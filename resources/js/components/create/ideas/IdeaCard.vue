<script setup lang="ts">
import { IconMailForward, IconPlayerPlayFilled } from '@tabler/icons-vue';
import { computed, inject, ref } from 'vue';

import IdeaCardMenu from '@/components/create/ideas/IdeaCardMenu.vue';
import LabelBadge from '@/components/labels/LabelBadge.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { isImage, isVideo } from '@/lib/mediaType';
import {
    ideaApprovalKey,
    ideaCardActionsKey,
    type IdeaCard,
    type IdeaLabel,
    type IdeaStage,
    type IdeasView,
} from '@/types/idea';

const props = defineProps<{
    card: IdeaCard;
    view: IdeasView;
    stages: IdeaStage[];
    labels: Map<string, IdeaLabel>;
    selected: boolean;
    selecting: boolean;
    preview?: boolean;
}>();

const actions = inject(ideaCardActionsKey)!;

const approval = inject(ideaApprovalKey, null);

const menuOpen = ref(false);

const APPROVAL_BADGE: Record<string, string> = {
    pending: 'bg-amber-500/15 text-amber-700 dark:text-amber-300',
    approved: 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300',
    rejected: 'bg-red-500/15 text-red-700 dark:text-red-300',
};

const canSendForApproval = computed(
    () =>
        !props.preview &&
        !props.selecting &&
        approval !== null &&
        approval.in_progress_stage_id !== null &&
        props.card.idea_stage_id === approval.in_progress_stage_id &&
        props.card.approval_status !== 'pending' &&
        props.card.approval_status !== 'approved',
);

const cardLabels = computed(() =>
    props.card.label_ids
        .map((id) => props.labels.get(id))
        .filter((label): label is IdeaLabel => label !== undefined),
);

const onClick = (): void => {
    if (props.preview) {
        return;
    }

    if (props.selecting) {
        actions.toggle(props.card);

        return;
    }

    actions.open(props.card);
};
</script>

<template>
    <article
        class="group/card relative flex w-full cursor-pointer flex-col gap-2 overflow-hidden border bg-card p-4 text-start transition-[border-color,opacity] duration-150 dark:bg-accent"
        :class="[
            view === 'gallery' ? 'rounded-md' : 'rounded-lg',
            selected ? 'border-primary-strong' : 'border-border',
        ]"
        :data-testid="
            preview ? 'idea-card-placeholder-preview' : `idea-card-${card.id}`
        "
        :data-idea-id="preview ? undefined : card.id"
        :role="preview ? undefined : 'button'"
        :aria-pressed="selecting && !preview ? selected : undefined"
        :tabindex="preview ? undefined : 0"
        @click="onClick"
        @keydown.enter.self="onClick"
        @keydown.space.self.prevent="onClick"
    >
        <div
            v-if="card.cover && (isImage(card.cover) || isVideo(card.cover))"
            class="relative -mx-4 -mt-4 overflow-hidden bg-muted"
            :class="view === 'board' ? 'h-[95px]' : ''"
        >
            <img
                v-if="isImage(card.cover)"
                :src="card.cover.url"
                :alt="card.cover.meta?.alt_text ?? ''"
                class="w-full object-cover"
                :class="view === 'board' ? 'h-full' : 'h-auto'"
                loading="lazy"
                draggable="false"
            />
            <template v-else>
                <video
                    :src="card.cover.url"
                    class="w-full object-cover"
                    :class="view === 'board' ? 'h-full' : 'h-auto'"
                    muted
                    playsinline
                    preload="metadata"
                />
                <IconPlayerPlayFilled
                    aria-hidden="true"
                    class="absolute top-1/2 left-1/2 size-7 -translate-x-1/2 -translate-y-1/2 rounded-full bg-black/60 p-1.5 text-white"
                />
            </template>
        </div>

        <h3
            v-if="card.title"
            class="line-clamp-2 pe-6 text-sm leading-5 font-emphasis break-words text-foreground"
            :class="{ 'ps-6': selecting && !card.cover }"
        >
            {{ card.title }}
        </h3>
        <p
            v-if="card.excerpt"
            class="line-clamp-3 text-sm leading-5 break-words whitespace-pre-line text-muted-foreground"
            :class="{
                'pe-6': !card.title,
                'ps-6': !card.title && selecting && !card.cover,
            }"
        >
            {{ card.excerpt }}
        </p>

        <div v-if="cardLabels.length" class="flex flex-wrap gap-1">
            <LabelBadge
                v-for="label in cardLabels"
                :key="label.id"
                :label="label"
                :data-testid="`idea-card-label-${card.id}-${label.id}`"
            />
        </div>

        <span
            v-if="card.approval_status"
            class="self-start rounded-full px-2 py-0.5 text-xs font-emphasis"
            :class="APPROVAL_BADGE[card.approval_status]"
            :data-testid="`idea-card-approval-${card.id}`"
        >
            {{ $t(`create.ideas.approval.status.${card.approval_status}`) }}
        </span>

        <span
            v-if="card.approval_edited && card.approval_status"
            class="self-start text-xs text-muted-foreground"
            :data-testid="`idea-card-approval-edited-${card.id}`"
        >
            ✎ {{ $t('create.ideas.approval.edited') }}
        </span>

        <div
            v-if="card.approval_feedback && card.approval_status"
            class="rounded-md border border-amber-500/30 bg-amber-500/10 px-2.5 py-2 text-xs leading-5"
            :data-testid="`idea-card-approval-feedback-${card.id}`"
        >
            <p class="font-emphasis text-foreground">
                {{ $t('create.ideas.approval.feedback_label') }}
            </p>
            <p
                class="line-clamp-4 break-words whitespace-pre-line text-muted-foreground"
            >
                {{ card.approval_feedback }}
            </p>
        </div>

        <ul
            v-if="card.posts?.length"
            class="flex flex-col gap-1"
            :data-testid="`idea-card-posts-${card.id}`"
        >
            <li
                v-for="post in card.posts"
                :key="post.id"
                class="flex items-center justify-between gap-2 rounded-md bg-muted px-2 py-1 text-xs"
            >
                <span class="truncate font-emphasis">{{ post.channel }}</span>
                <span class="shrink-0 text-muted-foreground">
                    {{ $t(`posts.status.${post.status}`) }}
                    <template v-if="post.scheduled_at">
                        · {{ new Date(post.scheduled_at).toLocaleString() }}
                    </template>
                </span>
            </li>
        </ul>

        <Button
            v-if="canSendForApproval"
            type="button"
            variant="outline"
            size="sm"
            class="self-start"
            :data-testid="`idea-card-send-approval-${card.id}`"
            @click.stop="actions.requestApproval(card)"
        >
            <IconMailForward class="size-4" />
            {{
                card.approval_status === 'rejected'
                    ? $t('create.ideas.approval.resend')
                    : $t('create.ideas.approval.send')
            }}
        </Button>

        <div
            v-if="selecting && !preview"
            class="absolute top-2 left-2 flex rounded-sm bg-card"
            @click.stop
        >
            <Checkbox
                :model-value="selected"
                :aria-label="card.title || $t('create.ideas.untitled')"
                :data-testid="`idea-card-checkbox-${card.id}`"
                @update:model-value="actions.toggle(card)"
            />
        </div>

        <div
            v-if="!preview"
            class="absolute top-2 right-2 opacity-0 transition-opacity duration-150 group-hover/card:opacity-100 focus-within:opacity-100"
            :class="{ 'opacity-100': menuOpen }"
            @click.stop
        >
            <IdeaCardMenu
                v-model:open="menuOpen"
                :card="card"
                :stages="stages"
                @select="actions.select(card)"
                @move="(stageId) => actions.move(card, stageId)"
                @duplicate="actions.duplicate(card)"
                @delete="actions.remove(card)"
                @request-approval="actions.requestApproval(card)"
            />
        </div>
    </article>
</template>
