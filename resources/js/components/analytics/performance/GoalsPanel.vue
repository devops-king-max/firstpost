<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { IconPencil, IconTarget } from '@tabler/icons-vue';
import { computed, ref } from 'vue';

import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { BRAND } from '@/lib/brandColors';
import { formatFullNumber } from '@/lib/utils';
import { targets as targetsRoute } from '@/routes/app/insights/performance';
import type {
    GoalKey,
    GoalStatus,
    PerformanceGoals,
} from '@/types/performance';

const props = defineProps<{ goals: PerformanceGoals; days: number }>();

const KEYS: GoalKey[] = ['posts', 'views', 'engagements', 'follows'];

const hasGoals = computed(() =>
    KEYS.some((key) => props.goals.metrics[key].target !== null),
);

const statusStyle = (status: GoalStatus): { label: string; color: string } => {
    switch (status) {
        case 'achieved':
            return { label: 'achieved', color: BRAND.emerald };
        case 'on_track':
            return { label: 'on_track', color: BRAND.tealDark };
        case 'behind':
            return { label: 'behind', color: BRAND.pink };
        default:
            return { label: 'none', color: BRAND.tealDark };
    }
};

const open = ref(false);
const form = useForm<Record<GoalKey, number | string>>({
    posts: props.goals.targets.posts ?? '',
    views: props.goals.targets.views ?? '',
    engagements: props.goals.targets.engagements ?? '',
    follows: props.goals.targets.follows ?? '',
});

const save = (): void => {
    form.put(targetsRoute.url(), {
        preserveScroll: true,
        onSuccess: () => {
            open.value = false;
        },
    });
};

const barColor = (pct: number | null): string => {
    if (pct === null) {
        return BRAND.tealSoft;
    }

    if (pct >= 90) {
        return `linear-gradient(90deg, ${BRAND.emerald}, ${BRAND.banana})`;
    }

    if (pct >= 60) {
        return `linear-gradient(90deg, ${BRAND.tealDark}, ${BRAND.turquoise})`;
    }

    return `linear-gradient(90deg, ${BRAND.pink}, ${BRAND.pinkSoft})`;
};
</script>

<template>
    <div class="flex flex-col gap-4" data-testid="performance-goals">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div v-if="hasGoals" class="flex items-center gap-3">
                <span
                    class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold text-white"
                    :style="{ background: statusStyle(goals.status).color }"
                    data-testid="goals-status"
                >
                    {{ $t(`performance.goals.status.${goals.status}`) }}
                </span>
                <span class="text-sm text-muted-foreground">
                    {{
                        $t('performance.goals.score', {
                            score: String(goals.score ?? 0),
                        })
                    }}
                </span>
            </div>
            <p v-else class="text-sm text-muted-foreground">
                {{ $t('performance.goals.empty') }}
            </p>
            <Button
                variant="outline"
                size="sm"
                data-testid="goals-edit"
                @click="open = true"
            >
                <component
                    :is="hasGoals ? IconPencil : IconTarget"
                    class="size-4"
                />
                {{
                    hasGoals
                        ? $t('performance.goals.edit')
                        : $t('performance.goals.set')
                }}
            </Button>
        </div>

        <div v-if="hasGoals" class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div
                v-for="key in KEYS"
                :key="key"
                class="rounded-lg border border-border-strong p-4"
                :data-testid="`goal-${key}`"
            >
                <div class="flex items-baseline justify-between">
                    <span class="text-sm font-medium">
                        {{ $t(`performance.goals.metrics.${key}`) }}
                    </span>
                    <span
                        v-if="goals.metrics[key].pct !== null"
                        class="text-lg font-bold"
                        :style="{
                            color:
                                goals.metrics[key].pct >= 90
                                    ? BRAND.emerald
                                    : goals.metrics[key].pct >= 60
                                      ? BRAND.tealDark
                                      : BRAND.pink,
                        }"
                    >
                        {{ goals.metrics[key].pct }}%
                    </span>
                </div>
                <div
                    class="my-3 h-2.5 overflow-hidden rounded-full"
                    :style="{ background: BRAND.tealSoft }"
                    role="progressbar"
                    :aria-valuenow="Math.min(goals.metrics[key].pct ?? 0, 100)"
                    aria-valuemin="0"
                    aria-valuemax="100"
                >
                    <div
                        class="h-full rounded-full transition-all"
                        :style="{
                            width: `${Math.min(goals.metrics[key].pct ?? 0, 100)}%`,
                            background: barColor(goals.metrics[key].pct),
                        }"
                    />
                </div>
                <p class="text-xs text-muted-foreground">
                    <template v-if="goals.metrics[key].target !== null">
                        {{
                            $t('performance.goals.of_target', {
                                value: formatFullNumber(
                                    goals.metrics[key].value,
                                ),
                                target: formatFullNumber(
                                    goals.metrics[key].target,
                                ),
                            })
                        }}
                    </template>
                    <template v-else>
                        {{ formatFullNumber(goals.metrics[key].value) }} ·
                        {{ $t('performance.goals.no_target') }}
                    </template>
                </p>
            </div>
        </div>

        <Dialog v-model:open="open">
            <DialogContent class="sm:max-w-md" data-testid="goals-dialog">
                <DialogHeader>
                    <DialogTitle>{{
                        $t('performance.goals.dialog_title')
                    }}</DialogTitle>
                    <DialogDescription>
                        {{
                            $t('performance.goals.dialog_hint', {
                                days: String(goals.base_days),
                            })
                        }}
                    </DialogDescription>
                </DialogHeader>
                <form class="flex flex-col gap-4" @submit.prevent="save">
                    <div
                        v-for="key in KEYS"
                        :key="key"
                        class="flex flex-col gap-1.5"
                    >
                        <Label :for="`goal-input-${key}`">
                            {{ $t(`performance.goals.metrics.${key}`) }}
                        </Label>
                        <Input
                            :id="`goal-input-${key}`"
                            v-model="form[key]"
                            type="number"
                            min="1"
                            inputmode="numeric"
                            :placeholder="$t('performance.goals.placeholder')"
                            :data-testid="`goal-input-${key}`"
                        />
                        <p
                            v-if="form.errors[key]"
                            class="text-xs text-destructive"
                        >
                            {{ form.errors[key] }}
                        </p>
                    </div>
                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            @click="open = false"
                        >
                            {{ $t('performance.goals.cancel') }}
                        </Button>
                        <Button
                            type="submit"
                            :disabled="form.processing"
                            data-testid="goals-save"
                        >
                            {{ $t('performance.goals.save') }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
