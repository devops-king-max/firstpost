<script setup lang="ts">
import { computed, ref, watch } from 'vue';

import {
    postLabel,
    type LibraryPost,
} from '@/components/content-plans/libraryImages';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { filled } from '@/lib/helpers';

const props = defineProps<{
    open: boolean;
    count: number;
    posts: LibraryPost[];
    loading: boolean;
}>();

const emit = defineEmits<{ cancel: []; confirm: [itemId: string] }>();

const itemId = ref('');
const canConfirm = computed(() => filled(itemId.value));

/** Each opening starts with no post chosen, not with the one picked last time. */
watch(
    () => props.open,
    (open) => {
        if (open) {
            itemId.value = '';
        }
    },
);

const onOpenChange = (open: boolean): void => {
    if (!open) {
        emit('cancel');
    }
};

const cancel = (): void => {
    emit('cancel');
};

const confirm = (): void => {
    if (canConfirm.value) {
        emit('confirm', itemId.value);
    }
};
</script>

<template>
    <Dialog :open="open" @update:open="onOpenChange">
        <DialogContent data-testid="library-attach-dialog">
            <DialogHeader>
                <DialogTitle>{{
                    $t('content_plans.library.attach_title', {
                        count: String(count),
                    })
                }}</DialogTitle>
                <DialogDescription class="sr-only">{{
                    $t('content_plans.library.attach_choose')
                }}</DialogDescription>
            </DialogHeader>
            <Select v-model="itemId">
                <SelectTrigger
                    class="w-full min-w-0"
                    :aria-label="$t('content_plans.library.attach_choose')"
                    data-testid="library-attach-select"
                >
                    <SelectValue
                        :placeholder="$t('content_plans.library.attach_choose')"
                    />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem
                        v-for="post in posts"
                        :key="post.id"
                        :value="post.id"
                    >
                        {{ postLabel(post) }}
                    </SelectItem>
                </SelectContent>
            </Select>
            <DialogFooter>
                <Button
                    variant="outline"
                    data-testid="library-attach-cancel"
                    @click="cancel"
                >
                    {{ $t('common.cancel') }}
                </Button>
                <Button
                    :loading="loading"
                    :disabled="!canConfirm"
                    data-testid="library-attach-confirm"
                    @click="confirm"
                >
                    {{ $t('content_plans.library.attach_confirm') }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
