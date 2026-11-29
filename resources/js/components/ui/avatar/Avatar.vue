<script setup lang="ts">
import type { HTMLAttributes } from "vue"
import { computed, ref } from "vue"
import { AvatarRoot } from "reka-ui"
import { cn } from "@/lib/utils"
import { getInitials } from "@/composables/useInitials"

const props = defineProps<{
  class?: HTMLAttributes["class"]
  src?: string | null
  name?: string
  fallbackClass?: HTMLAttributes["class"]
}>()

const hasProps = computed(() => props.src !== undefined || props.name !== undefined)

/**
 * A stored avatar can stop resolving (a file missing from the disk, an expired
 * network CDN link), so a failed load falls back to the initials instead of the
 * browser's broken-image icon. A new src gets a fresh attempt.
 */
const failedSrc = ref<string | null>(null)

const showImage = computed(() => Boolean(props.src) && failedSrc.value !== props.src)

const handleImageError = () => {
  failedSrc.value = props.src ?? null
}
</script>

<template>
  <AvatarRoot
    data-slot="avatar"
    :class="cn('relative flex size-8 shrink-0 overflow-hidden rounded-full', props.class)"
  >
    <template v-if="hasProps">
      <img
        v-if="showImage"
        :src="src ?? undefined"
        :alt="name"
        class="aspect-square size-full object-cover"
        data-testid="avatar-image"
        @error="handleImageError"
      />
      <div
        v-else
        :class="cn('flex size-full items-center justify-center bg-muted font-medium', props.fallbackClass)"
        data-testid="avatar-fallback"
      >
        {{ name ? getInitials(name) : '' }}
      </div>
    </template>
    <slot v-else />
  </AvatarRoot>
</template>
