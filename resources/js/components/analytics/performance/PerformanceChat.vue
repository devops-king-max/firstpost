<script setup lang="ts">
import { useHttp } from '@inertiajs/vue3';
import {
    IconFileSpreadsheet,
    IconFileTypePdf,
    IconRefresh,
    IconSend,
    IconX,
} from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { computed, nextTick, ref } from 'vue';

import ChatChart from '@/components/analytics/performance/ChatChart.vue';
import { Button } from '@/components/ui/button';
import { BRAND_GRADIENT } from '@/lib/brandColors';
import { blank, filled } from '@/lib/helpers';
import { extractErrorMessage } from '@/lib/httpError';
import {
    chat as chatRoute,
    report as reportRoute,
} from '@/routes/app/insights/performance';
import type {
    PerformanceChatChart,
    PerformanceChatReply,
} from '@/types/performance';

const props = defineProps<{ channel: string | null; days: number }>();

type Message = { role: 'user' | 'assistant'; content: string };
type Turn = Message & {
    charts: PerformanceChatChart[];
    reportUrl: string | null;
    reviewUrl: string | null;
    followUps: string[];
    /** The period the answer read, kept by its follow-up questions. */
    days: number;
};

const open = ref(false);

const toggleChat = (): void => {
    open.value = !open.value;
};

/** The open chat sits above the "connect an AI" card, which shares this corner and would hide the input. */
const layer = computed((): string => {
    if (open.value) {
        return 'z-41';
    }

    return 'z-40';
});

const turns = ref<Turn[]>([]);
const draft = ref('');
const error = ref<string | null>(null);
const list = ref<HTMLElement | null>(null);

const http = useHttp<
    {
        message: string;
        history: Message[];
        channel: string | null;
        days: number;
    },
    PerformanceChatReply
>({ message: '', history: [], channel: null, days: 28 });

/** `days` pins the period a suggestion reads; without it the chat reads the period on screen. */
const LAST_WEEK_DAYS = 7;

const suggestions: { key: string; days: number | null }[] = [
    { key: 'performance.chat.suggestions.summary', days: null },
    { key: 'performance.chat.suggestions.last_week', days: LAST_WEEK_DAYS },
    { key: 'performance.chat.suggestions.next_week', days: null },
];

const scroll = async (): Promise<void> => {
    await nextTick();
    list.value?.scrollTo({ top: list.value.scrollHeight, behavior: 'smooth' });
};

