<script setup lang="ts">
import { useHttp } from '@inertiajs/vue3';
import { IconSend, IconX } from '@tabler/icons-vue';
import { trans } from 'laravel-vue-i18n';
import { nextTick, ref } from 'vue';

import { Button } from '@/components/ui/button';
import { BRAND_GRADIENT } from '@/lib/brandColors';
import { extractErrorMessage } from '@/lib/httpError';
import { chat as chatRoute } from '@/routes/app/insights/performance';

const props = defineProps<{ channel: string | null; days: number }>();

type Turn = { role: 'user' | 'assistant'; content: string };

const open = ref(false);

const toggleChat = (): void => {
    open.value = !open.value;
};
const turns = ref<Turn[]>([]);
const draft = ref('');
const error = ref<string | null>(null);
const list = ref<HTMLElement | null>(null);

const http = useHttp<
    {
        message: string;
        history: Turn[];
        channel: string | null;
        days: number;
    },
    { reply: string }
>({ message: '', history: [], channel: null, days: 28 });

/** `days` pins the period a suggestion reads; without it the chat reads the period on screen. */
const LAST_WEEK_DAYS = 7;

const suggestions: { key: string; days: number | null }[] = [
    { key: 'performance.chat.suggestions.summary', days: null },
    { key: 'performance.chat.suggestions.last_week', days: LAST_WEEK_DAYS },
    { key: 'performance.chat.suggestions.next_week', days: null },
    { key: 'performance.chat.suggestions.weak', days: null },
    { key: 'performance.chat.suggestions.formats', days: null },
];

const scroll = async (): Promise<void> => {
    await nextTick();
    list.value?.scrollTo({ top: list.value.scrollHeight, behavior: 'smooth' });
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
    http.history = turns.value.slice(-10);
    http.channel = props.channel;
    http.days = props.days;
    if (days !== null) {
        http.days = days;
    }
    turns.value.push({ role: 'user', content: message });
    draft.value = '';
    void scroll();

    try {
        const { reply } = await http.post(chatRoute.url());
        turns.value.push({ role: 'assistant', content: reply });
    } catch (exception) {
        error.value =
            extractErrorMessage(exception) ?? trans('performance.chat.error');
    }

    void scroll();
};
</script>

<template>
    <div class="fixed right-4 bottom-4 z-40 flex flex-col items-end gap-3">
        <section
            v-if="open"
            class="flex h-[32rem] max-h-[80vh] w-[min(24rem,calc(100vw-2rem))] flex-col overflow-hidden rounded-xl border border-border-strong bg-card shadow-xl"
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
                <button
                    type="button"
                    class="rounded p-1 hover:bg-white/20"
                    :aria-label="$t('performance.chat.close')"
                    @click="open = false"
                >
                    <IconX class="size-4" />
                </button>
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
                    class="max-w-[90%] rounded-lg px-3 py-2 text-sm whitespace-pre-wrap"
                    :class="
                        turn.role === 'user'
                            ? 'self-end bg-primary-subtle'
                            : 'self-start bg-muted'
                    "
                >
                    {{ turn.content }}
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
