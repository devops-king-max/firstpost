<template>
    <header
        class="flex shrink-0 flex-wrap items-center justify-between gap-x-2 gap-y-1 bg-card px-4 pt-4 md:px-8 md:pt-6"
        data-testid="app-header"
    >
        <div class="flex h-12 min-w-44 flex-1 items-center gap-2">
            <slot name="left" />
        </div>
        <div
            class="ml-auto flex shrink-0 flex-wrap items-center justify-end gap-2"
        >
            <div id="app-header-actions" class="contents" />
            <slot name="right" />
        </div>
    </header>
</template>
