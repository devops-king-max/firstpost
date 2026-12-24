<script setup lang="ts">
import { computed } from 'vue';

import { Button } from '@/components/ui/button';
import { blank, filled } from '@/lib/helpers';
import type {
    ScheduleScore,
    ScheduleScoreState,
    ScheduleTime,
} from '@/types/posting-times';

const DAY_KEYS = [
    'sunday',
    'monday',
    'tuesday',
    'wednesday',
    'thursday',
    'friday',
    'saturday',
] as const;

const TEXT_COLORS: Record<ScheduleScoreState, string> = {
    above: 'text-success-text',
    below: 'text-destructive',
    average: 'text-muted-foreground',
    not_enough_data: 'text-muted-foreground',
    no_channel: 'text-muted-foreground',
};

type Translate = (key: string, replacements?: Record<string, string>) => string;

const props = defineProps<{
    score: ScheduleScore;
}>();

const emit = defineEmits<{
    apply: [suggestion: ScheduleTime];
}>();

const textColor = computed((): string => TEXT_COLORS[props.score.state]);

const hasSuggestion = computed((): boolean => {
    return filled(props.score.suggestion);
});

/** Empty for the states whose text carries no percentage. */
const percentText = computed((): string => {
    if (blank(props.score.difference_percent)) {
        return '';
    }

    return String(Math.abs(Number(props.score.difference_percent)));
});

const scoreText = (translate: Translate): string => {
    return translate(`posting_times.${props.score.state}`, {
        percent: percentText.value,
        count: String(props.score.posts),
    });
};

const suggestionText = (translate: Translate): string => {
    const suggestion = props.score.suggestion;

    if (!filled(suggestion)) {
        return '';
    }

    return translate('posting_times.suggestion', {
        day: translate(`posting_times.days.${DAY_KEYS[suggestion.day]}`),
        time: suggestion.time,
    });
};

const applySuggestion = (): void => {
    const suggestion = props.score.suggestion;

    if (filled(suggestion)) {
        emit('apply', suggestion);
    }
};
</script>

<template>
    <div
        class="flex flex-wrap items-center gap-x-3 gap-y-1"
        data-testid="schedule-score"
    >
        <span :class="textColor">{{ scoreText($t) }}</span>
        <template v-if="hasSuggestion">
            <span class="text-muted-foreground">{{ suggestionText($t) }}</span>
            <Button
                type="button"
                variant="outline"
                size="sm"
                data-testid="schedule-score-apply"
                @click="applySuggestion"
                >{{ $t('posting_times.use') }}</Button
            >
        </template>
    </div>
</template>
