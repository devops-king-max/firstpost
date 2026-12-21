<script setup lang="ts">
import type { PrimitiveProps } from "reka-ui"
import type { HTMLAttributes } from "vue"
import type { ButtonVariants } from "."
import { Primitive } from "reka-ui"
import { cn } from "@/lib/utils"
import { buttonVariants } from "."
import { IconLoader2 } from "@tabler/icons-vue"

interface Props extends PrimitiveProps {
  variant?: ButtonVariants["variant"]
  size?: ButtonVariants["size"]
  class?: HTMLAttributes["class"]
  loading?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  as: "button",
})
</script>

<template>
  <!--
    While loading, the label stays and a spinner takes the place of the leading
    icon (direct <svg> children are hidden), so a button with an icon keeps its width.
  -->
  <Primitive data-slot="button" :data-variant="variant ?? 'default'" :as="as" :as-child="asChild"
    :class="cn(buttonVariants({ variant, size }), 'data-[loading=true]:[&>svg:not([data-slot=button-spinner])]:hidden', props.class)"
    :data-loading="loading ? 'true' : undefined"
    :aria-busy="loading ? 'true' : undefined"
    :disabled="loading">
    <IconLoader2 v-if="loading && !asChild" data-slot="button-spinner" aria-hidden="true" class="size-4 animate-spin" />
    <slot />
  </Primitive>
</template>
