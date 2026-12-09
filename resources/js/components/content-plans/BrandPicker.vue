<script setup lang="ts">
import { IconCheck, IconChevronDown, IconSearch } from '@tabler/icons-vue';
import { computed, ref, watch } from 'vue';

import { Button } from '@/components/ui/button';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import { useWorkspaceStorage } from '@/composables/useBrowserStorage';

type Brand = { id: string; name: string };

const props = defineProps<{ brands: Brand[]; current: string | null }>();
const emit = defineEmits<{ select: [id: string] }>();

/** With no search, only a few pages are offered: the current one, the last opened, then by name. */
const SUGGESTED = 6;
const RECENT_KEPT = 10;

const open = ref(false);
const query = ref('');
const active = ref(0);
const input = ref<HTMLInputElement | null>(null);
const recent = useWorkspaceStorage('contentPlans.recentBrands', []);

const selected = computed(() =>
    props.brands.find((brand) => brand.id === props.current),
);

// remember the page being looked at, most recent first
watch(
    () => props.current,
    (id) => {
        if (id) {
            recent.value = [
                id,
                ...recent.value.filter((other) => other !== id),
            ].slice(0, RECENT_KEPT);
        }
    },
    { immediate: true },
);

const fold = (text: string): string =>
    text
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .replace(/đ/g, 'd')
        .replace(/Đ/g, 'D')
        .toLowerCase()
        .trim();

const searching = computed(() => fold(query.value) !== '');

const shown = computed<Brand[]>(() => {
    if (searching.value) {
        const wanted = fold(query.value);

        return props.brands
            .filter((brand) => fold(brand.name).includes(wanted))
            .sort(
                (a, b) =>
                    Number(!fold(a.name).startsWith(wanted)) -
                    Number(!fold(b.name).startsWith(wanted)),
            );
    }

    const byId = new Map(props.brands.map((brand) => [brand.id, brand]));
    const first = recent.value
        .map((id) => byId.get(id))
        .filter((brand): brand is Brand => brand !== undefined);
    const rest = props.brands.filter((brand) => !first.includes(brand));

    return [...first, ...rest].slice(0, SUGGESTED);
});

const hidden = computed(() =>
    searching.value ? 0 : props.brands.length - shown.value.length,
);

watch(open, (isOpen) => {
    if (isOpen) {
        query.value = '';
        active.value = 0;
    }
});

/** The popover would focus itself; the search box gets the focus instead. */
const focusSearch = (event: Event): void => {
    event.preventDefault();
    input.value?.focus();
};
watch(query, () => {
    active.value = 0;
});

const choose = (brand: Brand | undefined): void => {
    if (!brand) {
        return;
    }

    open.value = false;

    if (brand.id !== props.current) {
        emit('select', brand.id);
    }
};

const move = (step: number): void => {
    const count = shown.value.length;

    if (count > 0) {
        active.value = (active.value + step + count) % count;
    }
};
</script>

<template>
    <Popover v-model:open="open">
        <PopoverTrigger as-child>
            <Button
                type="button"
                variant="outline"
                role="combobox"
                :aria-expanded="open"
                :aria-label="$t('content_plans.picker.label')"
                class="h-9 w-56 justify-between border-border-strong bg-card font-normal"
                data-testid="plan-brand"
            >
                <span class="truncate">{{ selected?.name ?? '—' }}</span>
                <IconChevronDown class="size-4 shrink-0 opacity-50" />
            </Button>
        </PopoverTrigger>

        <PopoverContent
            class="w-72 p-0"
            align="start"
            @open-auto-focus="focusSearch"
        >
            <div class="flex items-center gap-2 border-b px-3">
                <IconSearch class="size-4 shrink-0 text-muted-foreground" />
                <input
                    ref="input"
                    v-model="query"
                    class="h-10 w-full bg-transparent text-sm outline-none placeholder:text-muted-foreground"
                    :placeholder="$t('content_plans.picker.search')"
                    data-testid="plan-brand-search"
                    @keydown.down.prevent="move(1)"
                    @keydown.up.prevent="move(-1)"
                    @keydown.enter.prevent="choose(shown[active])"
                />
            </div>

            <div class="max-h-72 overflow-y-auto p-1">
                <p
                    class="px-2 pt-1.5 pb-1 text-xs font-medium text-muted-foreground"
                >
                    {{
                        searching
                            ? $t('content_plans.picker.results')
                            : recent.length
                              ? $t('content_plans.picker.recent')
                              : $t('content_plans.picker.all')
                    }}
                </p>
                <button
                    v-for="(brand, index) in shown"
                    :key="brand.id"
                    type="button"
                    class="flex w-full items-center gap-2 rounded-md px-2 py-1.5 text-left text-sm"
                    :class="
                        index === active
                            ? 'bg-accent text-accent-foreground'
                            : 'hover:bg-muted'
                    "
                    :data-testid="`plan-brand-option-${brand.id}`"
                    @mouseenter="active = index"
                    @click="choose(brand)"
                >
                    <span
                        class="flex size-6 shrink-0 items-center justify-center rounded-full bg-primary/10 text-xs font-semibold text-primary"
                        >{{ brand.name.charAt(0).toUpperCase() }}</span
                    >
                    <span class="min-w-0 flex-1 truncate">{{
                        brand.name
                    }}</span>
                    <IconCheck
                        v-if="brand.id === current"
                        class="size-4 shrink-0 text-primary"
                    />
                </button>
                <p
                    v-if="shown.length === 0"
                    class="px-2 py-4 text-center text-sm text-muted-foreground"
                >
                    {{ $t('content_plans.picker.empty') }}
                </p>
                <p
                    v-if="hidden > 0"
                    class="px-2 pt-1 pb-1.5 text-xs text-muted-foreground"
                >
                    {{
                        $t('content_plans.picker.more', {
                            count: String(hidden),
                        })
                    }}
                </p>
            </div>
        </PopoverContent>
    </Popover>
</template>
