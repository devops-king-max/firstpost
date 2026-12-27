<script setup lang="ts">
import {
    IconCalendarEvent,
    IconChartLine,
    IconUsersGroup,
} from '@tabler/icons-vue';

/** What FirstPost does for someone about to sign in, one line each. */
const POINTS = [
    { key: 'auth.showcase.points.schedule', icon: IconCalendarEvent },
    { key: 'auth.showcase.points.collaborate', icon: IconUsersGroup },
    { key: 'auth.showcase.points.insights', icon: IconChartLine },
] as const;
</script>

<template>
    <aside
        class="relative hidden overflow-hidden bg-[linear-gradient(150deg,#0a4f52_0%,#0e7c80_55%,#17a3a8_100%)] text-white lg:flex lg:flex-col"
        data-testid="auth-showcase"
    >
        <div
            class="pointer-events-none absolute inset-0 bg-[radial-gradient(rgb(255_255_255/0.14)_1px,transparent_1px)] [background-size:22px_22px]"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute -end-32 -top-32 size-96 rounded-full bg-[#5cc4c4]/30 blur-3xl"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute -start-24 -bottom-40 size-96 rounded-full bg-[#a9e2e2]/20 blur-3xl"
            aria-hidden="true"
        />

        <div
            class="relative flex flex-1 flex-col justify-center gap-10 px-12 py-16 xl:px-20"
        >
            <div class="motion-auth-reveal flex max-w-md flex-col gap-4">
                <h2
                    class="font-heading text-[32px] leading-[1.15] font-extrabold tracking-tight text-balance"
                >
                    {{ $t('auth.showcase.title') }}
                </h2>
                <p
                    class="text-base text-balance text-white/80"
                    data-mascot="text"
                >
                    {{ $t('auth.showcase.description') }}
                </p>
                <ul class="mt-2 flex flex-col gap-3">
                    <li
                        v-for="point in POINTS"
                        :key="point.key"
                        class="flex items-center gap-3 text-sm font-medium"
                        data-mascot="text"
                    >
                        <span
                            class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg bg-white/15 ring-1 ring-white/20"
                        >
                            <component :is="point.icon" class="size-4" />
                        </span>
                        {{ $t(point.key) }}
                    </li>
                </ul>
            </div>

            <div
                class="motion-auth-fade relative mx-auto aspect-[520/400] w-full max-w-[560px]"
                aria-hidden="true"
            >
                <img
                    src="/images/auth/schedule-board.svg"
                    alt=""
                    class="absolute start-[6%] top-0 w-[88%]"
                    data-mascot="board"
                    draggable="false"
                />
                <img
                    src="/images/auth/post-card.svg"
                    alt=""
                    class="motion-auth-float absolute start-[-4%] top-[30%] w-[44%]"
                    draggable="false"
                />
                <img
                    src="/images/auth/growth-chart.svg"
                    alt=""
                    class="motion-auth-float-slow absolute end-[-4%] top-[48%] w-[44%]"
                    draggable="false"
                />
            </div>
        </div>
    </aside>
</template>