/** An answer with charts is taller than the panel, so it opens at its text, not at its end. */
const scrollToAnswer = async (): Promise<void> => {
    await nextTick();
    list.value
        ?.querySelector('[data-turn]:last-of-type')
        ?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

/** The report of the period on screen, whatever the chat talks about. */
const reportHref = computed((): string => {
    if (props.channel === null) {
        return reportRoute.url({ query: { days: props.days } });
    }

    return reportRoute.url({
        query: { channel: props.channel, days: props.days },
    });
});

/** Only the latest answer offers follow-up questions, so the thread does not fill up with them. */
const followUpTurn = computed((): Turn | null => {
    const last = turns.value.at(-1);

    if (http.processing) {
        return null;
    }

    if (last === undefined || blank(last.followUps)) {
        return null;
    }

    return last;
});

/** Counts restarts, so an answer to the conversation that was thrown away never lands in the new one. */
let conversation = 0;

const restart = (): void => {
    conversation += 1;
    http.cancel();
    turns.value = [];
    draft.value = '';
    error.value = null;
};

const send = async (
    text: string,
    days: number | null = null,
): Promise<void> => {
    const message = text.trim();

    if (message === '' || http.processing) {
        return;
    }

    error.value = null;
    http.message = message;
    http.history = turns.value
        .slice(-10)
        .map(({ role, content }) => ({ role, content }));
    http.channel = props.channel;
    http.days = props.days;
    if (days !== null) {
        http.days = days;
    }
    turns.value.push({
        role: 'user',
        content: message,
        charts: [],
        reportUrl: null,
        reviewUrl: null,
        followUps: [],
        days: http.days,
    });
    draft.value = '';
    void scroll();

    const askedIn = conversation;
    const askedDays = http.days;

    try {
        const answer = await http.post(chatRoute.url());

        if (askedIn !== conversation) {
            return;
        }

        turns.value.push({
            role: 'assistant',
            content: answer.reply,
            charts: answer.charts,
            reportUrl: answer.report_url,
            reviewUrl: answer.review_url,
            followUps: answer.follow_ups,
            days: askedDays,
        });
        void scrollToAnswer();
    } catch (exception) {
        if (askedIn !== conversation) {
            return;
        }

        error.value =
            extractErrorMessage(exception) ?? trans('performance.chat.error');
        void scroll();
    }
};
</script>

<template>
    <div
        class="fixed right-4 bottom-4 flex flex-col items-end gap-3"
        :class="layer"
    >
        <section
            v-if="open"
            class="flex h-[36rem] max-h-[80vh] w-[min(24rem,calc(100vw-2rem))] flex-col overflow-hidden rounded-xl border border-border-strong bg-card shadow-xl"
            data-testid="performance-chat"
        >
            <header
                class="flex items-center justify-between gap-2 px-4 py-3 text-white"
                :style="{ background: BRAND_GRADIENT }"
            >
                <div>
                    <p class="text-sm font-semibold">
                        {{ $t('performance.chat.title') }}
                    </p>
                    <p class="text-xs opacity-90">
                        {{ $t('performance.chat.subtitle') }}
                    </p>
                </div>
                <div class="flex items-center gap-1">
                    <button
                        v-if="filled(turns)"
                        type="button"
                        class="rounded p-1 hover:bg-white/20"
                        :aria-label="$t('performance.chat.restart')"
                        :title="$t('performance.chat.restart')"
                        data-testid="performance-chat-restart"
                        @click="restart"
                    >
                        <IconRefresh class="size-4" />
                    </button>
                    <a
                        :href="reportHref"
                        download
                        class="rounded p-1 hover:bg-white/20"
                        :aria-label="$t('performance.chat.report.download')"
                        :title="$t('performance.chat.report.download')"
                        data-testid="performance-chat-report"
                    >
                        <IconFileSpreadsheet class="size-4" />
                    </a>
                    <button
                        type="button"
                        class="rounded p-1 hover:bg-white/20"
                        :aria-label="$t('performance.chat.close')"
                        @click="toggleChat"
                    >
                        <IconX class="size-4" />
                    </button>
                </div>
            </header>

            <div
                ref="list"
                class="flex flex-1 flex-col gap-3 overflow-y-auto p-4"
            >
                <template v-if="turns.length === 0">
                    <p class="text-sm text-muted-foreground">
                        {{ $t('performance.chat.intro') }}
                    </p>
                    <button
                        v-for="suggestion in suggestions"
                        :key="suggestion.key"
                        type="button"
                        class="rounded-lg border border-border-strong px-3 py-2 text-left text-sm transition hover:bg-muted/60"
                        @click="send($t(suggestion.key), suggestion.days)"
                    >
                        {{ $t(suggestion.key) }}
                    </button>
                </template>
                <div
                    v-for="(turn, index) in turns"
                    :key="index"
                    data-turn
                    data-testid="performance-chat-turn"
                    class="flex flex-col gap-2"
                    :class="
                        turn.role === 'user' ? 'items-end' : 'items-stretch'
                    "
                >
                    <p
                        class="max-w-[90%] rounded-lg px-3 py-2 text-sm whitespace-pre-wrap"
                        :class="
                            turn.role === 'user'
                                ? 'bg-primary-subtle'
                                : 'self-start bg-muted'
                        "
                    >
                        {{ turn.content }}
                    </p>
                    <ChatChart
                        v-for="chart in turn.charts"
                        :key="chart.type"
                        :chart="chart"
                    />
                    <Button
                        v-if="turn.reviewUrl"
                        variant="outline"
                        class="self-start"
                        as-child
                    >
                        <a
                            :href="turn.reviewUrl"
                            target="_blank"
                            rel="noopener"
                            data-testid="performance-chat-review-file"
                        >
                            <IconFileTypePdf aria-hidden="true" />
                            {{ $t('performance.chat.review') }}
                        </a>
                    </Button>
                    <Button
                        v-if="turn.reportUrl"
                        variant="outline"
                        class="self-start"
                        as-child
                    >
                        <a
                            :href="turn.reportUrl"
                            download
                            data-testid="performance-chat-report-file"
                        >
                            <IconFileSpreadsheet aria-hidden="true" />
                            {{ $t('performance.chat.report.download') }}
                        </a>
                    </Button>
                </div>
                <div
                    v-if="followUpTurn"
                    class="flex flex-col items-start gap-2"
                    data-testid="performance-chat-follow-ups"
                >
                    <p class="text-xs text-muted-foreground">
                        {{ $t('performance.chat.follow_ups') }}
                    </p>
                    <button
                        v-for="question in followUpTurn.followUps"
                        :key="question"
                        type="button"
                        class="rounded-full border border-border-strong px-3 py-1.5 text-left text-sm transition hover:bg-muted/60"
                        @click="send(question, followUpTurn.days)"
                    >
                        {{ question }}
                    </button>
                </div>
                <p
                    v-if="http.processing"
                    class="self-start text-sm text-muted-foreground"
                >
                    {{ $t('performance.chat.thinking') }}
                </p>
                <p v-if="error" class="text-sm text-destructive-text">
                    {{ error }}
                </p>
            </div>

            <form
                class="flex items-center gap-2 border-t border-border-strong p-3"
                @submit.prevent="send(draft)"
            >
                <input
                    v-model="draft"
                    type="text"
                    maxlength="1000"
                    class="h-9 min-w-0 flex-1 rounded-md border border-border-strong bg-card px-3 text-sm"
                    :placeholder="$t('performance.chat.placeholder')"
                    data-testid="performance-chat-input"
                />
                <Button
                    type="submit"
                    size="sm"
                    :disabled="http.processing || draft.trim() === ''"
                    :aria-label="$t('performance.chat.send')"
                >
                    <IconSend class="size-4" />
                </Button>
            </form>
        </section>

        <button
            type="button"
            class="group flex items-center rounded-full bg-card pr-0 pl-0 shadow-lg ring-1 ring-black/5 transition hover:pr-1 focus-visible:pr-1"
            :aria-label="$t('performance.chat.button')"
            data-testid="performance-chat-toggle"
            @click="toggleChat"
        >
            <span
                class="max-w-0 overflow-hidden text-sm font-semibold whitespace-nowrap text-primary-text opacity-0 transition-all duration-300 ease-out group-hover:max-w-40 group-hover:pr-2 group-hover:pl-4 group-hover:opacity-100 group-focus-visible:max-w-40 group-focus-visible:pr-2 group-focus-visible:pl-4 group-focus-visible:opacity-100"
                data-testid="performance-chat-label"
            >
                {{ $t('performance.chat.button') }}
            </span>
            <span
                class="flex size-14 shrink-0 items-center justify-center rounded-full"
                :style="{ background: BRAND_GRADIENT }"
            >
                <svg viewBox="0 0 48 48" class="size-10" aria-hidden="true">
                    <rect
                        x="3"
                        y="18"
                        width="5"
                        height="12"
                        rx="2.5"
                        fill="#E8F7F3"
                    />
                    <rect
                        x="40"
                        y="18"
                        width="5"
                        height="12"
                        rx="2.5"
                        fill="#E8F7F3"
                    />
                    <rect
                        x="9"
                        y="11"
                        width="30"
                        height="26"
                        rx="10"
                        fill="#fff"
                    />
                    <rect
                        x="13"
                        y="16"
                        width="22"
                        height="16"
                        rx="7"
                        fill="#0F1F2A"
                    />
                    <circle cx="19.5" cy="23" r="2" fill="#6FF2D2" />
                    <circle cx="28.5" cy="23" r="2" fill="#6FF2D2" />
                    <path
                        d="M20 27.5c1.2 1.4 6.8 1.4 8 0"
                        stroke="#6FF2D2"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        fill="none"
                    />
                    <rect
                        x="22.5"
                        y="6"
                        width="3"
                        height="5"
                        rx="1.5"
                        fill="#fff"
                    />
                </svg>
            </span>
        </button>
    </div>
</template>
