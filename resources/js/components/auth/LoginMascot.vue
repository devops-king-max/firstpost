<script setup lang="ts">
import {
    useEventListener,
    usePreferredReducedMotion,
    useResizeObserver,
} from '@vueuse/core';
import { computed, onBeforeUnmount, onMounted, ref, useTemplateRef } from 'vue';

import {
    boardPerch,
    cardPerch,
    MASCOT_FEET,
    type MascotPerch,
} from '@/lib/mascotPerch';

/** Pipi waves from the showcase's calendar, and flies over to the card, smaller, once someone fills in the form. */
type Place = 'board' | 'card';
type Clip = Place | 'fly-left' | 'fly-right';

const CLIPS: Clip[] = ['board', 'card', 'fly-left', 'fly-right'];
const FIELD_TYPES = ['email', 'password', 'text'];

/** The showcase is still sliding in before this. */
const APPEAR_AFTER = 1100;
const FLIGHT = 1100;
const FLIGHT_HEIGHT = 90;
const PICTURE = 350;

const videos = useTemplateRef<HTMLVideoElement[]>('videos');
const motion = usePreferredReducedMotion();

const place = ref<Place>('board');
const perch = ref<MascotPerch | null>(null);
const shownClip = ref<Clip | null>(null);
const appeared = ref(false);

let wantedClip: Clip | null = null;
let frame = 0;
let appearTimer = 0;

const isStill = computed((): boolean => motion.value === 'reduce');

const isVisible = computed((): boolean => {
    if (!appeared.value) {
        return false;
    }

    return perch.value !== null;
});

const position = computed((): Record<string, string> => {
    if (!perch.value) {
        return {};
    }

    const { x, y, size } = perch.value;
    const left = x - size / 2;
    const top = y - size * MASCOT_FEET;

    return {
        width: `${PICTURE}px`,
        height: `${PICTURE}px`,
        transform: `translate(${left}px, ${top}px) scale(${size / PICTURE})`,
    };
});

/** Safari shows a transparent video only as HEVC; every other browser reads the WebM one. */
const extension = computed((): string => {
    if (
        /^((?!chrome|chromium|android|crios).)*safari/i.test(
            navigator.userAgent,
        )
    ) {
        return 'mov';
    }

    return 'webm';
});

const clipSource = (clip: Clip): string =>
    `/images/auth/pipi/${clip}.${extension.value}`;

const perchOf = (where: Place): MascotPerch | null => {
    if (where === 'card') {
        return cardPerch();
    }

    return boardPerch();
};

/** The clip on screen stays until the next one is really playing, so the mascot never blinks out. */
const play = async (clip: Clip): Promise<void> => {
    wantedClip = clip;

    const video = videos.value?.[CLIPS.indexOf(clip)];

    if (!video || isStill.value) {
        return;
    }

    video.currentTime = 0;

    try {
        await video.play();
    } catch {
        return;
    }

    if (wantedClip !== clip) {
        video.pause();

        return;
    }

    shownClip.value = clip;
    videos.value?.forEach((other) => {
        if (other !== video) {
            other.pause();
        }
    });
};

const settle = (): void => {
    cancelAnimationFrame(frame);
    frame = 0;
    perch.value = perchOf(place.value);
    void play(place.value);
};

const flightClip = (from: MascotPerch, to: MascotPerch): Clip => {
    if (to.x < from.x) {
        return 'fly-left';
    }

    return 'fly-right';
};

const flyTo = (where: Place): void => {
    if (place.value === where) {
        return;
    }

    const from = perch.value;
    const to = perchOf(where);

    if (!from || !to) {
        return;
    }

    place.value = where;

    if (isStill.value) {
        settle();

        return;
    }

    cancelAnimationFrame(frame);
    void play(flightClip(from, to));

    const start = performance.now();

    const step = (now: number): void => {
        const progress = Math.min(Math.max(now - start, 0) / FLIGHT, 1);

        if (progress === 1) {
            settle();

            return;
        }

        const eased = progress * progress * (3 - 2 * progress);
        const lift = FLIGHT_HEIGHT * 4 * progress * (1 - progress);

        perch.value = {
            x: from.x + (to.x - from.x) * eased,
            y: from.y + (to.y - from.y) * eased - lift,
            size: from.size + (to.size - from.size) * eased,
        };
        frame = requestAnimationFrame(step);
    };

    frame = requestAnimationFrame(step);
};

const isInCard = (event: Event): boolean => {
    if (!(event.target instanceof Element)) {
        return false;
    }

    return event.target.closest('[data-mascot="card"]') !== null;
};

const isCardField = (event: Event): boolean => {
    if (!(event.target instanceof HTMLInputElement)) {
        return false;
    }

    if (!FIELD_TYPES.includes(event.target.type)) {
        return false;
    }

    return isInCard(event);
};

/** The email field has the focus from the start, so only a press or a key counts as filling in the form. */
const followPointer = (event: PointerEvent): void => {
    if (isCardField(event)) {
        flyTo('card');

        return;
    }

    if (!isInCard(event)) {
        flyTo('board');
    }
};

const followKey = (event: KeyboardEvent): void => {
    if (event.key.length !== 1) {
        return;
    }

    if (isCardField(event)) {
        flyTo('card');
    }
};

const followFocus = (event: FocusEvent): void => {
    if (!isInCard(event)) {
        flyTo('board');
    }
};

/** Follows the page when it is resized or an error message moves the card; a flight finds its place on landing. */
const reposition = (): void => {
    if (!appeared.value || frame !== 0) {
        return;
    }

    perch.value = perchOf(place.value);

    if (!perch.value && place.value === 'card') {
        place.value = 'board';
        settle();
    }
};

useEventListener('pointerdown', followPointer);
useEventListener('keydown', followKey);
useEventListener('focusin', followFocus);
useEventListener('resize', reposition);
useResizeObserver(
    () => document.querySelector<HTMLElement>('[data-mascot="card"]'),
    reposition,
);

onMounted(() => {
    appearTimer = window.setTimeout(() => {
        appeared.value = true;
        settle();
    }, APPEAR_AFTER);
});

onBeforeUnmount(() => {
    window.clearTimeout(appearTimer);
    cancelAnimationFrame(frame);
});
</script>

<template>
    <Teleport to="body">
        <div
            class="pointer-events-none absolute top-0 left-0 z-10 hidden origin-top-left transition-opacity duration-500 lg:block"
            :class="{ 'opacity-0': !isVisible }"
            :style="position"
            :data-place="place"
            aria-hidden="true"
            data-testid="login-mascot"
        >
            <img
                v-show="!shownClip"
                src="/images/auth/pipi/still.webp"
                alt=""
                class="absolute inset-0 size-full"
                draggable="false"
            />
            <video
                v-for="clip in CLIPS"
                :key="clip"
                ref="videos"
                :src="clipSource(clip)"
                class="absolute inset-0 size-full"
                :class="{ 'opacity-0': shownClip !== clip }"
                preload="auto"
                muted
                loop
                playsinline
                disablepictureinpicture
            />
        </div>
    </Teleport>
</template>
