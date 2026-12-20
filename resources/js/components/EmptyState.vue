<script setup lang="ts">
import type { Component } from 'vue';

defineProps<{
    icon?: Component;
    title: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="flex min-h-0 flex-1 flex-col items-center justify-center p-12 text-center"
        data-testid="empty-state"
    >
        <div
            v-if="$slots.illustration"
            class="empty-stage relative mb-6 flex w-full max-w-md justify-center"
        >
            <div class="empty-stage-glow" aria-hidden="true" />
            <div class="motion-empty-float relative w-full">
                <slot name="illustration" />
            </div>
        </div>
        <div
            v-else-if="icon"
            class="empty-stage relative mb-6 flex size-28 items-center justify-center"
            aria-hidden="true"
        >
            <div class="empty-stage-glow" />
            <span
                class="motion-empty-orbit absolute start-2 top-4 size-2.5 rounded-full bg-chart-4"
            />
            <span
                class="motion-empty-orbit-slow absolute end-3 top-8 size-2 rounded-full bg-warning/70"
            />
            <span
                class="motion-empty-orbit absolute end-6 bottom-3 size-1.5 rounded-full bg-primary-strong/60"
            />
            <div
                class="motion-empty-float relative flex size-16 items-center justify-center rounded-2xl bg-gradient-to-br from-chart-3 to-primary-strong text-primary-strong-foreground shadow-lg ring-4 shadow-primary-strong/25 ring-card"
            >
                <component :is="icon" class="size-8" stroke-width="1.75" />
            </div>
        </div>
        <h3 class="mb-1 font-heading text-base font-medium text-foreground">
            {{ title }}
        </h3>
        <p v-if="description" class="max-w-xs text-sm text-muted-foreground">
            {{ description }}
        </p>
        <div v-if="$slots.action" class="mt-6 flex gap-2">
            <slot name="action" />
        </div>
    </div>
</template>
