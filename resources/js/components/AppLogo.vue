<script setup lang="ts">
import { useId } from 'vue';

withDefaults(
    defineProps<{
        /** `full` is the mark and the "FIRST POST" wordmark, `mark` the three chevrons alone. */
        variant?: 'full' | 'mark';
    }>(),
    { variant: 'full' },
);

/** Gradient ids must be unique: the sidebar renders the logo twice (full and collapsed). */
const gradientId = useId();
</script>

<template>
    <span
        class="inline-flex shrink-0 items-center gap-[0.36em] font-logo leading-none font-extrabold tracking-[0.01em]"
        role="img"
        aria-label="FirstPost"
        data-testid="app-logo"
    >
        <svg
            viewBox="0 0 232 186"
            class="h-[1.15em] w-auto shrink-0"
            aria-hidden="true"
        >
            <defs>
                <linearGradient :id="`${gradientId}-top`" x1="0" x2="1" y1="0" y2="0">
                    <stop offset="0" stop-color="#9BD34A" />
                    <stop offset="0.55" stop-color="#2FB7C7" />
                    <stop offset="1" stop-color="#9BD34A" />
                </linearGradient>
                <linearGradient :id="`${gradientId}-middle`" x1="0" x2="1" y1="0" y2="0">
                    <stop offset="0" stop-color="#17A3A8" />
                    <stop offset="0.6" stop-color="#D9C23A" />
                    <stop offset="1" stop-color="#3CC3C0" />
                </linearGradient>
                <linearGradient :id="`${gradientId}-bottom`" x1="0" x2="1" y1="0" y2="0">
                    <stop offset="0" stop-color="#7EE0D6" />
                    <stop offset="0.55" stop-color="#F4A7C6" />
                    <stop offset="1" stop-color="#7EE0D6" />
                </linearGradient>
            </defs>
            <path :fill="`url(#${gradientId}-top)`" d="M100 54 205 4l25 15v18l-20-12-106 50z" />
            <path :fill="`url(#${gradientId}-middle)`" d="M52 108 157 58l25 15v18l-20-12-106 50z" />
            <path :fill="`url(#${gradientId}-bottom)`" d="M4 162 109 112l25 15v18l-20-12L8 183z" />
        </svg>
        <span
            v-if="variant === 'full'"
            class="bg-linear-to-r from-[#17A3A8] via-[#3CC3C0] to-[#9BC93C] bg-clip-text text-transparent"
            aria-hidden="true"
            >FIRST POST</span
        >
    </span>
</template>
