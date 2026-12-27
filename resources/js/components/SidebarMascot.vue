<script setup lang="ts">
/** There and back, a bow, there and back, a wave, in milliseconds: the same as `--mascot-round` in the styles. */
const ROUND = 40000;

/** Read from the clock, so a page change does not send the mascot back to the start. */
const roundStart = { '--mascot-start': `-${Date.now() % ROUND}ms` };
</script>

<template>
    <div
        class="sidebar-mascot pointer-events-none relative h-[58px] shrink-0 overflow-hidden group-data-[collapsible=icon]:hidden"
        :style="roundStart"
        aria-hidden="true"
        data-testid="sidebar-mascot"
    >
        <div class="sidebar-mascot-path">
            <div class="sidebar-mascot-body">
                <span class="sidebar-mascot-wave" />
                <span class="sidebar-mascot-bow" />
                <span class="sidebar-mascot-right" />
                <span class="sidebar-mascot-left" />
            </div>
        </div>
    </div>
</template>

<style scoped>
/* The mascot walks there and back along the line above the user menu, bows, walks again, waves, and stands still for reduced motion. */
.sidebar-mascot {
    --mascot-size: 64px;
    --mascot-round: 40s;
}

.sidebar-mascot-path {
    position: absolute;
    bottom: -6px;
    left: 8px;
    width: calc(100% - 16px - var(--mascot-size));
}

.sidebar-mascot-body {
    position: relative;
    width: 100%;
    height: var(--mascot-size);
}

.sidebar-mascot-body span {
    position: absolute;
    top: 0;
    left: 0;
    width: var(--mascot-size);
    height: var(--mascot-size);
    background-repeat: no-repeat;
}

.sidebar-mascot-wave,
.sidebar-mascot-bow {
    background-size: 1000% 600%;
}

.sidebar-mascot-wave {
    background-image: url('/images/sidebar/pipi/wave.webp');
}

.sidebar-mascot-bow {
    background-image: url('/images/sidebar/pipi/bow.webp');
    opacity: 0;
}

.sidebar-mascot-right,
.sidebar-mascot-left {
    background-size: 1200% 200%;
    opacity: 0;
}

.sidebar-mascot-right {
    background-image: url('/images/sidebar/pipi/walk-right.webp');
}

.sidebar-mascot-left {
    background-image: url('/images/sidebar/pipi/walk-left.webp');
}

@keyframes sidebar-mascot-walk {
    0%,
    40%,
    50%,
    90%,
    100% {
        transform: translateX(0);
    }

    20%,
    70% {
        transform: translateX(100%);
    }
}

@keyframes sidebar-mascot-right {
    0%,
    50% {
        opacity: 1;
    }

    20%,
    70%,
    100% {
        opacity: 0;
    }
}

@keyframes sidebar-mascot-left {
    0%,
    40%,
    90%,
    100% {
        opacity: 0;
    }

    20%,
    70% {
        opacity: 1;
    }
}

@keyframes sidebar-mascot-bow {
    0%,
    50%,
    100% {
        opacity: 0;
    }

    40% {
        opacity: 1;
    }
}

@keyframes sidebar-mascot-wave {
    0% {
        opacity: 0;
    }

    90%,
    100% {
        opacity: 1;
    }
}

@keyframes sidebar-mascot-columns {
    to {
        background-position-x: 100%;
    }
}

@keyframes sidebar-mascot-rows {
    to {
        background-position-y: 100%;
    }
}

@media (prefers-reduced-motion: no-preference) {
    .sidebar-mascot-body {
        animation: sidebar-mascot-walk var(--mascot-round) linear
            var(--mascot-start) infinite;
    }

    .sidebar-mascot-right {
        animation:
            sidebar-mascot-right var(--mascot-round) step-end
                var(--mascot-start) infinite,
            sidebar-mascot-columns 400ms steps(12, jump-none)
                var(--mascot-start) infinite,
            sidebar-mascot-rows 800ms steps(2, jump-none) var(--mascot-start)
                infinite;
    }

    .sidebar-mascot-left {
        animation:
            sidebar-mascot-left var(--mascot-round) step-end var(--mascot-start)
                infinite,
            sidebar-mascot-columns 400ms steps(12, jump-none)
                var(--mascot-start) infinite,
            sidebar-mascot-rows 800ms steps(2, jump-none) var(--mascot-start)
                infinite;
    }

    .sidebar-mascot-wave {
        animation:
            sidebar-mascot-wave var(--mascot-round) step-end var(--mascot-start)
                infinite,
            sidebar-mascot-columns 666.667ms steps(10, jump-none)
                var(--mascot-start) infinite,
            sidebar-mascot-rows 4s steps(6, jump-none) var(--mascot-start)
                infinite;
    }

    .sidebar-mascot-bow {
        animation:
            sidebar-mascot-bow var(--mascot-round) step-end var(--mascot-start)
                infinite,
            sidebar-mascot-columns 666.667ms steps(10, jump-none)
                var(--mascot-start) infinite,
            sidebar-mascot-rows 4s steps(6, jump-none) var(--mascot-start)
                infinite;
    }
}

/* A short window needs the room for the menu. */
@media (max-height: 640px) {
    .sidebar-mascot {
        display: none;
    }
}
</style>
