<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Switch } from '@/components/ui/switch';
import { Textarea } from '@/components/ui/textarea';
import { filled } from '@/lib/helpers';
import { store, update } from '@/routes/app/content-plans/occasions';
import type { PlanOccasion } from '@/types/plan-occasion';

const props = defineProps<{
    occasion: PlanOccasion | null;
    brands: { id: string; name: string }[];
}>();

const open = defineModel<boolean>('open', { default: false });

/** Reka's select refuses an empty value, so "every brand" travels as this word. */
const EVERY_BRAND = 'all';

const form = useForm({
    name: '',
    date: '',
    repeats_yearly: false,
    note: '',
    brand_profile_id: null as string | null,
});

watch(open, (isOpen) => {
    if (!isOpen) {
        return;
    }

    form.clearErrors();
    fillForm();
});

const fillForm = (): void => {
    const occasion = props.occasion;

    if (!filled(occasion)) {
        form.name = '';
        form.date = '';
        form.repeats_yearly = false;
        form.note = '';
        form.brand_profile_id = null;

        return;
    }

    form.name = occasion.name;
    form.date = occasion.date;
    form.repeats_yearly = occasion.repeats_yearly;
    form.note = '';

    if (filled(occasion.note)) {
        form.note = occasion.note;
    }

    form.brand_profile_id = occasion.brand_profile_id;
};

const brandModel = computed({
    get: (): string => {
        if (filled(form.brand_profile_id)) {
            return form.brand_profile_id;
        }

        return EVERY_BRAND;
    },
    set: (value: string): void => {
        if (value === EVERY_BRAND) {
            form.brand_profile_id = null;

            return;
        }

        form.brand_profile_id = value;
    },
});

const isEditing = computed((): boolean => {
    return filled(props.occasion);
});

const brandLabel = (translate: (key: string) => string): string => {
    const brand = props.brands.find(
        (item) => item.id === form.brand_profile_id,
    );

    if (filled(brand)) {
        return brand.name;
    }

    return translate('occasions.every_brand');
};

const closeDialog = (): void => {
    open.value = false;
};

const submit = (): void => {
    const options = { preserveScroll: true, onSuccess: closeDialog };

    if (filled(props.occasion)) {
        form.put(update.url(props.occasion.id), options);

        return;
    }

    form.post(store.url(), options);
};
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent
            class="sm:max-w-lg"
            :aria-describedby="undefined"
            data-testid="occasion-dialog"
        >
            <DialogHeader>
                <DialogTitle v-if="isEditing">{{
                    $t('occasions.edit')
                }}</DialogTitle>
                <DialogTitle v-else>{{ $t('occasions.add') }}</DialogTitle>
            </DialogHeader>

            <form class="flex flex-col gap-4" @submit.prevent="submit">
                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('occasions.name')
                    }}</span>
                    <Input v-model="form.name" data-testid="occasion-name" />
                    <span v-if="form.errors.name" class="text-destructive">{{
                        form.errors.name
                    }}</span>
                </label>

                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('occasions.date')
                    }}</span>
                    <Input
                        v-model="form.date"
                        type="date"
                        data-testid="occasion-date"
                    />
                    <span v-if="form.errors.date" class="text-destructive">{{
                        form.errors.date
                    }}</span>
                </label>

                <label class="flex items-center gap-2 text-sm">
                    <Switch
                        v-model="form.repeats_yearly"
                        data-testid="occasion-yearly"
                    />
                    <span>{{ $t('occasions.repeats') }}</span>
                </label>

                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('occasions.brand')
                    }}</span>
                    <Select v-model="brandModel">
                        <SelectTrigger class="w-full">
                            <SelectValue>{{ brandLabel($t) }}</SelectValue>
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem :value="EVERY_BRAND">{{
                                $t('occasions.every_brand')
                            }}</SelectItem>
                            <SelectItem
                                v-for="brand in brands"
                                :key="brand.id"
                                :value="brand.id"
                            >
                                {{ brand.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <span
                        v-if="form.errors.brand_profile_id"
                        class="text-destructive"
                        >{{ form.errors.brand_profile_id }}</span
                    >
                </label>

                <label class="flex flex-col gap-1 text-sm">
                    <span class="font-emphasis">{{
                        $t('occasions.note')
                    }}</span>
                    <Textarea
                        v-model="form.note"
                        rows="3"
                        :placeholder="$t('occasions.note_hint')"
                        data-testid="occasion-note"
                    />
                    <span v-if="form.errors.note" class="text-destructive">{{
                        form.errors.note
                    }}</span>
                </label>

                <DialogFooter>
                    <Button type="button" variant="ghost" @click="closeDialog">
                        {{ $t('occasions.cancel') }}
                    </Button>
                    <Button
                        type="submit"
                        :loading="form.processing"
                        data-testid="occasion-save"
                    >
                        {{ $t('occasions.save') }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
