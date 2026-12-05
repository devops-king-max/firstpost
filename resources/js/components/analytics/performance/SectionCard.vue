<script setup lang="ts">
import { BRAND } from '@/lib/brandColors';

defineProps<{ title: string; hint?: string; testId?: string }>();

const accent = `linear-gradient(180deg, ${BRAND.turquoise}, ${BRAND.banana})`;
</script>

<template>
    <section
        class="rounded-xl border border-border-strong bg-card p-5"
        :data-testid="testId"
    >
        <div class="mb-4 flex flex-wrap items-start justify-between gap-2">
            <div>
                <h2 class="flex items-center gap-2 text-base font-semibold">
                    <span
                        class="h-4 w-1 rounded-full"
                        :style="{ background: accent }"
                        aria-hidden="true"
                    />
                    {{ title }}
                </h2>
                <p v-if="hint" class="mt-0.5 text-xs text-muted-foreground">
                    {{ hint }}
                </p>
            </div>
            <slot name="action" />
        </div>
        <slot />
    </section>
</template>
