<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { IconLoader2, IconRefresh, IconTrash } from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { computed, ref, watch } from 'vue';

import { Button } from '@/components/ui/button';
import { confirmDialog } from '@/composables/useAppDialog';
import type { PlanItem, PlanProposal } from '@/types/content-plan';

const props = defineProps<{
    planId: string;
    proposals: PlanProposal[];
    /** The posts already in the plan, to show what a picked idea would replace. */
    items: PlanItem[];
}>();

type Slot = {
    time: string;
    cell: string;
    current: PlanItem[];
    proposals: PlanProposal[];
};

const slots = computed((): Slot[] => {
    const bySlot = new Map<string, Slot>();

    for (const proposal of props.proposals) {
        const time = proposal.publish_local ?? proposal.id;
        const slot = bySlot.get(time) ?? {
            time,
            cell: proposal.publish_cell,
            current: props.items.filter(
                (item) => item.publish_local === proposal.publish_local,
            ),
            proposals: [],
        };
        slot.proposals.push(proposal);
        bySlot.set(time, slot);
    }

    return [...bySlot.values()];
});

const picked = ref<string[]>([]);
const busyId = ref<string | null>(null);
const saving = ref(false);
const error = ref<string | null>(null);

watch(
    () => props.proposals.map((proposal) => proposal.id),
    (ids) => {
        picked.value = picked.value.filter((id) => ids.includes(id));
    },
);

const isPicked = (proposal: PlanProposal): boolean =>
    picked.value.includes(proposal.id);

/** Ticking an idea unticks the others of the same time: one time, one post. */
const toggle = (slot: Slot, proposal: PlanProposal): void => {
    const others = slot.proposals.map((each) => each.id);
    const rest = picked.value.filter((id) => !others.includes(id));

    if (isPicked(proposal)) {
        picked.value = rest;

        return;
    }

    picked.value = [...rest, proposal.id];
};

const pickOnePerTime = (): void => {
    picked.value = slots.value.map((slot) => slot.proposals[0].id);
};

const visit = {
    preserveScroll: true,
    preserveState: true,
    only: ['plan'],
    onError: (bag: Record<string, string>) => {
        error.value = Object.values(bag)[0] ?? null;
    },
    onFinish: () => {
        busyId.value = null;
        saving.value = false;
    },
};

const accept = (): void => {
    saving.value = true;
    error.value = null;
    router.post(
        `/content-plans/${props.planId}/drafts/accept`,
        { ids: picked.value },
        visit,
    );
};

const discardAll = async (): Promise<void> => {
    const question = trans('content_plans.ai.confirm_discard', {
        count: String(props.proposals.length),
    });

    if (await confirmDialog(question, 'discard')) {
        router.delete(`/content-plans/${props.planId}/drafts`, visit);
    }
};

const another = (proposal: PlanProposal): void => {
    busyId.value = proposal.id;
    error.value = null;
    router.post(`/content-plan-items/${proposal.id}/replace-idea`, {}, visit);
};

const remove = (proposal: PlanProposal): void => {
    busyId.value = proposal.id;
    error.value = null;
    router.delete(`/content-plan-items/${proposal.id}`, visit);
};
</script>

<template>
    <section
        class="flex flex-col gap-3 rounded-xl border border-violet-200 bg-violet-50/60 p-4 dark:border-violet-500/30 dark:bg-violet-500/10"
        data-testid="plan-proposals"
    >
        <header class="flex flex-col gap-1">
            <h2 class="font-semibold text-foreground">
                {{ $t('content_plans.proposals.title') }}
            </h2>
            <p class="text-sm text-muted-foreground">
                {{ $t('content_plans.proposals.help') }}
            </p>
        </header>

        <div
            v-for="slot in slots"
            :key="slot.time"
            class="flex flex-col gap-2 rounded-lg border bg-card p-3"
        >
            <p class="text-xs font-bold text-foreground">{{ slot.cell }}</p>
            <p
                v-for="current in slot.current"
                :key="current.id"
                class="text-xs text-amber-700 dark:text-amber-300"
            >
                {{
                    $t('content_plans.proposals.current', {
                        code: current.code,
                        hook: current.hook ?? '',
                    })
                }}
            </p>
            <div
                v-for="proposal in slot.proposals"
                :key="proposal.id"
                class="flex items-start gap-3 rounded-md border px-3 py-2"
            >
                <input
                    type="checkbox"
                    class="mt-1 size-4 shrink-0 accent-violet-600"
                    :checked="isPicked(proposal)"
                    :aria-label="proposal.hook ?? undefined"
                    :data-testid="`plan-proposal-pick-${proposal.id}`"
                    @change="toggle(slot, proposal)"
                />
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-foreground">
                        {{ proposal.hook }}
                    </p>
                    <p class="text-xs text-muted-foreground">
                        {{ proposal.angle }}
                    </p>
                    <p class="line-clamp-2 text-xs text-muted-foreground">
                        {{ proposal.caption_points }}
                    </p>
                </div>
                <div class="flex shrink-0 flex-col gap-1">
                    <button
                        type="button"
                        class="flex items-center gap-1 rounded-md border px-1.5 py-1 text-xs hover:bg-muted disabled:opacity-50"
                        :disabled="busyId !== null"
                        :data-testid="`plan-proposal-another-${proposal.id}`"
                        @click="another(proposal)"
                    >
                        <IconLoader2
                            v-if="busyId === proposal.id"
                            class="size-3 animate-spin"
                        />
                        <IconRefresh v-else class="size-3" />
                        {{ $t('content_plans.idea.replace') }}
                    </button>
                    <button
                        type="button"
                        class="flex items-center gap-1 rounded-md border px-1.5 py-1 text-xs text-destructive hover:bg-destructive/10 disabled:opacity-50"
                        :disabled="busyId !== null"
                        :data-testid="`plan-proposal-delete-${proposal.id}`"
                        @click="remove(proposal)"
                    >
                        <IconTrash class="size-3" />
                        {{ $t('content_plans.idea.delete') }}
                    </button>
                </div>
            </div>
        </div>

        <p v-if="error" class="text-sm text-destructive">{{ error }}</p>

        <footer class="flex flex-wrap justify-end gap-2">
            <Button variant="outline" size="sm" @click="discardAll">
                {{ $t('content_plans.proposals.discard') }}
            </Button>
            <Button variant="outline" size="sm" @click="pickOnePerTime">
                {{ $t('content_plans.proposals.pick_all') }}
            </Button>
            <Button
                size="sm"
                :loading="saving"
                :disabled="picked.length === 0"
                data-testid="plan-proposals-accept"
                @click="accept"
            >
                {{
                    $t('content_plans.proposals.accept', {
                        count: String(picked.length),
                    })
                }}
            </Button>
        </footer>
    </section>
</template>
