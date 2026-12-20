<script lang="ts" setup>
import type { ToasterProps } from "vue-sonner"
import {
  IconAlertCircleFilled,
  IconAlertTriangleFilled,
  IconCircleCheckFilled,
  IconInfoCircleFilled,
  IconLoader2,
  IconX,
} from "@tabler/icons-vue"
import { Toaster as Sonner } from "vue-sonner"

const props = defineProps<ToasterProps>()
</script>

<template>
  <Sonner
    v-bind="props"
    position="top-center"
    offset="16px"
    close-button
    :style="{
      '--width': '480px',
      '--normal-bg': 'var(--popover)',
      '--normal-text': 'var(--popover-foreground)',
      '--normal-border': 'var(--border)',
      '--success-bg': 'var(--popover)',
      '--success-text': 'var(--popover-foreground)',
      '--success-border': 'var(--border)',
      '--error-bg': 'var(--popover)',
      '--error-text': 'var(--popover-foreground)',
      '--error-border': 'var(--border)',
      '--warning-bg': 'var(--popover)',
      '--warning-text': 'var(--popover-foreground)',
      '--warning-border': 'var(--border)',
      '--info-bg': 'var(--popover)',
      '--info-text': 'var(--popover-foreground)',
      '--info-border': 'var(--border)',
    }"
  >
    <template #success-icon>
      <IconCircleCheckFilled class="size-5" />
    </template>
    <template #error-icon>
      <IconAlertCircleFilled class="size-5" />
    </template>
    <template #warning-icon>
      <IconAlertTriangleFilled class="size-5" />
    </template>
    <template #info-icon>
      <IconInfoCircleFilled class="size-5" />
    </template>
    <template #loading-icon>
      <IconLoader2 class="size-5 animate-spin" />
    </template>
    <template #close-icon>
      <IconX class="size-4" />
    </template>
  </Sonner>
</template>

<style>
[data-sonner-toaster] [data-sonner-toast][data-styled="true"] {
  align-items: flex-start;
  gap: 8px;
  padding: 12px 16px 12px 12px;
  border: 0;
  border-radius: 12px;
  box-shadow:
    0 0 0 1px var(--border),
    0 0 1px 1px rgb(0 0 0 / 0.09),
    0 4px 8px -4px rgb(0 0 0 / 0.12),
    0 16px 24px -8px rgb(0 0 0 / 0.12);
  font-size: 14px;
  font-weight: 400;
  line-height: 21px;
}

[data-sonner-toaster] [data-sonner-toast] [data-icon] {
  width: 24px;
  height: 24px;
  margin: 0;
  justify-content: center;
}

[data-sonner-toaster] [data-sonner-toast] [data-icon] svg {
  width: 20px;
  height: 20px;
}

[data-sonner-toaster] [data-sonner-toast] [data-content] {
  flex: 1 1 auto;
  min-width: 0;
  padding-top: 1.5px;
}

[data-sonner-toaster] [data-sonner-toast][data-styled="true"] [data-close-button] {
  position: static;
  order: 99;
  flex-shrink: 0;
  width: 24px;
  height: 24px;
  border: 0;
  border-radius: 6px;
  background: transparent;
  color: var(--muted-foreground);
  transform: none;
}

[data-sonner-toaster] [data-sonner-toast][data-styled="true"] [data-close-button]:hover {
  background: var(--accent);
  color: var(--foreground);
}

[data-sonner-toaster] [data-sonner-toast] [data-description] {
  font-weight: 400;
  color: var(--muted-foreground);
}

@media (prefers-reduced-motion: no-preference) {
  [data-sonner-toaster] [data-sonner-toast] {
    transition:
      transform var(--motion-duration-toast-enter) var(--motion-easing-overlay-enter),
      opacity var(--motion-duration-toast-enter) var(--motion-easing-overlay-enter),
      height var(--motion-duration-toast-enter) var(--motion-easing-overlay-enter),
      box-shadow 200ms;
  }

  [data-sonner-toaster] [data-sonner-toast][data-removed="true"],
  [data-sonner-toaster] [data-sonner-toast][data-removed="true"][data-front="false"][data-swipe-out="false"][data-expanded="false"] {
    transition:
      transform var(--motion-duration-toast-exit) var(--motion-easing-overlay-exit),
      opacity var(--motion-duration-toast-exit) var(--motion-easing-overlay-exit),
      height var(--motion-duration-toast-exit) var(--motion-easing-overlay-exit);
  }
}

/* Each kind of message has its own color: a stripe on the left, a tinted
   icon tile and a faint wash of the color across the card. */
[data-sonner-toast][data-styled="true"] {
  --toast-tone: var(--muted-foreground);
  position: relative;
  overflow: hidden;
  padding-left: 18px !important;
  background:
    linear-gradient(90deg, color-mix(in oklab, var(--toast-tone) 9%, transparent), transparent 55%),
    var(--popover) !important;
}

[data-sonner-toast][data-styled="true"]::before {
  content: "";
  position: absolute;
  inset: 0 auto 0 0;
  width: 4px;
  background: var(--toast-tone);
}

[data-sonner-toast][data-type="success"] { --toast-tone: var(--success); }
[data-sonner-toast][data-type="error"] { --toast-tone: var(--error); }
[data-sonner-toast][data-type="warning"] { --toast-tone: var(--warning); }
[data-sonner-toast][data-type="info"] { --toast-tone: var(--info); }
[data-sonner-toast][data-type="loading"] { --toast-tone: var(--primary); }

[data-sonner-toaster] [data-sonner-toast][data-styled="true"] [data-icon] {
  width: 32px;
  height: 32px;
  flex-shrink: 0;
  border-radius: 9999px;
  color: var(--toast-tone) !important;
  background: color-mix(in oklab, var(--toast-tone) 16%, transparent);
  box-shadow: 0 0 0 4px color-mix(in oklab, var(--toast-tone) 7%, transparent);
}

[data-sonner-toaster] [data-sonner-toast][data-styled="true"] [data-icon] svg {
  width: 18px;
  height: 18px;
}

[data-sonner-toaster] [data-sonner-toast][data-styled="true"] [data-content] {
  padding-top: 5px;
}

[data-sonner-toaster] [data-sonner-toast][data-styled="true"] [data-title] {
  font-weight: 500;
  color: var(--foreground);
}

[data-sonner-toaster] [data-sonner-toast][data-styled="true"] [data-close-button] {
  margin-top: 4px;
}

@media (max-width: 600px) {
  [data-sonner-toaster] {
    --width: calc(100vw - 32px);
  }
}
</style>
